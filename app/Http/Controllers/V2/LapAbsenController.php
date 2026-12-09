<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AbsenPeriod;
use App\Models\BiodataKaryawan;

use \Carbon\Carbon;
use \Carbon\CarbonPeriod;

use DB;

class LapAbsenController extends Controller
{
    function __construct(
        AbsenPeriod $absenPeriod,
        BiodataKaryawan $biodata_karyawan
    ){
        $this->absenPeriod = $absenPeriod;
        $this->biodata_karyawan = $biodata_karyawan;
    }

    public function index()
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['ijinAbsens'] = $this->absenPeriod->orderBy('created_at','desc')->get();
            return view('backend.v2.laporan.absen.index',$data);
        }
    }

    public function downloadRekapAbsenAktif($tanggalAwal, $tanggalBerakhir)
    {
        $tanggalAwal = Carbon::parse($tanggalAwal)->startOfDay();
        $tanggalBerakhir = Carbon::parse($tanggalBerakhir)->endOfDay();

        $data['tanggalAwal'] = $tanggalAwal;
        $data['tanggalBerakhir'] = $tanggalBerakhir;

        $data['periods'] = CarbonPeriod::create(
            $tanggalAwal->copy()->startOfDay(),
            $tanggalBerakhir->copy()->startOfDay()
        );

        $data['biodataKaryawans'] = $this->biodata_karyawan
            ->newQuery()
            ->with([
                'newAbsenKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                    $query->whereBetween('created_at', [
                        $tanggalAwal,
                        $tanggalBerakhir
                    ]);
                },
                'newFinProKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                    $query->whereBetween('scan_date', [
                        $tanggalAwal,
                        $tanggalBerakhir
                    ])->orderBy('scan_date', 'asc');
                },
                'newPresensiKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                    $query->whereBetween('scan_date', [
                        $tanggalAwal,
                        $tanggalBerakhir
                    ])->orderBy('scan_date', 'asc');
                },
            ])
            // ->where('id_posisi', '<=', 11)
            ->whereIn('status_karyawan', ['A', 'K'])
            ->orderBy('departemen_dept', 'asc')
            ->orderBy('nama', 'asc')
            ->get();

        // dd($data);

        return view('backend.v2.laporan.absen.rekapExcel',$data);
    }

    public function downloadRekapAbsenNonAktif($tanggalAwal, $tanggalBerakhir)
    {
        $tanggalAwal = Carbon::parse($tanggalAwal)->startOfDay();
        $tanggalBerakhir = Carbon::parse($tanggalBerakhir)->endOfDay();

        $data['tanggalAwal'] = $tanggalAwal;
        $data['tanggalBerakhir'] = $tanggalBerakhir;

        $data['periods'] = CarbonPeriod::create(
            $tanggalAwal->copy()->startOfDay(),
            $tanggalBerakhir->copy()->startOfDay()
        );

        $data['biodataKaryawans'] = $this->biodata_karyawan
            ->newQuery()
            ->with([
                'newAbsenKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                    $query->whereBetween('created_at', [
                        $tanggalAwal,
                        $tanggalBerakhir
                    ]);
                },
                'newFinProKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                    $query->whereBetween('scan_date', [
                        $tanggalAwal,
                        $tanggalBerakhir
                    ])->orderBy('scan_date', 'asc');
                },
                'newPresensiKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                    $query->whereBetween('scan_date', [
                        $tanggalAwal,
                        $tanggalBerakhir
                    ])->orderBy('scan_date', 'asc');
                },
            ])
            // ->where('id_posisi', '<=', 11)
            ->where('status_karyawan', 'R')
            ->where(DB::raw('YEAR(tanggal_resign)'), '>=', '2025')
            ->orderBy('departemen_dept', 'asc')
            ->orderBy('nama', 'asc')
            ->get();

        // dd($data);

        return view('backend.v2.laporan.absen.rekapExcel',$data);
    }
}
