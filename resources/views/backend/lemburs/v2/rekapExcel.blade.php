<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <meta http-equiv="X-UA-Compatible" content="ie=edge"> --}}
    <style>
        * {
            font-family: Arial, Helvetica, sans-serif;
            box-sizing: border-box;
        }

        .font-bold {
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            margin-bottom: 24px;
        }

        table {
            border-collapse: collapse;
            table-layout: auto;
            width: max-content;
            min-width: 100%;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px 8px;
            white-space: nowrap;
        }

        .col-no {
            min-width: 45px;
        }

        .col-nama {
            min-width: 240px;
            white-space: normal;
        }

        .col-nik {
            min-width: 110px;
        }

        .col-upah {
            min-width: 120px;
        }

        .col-sub {
            min-width: 75px;
        }

        .sunday-header {
            background-color: #dc2626;
            color: #ffffff;
        }

        .dept-title {
            margin: 12px 0 6px 0;
            font-size: 14px;
        }
    </style>
</head>

<body>
    {{-- <div style="font-weight: bold">Rekap Lembur &amp; Potongan Absensi Staff</div>
    <div style="font-weight: bold">PT Indonesian Tobacco Tbk.</div>
    <div style="font-weight: bold">Periode: {{ $periods->startDate->isoFormat('LL').' sd '.$periods->endDate->isoFormat('LL') }}</div> --}}

    <table>
        <tbody>
            <tr>
                <td style="font-weight: bold;" colspan="3">Rekap Lembur &amp; Potongan Absensi Staff</td>
            </tr>
            <tr>
                <td style="font-weight: bold;" colspan="3">PT Indonesian Tobacco Tbk.</td>
            </tr>
            <tr>
                <td style="font-weight: bold;" colspan="3">Periode: {{ $periods->startDate->isoFormat('LL').' sd '.$periods->endDate->isoFormat('LL') }}</td>
            </tr>
        </tbody>
    </table>

    @foreach ($biodataKaryawans as $key => $item)
        {{-- <table>
            <tbody>
                <tr>
                    <td style="font-weight: bold;" colspan="3">{{ $key ?: 'Tidak Ada Departemen' }}</td>
                </tr>
            </tbody>
        </table> --}}
        {{-- <div class="font-bold dept-title">{{ $key ?: 'Tidak Ada Departemen' }}</div> --}}

        <div class="table-wrapper">
            <table border="1">
                <thead>
                    <tr>
                        <th style="font-weight: bold; text-align: left" colspan="3">{{ $key ?: 'Tidak Ada Departemen' }}</th>
                    </tr>
                    <tr>
                        <th rowspan="4" class="text-center font-bold col-no" style="font-weight: bold; border: 1px solid #000; vertical-align: middle; text-align: center">No.</th>
                        <th rowspan="4" class="text-center font-bold col-nama" style="font-weight: bold; border: 1px solid #000; vertical-align: middle; text-align: center">Nama</th>
                        <th rowspan="4" class="text-center font-bold col-nik" style="font-weight: bold; border: 1px solid #000; vertical-align: middle; text-align: center">NIK</th>
                        <th colspan="2" rowspan="3" class="text-center font-bold" style="font-weight: bold; border: 1px solid #000; vertical-align: middle; text-align: center">Dasar Upah</th>
                        @foreach ($periods as $period)
                            <th colspan="9"
                                class="text-center font-bold" style="{{ $period->isSunday() ? 'background-color: #dc2626; color: #ffffff;' : '' }} border: 1px solid #000; font-weight: bold; text-align: center">
                                {{ $period->isoFormat('LL') }}
                            </th>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach ($periods as $period)
                            <th colspan="4" rowspan="2" class="text-center font-bold" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Durasi Lembur</th>
                            <th colspan="4" class="text-center font-bold" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Upah Lembur</th>
                            <th rowspan="3" class="text-center font-bold col-sub" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Total Upah Lembur</th>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach ($periods as $period)
                            <th colspan="2" class="text-center font-bold" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Jam Ke-1</th>
                            <th colspan="2" class="text-center font-bold" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Jam Ke-2</th>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-center font-bold col-upah" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Gaji Pokok + Tunjangan</th>
                        <th class="text-center font-bold col-upah" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Upah Per Menit</th>
                        @foreach ($periods as $period)
                            <th class="text-center font-bold col-sub" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Jam</th>
                            <th class="text-center font-bold col-sub" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Menit</th>
                            <th class="text-center font-bold col-sub" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Total Dalam Jam</th>
                            <th class="text-center font-bold col-sub" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Total Dalam Menit</th>
                            <th class="text-center font-bold col-sub" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Jumlah Menit</th>
                            <th class="text-center font-bold col-sub" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Upah Lembur (Tarif 1,5)</th>
                            <th class="text-center font-bold col-sub" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Jumlah Menit</th>
                            <th class="text-center font-bold col-sub" style="border: 1px solid #000; font-weight: bold; vertical-align: middle; text-align: center">Upah Lembur (Tarif 2,0)</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($item as $row => $biodataKaryawan)
                        {{-- @dd($biodataKaryawan->lemburKaryawans->lemburDetail); --}}
                        @php
                            $gajiPokokTunjangan = 0;
                            $dasarUpahPerMenit = (1/173)*$gajiPokokTunjangan/60;
                        @endphp
                        <tr>
                            <td class="text-center" style="border: 1px solid #000; vertical-align: middle; text-align: center">{{ $row + 1 }}</td>
                            <td class="col-nama" style="border: 1px solid #000; vertical-align: middle">{{ $biodataKaryawan->nama }}</td>
                            <td class="text-center" style="border: 1px solid #000; vertical-align: middle; text-align: center">{{ $biodataKaryawan->nik }}</td>
                            <td class="text-end" style="border: 1px solid #000; vertical-align: middle; text-align: right">{{ number_format($gajiPokokTunjangan,0,',','.') }}</td>
                            <td class="text-end" style="border: 1px solid #000; vertical-align: middle; text-align: right">{{ round($dasarUpahPerMenit,2) }}</td>
                            @foreach ($periods as $period)
                                @php
                                    $dataBulanans = $biodataKaryawan->lemburKaryawan($period->format('Y-m-d'))->get();
                                    $totalMenit = 0;
                                @endphp
                                @forelse ($dataBulanans as $dataBulanan)
                                    @php
                                        $mulai = new DateTime($dataBulanan['tanggal_lembur'] . ' ' . $dataBulanan['jam_mulai']);
                                        $selesai = new DateTime($dataBulanan['tanggal_lembur'] . ' ' . $dataBulanan['jam_berakhir']);

                                        // Jika jam berakhir lebih kecil dari jam mulai, berarti melewati tengah malam (hari berikutnya)
                                        if ($selesai < $mulai) {
                                            $selesai->modify('+1 day');
                                        }

                                        $selisih = $mulai->diff($selesai);
                                        $menitBaris = ($selisih->days * 24 * 60) + ($selisih->h * 60) + $selisih->i;
                                        $totalMenit += $menitBaris;

                                        $totalJam = intdiv($totalMenit, 60);
                                        $sisaMenit = $totalMenit % 60;
                                        $totalJamDesimal = round($totalMenit / 60, 2);

                                        $totalDalamJam = round($totalJam+($totalJam/60),2);
                                        $totalDalamMenit = $totalDalamJam*60;

                                        if ($totalDalamMenit > 60) {
                                            $jumlahMenitKe1 = 60;
                                            $jumlahMenitKe2 = $totalDalamMenit - 60;
                                            $upahLemburKe1 = round($dasarUpahPerMenit,2)*$jumlahMenitKe1*1.5;
                                            $upahLemburKe2 = round($dasarUpahPerMenit,2)*$jumlahMenitKe2*2;
                                        }else{
                                            $jumlahMenitKe1 = 0;
                                            $jumlahMenitKe2 = 0;
                                            $upahLemburKe1 = round(0,2);
                                            $upahLemburKe2 = round(0,2);
                                        }

                                        $totalTarif = $upahLemburKe1+$upahLemburKe2;

                                    @endphp
                                    <td class="text-center" style="text-align: center; border: 1px solid #000; vertical-align: middle">{{ $totalJam }}</td>
                                    <td class="text-center" style="text-align: center; border: 1px solid #000; vertical-align: middle">{{ $sisaMenit }}</td>
                                    <td class="text-center" style="text-align: center; border: 1px solid #000; vertical-align: middle">{{ $totalDalamJam }}</td>
                                    <td class="text-center" style="text-align: center; border: 1px solid #000; vertical-align: middle">{{ $totalDalamMenit }}</td>
                                    <td class="text-center" style="text-align: center; border: 1px solid #000; vertical-align: middle">{{ $jumlahMenitKe1 }}</td>
                                    <td class="text-end" style="text-align: right; border: 1px solid #000; vertical-align: middle">{{ number_format($upahLemburKe1,2,',','.') }}</td>
                                    <td class="text-center" style="text-align: center; border: 1px solid #000; vertical-align: middle">{{ $jumlahMenitKe2 }}</td>
                                    <td class="text-end" style="text-align: right; border: 1px solid #000; vertical-align: middle">{{ number_format($upahLemburKe2,2,',','.') }}</td>
                                    <td class="text-end" style="text-align: right; border: 1px solid #000; vertical-align: middle">{{ number_format($totalTarif,2,',','.') }}</td>
                                @empty
                                    <td style="border: 1px solid #000"></td>
                                    <td style="border: 1px solid #000"></td>
                                    <td style="border: 1px solid #000"></td>
                                    <td style="border: 1px solid #000"></td>
                                    <td style="border: 1px solid #000"></td>
                                    <td style="border: 1px solid #000"></td>
                                    <td style="border: 1px solid #000"></td>
                                    <td style="border: 1px solid #000"></td>
                                    <td style="border: 1px solid #000"></td>
                                @endforelse
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</body>

</html>
