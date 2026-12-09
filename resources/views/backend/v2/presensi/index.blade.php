@extends('layouts.backend.v2.app')
@section('title')
    Presensi Karyawan
@endsection
@section('content')
    @php
        /* ============================================================
         * DATA PRESENSI: LOGIKA DIAMBIL DARI SCRIPT KEDUA
         * ============================================================ */
        $statusList = ['H', 'C', 'S', 'I', 'A', 'DL', 'PA', 'T', 'BA', 'L'];
        $statusLibur = 'L';
        // Status yang tidak memerlukan pencatatan jam masuk maupun jam pulang.
        $statusTanpaWaktu = ['C', 'S', 'I'];

        // Pastikan data karyawan berupa Collection.
        $biodataCollection = collect($biodataKaryawans ?? []);

        // Relasi FinPro dan Presensi memakai local key `pin`.
        // Jika Controller tidak men-select kolom ini, Eloquent tidak dapat
        // mencocokkan record anak dengan data karyawan saat eager loading.
        $pinColumnMissing = $biodataCollection->contains(function ($karyawan) {
            return !array_key_exists('pin', $karyawan->getAttributes());
        });

        // Bedakan kolom yang tidak di-select dengan nilai PIN yang memang kosong.
        $pinValueMissing = !$pinColumnMissing && $biodataCollection->contains(function ($karyawan) {
            $pin = $karyawan->getAttribute('pin');
            return $pin === null || $pin === '';
        });

        // Normalisasi periode menjadi Carbon agar key tanggal selalu konsisten (Y-m-d).
        $periodSource = collect($periods ?? []);

        // Fallback jika Controller tidak mengirim $periods, tetapi tanggal awal/akhir tersedia.
        if ($periodSource->isEmpty() && isset($tanggalAwal, $tanggalBerakhir)) {
            $periodSource = collect(\Carbon\CarbonPeriod::create(
                \Carbon\Carbon::parse($tanggalAwal)->startOfDay(),
                \Carbon\Carbon::parse($tanggalBerakhir)->startOfDay()
            ));
        }

        $periodDates = $periodSource
            ->map(fn ($period) => \Carbon\Carbon::parse($period)->startOfDay())
            ->values();

        /* ============================================================
         * KALENDER HARI LIBUR
         * - Hari Minggu otomatis dianggap libur.
         * - Daftar hari libur tambahan dapat dikirim dari Controller
         *   melalui variabel $tanggalLibur.
         * - Tambahkan tanggal libur tetap perusahaan pada array manual.
         * - Checklog pada tanggal libur tetap diprioritaskan sebagai HADIR.
         * ============================================================ */
        $tanggalLiburManual = [
            // Contoh: '2026-12-25',
            // Contoh: '2026-12-31',
        ];

        $tanggalLiburDariController = collect($tanggalLibur ?? []);

        $tanggalLiburTambahan = $tanggalLiburDariController
            ->merge($tanggalLiburManual)
            ->map(function ($item) {
                if (is_array($item)) {
                    $item = $item['tanggal_libur'] ?? $item['tanggal'] ?? $item['date'] ?? $item['holiday_date'] ?? null;
                } elseif (is_object($item) && !($item instanceof \DateTimeInterface)) {
                    $item = $item->tanggal_libur ?? $item->tanggal ?? $item->date ?? $item->holiday_date ?? null;
                }

                if (empty($item)) {
                    return null;
                }

                try {
                    return \Carbon\Carbon::parse($item)->format('Y-m-d');
                } catch (\Throwable $exception) {
                    return null;
                }
            })
            ->filter()
            ->values();

        // Gabungkan Minggu dan tanggal libur tambahan menjadi satu daftar.
        $tanggalLiburStrings = $periodDates
            ->filter(fn ($period) => $period->isSunday())
            ->map(fn ($period) => $period->format('Y-m-d'))
            ->merge($tanggalLiburTambahan)
            ->unique()
            ->values();

        $tanggalLiburSet = $tanggalLiburStrings->flip();

        // Hari libur tidak masuk denominator kecuali karyawan benar-benar scan.
        // Hari libur yang dikerjakan akan ditambahkan per karyawan di bawah.
        $jumlahHariKerja = $periodDates
            ->filter(fn ($period) => !$tanggalLiburSet->has($period->format('Y-m-d')))
            ->count();

        $rekapDepartemen = [];
        $matrixEmployees = [];

        foreach ($biodataCollection as $karyawan) {
            // Bungkus dengan collect() agar pengolahan tetap aman jika relasi kosong.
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
            $jumlahHariLiburDikerjakan = 0;

            foreach ($periodDates as $period) {
                $tanggal = $period->format('Y-m-d');
                $status = '';
                $sumber = 'Tidak ada data';
                $jumlahRecord = 0;
                $isTanggalLibur = $tanggalLiburSet->has($tanggal);

                // Ambil checklog valid dari kedua sumber sebelum menentukan status.
                $scanPresensiTanggal = collect($presensi->get($tanggal, collect()))
                    ->filter(fn ($item) => !empty($item->scan_date))
                    ->values();

                $scanFinProTanggal = collect($finPro->get($tanggal, collect()))
                    ->filter(fn ($item) => !empty($item->scan_date))
                    ->values();

                // PRIORITAS KHUSUS HARI LIBUR:
                // Jika ada checklog presensi/FinPro, karyawan tetap dihitung HADIR.
                // Jika tidak ada checklog, status tetap LIBUR (L).
                if ($isTanggalLibur) {
                    if ($scanPresensiTanggal->isNotEmpty() || $scanFinProTanggal->isNotEmpty()) {
                        $status = 'H';

                        if ($scanPresensiTanggal->isNotEmpty()) {
                            $sumber = 'Checklog Presensi pada Hari Libur';
                            $jumlahRecord = $scanPresensiTanggal->count();
                        } else {
                            $sumber = 'Checklog FinPro pada Hari Libur';
                            $jumlahRecord = $scanFinProTanggal->count();
                        }

                        $jumlahHariLiburDikerjakan++;
                    } else {
                        $status = $statusLibur;
                        $sumber = $period->isSunday() ? 'Libur Minggu' : 'Kalender Hari Libur';
                    }
                }
                // Hari kerja biasa: data izin tetap menjadi prioritas pertama.
                elseif ($izin->has($tanggal)) {
                    $recordIzin = $izin[$tanggal]->first();
                    $kodeIzin = strtoupper(trim((string) ($recordIzin->kode_ijin ?? 'I')));
                    $status = in_array($kodeIzin, $statusList, true) && $kodeIzin !== 'L'
                        ? $kodeIzin
                        : 'I';
                    $sumber = 'Data Izin';
                    $jumlahRecord = $izin[$tanggal]->count();
                }
                // Hari kerja biasa: data presensi.
                elseif ($presensi->has($tanggal)) {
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

                    // Status selain H diprioritaskan jika terdapat beberapa record.
                    $status = $statusHarian->first(fn ($item) => $item !== 'H') ?? 'H';
                    $sumber = 'Data Presensi';
                    $jumlahRecord = $presensi[$tanggal]->count();
                }
                // Hari kerja biasa: data FinPro.
                elseif ($finPro->has($tanggal)) {
                    $status = 'H';
                    $sumber = 'Data FinPro';
                    $jumlahRecord = $finPro[$tanggal]->count();
                }

                // Waktu scan tidak diproses untuk Cuti (C), Sakit (S), dan Izin (I).
                // Ketiga status tersebut tidak memerlukan jam masuk maupun jam pulang,
                // meskipun terdapat record scan pada tanggal yang sama.
                if (in_array($status, $statusTanpaWaktu, true)) {
                    $scanHarian = collect();
                    $sumberWaktu = null;
                } else {
                    // Presensi menjadi sumber waktu utama; FinPro menjadi fallback.
                    // Setiap record scan_date dianggap sebagai satu kali pemindaian.
                    $scanHarian = $scanPresensiTanggal;
                    $sumberWaktu = 'Data Presensi';

                    if ($scanHarian->isEmpty()) {
                        $scanHarian = $scanFinProTanggal;
                        $sumberWaktu = 'Data FinPro';
                    }

                    $scanHarian = $scanHarian
                        ->sortBy(fn ($item) => \Carbon\Carbon::parse($item->scan_date)->timestamp)
                        ->values();
                }

                $jamMasuk = $scanHarian->isNotEmpty()
                    ? \Carbon\Carbon::parse($scanHarian->first()->scan_date)->format('H:i')
                    : null;

                // Jam pulang hanya ditampilkan bila ada minimal dua scan.
                // Satu scan saja tidak cukup untuk menyimpulkan jam pulang.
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

            // Hari libur yang dikerjakan menambah denominator karyawan tersebut saja.
            // Dengan demikian persentase tidak melebihi 100% karena masuk saat libur.
            $jumlahHariKerjaKaryawan = $jumlahHariKerja + $jumlahHariLiburDikerjakan;

            $persentaseKehadiran = $jumlahHariKerjaKaryawan > 0
                ? ($jumlahHadir / $jumlahHariKerjaKaryawan) * 100
                : 0;

            $departemen = $karyawan->departemen_dept ?: 'Tanpa Departemen';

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
                'id' => (string) ($karyawan->nik ?? ''),
                'name' => (string) ($karyawan->nama ?? ''),
                'dept' => (string) $departemen,
                'dates' => $absensiTanggal,
                'details' => $detailTanggal,
                'totals' => $rekap,
                'percentage' => $persentaseKehadiran,
            ];
        }

        // Persentase departemen = rata-rata persentase individu di departemen tersebut.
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
    @endphp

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
            .no-print, .page-header { display: none !important; }
            main { max-width: none !important; padding: 0 !important; }
            .matrix-scroll { overflow: visible !important; }
            .matrix-table { font-size: 8px !important; }
        }
    </style>

    <div class="page-header animate-slideInUp mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="breadcrumb flex items-center gap-2 text-xs font-medium text-slate-500 mb-1">
                <a href="{{ route('v2.dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                <span class="sep text-slate-300">/</span>
                <span class="current text-blue-600 font-semibold">Presensi Karyawan</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-gradient-to-br from-primary-100 to-indigo-600 text-white rounded-xl shadow-md shadow-blue-500/20">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <h1 class="page-title text-2xl font-bold text-slate-800 tracking-tight">Presensi Karyawan</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola dan pantau rekap presensi karyawan.</p>
                </div>
            </div>
        </div>
        @if (auth()->user()->hasRole(['Administrator', 'HRGA Admin']))
        <div>
            <button type="button" onclick="window.location.href='{{ route('b_presensiKaryawan.create') }}'"
                class="no-print inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition-colors">
                <i class="fas fa-plus w-4 h-4"></i>
                Buat Baru
            </button>
            <button type="button" onclick="exportMatrixToExcel()"
                class="no-print inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition-colors">
                <i class="fas fa-file-excel w-4 h-4"></i>
                Download Excel
            </button>
        </div>
        @endif
    </div>

    @if ($pinColumnMissing)
        <div class="mx-4 sm:mx-6 lg:mx-8 mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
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

    <main class="flex-grow w-full py-6 space-y-5">
        <div class="hidden print:block mb-3 border-b pb-3">
            <h1 class="text-lg font-bold text-slate-900">REKAPITULASI PRESENSI KARYAWAN</h1>
            <p id="print-period-subtitle" class="text-xs text-slate-600 mt-0.5">
                Periode: {{ $tanggalAwal->isoFormat('LL') }} s/d {{ $tanggalBerakhir->isoFormat('LL') }}
            </p>
        </div>

        {{-- FILTER DAN LEGENDA --}}
        <section class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end no-print">
                <div class="lg:col-span-3">
                    <label for="filter-month" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Periode Bulan</label>
                    <input type="month" id="filter-month" value="{{ $tanggalAwal->format('Y-m') }}" onchange="changeMonthAndReload()"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="lg:col-span-5">
                    <label for="filter-search" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Cari Karyawan</label>
                    <div class="relative">
                        <i class="fas fa-search w-4 h-4 text-slate-400 absolute left-3.5 top-2.5"></i>
                        <input type="text" id="filter-search" oninput="resetPageAndRender()" placeholder="Cari nama karyawan atau NIK..."
                            class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="lg:col-span-4">
                    <label for="filter-dept" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Filter Departemen</label>
                    <select id="filter-dept" onchange="resetPageAndRender()"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="ALL">Semua Departemen</option>
                        @foreach ($departemenOptions as $departemen)
                            <option value="{{ $departemen }}">{{ $departemen }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs">
                <span class="font-semibold text-slate-500">Keterangan Kode:</span>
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
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-6 h-6 rounded-md {{ $info[1] }} font-bold flex items-center justify-center">{{ $kode }}</span>
                        <span class="text-slate-600">{{ $info[0] }}</span>
                    </span>
                @endforeach
                <span class="text-slate-400 italic hidden md:inline ml-auto">Klik kotak tanggal untuk melihat ringkasan data harian</span>
            </div>
        </section>

        {{-- MATRIKS PRESENSI --}}
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                    <h2 id="table-period-title" class="font-bold text-slate-800 text-sm sm:text-base">Matriks Kehadiran Bulanan</h2>
                </div>
                <div class="flex items-center gap-1.5 text-xs text-slate-500 no-print">
                    <i data-lucide="arrow-left-right" class="w-4 h-4 text-indigo-500"></i>
                    <span>Geser tabel ke kanan untuk melihat seluruh tanggal dan rekap</span>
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
                Data untuk bulan yang dipilih tidak tersedia pada periode yang dikirim oleh Controller. Sesuaikan `$periods` dan relasi presensi di Controller agar mencakup bulan tersebut.
            </div>

            <div id="pagination-wrapper" class="px-5 py-3.5 border-t border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs no-print">
                <div class="flex flex-wrap items-center gap-3 text-slate-600">
                    <div class="flex items-center gap-2">
                        <span>Tampilkan</span>
                        <select id="rows-per-page" onchange="changeRowsPerPage()" class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="25" selected>25</option>
                        </select>
                        <span>baris</span>
                    </div>
                    <span class="hidden sm:inline text-slate-300">|</span>
                    <span id="pagination-info" class="font-medium text-slate-600">Menampilkan 0 - 0 dari 0 karyawan</span>
                </div>
                <div id="pagination-controls" class="flex items-center gap-1.5"></div>
            </div>
        </section>
    </main>

    {{-- MODAL DETAIL --}}
    <div id="cell-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4 no-print" onclick="closeCellModal(event)">
        <div class="bg-white rounded-2xl max-w-sm w-full p-5 shadow-2xl border border-slate-200" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 id="modal-emp-name" class="font-bold text-sm text-slate-900">Nama Karyawan</h3>
                    <p id="modal-date-str" class="text-xs text-slate-500">Tanggal</p>
                </div>
                <button type="button" onclick="closeCellModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div id="modal-body" class="py-4 space-y-3 text-xs"></div>
            <div class="pt-3 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeCellModal()" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs">Tutup</button>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <!-- Script Logika Matriks Bulanan -->
    <script>
        // Data nyata dari relasi Laravel. Tidak ada data absensi simulasi.
        const employees = @json($matrixEmployees);
        const preparedDates = @json($periodDateStrings);
        const preparedDateSet = new Set(preparedDates);
        const holidayDates = @json($tanggalLiburStrings);
        const holidayDateSet = new Set(holidayDates);

        const statusList = ['H', 'C', 'S', 'I', 'A', 'DL', 'PA', 'T', 'BA', 'L'];
        const statusTanpaWaktu = ['C', 'S', 'I'];
        const keteranganStatusTanpaWaktu = {
            C: { judul: 'Karyawan Sedang Cuti', deskripsi: 'Informasi jam masuk dan jam pulang tidak berlaku pada tanggal cuti.' },
            S: { judul: 'Karyawan Sedang Sakit', deskripsi: 'Informasi jam masuk dan jam pulang tidak diperlukan pada tanggal sakit.' },
            I: { judul: 'Karyawan Sedang Izin', deskripsi: 'Informasi jam masuk dan jam pulang tidak diperlukan pada tanggal izin.' }
        };
        const statusLabels = {
            H: 'Hadir', C: 'Cuti', S: 'Sakit', I: 'Izin', A: 'Alpha',
            DL: 'DL', PA: 'PA', T: 'Terlambat', BA: 'BA', L: 'Libur'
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
        let rowsPerPage = 5;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            }[char]));
        }

        function getSelectedPeriod() {
            const value = document.getElementById('filter-month').value;
            if (!/^\d{4}-\d{2}$/.test(value)) return null;
            const [year, month] = value.split('-').map(Number);
            return { year, monthIndex: month - 1, monthValue: value };
        }

        // Perubahan bulan harus memuat ulang data dari Controller,
        // karena relasi presensi yang dikirim hanya untuk bulan terpilih.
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

                // Hitung tanggal yang ada pada periode Controller atau tersimpan pada data karyawan.
                const hasDate = preparedDateSet.has(dateKey)
                    || Object.prototype.hasOwnProperty.call(employee.dates || {}, dateKey);
                if (!hasDate) continue;

                const status = employee.dates?.[dateKey] ?? '';
                const isHoliday = holidayDateSet.has(dateKey) || dateObj.getDay() === 0;

                // Hari biasa selalu masuk denominator. Hari libur hanya masuk
                // denominator jika karyawan benar-benar hadir (status H).
                if (!isHoliday || status === 'H') jumlahHariKerja++;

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

        function resetPageAndRender() {
            currentPage = 1;
            renderMatrix();
        }

        function changeRowsPerPage() {
            rowsPerPage = parseInt(document.getElementById('rows-per-page').value, 10) || 5;
            currentPage = 1;
            renderMatrix();
        }

        function goToPage(page) {
            currentPage = page;
            renderMatrix();
        }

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

            // Tanggal yang tersedia dibaca dari data tanggal setiap karyawan juga,
            // bukan hanya dari preparedDates. Ini mencegah status tersimpan tetapi tidak dirender.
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

            // Header tanggal dan kolom rekap.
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
                const isHoliday = holidayDateSet.has(dateKey) || dateObj.getDay() === 0;
                const isLoaded = preparedDateSet.has(dateKey)
                    || employees.some(employee => Object.prototype.hasOwnProperty.call(employee.dates || {}, dateKey));
                headerHTML += `
                    <th class="py-2 px-1 text-center min-w-[38px] border-r border-slate-200/70 ${isHoliday ? 'bg-rose-50 text-rose-600' : ''} ${!isLoaded ? 'opacity-40' : ''}">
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
                    const isHoliday = holidayDateSet.has(dateKey) || dateObj.getDay() === 0;
                    const isLoaded = preparedDateSet.has(dateKey)
                        || Object.prototype.hasOwnProperty.call(employee.dates || {}, dateKey);
                    // Ambil status langsung dari key tanggal karyawan.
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
                    class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">Prev</button>`;

            for (let page = 1; page <= totalPages; page++) {
                html += `
                    <button type="button" onclick="goToPage(${page})"
                        class="w-8 h-8 rounded-lg font-bold transition-all ${page === currentPage ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-100'}">
                        ${page}
                    </button>`;
            }

            html += `
                <button type="button" onclick="goToPage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}
                    class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">Next</button>`;

            document.getElementById('pagination-controls').innerHTML = html;
        }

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

            // Untuk Cuti, Sakit, dan Izin, jangan tampilkan komponen jam masuk/pulang
            // maupun informasi sumber scan. Tampilkan keterangan sesuai statusnya.
            const keteranganTanpaWaktu = keteranganStatusTanpaWaktu[status];
            const waktuHtml = tanpaWaktu
                ? `
                    <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 text-center">
                        <i data-lucide="calendar-check" class="w-6 h-6 text-blue-600 mx-auto mb-2"></i>
                        <p class="font-bold text-blue-800">${escapeHtml(keteranganTanpaWaktu?.judul || 'Tidak Memerlukan Waktu Absensi')}</p>
                        <p class="text-[11px] text-blue-700 mt-1">${escapeHtml(keteranganTanpaWaktu?.deskripsi || 'Jam masuk dan jam pulang tidak ditampilkan untuk status ini.')}</p>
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

        function exportMatrixToExcel() {
            const period = getSelectedPeriod();
            if (!period) {
                alert('Pilih periode bulan terlebih dahulu.');
                return;
            }

            const { year, monthIndex, monthValue } = period;
            const daysInMonth = new Date(year, monthIndex + 1, 0).getDate();
            const periodAvailable = preparedDates.some(date => date.startsWith(`${monthValue}-`))
                || employees.some(employee => Object.keys(employee.dates || {}).some(date => date.startsWith(`${monthValue}-`)));
            if (!periodAvailable) {
                alert('Data untuk bulan tersebut tidak tersedia. Pastikan Controller mengirim $periods dan relasi presensi untuk bulan yang dipilih.');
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
                    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                    <meta name="ProgId" content="Excel.Sheet">
                    <meta name="Generator" content="Microsoft Excel">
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
                const isHoliday = holidayDateSet.has(dateKey) || dateObj.getDay() === 0;
                const holidayStyle = isHoliday ? 'background:#fee2e2;color:#991b1b;' : '';
                html += `<th style="${headerStyle}${holidayStyle}">${namaHariSingkat[dateObj.getDay()]}<br>${String(day).padStart(2, '0')}${isLoaded ? '' : '*'}</th>`;
            }

            statusList.forEach(status => {
                html += `<th style="${headerStyle}${statusExcelStyle[status] || ''}">${status}</th>`;
            });
            html += '</tr></thead><tbody>';

            // Ekspor seluruh karyawan, bukan hanya baris pada halaman pagination.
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
                    const isHoliday = holidayDateSet.has(dateKey) || dateObj.getDay() === 0;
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
        }

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') closeCellModal();
        });

        document.addEventListener('DOMContentLoaded', () => {
            rowsPerPage = parseInt(document.getElementById('rows-per-page').value, 10) || 5;
            renderMatrix();
            if (window.lucide) window.lucide.createIcons();
        });
    </script>
@endsection
