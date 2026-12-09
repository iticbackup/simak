@extends('layouts.backend.v2.app')
@section('title', 'Dashboard Admin - Presensi Karyawan')

@section('css')
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .matrix-scroll { max-width: 100%; }
        .matrix-table { border-collapse: separate; border-spacing: 0; }
        .matrix-table th, .matrix-table td { white-space: nowrap; }
        .sticky-col { position: sticky; left: 0; }
        .status-cell { width: 29px; height: 29px; min-width: 29px; }
        .status-H { background: #d1d6fa; color: #042978; }
        .status-C { background: #dbeafe; color: #1d4ed8; }
        .status-S { background: #dcfce7; color: #15803d; }
        .status-I { background: #cffafe; color: #0e7490; }
        .status-A { background: #dc2626; color: #ffffff; }
        .status-DL { background: #fce7f3; color: #be185d; }
        .status-PA { background: #ffedd5; color: #c2410c; }
        .status-T { background: #ffe4e6; color: #be123c; }
        .status-CT { background: #ede9fe; color: #6d28d9; }
        .status-BA { background: #e5e7eb; color: #374151; }
        .status-L { background: #e2e8f0; color: #64748b; }
        @media print {
            .no-print, .page-header, .hero-banner, .kpi-section { display: none !important; }
            main { max-width: none !important; padding: 0 !important; }
            .matrix-scroll { overflow: visible !important; }
            .matrix-table { font-size: 8px !important; }
        }
    </style>
@endsection

@section('content')
    @php
        /* ============================================================
         * PENGOLAHAN DATA PRESENSI REAL DARI LARAVEL CONTROLLER
         * ============================================================ */
        $statusList = ['H', 'C', 'S', 'I', 'A', 'DL', 'PA', 'T', 'BA', 'L'];
        $statusLibur = 'L';

        // Status yang tidak membutuhkan jam masuk / jam pulang.
        // L hanya diberikan jika tidak ada checklog pada tanggal libur.
        $statusTanpaWaktu = ['C', 'S', 'I', 'L'];

        /*
         * DAFTAR TANGGAL LIBUR NASIONAL / PERUSAHAAN
         *
         * Sumber tanggal libur digabung:
         * 1. Variabel $tanggalLibur dari Controller (disarankan dari tabel kalender libur).
         * 2. $tanggalLiburManual di bawah untuk tambahan tanggal secara manual.
         *
         * Format tanggal: YYYY-MM-DD.
         */
        $tanggalLiburManual = [
            // '2026-12-25',
            // '2026-12-31',
        ];

        $tanggalLiburInput = collect($tanggalLibur ?? [])
            ->concat($tanggalLiburManual);

        $tanggalLiburDates = $tanggalLiburInput
            ->map(function ($item) {
                if ($item instanceof \DateTimeInterface) {
                    $value = $item->format('Y-m-d');
                } elseif (is_array($item)) {
                    $value = $item['tanggal_libur'] ?? $item['tgl_libur'] ?? $item['tanggal'] ?? $item['date'] ?? null;
                } elseif (is_object($item)) {
                    $value = $item->tanggal_libur
                        ?? $item->tgl_libur
                        ?? $item->tanggal
                        ?? $item->date
                        ?? null;
                } else {
                    $value = $item;
                }

                if (empty($value)) {
                    return null;
                }

                try {
                    return \Carbon\Carbon::parse($value, 'Asia/Jakarta')->format('Y-m-d');
                } catch (\Throwable $exception) {
                    return null;
                }
            })
            ->filter()
            ->unique()
            ->values()
            ->all();

        $tanggalLiburSet = array_fill_keys($tanggalLiburDates, true);

        $biodataCollection = collect($biodataKaryawans ?? []);

        // Validasi kolom PIN untuk relasi FinPro & Presensi
        $pinColumnMissing = $biodataCollection->contains(function ($karyawan) {
            return !array_key_exists('pin', $karyawan->getAttributes());
        });

        $pinValueMissing = !$pinColumnMissing && $biodataCollection->contains(function ($karyawan) {
            $pin = $karyawan->getAttribute('pin');
            return $pin === null || $pin === '';
        });

        // Normalisasi periode tanggal
        $tanggalAwalObj = isset($tanggalAwal)
            ? \Carbon\Carbon::parse($tanggalAwal)->startOfDay()
            : now('Asia/Jakarta')->startOfMonth();

        $tanggalBerakhirObj = isset($tanggalBerakhir)
            ? \Carbon\Carbon::parse($tanggalBerakhir)->startOfDay()
            : $tanggalAwalObj->copy()->endOfMonth()->startOfDay();

        $periodSource = collect($periods ?? []);
        if ($periodSource->isEmpty()) {
            $periodSource = collect(\Carbon\CarbonPeriod::create($tanggalAwalObj, $tanggalBerakhirObj));
        }

        $periodDates = $periodSource
            ->map(fn ($period) => \Carbon\Carbon::parse($period)->startOfDay())
            ->values();

        // Hari kerja = seluruh tanggal periode dikurangi Minggu dan hari libur
        // nasional/perusahaan yang telah dikirim oleh Controller / daftar manual.
        $jumlahHariKerja = $periodDates
            ->filter(function ($period) use ($tanggalLiburSet) {
                $tanggal = $period->format('Y-m-d');

                return !$period->isSunday()
                    && !isset($tanggalLiburSet[$tanggal]);
            })
            ->count();

        // Tanggal acuan untuk KPI Card & Log Harian (Hari ini jika masuk periode, atau tanggal terakhir periode)
        $todayWib = now('Asia/Jakarta')->format('Y-m-d');
        $kpiTargetDate = $periodDates->contains(fn ($d) => $d->format('Y-m-d') === $todayWib)
            ? $todayWib
            : ($periodDates->last()?->format('Y-m-d') ?? $todayWib);

        $kpiTargetCarbon = \Carbon\Carbon::parse($kpiTargetDate, 'Asia/Jakarta');
        $kpiTargetIsHoliday = $kpiTargetCarbon->isSunday()
            || isset($tanggalLiburSet[$kpiTargetDate]);

        $rekapDepartemen = [];
        $matrixEmployees = [];
        $dailyLogEmployees = [];

        // Counter KPI Harian
        $kpiTotal = $biodataCollection->count();
        $kpiHadir = 0;
        $kpiTerlambat = 0;
        $kpiIzinCuti = 0;

        foreach ($biodataCollection as $karyawan) {
            $finPro = collect($karyawan->newFinProKaryawans ?? [])->groupBy(function ($item) {
                return \Carbon\Carbon::parse($item->scan_date)->format('Y-m-d');
            });

            $presensi = collect($karyawan->newPresensiKaryawans ?? [])->groupBy(function ($item) {
                return \Carbon\Carbon::parse($item->scan_date)->format('Y-m-d');
            });

            $izin = collect($karyawan->newAbsenKaryawans ?? [])->groupBy(function ($item) {
                return \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
            });

            $rekap = array_fill_keys($statusList, 0);
            $absensiTanggal = [];
            $detailTanggal = [];
            $jumlahHadir = 0;
            // Denominator dimulai dari hari kerja normal. Jika karyawan benar-benar
            // checklog pada hari libur, hari tersebut ditambahkan untuk karyawan ini.
            $jumlahHariKerjaKaryawan = $jumlahHariKerja;

            foreach ($periodDates as $period) {
                $tanggal = $period->format('Y-m-d');
                $status = '';
                $sumber = 'Tidak ada data';
                $jumlahRecord = 0;

                $isHariMinggu = $period->isSunday();
                $isHariLiburTambahan = isset($tanggalLiburSet[$tanggal]);
                $isHariLibur = $isHariMinggu || $isHariLiburTambahan;

                // Ambil checklog yang benar-benar memiliki scan_date.
                // Presensi diprioritaskan untuk sumber jam; FinPro menjadi fallback.
                $scanPresensiTanggal = collect($presensi->get($tanggal, collect()))
                    ->filter(fn ($item) => !empty($item->scan_date))
                    ->sortBy(fn ($item) => \Carbon\Carbon::parse($item->scan_date)->timestamp)
                    ->values();

                $scanFinProTanggal = collect($finPro->get($tanggal, collect()))
                    ->filter(fn ($item) => !empty($item->scan_date))
                    ->sortBy(fn ($item) => \Carbon\Carbon::parse($item->scan_date)->timestamp)
                    ->values();

                $adaChecklog = $scanPresensiTanggal->isNotEmpty() || $scanFinProTanggal->isNotEmpty();

                // PRIORITAS HARI LIBUR:
                // 1. Jika ada checklog Presensi/FinPro, status = H (Hadir).
                // 2. Jika tidak ada checklog, status = L (Libur).
                // Jadi kalender libur tidak menghapus kehadiran aktual karyawan.
                if ($isHariLibur && $adaChecklog) {
                    $status = 'H';
                    $sumber = $scanPresensiTanggal->isNotEmpty()
                        ? 'Checklog Presensi pada Hari Libur'
                        : 'Checklog FinPro pada Hari Libur';
                    $jumlahRecord = $scanPresensiTanggal->count() + $scanFinProTanggal->count();

                    // Hari libur yang benar-benar dikerjakan ikut menjadi
                    // denominator kehadiran khusus untuk karyawan ini.
                    $jumlahHariKerjaKaryawan++;
                } elseif ($isHariLibur) {
                    $status = $statusLibur;
                    $sumber = $isHariMinggu
                        ? 'Libur Minggu'
                        : 'Libur Nasional/Perusahaan';
                    $jumlahRecord = 0;
                } elseif ($izin->has($tanggal)) {
                    $recordIzin = $izin[$tanggal]->first();
                    $kodeIzin = strtoupper(trim((string) ($recordIzin->kode_ijin ?? 'I')));
                    $status = in_array($kodeIzin, $statusList, true) && $kodeIzin !== 'L' ? $kodeIzin : 'I';
                    $sumber = 'Data Izin';
                    $jumlahRecord = $izin[$tanggal]->count();
                } elseif ($presensi->has($tanggal)) {
                    $statusHarian = $presensi[$tanggal]->map(function ($item) {
                        return match ((int) $item->status) {
                            1 => 'H',
                            2, 3 => 'T',
                            4 => 'S',
                            5, 6 => 'I',
                            7 => 'A',
                            8, 9, 10, 12 => 'PA',
                            13 => 'C',
                            default => 'BA',
                        };
                    });
                    $status = $statusHarian->first(fn ($item) => $item !== 'H') ?? 'H';
                    $sumber = 'Data Presensi';
                    $jumlahRecord = $presensi[$tanggal]->count();
                } elseif ($finPro->has($tanggal)) {
                    $status = 'H';
                    $sumber = 'Data FinPro';
                    $jumlahRecord = $finPro[$tanggal]->count();
                }

                if (in_array($status, $statusTanpaWaktu, true)) {
                    $scanHarian = collect();
                    $sumberWaktu = null;
                } else {
                    // Gunakan checklog yang telah difilter di atas agar status
                    // dan jam masuk/pulang membaca sumber data yang sama.
                    $scanHarian = $scanPresensiTanggal;
                    $sumberWaktu = 'Data Presensi';

                    if ($scanHarian->isEmpty()) {
                        $scanHarian = $scanFinProTanggal;
                        $sumberWaktu = 'Data FinPro';
                    }
                }

                $jamMasuk = $scanHarian->isNotEmpty()
                    ? \Carbon\Carbon::parse($scanHarian->first()->scan_date)->format('H:i')
                    : null;

                $jamPulang = $scanHarian->count() > 1
                    ? \Carbon\Carbon::parse($scanHarian->last()->scan_date)->format('H:i')
                    : null;

                $absensiTanggal[$tanggal] = $status;
                $detailTanggal[$tanggal] = [
                    'status' => $status,
                    'source' => $sumber,
                    'record_count' => $jumlahRecord,
                    'check_in' => $jamMasuk,
                    'check_out' => $jamPulang,
                    'time_source' => $scanHarian->isNotEmpty() ? $sumberWaktu : null,
                    'scan_record_count' => $scanHarian->count(),
                ];

                if (isset($rekap[$status])) {
                    $rekap[$status]++;
                }

                if ($status === 'H') {
                    $jumlahHadir++;
                }
            }

            // Hitung Statistik KPI untuk tanggal acuan ($kpiTargetDate)
            $statusHariIni = $absensiTanggal[$kpiTargetDate] ?? '';
            $detailHariIni = $detailTanggal[$kpiTargetDate] ?? [];

            if (in_array($statusHariIni, ['H', 'DL', 'PA'], true)) {
                $kpiHadir++;
            } elseif ($statusHariIni === 'T') {
                $kpiTerlambat++;
                $kpiHadir++; // Terlambat tetap dihitung hadir secara fisik
            } elseif (in_array($statusHariIni, ['I', 'S', 'C', 'A'], true)) {
                $kpiIzinCuti++;
            }

            $namaKaryawan = (string) ($karyawan->nama ?? 'Tanpa Nama');
            $nikKaryawan = (string) ($karyawan->nik ?? '-');
            $departemen = (string) ($karyawan->departemen_dept ?: 'Tanpa Departemen');
            $jabatan = (string) ($karyawan->jabatan_nama ?? $karyawan->jabatan ?? 'Karyawan');

            // Siapkan data untuk Tab Log Presensi Harian
            $dailyLogEmployees[] = [
                'id' => $nikKaryawan,
                'name' => $namaKaryawan,
                'role' => $jabatan,
                'dept' => $departemen,
                'clockIn' => $detailHariIni['check_in'] ?? '--:--',
                'clockOut' => $detailHariIni['check_out'] ?? '--:--',
                'source' => $detailHariIni['time_source'] ?? ($detailHariIni['source'] ?? '-'),
                'statusCode' => $statusHariIni ?: 'BA',
                'avatar' => strtoupper(mb_substr($namaKaryawan, 0, 2)),
            ];

            $persentaseKehadiran = $jumlahHariKerjaKaryawan > 0
                ? ($jumlahHadir / $jumlahHariKerjaKaryawan) * 100
                : 0;

            if (!isset($rekapDepartemen[$departemen])) {
                $rekapDepartemen[$departemen] = [
                    'total_karyawan' => 0,
                    'total_persentase' => 0,
                ];
            }

            $rekapDepartemen[$departemen]['total_karyawan']++;
            $rekapDepartemen[$departemen]['total_persentase'] += $persentaseKehadiran;

            $matrixEmployees[] = [
                'key' => $karyawan->getKey(),
                'id' => $nikKaryawan,
                'name' => $namaKaryawan,
                'dept' => $departemen,
                'dates' => $absensiTanggal,
                'details' => $detailTanggal,
                'totals' => $rekap,
                'percentage' => $persentaseKehadiran,
            ];
        }

        foreach ($matrixEmployees as &$employee) {
            $dept = $employee['dept'];
            $totalKaryawanDept = $rekapDepartemen[$dept]['total_karyawan'] ?? 0;
            $employee['department_percentage'] = $totalKaryawanDept > 0
                ? $rekapDepartemen[$dept]['total_persentase'] / $totalKaryawanDept
                : 0;
        }
        unset($employee);

        $departemenOptions = $biodataCollection
            ->map(fn ($item) => $item->departemen_dept ?: 'Tanpa Departemen')
            ->unique()
            ->sort()
            ->values();

        $periodDateStrings = $periodDates
            ->map(fn ($period) => $period->format('Y-m-d'))
            ->values();

        // Hitung persentase KPI
        $pctPresent = $kpiTotal > 0 ? round(($kpiHadir / $kpiTotal) * 100, 1) : 0;
        $pctLate = $kpiTotal > 0 ? round(($kpiTerlambat / $kpiTotal) * 100, 1) : 0;
        $pctLeave = $kpiTotal > 0 ? round(($kpiIzinCuti / $kpiTotal) * 100, 1) : 0;
    @endphp

    <!-- Notifikasi Toast Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-3 pointer-events-none"></div>

    <main class="flex-1 p-4 w-full mx-auto space-y-6">
        <!-- HERO BANNER: LIVE SERVER CLOCK WIDGET -->
        <section class="hero-banner bg-gradient-to-r from-slate-900 via-blue-900 to-indigo-900 rounded-2xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-64 h-64 bg-blue-500/20 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute right-32 -bottom-16 w-48 h-48 bg-indigo-500/20 rounded-full blur-xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/10 text-xs font-medium text-blue-100">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Shift Reguler (08:00 - 17:00 WIB)</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}</h2>
                    <p id="current-date-header" class="text-xs sm:text-sm text-blue-200 font-medium">Memuat tanggal...</p>
                </div>

                <!-- Live Digital Clock -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 bg-white/10 backdrop-blur-md border border-white/15 p-4 sm:p-5 rounded-2xl">
                    <div class="pr-2">
                        <p class="text-xs text-blue-200 uppercase tracking-wider font-semibold">Waktu Server (WIB)</p>
                        <div id="live-clock" class="text-3xl sm:text-4xl font-bold font-mono tracking-tight text-white mt-0.5">00:00:00</div>
                        <p class="text-xs text-emerald-300 mt-1 font-medium">
                            Data KPI Acuan: {{ \Carbon\Carbon::parse($kpiTargetDate)->isoFormat('D MMMM YYYY') }}
                            · {{ $kpiTargetIsHoliday ? 'Hari Libur' : 'Hari Kerja' }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ALERT VALIDASI KOLOM PIN -->
        @if ($pinColumnMissing)
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <strong>Konfigurasi relasi belum lengkap:</strong>
                kolom <code class="font-bold">pin</code> belum ikut diambil pada query Controller.
                Tambahkan <code class="font-bold">'pin'</code> pada bagian <code>select()</code> agar relasi
                <code>newFinProKaryawans</code> dan <code>newPresensiKaryawans</code> dapat dicocokkan.
            </div>
        @elseif ($pinValueMissing)
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                <strong>Perhatian:</strong> terdapat karyawan dengan nilai <code class="font-bold">pin</code> kosong.
                Record FinPro/Presensi untuk karyawan tersebut tidak dapat dicocokkan melalui relasi PIN.
            </div>
        @endif

        <!-- KPI SUMMARY CARDS (DATA REAL DARI DATABASE) -->
        <section class="kpi-section grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <!-- Card 1: Total Karyawan -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Total Karyawan</span>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline justify-between">
                    <h3 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $kpiTotal }}</h3>
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Aktif 100%</span>
                </div>
            </div>

            <!-- Card 2: Hadir Hari Ini -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Hadir (Acuan)</span>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="user-check" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline justify-between">
                    <h3 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $kpiHadir }}</h3>
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">{{ $pctPresent }}%</span>
                </div>
            </div>

            <!-- Card 3: Terlambat -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Terlambat</span>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i data-lucide="clock-alert" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline justify-between">
                    <h3 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $kpiTerlambat }}</h3>
                    <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">{{ $pctLate }}%</span>
                </div>
            </div>

            <!-- Card 4: Izin / Cuti / Sakit / Alpha -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Izin, Sakit & Cuti</span>
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <i data-lucide="calendar-x" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline justify-between">
                    <h3 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $kpiIzinCuti }}</h3>
                    <span class="text-xs font-medium text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">{{ $pctLeave }}%</span>
                </div>
            </div>
        </section>

        <!-- GLOBAL FILTER BAR & VIEW MODE SWITCHER -->
        <section class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4 no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                <div class="lg:col-span-3">
                    <label for="filter-month" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Periode Bulan</label>
                    <input type="month" id="filter-month" value="{{ $tanggalAwalObj->format('Y-m') }}" onchange="changeMonthAndReload()"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="lg:col-span-5">
                    <label for="filter-search" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Cari Karyawan</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5"></i>
                        <input type="text" id="filter-search" oninput="handleGlobalFilter()" placeholder="Cari nama karyawan atau NIK..."
                            class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="lg:col-span-4">
                    <label for="filter-dept" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Filter Departemen</label>
                    <select id="filter-dept" onchange="handleGlobalFilter()"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="ALL">Semua Departemen</option>
                        @foreach ($departemenOptions as $departemen)
                            <option value="{{ $departemen }}">{{ $departemen }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Tab Switcher + Legenda Kode -->
            <div class="pt-3 border-t border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="inline-flex p-1 rounded-xl bg-slate-100 border border-slate-200/80 w-fit">
                    <button type="button" id="tab-btn-matrix" onclick="switchViewTab('matrix')"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold bg-white text-indigo-600 shadow-sm transition-all cursor-pointer">
                        <i data-lucide="grid-3x3" class="w-4 h-4"></i>
                        <span>Matriks Bulanan</span>
                    </button>
                    <button type="button" id="tab-btn-daily" onclick="switchViewTab('daily')"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold text-slate-600 hover:text-slate-900 transition-all cursor-pointer">
                        <i data-lucide="list-checks" class="w-4 h-4"></i>
                        <span>Log Harian ({{ \Carbon\Carbon::parse($kpiTargetDate)->format('d/m/Y') }})</span>
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-xs">
                    <span class="font-semibold text-slate-500">Kode:</span>
                    @foreach ([
                        'H' => ['Hadir', 'status-H'],
                        'C' => ['Cuti', 'status-C'],
                        'S' => ['Sakit', 'status-S'],
                        'I' => ['Izin', 'status-I'],
                        'A' => ['Alpha', 'status-A'],
                        'DL' => ['Dinas Luar', 'status-DL'],
                        'PA' => ['Pulang Awal', 'status-PA'],
                        'T' => ['Terlambat', 'status-T'],
                        'BA' => ['Belum Absen', 'status-BA'],
                        'L' => ['Libur', 'status-L'],
                    ] as $kode => $info)
                        <span class="inline-flex items-center gap-1">
                            <span class="w-5 h-5 rounded {{ $info[1] }} font-bold text-[10px] flex items-center justify-center">{{ $kode }}</span>
                            <span class="text-slate-600">{{ $info[0] }}</span>
                        </span>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- VIEW 1: MATRIKS PRESENSI BULANAN -->
        <section id="view-matrix" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="hidden print:block p-4 border-b">
                <h1 class="text-lg font-bold text-slate-900">REKAPITULASI PRESENSI KARYAWAN</h1>
                <p id="print-period-subtitle" class="text-xs text-slate-600 mt-0.5">
                    Periode: {{ $tanggalAwalObj->isoFormat('LL') }} s/d {{ $tanggalBerakhirObj->isoFormat('LL') }}
                </p>
            </div>

            <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                    <h2 id="table-period-title" class="font-bold text-slate-800 text-sm sm:text-base">Matriks Kehadiran Bulanan</h2>
                </div>
                <div class="flex items-center gap-1.5 text-xs text-slate-500 no-print">
                    <i data-lucide="info" class="w-4 h-4 text-indigo-500"></i>
                    <span>Klik kotak status tanggal untuk melihat jam masuk & jam pulang</span>
                </div>
            </div>

            <div class="overflow-x-auto matrix-scroll relative">
                <table class="matrix-table w-full border-collapse text-left">
                    <thead id="matrix-thead"></thead>
                    <tbody id="matrix-tbody" class="divide-y divide-slate-200 text-xs"></tbody>
                </table>
            </div>

            <div id="empty-state" class="hidden py-12 text-center">
                <p class="text-sm font-bold text-slate-700">Karyawan tidak ditemukan</p>
                <p class="text-xs text-slate-500 mt-1">Ubah kata kunci pencarian atau filter departemen.</p>
            </div>

            <div id="no-period-state" class="hidden px-5 py-4 border-t border-amber-200 bg-amber-50 text-xs text-amber-800">
                Data untuk bulan yang dipilih tidak tersedia pada periode yang dikirim oleh Controller.
            </div>

            <div id="pagination-wrapper" class="px-5 py-3.5 border-t border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs no-print">
                <div class="flex flex-wrap items-center gap-3 text-slate-600">
                    <div class="flex items-center gap-2">
                        <span>Tampilkan</span>
                        <select id="rows-per-page" onchange="changeRowsPerPage()" class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="25" selected>25</option>
                            <option value="50">50</option>
                        </select>
                        <span>baris</span>
                    </div>
                    <span class="hidden sm:inline text-slate-300">|</span>
                    <span id="pagination-info" class="font-medium text-slate-600">Menampilkan 0 - 0 dari 0 karyawan</span>
                </div>
                <div id="pagination-controls" class="flex items-center gap-1.5 flex-wrap"></div>
            </div>
        </section>

        <!-- VIEW 2: LOG PRESENSI HARIAN (DARI SCRIPT PERTAMA) -->
        <section id="view-daily" class="hidden bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden no-print">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Log Scan Presensi ({{ \Carbon\Carbon::parse($kpiTargetDate)->isoFormat('dddd, D MMMM YYYY') }})</h3>
                    <p class="text-xs text-slate-500">Daftar waktu Clock-In, Clock-Out, dan sumber mesin/presensi harian karyawan</p>
                </div>

                <div class="flex items-center gap-3">
                    <select id="daily-status-filter" onchange="renderDailyTable()"
                        class="px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="ALL">Semua Kode Status</option>
                        <option value="H">Hadir (H)</option>
                        <option value="T">Terlambat (T)</option>
                        <option value="I">Izin (I)</option>
                        <option value="S">Sakit (S)</option>
                        <option value="C">Cuti (C)</option>
                        <option value="A">Alpha (A)</option>
                        <option value="DL">Dinas Luar (DL)</option>
                        <option value="PA">Pulang Awal (PA)</option>
                        <option value="L">Hari Libur (L)</option>
                        <option value="BA">Belum Absen (BA)</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3.5 px-6">Karyawan</th>
                            <th class="py-3.5 px-6">Departemen</th>
                            <th class="py-3.5 px-6">Clock In</th>
                            <th class="py-3.5 px-6">Clock Out</th>
                            <th class="py-3.5 px-6">Sumber Data</th>
                            <th class="py-3.5 px-6">Status</th>
                            <th class="py-3.5 px-6 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody id="daily-table-body" class="divide-y divide-slate-100 text-sm"></tbody>
                </table>
            </div>

            <div id="daily-empty-state" class="hidden py-12 text-center">
                <p class="text-sm font-medium text-slate-900">Tidak ada log presensi sesuai filter</p>
                <p class="text-xs text-slate-500 mt-1">Coba ubah kata kunci pencarian atau filter status.</p>
            </div>
        </section>
    </main>

    {{-- MODAL DETAIL CELL HARIAN --}}
    <div id="cell-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4 no-print" onclick="closeCellModal(event)">
        <div class="bg-white rounded-2xl max-w-sm w-full p-5 shadow-2xl border border-slate-200" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 id="modal-emp-name" class="font-bold text-sm text-slate-900">Nama Karyawan</h3>
                    <p id="modal-date-str" class="text-xs text-slate-500">Tanggal</p>
                </div>
                <button type="button" onclick="closeCellModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div id="modal-body" class="py-4 space-y-3 text-xs"></div>
            <div class="pt-3 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeCellModal()" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        /* ============================================================
         * 1. LIVE CLOCK SERVER (WIB / Asia/Jakarta)
         * ============================================================ */
        let serverTimeOffset = 0;
        const serverTimestampMs = {{ now('Asia/Jakarta')->timestamp * 1000 }};
        if (serverTimestampMs) {
            serverTimeOffset = serverTimestampMs - Date.now();
        }

        function getCurrentWIBTime() {
            return new Date(Date.now() + serverTimeOffset);
        }

        function updateClockAndDate() {
            const now = getCurrentWIBTime();

            const timeFormatter = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            });
            const formattedTime = timeFormatter.format(now).replace(/\./g, ':');

            const clockEl = document.getElementById('live-clock');
            if (clockEl) clockEl.textContent = formattedTime;

            const dateEl = document.getElementById('current-date-header');
            if (dateEl) {
                const dateFormatter = new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                dateEl.textContent = dateFormatter.format(now);
            }
        }

        /* ============================================================
         * 2. DATA & STATE MATRIKS + LOG HARIAN
         * ============================================================ */
        const employees = @json($matrixEmployees);
        const dailyLogs = @json($dailyLogEmployees);
        const preparedDates = @json($periodDateStrings);
        const preparedDateSet = new Set(preparedDates);
        const kpiTargetDate = @json($kpiTargetDate);

        // Tanggal libur yang sama dengan perhitungan PHP/Blade.
        const holidayDates = @json($tanggalLiburDates);
        const holidayDateSet = new Set(holidayDates);

        const statusList = ['H', 'C', 'S', 'I', 'A', 'DL', 'PA', 'T', 'BA', 'L'];
        const statusTanpaWaktu = ['C', 'S', 'I', 'L'];
        const keteranganStatusTanpaWaktu = {
            C: { judul: 'Karyawan Sedang Cuti', deskripsi: 'Informasi jam masuk dan jam pulang tidak berlaku pada tanggal cuti.' },
            S: { judul: 'Karyawan Sedang Sakit', deskripsi: 'Informasi jam masuk dan jam pulang tidak diperlukan pada tanggal sakit.' },
            I: { judul: 'Karyawan Sedang Izin', deskripsi: 'Informasi jam masuk dan jam pulang tidak diperlukan pada tanggal izin.' },
            L: { judul: 'Hari Libur', deskripsi: 'Tidak ditemukan checklog pada tanggal libur. Jika terdapat checklog, status tanggal akan tercatat sebagai Hadir.' }
        };
        const statusLabels = {
            H: 'Hadir', C: 'Cuti', S: 'Sakit', I: 'Izin', A: 'Alpha',
            DL: 'Dinas Luar', PA: 'Pulang Awal', T: 'Terlambat', BA: 'Belum Absen', L: 'Hari Libur'
        };
        const statusClass = {
            H: 'status-H', C: 'status-C', S: 'status-S', I: 'status-I', A: 'status-A',
            DL: 'status-DL', PA: 'status-PA', T: 'status-T', BA: 'status-BA', L: 'status-L'
        };
        const namaHariSingkat = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        const namaBulanIndo = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        let currentPage = 1;
        let rowsPerPage = 25;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            }[char]));
        }

        function switchViewTab(tabName) {
            const viewMatrix = document.getElementById('view-matrix');
            const viewDaily = document.getElementById('view-daily');
            const btnMatrix = document.getElementById('tab-btn-matrix');
            const btnDaily = document.getElementById('tab-btn-daily');

            if (tabName === 'matrix') {
                viewMatrix.classList.remove('hidden');
                viewDaily.classList.add('hidden');
                btnMatrix.className = 'inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold bg-white text-indigo-600 shadow-sm transition-all cursor-pointer';
                btnDaily.className = 'inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold text-slate-600 hover:text-slate-900 transition-all cursor-pointer';
            } else {
                viewMatrix.classList.add('hidden');
                viewDaily.classList.remove('hidden');
                btnDaily.className = 'inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold bg-white text-indigo-600 shadow-sm transition-all cursor-pointer';
                btnMatrix.className = 'inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold text-slate-600 hover:text-slate-900 transition-all cursor-pointer';
                renderDailyTable();
            }
        }

        function handleGlobalFilter() {
            currentPage = 1;
            renderMatrix();
            renderDailyTable();
        }

        function getSelectedPeriod() {
            const value = document.getElementById('filter-month').value;
            if (!/^\d{4}-\d{2}$/.test(value)) return null;
            const [year, month] = value.split('-').map(Number);
            return { year, monthIndex: month - 1, monthValue: value };
        }

        function changeMonthAndReload() {
            const selectedMonth = document.getElementById('filter-month').value;
            if (!/^\d{4}-(0[1-9]|1[0-2])$/.test(selectedMonth)) return;

            const url = new URL(window.location.href);
            url.searchParams.set('bulan', selectedMonth);
            window.location.href = url.toString();
        }

        function getMonthlyStats(employee, year, monthIndex) {
            const daysInMonth = new Date(year, monthIndex + 1, 0).getDate();
            const totals = Object.fromEntries(statusList.map(status => [status, 0]));
            let jumlahHadir = 0;
            let jumlahHariKerja = 0;

            for (let day = 1; day <= daysInMonth; day++) {
                const dateObj = new Date(year, monthIndex, day);
                const dateKey = `${year}-${String(monthIndex + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

                const hasDate = preparedDateSet.has(dateKey)
                    || Object.prototype.hasOwnProperty.call(employee.dates || {}, dateKey);
                if (!hasDate) continue;

                const isSunday = dateObj.getDay() === 0;
                const isHoliday = isSunday || holidayDateSet.has(dateKey);
                const status = employee.dates?.[dateKey] ?? '';

                // Hari libur tidak masuk denominator, kecuali karyawan benar-benar
                // hadir (status H karena ditemukan checklog pada tanggal tersebut).
                if (!isHoliday || status === 'H') {
                    jumlahHariKerja++;
                }

                if (Object.prototype.hasOwnProperty.call(totals, status)) totals[status]++;
                if (status === 'H') jumlahHadir++;
            }

            return {
                totals,
                jumlahHadir,
                jumlahHariKerja,
                percentage: jumlahHariKerja > 0 ? (jumlahHadir / jumlahHariKerja) * 100 : 0
            };
        }

        function getDepartmentPercentages(year, monthIndex) {
            const groups = {};
            employees.forEach(employee => {
                const dept = employee.dept || 'Tanpa Departemen';
                const stats = getMonthlyStats(employee, year, monthIndex);
                if (!groups[dept]) groups[dept] = { total: 0, count: 0 };
                groups[dept].total += stats.percentage;
                groups[dept].count++;
            });

            Object.keys(groups).forEach(dept => {
                groups[dept] = groups[dept].count > 0 ? groups[dept].total / groups[dept].count : 0;
            });
            return groups;
        }

        function changeRowsPerPage() {
            rowsPerPage = parseInt(document.getElementById('rows-per-page').value, 10) || 25;
            currentPage = 1;
            renderMatrix();
        }

        function goToPage(page) {
            currentPage = page;
            renderMatrix();
        }

        /* ============================================================
         * 3. RENDER TABEL MATRIKS BULANAN
         * ============================================================ */
        function renderMatrix() {
            const period = getSelectedPeriod();
            const thead = document.getElementById('matrix-thead');
            const tbody = document.getElementById('matrix-tbody');
            const emptyState = document.getElementById('empty-state');
            const noPeriodState = document.getElementById('no-period-state');
            const paginationWrapper = document.getElementById('pagination-wrapper');

            if (!period) {
                thead.innerHTML = '';
                tbody.innerHTML = '';
                noPeriodState.classList.remove('hidden');
                paginationWrapper.classList.add('hidden');
                return;
            }

            const { year, monthIndex, monthValue } = period;
            const daysInMonth = new Date(year, monthIndex + 1, 0).getDate();
            const periodText = `${namaBulanIndo[monthIndex]} ${year} (${daysInMonth} Hari)`;
            document.getElementById('table-period-title').textContent = `Matriks Kehadiran: ${periodText}`;
            document.getElementById('print-period-subtitle').textContent = `Periode Bulan: ${periodText}`;

            const availableDaysInMonth = preparedDates.some(date => date.startsWith(`${monthValue}-`))
                || employees.some(employee => Object.keys(employee.dates || {}).some(date => date.startsWith(`${monthValue}-`)));
            noPeriodState.classList.toggle('hidden', availableDaysInMonth);

            const searchQuery = document.getElementById('filter-search').value.toLowerCase().trim();
            const deptFilter = document.getElementById('filter-dept').value;
            const filteredEmployees = employees.filter(employee => {
                const matchSearch = String(employee.name || '').toLowerCase().includes(searchQuery)
                    || String(employee.id || '').toLowerCase().includes(searchQuery);
                const matchDept = deptFilter === 'ALL' || employee.dept === deptFilter;
                return matchSearch && matchDept;
            });

            let headerHTML = `
                <tr class="bg-slate-100 border-b border-slate-200 text-[11px] font-bold text-slate-600 uppercase">
                    <th rowspan="2" class="sticky left-0 z-20 bg-slate-100 py-3 px-4 min-w-[200px] border-r border-slate-200 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.08)]">Nama Karyawan</th>
                    <th colspan="${daysInMonth}" class="py-2 px-2 text-center border-r border-slate-200">Tanggal Absensi</th>
                    <th colspan="${statusList.length}" class="py-2 px-2 text-center border-r border-slate-200">Rekap Status</th>
                    <th rowspan="2" class="py-2 px-2 text-center min-w-[90px] bg-indigo-50 text-indigo-700">Hadir %</th>
                    <th rowspan="2" class="py-2 px-2 text-center min-w-[100px] bg-violet-50 text-violet-700">Departemen %</th>
                </tr>
                <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold text-slate-600">`;

            for (let day = 1; day <= daysInMonth; day++) {
                const dateObj = new Date(year, monthIndex, day);
                const dateKey = `${year}-${String(monthIndex + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const isHoliday = dateObj.getDay() === 0 || holidayDateSet.has(dateKey);
                const isLoaded = preparedDateSet.has(dateKey)
                    || employees.some(employee => Object.prototype.hasOwnProperty.call(employee.dates || {}, dateKey));
                headerHTML += `
                    <th title="${isHoliday ? 'Hari libur' : 'Hari kerja'}" class="py-2 px-1 text-center min-w-[38px] border-r border-slate-200/70 ${isHoliday ? 'bg-rose-50 text-rose-600' : ''} ${!isLoaded ? 'opacity-40' : ''}">
                        <div class="font-medium">${namaHariSingkat[dateObj.getDay()]}</div>
                        <div class="text-xs font-extrabold mt-0.5">${String(day).padStart(2, '0')}</div>
                    </th>`;
            }

            statusList.forEach(status => {
                headerHTML += `<th class="py-2 px-2 text-center min-w-[38px] border-l border-slate-200 ${statusClass[status]}" title="${escapeHtml(statusLabels[status])}">${status}</th>`;
            });
            headerHTML += '</tr>';
            thead.innerHTML = headerHTML;

            tbody.innerHTML = '';
            emptyState.classList.toggle('hidden', filteredEmployees.length > 0);
            if (filteredEmployees.length === 0) {
                paginationWrapper.classList.add('hidden');
                return;
            }
            paginationWrapper.classList.remove('hidden');

            const totalItems = filteredEmployees.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / rowsPerPage));
            currentPage = Math.min(Math.max(currentPage, 1), totalPages);
            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = Math.min(startIndex + rowsPerPage, totalItems);
            const pageEmployees = filteredEmployees.slice(startIndex, endIndex);
            const departmentPercentages = getDepartmentPercentages(year, monthIndex);

            pageEmployees.forEach(employee => {
                const masterIndex = employees.indexOf(employee);
                const stats = getMonthlyStats(employee, year, monthIndex);
                const deptPercent = departmentPercentages[employee.dept] ?? 0;
                let rowHTML = `
                    <tr class="hover:bg-indigo-50/40 transition-colors group">
                        <td class="sticky left-0 z-10 bg-white group-hover:bg-indigo-50/90 py-2.5 px-4 border-r border-slate-200 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.06)]">
                            <div class="font-semibold text-slate-900 truncate max-w-[175px]">${escapeHtml(employee.name)}</div>
                            <div class="text-[10px] text-slate-500">${escapeHtml(employee.id)} • ${escapeHtml(employee.dept)}</div>
                        </td>`;

                for (let day = 1; day <= daysInMonth; day++) {
                    const dateObj = new Date(year, monthIndex, day);
                    const dateKey = `${year}-${String(monthIndex + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                    const isHoliday = dateObj.getDay() === 0 || holidayDateSet.has(dateKey);
                    const isLoaded = preparedDateSet.has(dateKey)
                        || Object.prototype.hasOwnProperty.call(employee.dates || {}, dateKey);
                    const status = employee.dates?.[dateKey] ?? '';
                    const cellText = status || (isLoaded ? '-' : '·');
                    const cssClass = status ? (statusClass[status] || 'bg-slate-100 text-slate-500') : 'bg-slate-50 text-slate-300';
                    const disabled = !status ? 'disabled' : '';
                    const title = status
                        ? `${employee.name} (${day}/${monthIndex + 1}): ${statusLabels[status] || status}`
                        : (isLoaded ? 'Tidak ada data presensi' : 'Tanggal di luar periode data');

                    rowHTML += `
                        <td class="p-1 text-center border-r border-slate-100 ${isHoliday ? 'bg-rose-50/30' : ''}">
                            <button type="button" ${disabled} onclick="openCellDetail(${masterIndex}, '${dateKey}')"
                                title="${escapeHtml(title)}"
                                class="status-cell rounded-lg text-[10px] flex items-center justify-center mx-auto transition-all ${cssClass} ${status ? 'font-bold hover:ring-2 hover:ring-indigo-300 cursor-pointer' : 'cursor-default'} disabled:opacity-80">
                                ${escapeHtml(cellText)}
                            </button>
                        </td>`;
                }

                statusList.forEach(status => {
                    rowHTML += `<td class="py-2 px-2 text-center font-bold border-l border-slate-200 ${statusClass[status] || ''}">${stats.totals[status] || 0}</td>`;
                });

                rowHTML += `
                    <td class="py-2 px-2 text-center font-bold bg-indigo-50/60 text-indigo-700 border-l border-slate-200">${stats.percentage.toFixed(2)}%</td>
                    <td class="py-2 px-2 text-center font-bold bg-violet-50/60 text-violet-700 border-l border-slate-200">${deptPercent.toFixed(2)}%</td>
                    </tr>`;
                tbody.insertAdjacentHTML('beforeend', rowHTML);
            });

            renderPaginationControls(totalItems, totalPages, startIndex, endIndex);
            if (window.lucide) window.lucide.createIcons();
        }

        function renderPaginationControls(totalItems, totalPages, startIndex, endIndex) {
            document.getElementById('pagination-info').textContent =
                `Menampilkan ${startIndex + 1} - ${endIndex} dari ${totalItems} karyawan`;

            let html = `
                <button type="button" onclick="goToPage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}
                    class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer">Prev</button>`;

            for (let page = 1; page <= totalPages; page++) {
                html += `
                    <button type="button" onclick="goToPage(${page})"
                        class="w-8 h-8 rounded-lg font-bold transition-all cursor-pointer ${page === currentPage ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-100'}">
                        ${page}
                    </button>`;
            }

            html += `
                <button type="button" onclick="goToPage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}
                    class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer">Next</button>`;

            document.getElementById('pagination-controls').innerHTML = html;
        }

        /* ============================================================
         * 4. RENDER TABEL LOG PRESENSI HARIAN
         * ============================================================ */
        function renderDailyTable() {
            const tbody = document.getElementById('daily-table-body');
            const emptyState = document.getElementById('daily-empty-state');
            if (!tbody) return;

            const searchQuery = document.getElementById('filter-search').value.toLowerCase().trim();
            const deptFilter = document.getElementById('filter-dept').value;
            const statusFilter = document.getElementById('daily-status-filter').value;

            const filtered = dailyLogs.filter(emp => {
                const matchSearch = emp.name.toLowerCase().includes(searchQuery) || emp.id.toLowerCase().includes(searchQuery);
                const matchDept = deptFilter === 'ALL' || emp.dept === deptFilter;
                const matchStatus = statusFilter === 'ALL' || emp.statusCode === statusFilter;
                return matchSearch && matchDept && matchStatus;
            });

            tbody.innerHTML = '';
            if (filtered.length === 0) {
                emptyState.classList.remove('hidden');
                return;
            }
            emptyState.classList.add('hidden');

            filtered.forEach(emp => {
                const badgeCls = statusClass[emp.statusCode] || 'bg-slate-100 text-slate-600';
                const badgeLabel = statusLabels[emp.statusCode] || emp.statusCode;
                const masterIdx = employees.findIndex(e => e.id === emp.id && e.name === emp.name);

                const row = `
                    <tr class="hover:bg-slate-50/90 transition-colors">
                        <td class="py-3.5 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-sm">
                                    ${escapeHtml(emp.avatar)}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">${escapeHtml(emp.name)}</p>
                                    <p class="text-xs text-slate-500">${escapeHtml(emp.id)} • ${escapeHtml(emp.role)}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-6 text-slate-600 font-medium">${escapeHtml(emp.dept)}</td>
                        <td class="py-3.5 px-6 font-mono text-slate-800 font-semibold">${escapeHtml(emp.clockIn)}</td>
                        <td class="py-3.5 px-6 font-mono text-slate-600">${escapeHtml(emp.clockOut)}</td>
                        <td class="py-3.5 px-6 text-xs text-slate-500">${escapeHtml(emp.source)}</td>
                        <td class="py-3.5 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold ${badgeCls}">
                                ${escapeHtml(badgeLabel)} (${escapeHtml(emp.statusCode)})
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right">
                            <button type="button" ${masterIdx < 0 ? 'disabled' : ''} onclick="openCellDetail(${masterIdx}, '${kpiTargetDate}')"
                                class="p-1.5 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition-colors cursor-pointer disabled:opacity-30" title="Lihat Detail">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.insertAdjacentHTML('beforeend', row);
            });

            if (window.lucide) window.lucide.createIcons();
        }

        /* ============================================================
         * 5. MODAL DETAIL & EKSPOR EXCEL
         * ============================================================ */
        function formatTanggalIndonesia(dateKey) {
            const [year, month, day] = dateKey.split('-').map(Number);
            return `${day} ${namaBulanIndo[month - 1]} ${year}`;
        }

        function openCellDetail(employeeIndex, dateKey) {
            const employee = employees[employeeIndex];
            if (!employee) return;

            const detail = employee.details?.[dateKey];
            const status = employee.dates?.[dateKey] ?? '';
            if (!status) return;

            document.getElementById('modal-emp-name').textContent = employee.name || '-';
            document.getElementById('modal-date-str').textContent = formatTanggalIndonesia(dateKey);

            const recordCount = Number(detail?.record_count || 0);
            const source = detail?.source || 'Tidak diketahui';
            const tanpaWaktu = statusTanpaWaktu.includes(status);

            const keteranganTanpaWaktu = keteranganStatusTanpaWaktu[status];
            const deskripsiTanpaWaktu = status === 'L' && recordCount > 0
                ? `Ditemukan ${recordCount} record pada tanggal libur. Jika checklog tersedia, status akan dihitung sebagai Hadir.`
                : (keteranganTanpaWaktu?.deskripsi || 'Jam masuk dan jam pulang tidak ditampilkan untuk status ini.');

            const waktuHtml = tanpaWaktu
                ? `
                    <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 text-center">
                        <i data-lucide="calendar-check" class="w-6 h-6 text-blue-600 mx-auto mb-2"></i>
                        <p class="font-bold text-blue-800">${escapeHtml(keteranganTanpaWaktu?.judul || 'Tidak Memerlukan Waktu Absensi')}</p>
                        <p class="text-[11px] text-blue-700 mt-1">${escapeHtml(deskripsiTanpaWaktu)}</p>
                    </div>`
                : (() => {
                    const jamMasuk = detail?.check_in || '-';
                    const jamPulang = detail?.check_out || '-';
                    const timeSource = detail?.time_source || 'Tidak ada record scan';
                    const scanRecordCount = Number(detail?.scan_record_count || 0);
                    const catatanWaktu = scanRecordCount === 0
                        ? 'Tidak ditemukan record scan pada tanggal ini.'
                        : (scanRecordCount === 1
                            ? 'Hanya ditemukan satu record scan. Jam pulang belum dapat ditentukan.'
                            : 'Jam masuk diambil dari scan paling awal dan jam pulang dari scan paling akhir.');

                    return `
                        <div class="grid grid-cols-2 gap-2">
                            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-100 text-center">
                                <div class="flex items-center justify-center gap-1.5 text-emerald-700">
                                    <i data-lucide="log-in" class="w-4 h-4"></i>
                                    <p class="text-[10px] uppercase font-semibold">Jam Masuk</p>
                                </div>
                                <p class="text-xl font-bold font-mono text-emerald-800 mt-1">${escapeHtml(jamMasuk)}</p>
                            </div>
                            <div class="p-3 rounded-xl bg-rose-50 border border-rose-100 text-center">
                                <div class="flex items-center justify-center gap-1.5 text-rose-700">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    <p class="text-[10px] uppercase font-semibold">Jam Pulang</p>
                                </div>
                                <p class="text-xl font-bold font-mono text-rose-800 mt-1">${escapeHtml(jamPulang)}</p>
                            </div>
                        </div>
                        <div class="px-3 py-2 rounded-lg bg-slate-50 border border-slate-100">
                            <p class="text-[10px] text-slate-400 uppercase font-semibold">Sumber Waktu</p>
                            <p class="text-xs font-semibold text-slate-700 mt-0.5">${escapeHtml(timeSource)} · ${scanRecordCount} scan</p>
                            <p class="text-[11px] leading-relaxed text-slate-500 mt-1">${escapeHtml(catatanWaktu)}</p>
                        </div>`;
                })();

            document.getElementById('modal-body').innerHTML = `
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
                    <span class="text-slate-500 font-medium">Status Kehadiran</span>
                    <span class="font-bold text-slate-900">${escapeHtml(statusLabels[status] || status)} (${escapeHtml(status)})</span>
                </div>
                ${waktuHtml}
                <div class="grid grid-cols-2 gap-2 text-center">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[10px] text-slate-400 uppercase font-semibold">Sumber Status</p>
                        <p class="font-bold text-slate-800 mt-1">${escapeHtml(source)}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[10px] text-slate-400 uppercase font-semibold">Jumlah Record Status</p>
                        <p class="font-bold text-slate-800 mt-1">${recordCount}</p>
                    </div>
                </div>`;

            const modal = document.getElementById('cell-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            if (window.lucide) window.lucide.createIcons();
        }

        function closeCellModal(event) {
            if (event && event.target && event.target.id !== 'cell-modal') return;
            const modal = document.getElementById('cell-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            if (!container) return;
            const toast = document.createElement('div');
            const colors = {
                success: 'bg-emerald-600 text-white',
                info: 'bg-slate-900 text-white',
                warning: 'bg-amber-500 text-slate-950'
            };
            toast.className = `${colors[type] || colors.info} px-4 py-3 rounded-xl shadow-lg flex items-center gap-2.5 text-sm font-medium transform transition-all duration-300 translate-x-full opacity-0 pointer-events-auto`;
            toast.innerHTML = `<i data-lucide="${type === 'success' ? 'check-circle-2' : 'info'}" class="w-4 h-4 shrink-0"></i><span>${escapeHtml(message)}</span>`;
            container.appendChild(toast);
            if (window.lucide) window.lucide.createIcons();
            requestAnimationFrame(() => toast.classList.remove('translate-x-full', 'opacity-0'));
            setTimeout(() => {
                toast.classList.add('translate-x-full', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        function exportMatrixToExcel() {
            const period = getSelectedPeriod();
            if (!period) {
                showToast('Pilih periode bulan terlebih dahulu.', 'warning');
                return;
            }

            const { year, monthIndex, monthValue } = period;
            const daysInMonth = new Date(year, monthIndex + 1, 0).getDate();
            const periodAvailable = preparedDates.some(date => date.startsWith(`${monthValue}-`))
                || employees.some(employee => Object.keys(employee.dates || {}).some(date => date.startsWith(`${monthValue}-`)));
            if (!periodAvailable) {
                showToast('Data untuk bulan tersebut tidak tersedia.', 'warning');
                return;
            }

            const departmentPercentages = getDepartmentPercentages(year, monthIndex);
            const border = 'border:1px solid #000;padding:4px;text-align:center;vertical-align:middle;';
            const headerStyle = `${border}background:#e5e7eb;font-weight:bold;color:#111827;`;
            const statusExcelStyle = {
                H: 'background:#d1fae5;color:#047857;font-weight:bold;',
                C: 'background:#dbeafe;color:#1d4ed8;font-weight:bold;',
                S: 'background:#dcfce7;color:#15803d;font-weight:bold;',
                I: 'background:#cffafe;color:#0e7490;font-weight:bold;',
                A: 'background:#dc2626;color:#ffffff;font-weight:bold;',
                DL: 'background:#fce7f3;color:#be185d;font-weight:bold;',
                PA: 'background:#ffedd5;color:#c2410c;font-weight:bold;',
                T: 'background:#ffe4e6;color:#be123c;font-weight:bold;',
                CT: 'background:#ede9fe;color:#6d28d9;font-weight:bold;',
                BA: 'background:#e5e7eb;color:#374151;font-weight:bold;',
                L: 'background:#e2e8f0;color:#64748b;font-weight:bold;'
            };

            let html = `
                <!DOCTYPE html>
                <html xmlns:o="urn:schemas-microsoft-com:office:office"
                      xmlns:x="urn:schemas-microsoft-com:office:excel"
                      xmlns="http://www.w3.org/TR/REC-html40">
                <head>
                    <meta charset="UTF-8">
                    <style>
                        @page { size: landscape; margin: 0.5in; }
                        body { font-family: Arial, Helvetica, sans-serif; color: #000; }
                        table { border-collapse: collapse; }
                        th, td { mso-number-format: "\\@"; font-size: 10px; }
                        .report-title { border:0; font-weight:bold; font-size:14px; text-align:left; padding:4px; }
                    </style>
                </head>
                <body>
                    <table>
                        <tr><td class="report-title" colspan="${4 + daysInMonth + statusList.length + 2}">Rekap Presensi Karyawan</td></tr>
                        <tr><td class="report-title" colspan="${4 + daysInMonth + statusList.length + 2}">PT Indonesian Tobacco Tbk.</td></tr>
                        <tr><td class="report-title" colspan="${4 + daysInMonth + statusList.length + 2}">Periode: ${escapeHtml(namaBulanIndo[monthIndex])} ${year}</td></tr>
                    </table>
                    <br>
                    <table>
                        <thead>
                            <tr>
                                <th rowspan="2" style="${headerStyle}">No</th>
                                <th rowspan="2" style="${headerStyle}">NIK</th>
                                <th rowspan="2" style="${headerStyle}">Nama</th>
                                <th rowspan="2" style="${headerStyle}">Departemen</th>
                                <th colspan="${daysInMonth}" style="${headerStyle}">Tanggal Absensi</th>
                                <th colspan="${statusList.length}" style="${headerStyle}">Rekap Status</th>
                                <th rowspan="2" style="${headerStyle}">Persentase Hadir</th>
                                <th rowspan="2" style="${headerStyle}">Persentase Departemen</th>
                            </tr>
                            <tr>`;

            for (let day = 1; day <= daysInMonth; day++) {
                const dateObj = new Date(year, monthIndex, day);
                const dateKey = `${year}-${String(monthIndex + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const isLoaded = preparedDateSet.has(dateKey);
                const isHoliday = dateObj.getDay() === 0 || holidayDateSet.has(dateKey);
                const holidayStyle = isHoliday ? 'background:#fee2e2;color:#991b1b;' : '';
                html += `<th style="${headerStyle}${holidayStyle}">${namaHariSingkat[dateObj.getDay()]}<br>${String(day).padStart(2, '0')}${isLoaded ? '' : '*'}</th>`;
            }

            statusList.forEach(status => {
                html += `<th style="${headerStyle}${statusExcelStyle[status] || ''}">${status}</th>`;
            });
            html += '</tr></thead><tbody>';

            employees.forEach((employee, index) => {
                const stats = getMonthlyStats(employee, year, monthIndex);
                const deptPercent = departmentPercentages[employee.dept] ?? 0;
                html += `<tr>
                    <td style="${border}">${index + 1}</td>
                    <td style="${border}mso-number-format:'\\@';">${escapeHtml(employee.id)}</td>
                    <td style="${border}text-align:left;">${escapeHtml(employee.name)}</td>
                    <td style="${border}text-align:left;">${escapeHtml(employee.dept)}</td>`;

                for (let day = 1; day <= daysInMonth; day++) {
                    const dateKey = `${year}-${String(monthIndex + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                    const dateObj = new Date(year, monthIndex, day);
                    const status = employee.dates?.[dateKey] ?? '';
                    const isHoliday = dateObj.getDay() === 0 || holidayDateSet.has(dateKey);
                    const dayStyle = isHoliday ? 'background:#fee2e2;color:#991b1b;' : '';
                    html += `<td style="${border}${dayStyle}${statusExcelStyle[status] || ''}">${escapeHtml(status || '')}</td>`;
                }

                statusList.forEach(status => {
                    html += `<td style="${border}${statusExcelStyle[status] || ''}">${stats.totals[status] || 0}</td>`;
                });

                html += `<td style="${border}font-weight:bold;">${stats.percentage.toFixed(2)}%</td>
                         <td style="${border}font-weight:bold;">${deptPercent.toFixed(2)}%</td>
                    </tr>`;
            });

            html += '</tbody></table></body></html>';

            const blob = new Blob(['\ufeff', html], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `Rekap_Presensi_Karyawan_${monthValue}.xls`;
            document.body.appendChild(link);
            link.click();
            link.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            showToast('File Excel rekap presensi berhasil diunduh!', 'success');
        }

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') closeCellModal();
        });

        function initDashboard() {
            updateClockAndDate();
            setInterval(updateClockAndDate, 1000);
            rowsPerPage = parseInt(document.getElementById('rows-per-page').value, 10) || 25;
            renderMatrix();
            renderDailyTable();
            if (window.lucide) window.lucide.createIcons();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initDashboard);
        } else {
            initDashboard();
        }
    </script>
@endsection
