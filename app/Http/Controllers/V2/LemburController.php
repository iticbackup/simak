<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Exports\LemburExport;

use App\Models\LemburPeriod;
use App\Models\Lemburs;
use App\Models\LemburDetail;
use App\Models\BiodataKaryawan;

use \Carbon\Carbon;
use \Carbon\CarbonPeriod;

use Maatwebsite\Excel\Facades\Excel;

use Auth;
use DB;
use PDF;
use Validator;
use DataTables;
use Mail;
use File;

class LemburController extends Controller
{
    function __construct(
        LemburPeriod $lemburPeriod,
        Lemburs $lemburs,
        LemburDetail $lemburDetail,
        BiodataKaryawan $biodata_karyawan
    ){
        $this->lemburPeriod = $lemburPeriod;
        $this->lemburs = $lemburs;
        $this->lemburDetail = $lemburDetail;
        $this->biodata_karyawan = $biodata_karyawan;
    }

    public function b_lemburPeriod()
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['lemburPeriods'] = $this->lemburPeriod->orderBy('created_at','desc')->get();
            return view('backend.lemburs.v2.period.admin',$data);
        }else{
            return redirect(route('b_lembur'));
        }

    }

    public function b_lemburPeriodSimpan(Request $request)
    {
        $rules = [
            'tanggal_mulai' => 'required',
            'tanggal_berakhir' => 'required',
            'status' => 'required',
        ];

        $messages = [
            'tanggal_mulai.required'  => 'Tanggal Mulai Period wajib diisi.',
            'tanggal_berakhir.required'  => 'Tanggal Berakhir Period wajib diisi.',
            'status.required'  => 'Status Period wajib diisi.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->passes()) {
            $input['id'] = Str::uuid()->toString();
            $input['tanggal_mulai'] = $request->tanggal_mulai;
            $input['tanggal_berakhir'] = $request->tanggal_berakhir;
            $input['status'] = $request->status;

            $this->lemburPeriod->create($input);
        }

        return redirect()->back()->with('errors',$validator->errors())
                                ->withInput();

    }

    public function b_lemburPeriodStatus(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'status' => 'required|in:Open,Close',
        ]);

        $data = $this->lemburPeriod->where('id',$request->id)->first();

        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message' => 'Data Lembur Period Tidak Ditemukan',
            ], 404);
        }

        $data->update([
            'status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Periode ' . $data->tanggal_mulai.' sd '.$data->tanggal_berakhir.' Berhasil Diubah',
            'status'  => $data->status,
        ]);

    }

    public function b_lemburPeriodDetail($tanggalAwal, $tanggalBerakhir)
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['lemburs'] = $this->lemburs->select([
                                                'lemburs.id as id',
                                                'lemburs.kode_lembur as kode_lembur',
                                                'lemburs.nik as nik',
                                                'lemburs.nama as nama',
                                                'lemburs.email as email',
                                                'lemburs.jabatan as jabatan',
                                                'lemburs.unit_kerja as unit_kerja',
                                                'lemburs.persetujuan_lembur as persetujuan_lembur',
                                                'lemburs.tanggal_lembur as tanggal_lembur',
                                                'lemburs.jam_mulai as jam_mulai',
                                                'lemburs.jam_berakhir as jam_berakhir',
                                                'lemburs.kategori_hari_lembur as kategori_hari_lembur',
                                                'lemburs.deskripsi_lembur as deskripsi_lembur',
                                                'lemburs.syarat_ketentuan as syarat_ketentuan',
                                                'lemburs.status as status',
                                                'lemburs.created_at as created_at',
                                                'lembur_period.status as status_period',
                                            ])
                                            ->leftJoin('portal_office.lembur_period', function($join) use($tanggalAwal, $tanggalBerakhir){
                                                if ($tanggalAwal && $tanggalBerakhir) {
                                                    $join->where('lembur_period.tanggal_mulai', $tanggalAwal)
                                                        ->where('lembur_period.tanggal_berakhir', $tanggalBerakhir);
                                                }
                                            })
                                            ->whereBetween('tanggal_lembur',[$tanggalAwal,$tanggalBerakhir])
                                            ->orderBy('created_at','desc')
                                            ->get();

            return view('backend.lemburs.v2.admin',$data);
        }
    }

    public function b_index()
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        // dd(auth()->user()->hasRole('Administrator'));

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['lemburs'] = $this->lemburs->get();

            return view('backend.lemburs.v2.admin',$data);
        }else{
            $data['lemburs'] = $this->lemburs->where('nik', auth()->user()->nik)
                                            ->orderBy('created_at','desc')
                                            ->get();

            return view('backend.lemburs.v2.index',$data);
        }

    }

    public function b_create()
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        $data['biodata_karyawan'] = $this->biodata_karyawan->with('hrga_biodata_karyawan')
                                                            ->select('nik','nama')
                                                            ->where('nik',auth()->user()->nik)
                                                            ->first();

        if (empty($data['biodata_karyawan'])) {
            return redirect()->back();
        }

        $data['persetujuan_managers'] = $this->biodata_karyawan->select('nik','nama')->whereNotIn('nik',['1000001','1000002','1000003'])
                                                    ->where('status_karyawan','!=','R')
                                                    // ->orwhere('status_karyawan',null)
                                                    ->where('id_jabatan','<=',10)
                                                    ->get();

        return view('backend.lemburs.v2.create',$data);

    }

    public function b_store(Request $request)
    {
        $rules = [
            'nik' => 'required',
            'nama' => 'required',
            'jabatan' => 'required',
            'unit_kerja' => 'required',
            'persetujuan_lembur' => 'required',
            'tanggal_lembur' => 'required',
            'jam_mulai' => 'required',
            'jam_berakhir' => 'required',
            'kategori_hari_lembur' => 'required',
            'deskripsi_lembur' => 'required',
            'syarat_ketentuan' => 'required',
        ];

        $messages = [
            'nik.required'  => 'NIK wajib diisi.',
            'nama.required'  => 'Nama wajib diisi.',
            'jabatan.required'  => 'Jabatan wajib diisi.',
            'unit_kerja.required'  => 'Departemen wajib diisi.',
            'persetujuan_lembur.required'  => 'Persetujuan Manajer wajib diisi.',
            'tanggal_lembur.required'  => 'Tanggal Lembur wajib diisi.',
            'jam_mulai.required'  => 'Jam Mulai Lembur wajib diisi.',
            'jam_berakhir.required'  => 'Jam Berakhir Lembur wajib diisi.',
            'kategori_hari_lembur.required'  => 'Kategori Hari Lembur wajib diisi.',
            'deskripsi_lembur.required'  => 'Deskripsi Lembur wajib diisi.',
            'syarat_ketentuan.required'  => 'Syarat Ketentuan wajib dicentang.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->passes()) {
            $input['id'] = Str::uuid()->toString();
            $input['kode_lembur'] = 'LBR-'.Carbon::now()->format('Ymd').rand(100,999);
            $input['nik'] = $request->nik;
            $input['nama'] = $request->nama;
            $input['jabatan'] = $request->jabatan;
            $input['unit_kerja'] = $request->unit_kerja;
            $input['email'] = auth()->user()->email;
            $input['persetujuan_lembur'] = $request->persetujuan_lembur;
            $input['tanggal_lembur'] = $request->tanggal_lembur;
            $input['jam_mulai'] = $request->jam_mulai;
            $input['jam_berakhir'] = $request->jam_berakhir;
            $input['kategori_hari_lembur'] = $request->kategori_hari_lembur;
            $input['deskripsi_lembur'] = $request->deskripsi_lembur;
            $input['syarat_ketentuan'] = $request->syarat_ketentuan;
            $input['status'] = 'Waiting';

            $simpanLembur = $this->lemburs->create($input);

            if ($simpanLembur) {
                return redirect(route('b_lembur'));
            }

        }

        return redirect()->back()->with('errors',$validator->errors())
                                ->withInput();

    }

    public function b_validasi(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'status_persetujuan' => 'required|in:Approved,Rejected,Waiting',
        ]);

        $data = $this->lemburs->where('id',$request->id)->first();

        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message' => 'Data Lembur Tidak Ditemukan',
            ], 404);
        }

        $data->update([
            'status' => $request->status_persetujuan
        ]);

        return response()->json([
            'success' => true,
            'message' => 'ID ' . $data->kode_lembur . ' Berhasil Diubah',
            'status'  => $data->status,
        ]);
    }

    public function rekapLemburExcel($tanggalAwal, $tanggalBerakhir)
    {
        $data['biodataKaryawans'] = $this->biodata_karyawan->whereIn('status_karyawan',['A','K'])
                                                            // ->where('nik','2103484')
                                                            // ->where('id_posisi','<=','11')
                                                            ->orderBy('departemen_dept','asc')
                                                            ->get()
                                                            ->groupBy('departemen_dept');

        $data['periods'] = CarbonPeriod::create($tanggalAwal, $tanggalBerakhir);
        // dd($data['periods']->startDate);

        $namaFile = 'Rekap Lembur - '.Carbon::now()->format('Ymd_His').'.xlsx';

        // return Excel::download(
        //     new LemburExport($data, [$tanggalAwal, $tanggalBerakhir]),
        //     $namaFile
        // );

        return view('backend.lemburs.v2.rekapExcel',$data);
    }
}
