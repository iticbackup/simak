@php
    /*
    |--------------------------------------------------------------------------
    | 1. KONFIGURASI REKAP
    |--------------------------------------------------------------------------
    */

    $statusList = [
        'H',
        'C',
        'S',
        'I',
        'A',
        'DL',
        'PA',
        'T',
        'CT',
        'BA',
        'L',
    ];

    $statusLibur = 'L';

    // Normalisasi daftar tanggal libur.
    // Controller dapat mengirim $tanggalLibur sebagai array/Collection tanggal
    // atau record dengan atribut tanggal / tanggal_libur / date.
    // Tambahkan tanggal libur manual di bawah bila belum tersedia dari Controller.
    $tanggalLiburManual = $tanggalLiburManual ?? [
        // '2026-12-25',
        // '2026-12-31',
    ];

    $normalisasiTanggalLibur = function ($item) {
        if (is_array($item)) {
            $item = $item['tanggal'] ?? $item['tanggal_libur'] ?? $item['date'] ?? null;
        } elseif (is_object($item) && !($item instanceof \DateTimeInterface)) {
            $item = $item->tanggal ?? $item->tanggal_libur ?? $item->date ?? null;
        }

        if ($item === null || $item === '') {
            return null;
        }

        try {
            return $item instanceof \DateTimeInterface
                ? \Carbon\Carbon::instance($item)->format('Y-m-d')
                : \Carbon\Carbon::parse($item, 'Asia/Jakarta')->format('Y-m-d');
        } catch (\Throwable $exception) {
            return null;
        }
    };

    $tanggalLiburSet = collect($tanggalLibur ?? [])
        ->merge(collect($tanggalLiburManual))
        ->map($normalisasiTanggalLibur)
        ->filter()
        ->unique()
        ->values();

    // Minggu dan tanggal kalender libur tidak masuk denominator standar.
    // Hari libur yang benar-benar memiliki checklog akan ditambahkan
    // ke denominator masing-masing karyawan.
    $periodDates = collect($periods ?? [])
        ->map(fn ($period) => \Carbon\Carbon::parse($period, 'Asia/Jakarta')->startOfDay())
        ->values();

    $isTanggalLibur = function ($period) use ($tanggalLiburSet) {
        $tanggal = \Carbon\Carbon::parse($period, 'Asia/Jakarta')->format('Y-m-d');

        return \Carbon\Carbon::parse($tanggal, 'Asia/Jakarta')->isSunday()
            || $tanggalLiburSet->contains($tanggal);
    };

    $jumlahHariKerja = $periodDates
        ->filter(fn ($period) => !$isTanggalLibur($period))
        ->count();

    /*
    |--------------------------------------------------------------------------
    | 2. INISIALISASI REKAP
    |--------------------------------------------------------------------------
    */

    $rekapKaryawan = [];

    $rekapDepartemen = [];

    /*
    |--------------------------------------------------------------------------
    | 3. PROSES DATA KARYAWAN
    |--------------------------------------------------------------------------
    */

    foreach ($biodataKaryawans as $karyawan) {
        /*
        |--------------------------------------------------------------------------
        | DATA FINPRO BERDASARKAN TANGGAL
        |--------------------------------------------------------------------------
        */

        $finPro = collect($karyawan->newFinProKaryawans ?? [])->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item->scan_date)->format('Y-m-d');
        });

        /*
        |--------------------------------------------------------------------------
        | DATA PRESENSI BERDASARKAN TANGGAL
        |--------------------------------------------------------------------------
        */

        $presensi = collect($karyawan->newPresensiKaryawans ?? [])->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item->scan_date)->format('Y-m-d');
        });

        /*
        |--------------------------------------------------------------------------
        | DATA IZIN BERDASARKAN TANGGAL
        |--------------------------------------------------------------------------
        */

        $izin = collect($karyawan->newAbsenKaryawans ?? [])->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
        });

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI JUMLAH STATUS
        |--------------------------------------------------------------------------
        */

        $rekap = array_fill_keys($statusList, 0);

        $absensiTanggal = [];

        $jumlahHadir = 0;

        $jumlahLibur = 0;

        // Hari kerja standar ditambah hari libur yang benar-benar dikerjakan.
        $jumlahHariKerjaKaryawan = $jumlahHariKerja;

        /*
        |--------------------------------------------------------------------------
        | PROSES SETIAP TANGGAL
        |--------------------------------------------------------------------------
        */

        foreach ($periodDates as $period) {
            $tanggal = $period->format('Y-m-d');

            $status = '';

            /*
            |--------------------------------------------------------------------------
            | A. HARI LIBUR: CHECKLOG DIDAHULUKAN
            |--------------------------------------------------------------------------
            |
            | Jika tanggal termasuk hari Minggu atau tanggal kalender libur:
            | - Ada checklog Presensi/FinPro: status H dan masuk denominator.
            | - Tidak ada checklog: status L dan tidak masuk denominator.
            */

            $isHariLibur = $isTanggalLibur($period);

            if ($isHariLibur) {
                $jumlahLibur++;

                $checklogPresensiLibur = collect($presensi->get($tanggal, collect()))
                    ->filter(fn ($item) => !empty($item->scan_date))
                    ->values();

                $checklogFinProLibur = collect($finPro->get($tanggal, collect()))
                    ->filter(fn ($item) => !empty($item->scan_date))
                    ->values();

                if ($checklogPresensiLibur->isNotEmpty() || $checklogFinProLibur->isNotEmpty()) {
                    $status = 'H';
                    $jumlahHariKerjaKaryawan++;

                    $jumlahRecord = $checklogPresensiLibur->count() + $checklogFinProLibur->count();

                    if ($checklogPresensiLibur->isNotEmpty() && $checklogFinProLibur->isNotEmpty()) {
                        $sumber = 'Checklog Presensi & FinPro saat Libur';
                    } elseif ($checklogPresensiLibur->isNotEmpty()) {
                        $sumber = 'Checklog Presensi saat Libur';
                    } else {
                        $sumber = 'Checklog FinPro saat Libur';
                    }
                } else {
                    $status = $statusLibur;
                    $absensiTanggal[$tanggal] = $status;
                    $rekap[$status]++;
                    continue;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | B. HARI KERJA NORMAL: PRIORITAS PERTAMA DATA IZIN
            |--------------------------------------------------------------------------
            */

            elseif ($izin->has($tanggal)) {
                $kodeIzin = strtoupper(trim((string) ($izin[$tanggal]->first()->kode_ijin ?? 'I')));

                $status = in_array($kodeIzin, $statusList, true) && $kodeIzin !== 'L' ? $kodeIzin : 'I';
            } /*
            |--------------------------------------------------------------------------
            | C. PRIORITAS KEDUA: DATA PRESENSI
            |--------------------------------------------------------------------------
            */ elseif (
                $presensi->has($tanggal)
            ) {
                /*
                 * Ambil seluruh status Presensi pada tanggal tersebut.
                 * Bukan Collection yang langsung di-switch.
                 */

                $statusHarian = $presensi[$tanggal]->map(function ($item) {
                    return match ((int) $item->status) {
                        1 => 'H',

                        2, 3 => 'T',

                        4 => 'S',

                        5, 6 => 'I',

                        7 => 'A',

                        8, 9, 10, 12 => 'PA',

                        13 => 'CT',
                        default => 'BA',
                    };
                });

                /*
                 * Jika terdapat beberapa record dalam satu tanggal:
                 * - Status selain H diprioritaskan.
                 * - Jika seluruh record H, hasilnya H.
                 *
                 * Urutan record mengikuti scan_date dari Controller.
                 */

                $status =
                    $statusHarian->first(function ($item) {
                        return $item !== 'H';
                    }) ?? 'H';
            } /*
            |--------------------------------------------------------------------------
            | D. PRIORITAS KETIGA: DATA FINPRO
            |--------------------------------------------------------------------------
            */ elseif (
                $finPro->has($tanggal)
            ) {
                $status = 'H';
            } /*
            |--------------------------------------------------------------------------
            | E. TIDAK ADA DATA ABSENSI
            |--------------------------------------------------------------------------
            */ else {
                // Tetap kosong mengikuti logika script awal.
                $status = '';
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN STATUS PER TANGGAL
            |--------------------------------------------------------------------------
            */

            $absensiTanggal[$tanggal] = $status;

            /*
            |--------------------------------------------------------------------------
            | HITUNG REKAP
            |--------------------------------------------------------------------------
            */

            if (isset($rekap[$status])) {
                $rekap[$status]++;
            }

            /*
            |--------------------------------------------------------------------------
            | HITUNG KEHADIRAN
            |--------------------------------------------------------------------------
            */

            if ($status === 'H') {
                $jumlahHadir++;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 4. PERSENTASE KEHADIRAN INDIVIDU
        |--------------------------------------------------------------------------
        */

        $persentaseKehadiran = $jumlahHariKerjaKaryawan > 0
            ? ($jumlahHadir / $jumlahHariKerjaKaryawan) * 100
            : 0;

        /*
        |--------------------------------------------------------------------------
        | 5. SIMPAN REKAP KARYAWAN
        |--------------------------------------------------------------------------
        */

        $rekapKaryawan[$karyawan->getKey()] = [
            'tanggal' => $absensiTanggal,

            'rekap' => $rekap,

            'jumlah_hadir' => $jumlahHadir,

            'jumlah_libur' => $jumlahLibur,

            'persentase' => $persentaseKehadiran,
        ];

        /*
        |--------------------------------------------------------------------------
        | 6. REKAP DEPARTEMEN
        |--------------------------------------------------------------------------
        */

        $departemen = $karyawan->departemen_dept ?: 'Tanpa Departemen';

        if (!isset($rekapDepartemen[$departemen])) {
            $rekapDepartemen[$departemen] = [
                'total_karyawan' => 0,

                'total_persentase' => 0,
            ];
        }

        $rekapDepartemen[$departemen]['total_karyawan']++;

        $rekapDepartemen[$departemen]['total_persentase'] += $persentaseKehadiran;
    }

@endphp


{{-- ========================================================= --}}
{{-- CSS --}}
{{-- ========================================================= --}}

<style>
    * {
        font-family: Arial, Helvetica, sans-serif;
        box-sizing: border-box;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 5px;
        font-size: 10px;
        vertical-align: middle;
    }

    th {
        background: #e5e7eb;
        font-weight: bold;
        text-align: center;
    }

    .header-title {
        border: none;
        font-weight: bold;
        font-size: 13px;
        padding: 3px;
    }

    .text-center {
        text-align: center;
    }

    .text-left {
        text-align: left;
    }

    /* Hari Minggu dan tanggal libur */
    .holiday {
        background: #fee2e2 !important;
        color: #991b1b;
        font-weight: bold;
    }

    /* Status absensi */
    .status-h {
        background: #b4c6e7;
        color: #002975;
        font-weight: bold;
    }

    .status-c {
        background: #dbeafe;
        color: #1e40af;
        font-weight: bold;
    }

    .status-s {
        background: #ccffcc;
        color: #105d10;
        font-weight: bold;
    }

    .status-i {
        background: #c2fffd;
        color: #008782;
        font-weight: bold;
    }

    .status-a {
        background: #fecaca;
        color: #991b1b;
        font-weight: bold;
    }

    .status-dl {
        background: #ffb9f8;
        color: #950086;
        font-weight: bold;
    }

    .status-pa {
        background: #ffedd5;
        color: #9a3412;
        font-weight: bold;
    }

    .status-t {
        background: #fef9c3;
        color: #854d0e;
        font-weight: bold;
    }

    .status-ct {
        background: #ede9fe;
        color: #5b21b6;
        font-weight: bold;
    }

    .status-ba {
        background: #f3f4f6;
        color: #374151;
        font-weight: bold;
    }

    .rekap-total {
        background: #e5e7eb;
        font-weight: bold;
    }

    .percentage {
        font-weight: bold;
        text-align: center;
    }
</style>

<div id="top-students-sheet">
    {{-- ========================================================= --}}
    {{-- HEADER LAPORAN --}}
    {{-- ========================================================= --}}
    <button onclick="topStudents_sheet()">Download Excel</button>
    <table>
        <tbody>
            <tr>
                <td class="header-title" colspan="3">
                    Rekap Absensi Karyawan
                </td>
            </tr>

            <tr>
                <td class="header-title" colspan="3">
                    PT Indonesian Tobacco Tbk.
                </td>
            </tr>

            <tr>
                <td class="header-title" colspan="3">
                    Periode:
                    {{ $tanggalAwal->isoFormat('LL') }}
                    sd
                    {{ $tanggalBerakhir->isoFormat('LL') }}
                </td>
            </tr>
        </tbody>
    </table>

    <br>

    {{-- ========================================================= --}}
    {{-- TABEL REKAP ABSENSI --}}
    {{-- ========================================================= --}}

    <table>
        <thead>

            {{-- BARIS PERTAMA --}}
            <tr>

                <th rowspan="3">No</th>
                <th rowspan="3">NIK</th>
                <th rowspan="3">Nama</th>
                <th rowspan="3">Departemen</th>
                <th colspan="{{ $periodDates->count() }}">
                    Tanggal Absensi
                </th>
                <th colspan="{{ count($statusList) }}">
                    Rekap
                </th>
                <th rowspan="3">
                    Persentase Kehadiran / Orang
                </th>
                <th rowspan="3">
                    Persentase Departemen
                </th>

            </tr>

            {{-- BARIS KEDUA --}}
            <tr>

                @foreach ($periodDates as $period)
                    <th class="{{ $isTanggalLibur($period) ? 'holiday' : '' }}">
                        {{ $period->isoFormat('dddd') }}
                    </th>
                @endforeach

                @foreach ($statusList as $status)
                    @php
                        $statusClass = match ($status) {
                            'H' => 'status-h',

                            'C' => 'status-c',

                            'S' => 'status-s',

                            'I' => 'status-i',

                            'A' => 'status-a',

                            'DL' => 'status-dl',

                            'PA' => 'status-pa',

                            'T' => 'status-t',

                            'CT' => 'status-ct',

                            'BA' => 'status-ba',
                            'L' => 'holiday',

                            default => '',
                        };
                    @endphp
                    <th rowspan="2" class="{{ $statusClass }}">
                        {{ $status }}
                    </th>
                @endforeach

            </tr>

            {{-- BARIS KETIGA --}}
            <tr>

                @foreach ($periodDates as $period)
                    <th class="{{ $isTanggalLibur($period) ? 'holiday' : '' }}">
                        {{ $period->format('d') }}
                    </th>
                @endforeach

            </tr>

        </thead>

        <tbody>

            {{-- DATA KARYAWAN --}}
            @foreach ($biodataKaryawans as $key => $karyawan)
                @php

                    $hasil = $rekapKaryawan[$karyawan->getKey()];

                    $rekap = $hasil['rekap'];

                    $absensiTanggal = $hasil['tanggal'];

                    $persentaseKehadiran = $hasil['persentase'];

                    $departemen = $karyawan->departemen_dept ?: 'Tanpa Departemen';

                    $totalKaryawanDepartemen = $rekapDepartemen[$departemen]['total_karyawan'];

                    $persentaseDepartemen =
                        $totalKaryawanDepartemen > 0
                            ? $rekapDepartemen[$departemen]['total_persentase'] / $totalKaryawanDepartemen
                            : 0;

                @endphp

                <tr>

                    {{-- NOMOR --}}
                    <td class="text-center">
                        {{ $key + 1 }}
                    </td>

                    {{-- NIK --}}
                    <td class="text-center">
                        {{ $karyawan->nik }}
                    </td>

                    {{-- NAMA --}}
                    <td class="text-left">
                        {{ $karyawan->nama }}
                    </td>

                    {{-- DEPARTEMEN --}}
                    <td class="text-left">
                        {{ $departemen }}
                    </td>

                    {{-- ABSENSI PER TANGGAL --}}
                    @foreach ($periodDates as $period)
                        @php

                            $tanggal = $period->format('Y-m-d');

                            $status = $absensiTanggal[$tanggal] ?? '';

                            $statusClass = match ($status) {
                                'H' => 'status-h',

                                'C' => 'status-c',

                                'S' => 'status-s',

                                'I' => 'status-i',

                                'A' => 'status-a',

                                'DL' => 'status-dl',

                                'PA' => 'status-pa',

                                'T' => 'status-t',

                                'CT' => 'status-ct',

                                'BA' => 'status-ba',
                                'L' => 'holiday',

                                default => '',
                            };

                        @endphp

                        <td class="text-center {{ $statusClass }}">
                            {{ $status }}
                        </td>
                    @endforeach

                    {{-- REKAP STATUS --}}
                    @foreach ($statusList as $status)
                        <td class="text-center">
                            {{ $rekap[$status] }}
                        </td>
                    @endforeach

                    {{-- PERSENTASE INDIVIDU --}}
                    <td class="percentage">
                        {{ number_format($persentaseKehadiran, 2) }}%
                    </td>

                    {{-- PERSENTASE DEPARTEMEN --}}
                    <td class="percentage">
                        {{ number_format($persentaseDepartemen, 2) }}%
                    </td>

                </tr>
            @endforeach

        </tbody>
    </table>
</div>

<script>
    function topStudents_sheet() {
        const wrapper = document.getElementById('top-students-sheet');

        if (!wrapper) {
            alert('Tabel rekap absensi tidak ditemukan.');
            return;
        }

        // Clone laporan agar tampilan halaman asli tidak berubah.
        const clone = wrapper.cloneNode(true);

        // Ambil seluruh elemen sumber dan hasil clone dalam urutan yang sama.
        const sourceElements = [wrapper, ...wrapper.querySelectorAll('*')];
        const cloneElements = [clone, ...clone.querySelectorAll('*')];

        // Pindahkan style CSS yang sedang aktif menjadi inline style.
        // Cara ini membuat warna, border, font, alignment, dan padding
        // tetap terbawa ketika file dibuka di Microsoft Excel.
        const styleProperties = [
            'background-color',
            'color',
            'font-family',
            'font-size',
            'font-weight',
            'font-style',
            'text-align',
            'vertical-align',
            'border',
            'border-top',
            'border-right',
            'border-bottom',
            'border-left',
            'border-collapse',
            'padding',
            'width',
            'height',
            'white-space'
        ];

        sourceElements.forEach((sourceElement, index) => {
            const targetElement = cloneElements[index];
            const computed = window.getComputedStyle(sourceElement);

            styleProperties.forEach((property) => {
                const value = computed.getPropertyValue(property);
                if (value) {
                    targetElement.style.setProperty(property, value);
                }
            });
        });

        // Hilangkan tombol download dari dokumen Excel.
        clone.querySelectorAll('button, script').forEach((element) => element.remove());

        // CSS tambahan khusus dokumen Excel.
        const excelContent = `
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
                    body {
                        font-family: Arial, Helvetica, sans-serif;
                        color: #000000;
                    }
                    table {
                        border-collapse: collapse;
                        mso-displayed-decimal-separator: "\,";
                        mso-displayed-thousand-separator: ".";
                    }
                    th, td {
                        mso-number-format: "\@";
                    }
                    .holiday {
                        background-color: #fee2e2 !important;
                        color: #991b1b !important;
                        font-weight: bold !important;
                    }
                </style>
            </head>
            <body>${clone.innerHTML}</body>
            </html>
        `;

        const blob = new Blob(['\ufeff', excelContent], {
            type: 'application/vnd.ms-excel;charset=utf-8;'
        });

        const downloadLink = document.createElement('a');
        const url = URL.createObjectURL(blob);

        downloadLink.href = url;
        downloadLink.download = 'Rekap Absensi Karyawan {{ $tanggalAwal->format("Y-m-d")." sd ".$tanggalBerakhir->format("Y-m-d") }}.xls';
        document.body.appendChild(downloadLink);
        downloadLink.click();
        downloadLink.remove();

        // Beri jeda sebelum URL dihapus agar proses download selesai dimulai.
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }
</script>
