<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Exports\LemburExport;
use App\Jobs\DownloadRekapLemburJob;

use App\Models\LemburPeriod;
use App\Models\BiodataKaryawan;

use \Carbon\Carbon;
use \Carbon\CarbonPeriod;

use Maatwebsite\Excel\Facades\Excel;

class LapLemburController extends Controller
{
    function __construct(
        LemburPeriod $lemburPeriod,
        BiodataKaryawan $biodata_karyawan
    ){
        $this->lemburPeriod = $lemburPeriod;
        $this->biodata_karyawan = $biodata_karyawan;
    }

    public function index()
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['lemburPeriods'] = $this->lemburPeriod->orderBy('created_at','desc')->get();
            return view('backend.v2.laporan.lembur.index',$data);
        }else{
            return redirect(route('b_lembur'));
        }

    }

    public function downloadRekapLemburStaff($tanggalAwal, $tanggalBerakhir)
    {
        $data['biodataKaryawans'] = $this->biodata_karyawan->whereIn('status_karyawan',['A','K'])
                                                            // ->where('nik','2103484')
                                                            ->where('id_posisi','<=','11')
                                                            ->orderBy('departemen_dept','asc')
                                                            ->get()
                                                            ->groupBy('departemen_dept');

        $data['periods'] = CarbonPeriod::create($tanggalAwal, $tanggalBerakhir);

        $namaFile = 'Rekap Lembur Staff - '.Carbon::now()->format('Ymd_His').'.xlsx';

        $pathFile = 'exports/lembur/' . Carbon::now()->format('Ymd') . '/' . $namaFile;
        $disk = 'local';

        // return Excel::queue(new LemburExport($data, [$tanggalAwal, $tanggalBerakhir]), $pathFile, $disk)
        //             ->chain([
        //                 new DownloadRekapLemburJob(),
        //             ]);
        return Excel::download(
            new LemburExport($data, [$tanggalAwal, $tanggalBerakhir]),
            $namaFile
        );

        // return view('backend.lemburs.v2.rekapExcel',$data);
    }

    public function downloadRekapLemburOperator($tanggalAwal, $tanggalBerakhir)
    {
        $data['biodataKaryawans'] = $this->biodata_karyawan->whereIn('status_karyawan',['A','K'])
                                                            // ->where('nik','2103484')
                                                            ->where('id_posisi','>=','12')
                                                            ->orderBy('departemen_dept','asc')
                                                            ->get()
                                                            ->groupBy('departemen_dept');

        $data['periods'] = CarbonPeriod::create($tanggalAwal, $tanggalBerakhir);

        $namaFile = 'Rekap Lembur Operator - '.Carbon::now()->format('Ymd_His').'.xlsx';

        return Excel::download(
            new LemburExport($data, [$tanggalAwal, $tanggalBerakhir]),
            $namaFile
        );

        // return view('backend.lemburs.v2.rekapExcel',$data);
    }
}
