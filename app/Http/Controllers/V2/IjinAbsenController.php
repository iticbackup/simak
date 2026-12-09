<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\AbsenPeriod;
use App\Models\IjinAbsen;
use App\Models\IjinAbsenTTD;
use App\Models\IjinAbsenAttachment;
use App\Models\BiodataKaryawan;

use \Carbon\Carbon;
use \Carbon\CarbonPeriod;

use App\Mail\IjinAbsenNotif;

use Auth;
use DB;
use PDF;
use Validator;
use DataTables;
use Mail;
use File;

class IjinAbsenController extends Controller
{
    function __construct(
        AbsenPeriod $ijin_absen_period,
        IjinAbsen $ijin_absen,
        IjinAbsenTTD $ijin_absen_ttd,
        IjinAbsenAttachment $ijin_absen_attachment,
        BiodataKaryawan $biodata_karyawan
    ){
        $this->ijin_absen_period = $ijin_absen_period;
        $this->ijin_absen = $ijin_absen;
        $this->ijin_absen_ttd = $ijin_absen_ttd;
        $this->ijin_absen_attachment = $ijin_absen_attachment;
        $this->biodata_karyawan = $biodata_karyawan;
        $this->addDay = 0;

        // $this->middleware('permission:ijinabsen-list', ['only' => ['f_index','b_detail']]);
        // $this->middleware('permission:ijinabsen-verifikasi', ['only' => ['b_validasi','b_validasi_simpan']]);
        // $this->middleware('permission:ijinabsen-store', ['only' => ['f_simpan']]);
    }

    public function b_ijinAbsenPeriod()
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['ijinAbsenPeriods'] = $this->ijin_absen_period->orderBy('created_at','desc')->get();
            return view('backend.ijin_absen.v2.period.admin',$data);
        }else{
            return redirect(route('b_ijin_absen'));
        }
    }

    public function b_ijinAbsenPeriodSimpan(Request $request)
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

            $this->ijin_absen_period->create($input);
        }

        return redirect()->back()->with('errors',$validator->errors())
                                ->withInput();

    }

    public function b_ijinAbsenPeriodStatus(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'status' => 'required|in:Open,Close',
        ]);

        $data = $this->ijin_absen_period->where('id',$request->id)->first();

        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message' => 'Data Ijin Absen Period Tidak Ditemukan',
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

    public function b_ijinAbsenPeriodDetail($tanggalAwal, $tanggalBerakhir)
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['ijinAbsens'] = $this->ijin_absen->select([
                                                        'ijin_absen.id as id',
                                                        'ijin_absen.no as no',
                                                        'ijin_absen.nik as nik',
                                                        'ijin_absen.nama as nama',
                                                        'ijin_absen.jabatan as jabatan',
                                                        'ijin_absen.unit_kerja as unit_kerja',
                                                        'ijin_absen.hari as hari',
                                                        'ijin_absen.tgl_mulai as tgl_mulai',
                                                        'ijin_absen.tgl_berakhir as tgl_berakhir',
                                                        'ijin_absen.kategori_izin as kategori_izin',
                                                        'ijin_absen.selama as selama',
                                                        'ijin_absen.keperluan as keperluan',
                                                        'ijin_absen.saksi_1 as saksi_1',
                                                        'ijin_absen.saksi_2 as saksi_2',
                                                        'ijin_absen.status as status',
                                                        'ijin_absen.created_at as created_at',
                                                    ])
                                                    ->leftJoin('portal_office.ijin_absen_period', function($join) use($tanggalAwal, $tanggalBerakhir){
                                                        if ($tanggalAwal && $tanggalBerakhir) {
                                                            $join->where('ijin_absen_period.tanggal_mulai', $tanggalAwal)
                                                                ->where('ijin_absen_period.tanggal_berakhir', $tanggalBerakhir);
                                                        }
                                                    })
                                                    ->whereBetween('ijin_absen.created_at',[$tanggalAwal,$tanggalBerakhir])
                                                    ->get();

            return view('backend.ijin_absen.v2.admin',$data);
        }
    }

    public function b_index(Request $request)
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['ijinAbsens'] = $this->ijin_absen->orderBy('created_at','desc')
                                                    ->get();
            $data['totalIzinAbsensi'] = $this->ijin_absen->selectRaw("
                                                                    SUM(CASE WHEN kategori_izin = 'CT' THEN 1 ELSE 0 END) as cuti,
                                                                    SUM(CASE WHEN kategori_izin = 'IP' THEN 1 ELSE 0 END) as pulang_awal,
                                                                    SUM(CASE WHEN kategori_izin = 'IS' THEN 1 ELSE 0 END) as sakit,
                                                                    COUNT(*) as total_keseluruhan
                                                                ")
                                                                ->where('status','Approved')
                                                                ->first();

            return view('backend.ijin_absen.v2.admin',$data);
        }else{
            $data['ijinAbsenAlls'] = $this->ijin_absen->whereHas('ijin_absen_ttd', function($ikmt){
                                                        $ikmt->where('signature_bersangkutan','like','%'.auth()->user()->nik.'%');
                                                    })
                                                    ->orderBy('created_at','desc')
                                                    ->get();

            $data['ijinAbsens'] = $this->ijin_absen->where('nik',auth()->user()->nik)
                                                    ->orderBy('created_at','desc')
                                                    ->get();
            $data['totalIzinAbsensi'] = $this->ijin_absen->selectRaw("
                                                                    SUM(CASE WHEN kategori_izin = 'CT' THEN 1 ELSE 0 END) as cuti,
                                                                    SUM(CASE WHEN kategori_izin = 'IP' THEN 1 ELSE 0 END) as pulang_awal,
                                                                    SUM(CASE WHEN kategori_izin = 'IS' THEN 1 ELSE 0 END) as sakit,
                                                                    COUNT(*) as total_keseluruhan
                                                                ")
                                                                ->where('nik',auth()->user()->nik)
                                                                ->where('status','Approved')
                                                                ->first();

            return view('backend.ijin_absen.v2.index',$data);
        }
    }

    public function b_create()
    {
        $data['biodata_karyawan'] = $this->biodata_karyawan->with('hrga_biodata_karyawan')
                                                            ->select('nik','nama')
                                                            ->where('nik',auth()->user()->nik)
                                                            ->first();

        if (empty($data['biodata_karyawan'])) {
            return redirect()->back();
        }

        $data['saksis'] = $this->biodata_karyawan->select('nik','nama')
                                                ->whereNotIn('nik',['1000001','1000002','1000003'])
                                                ->where('status_karyawan','!=','R')
                                                ->get();

        $data['managers'] = $this->biodata_karyawan->select('nik','nama')->whereNotIn('nik',['1000001','1000002','1000003'])
                                                    ->where('status_karyawan','!=','R')
                                                    // ->orwhere('status_karyawan',null)
                                                    ->where('id_jabatan','<=',10)
                                                    ->get();

        return view('backend.ijin_absen.v2.create',$data);
    }

    public function b_store(Request $request)
    {
        $rules = [
            'nik' => 'required',
            'nama' => 'required',
            'jabatan' => 'required',
            'unit_kerja' => 'required',
            'hari' => 'required',
            'tgl_mulai' => 'required',
            'tgl_berakhir' => 'required',
            'kategori_izin' => 'required',
            'saksi_1' => 'required',
            'saksi_2' => 'required',
            'manager_bagian' => 'required',
            'keperluan' => 'required',
        ];

        $messages = [
            'nik.required'  => 'NIK wajib diisi.',
            'nama.required'  => 'Nama wajib diisi.',
            'jabatan.required'  => 'Jabatan wajib diisi.',
            'unit_kerja.required'  => 'Departemen wajib diisi.',
            'hari.required'  => 'Hari wajib diisi.',
            'tgl_mulai.required'  => 'Tanggal Mulai Izin wajib diisi.',
            'tgl_berakhir.required'  => 'Tanggal Berakhir Izin wajib diisi.',
            'kategori_izin.required'  => 'Kategori Izin wajib diisi.',
            'saksi_1.required'  => 'Saksi 1 wajib diisi.',
            'saksi_2.required'  => 'Saksi 2 wajib diisi.',
            'manager_bagian.required'  => 'Manajer Bagian Departemen wajib diisi.',
            'keperluan.required'  => 'Deskripsi Keperluan Izin wajib diisi.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->passes()) {
            $pathFileKaryawan = public_path('ijin_absensi/'.$request->nik);

            if(!File::isDirectory($pathFileKaryawan)){
                File::makeDirectory($pathFileKaryawan, 0777, true, true);
            }

            $input['id'] = Str::uuid()->toString();
            $input['nik'] = $request->nik;
            $input['nama'] = $request->nama;
            $input['jabatan'] = $request->jabatan;
            $input['unit_kerja'] = $request->unit_kerja;
            $input['email'] = auth()->user()->email;
            $input['hari'] = $request->hari;
            $input['tgl_mulai'] = $request->tgl_mulai;
            $input['tgl_berakhir'] = $request->tgl_berakhir;
            $input['kategori_izin'] = $request->kategori_izin;
            $input['selama'] = date_diff(date_create($request->tgl_mulai), date_create($request->tgl_berakhir))->days+1;
            $input['saksi_1'] = $request->saksi_1;
            $input['saksi_2'] = $request->saksi_2;
            $input['keperluan'] = $request->keperluan;

            $live_date = Carbon::now()->addDay($this->addDay);
            $no_urut = $this->ijin_absen->select('no')
                                        ->where('created_at','like','%'.$live_date->format('Y-m').'%')
                                        ->orderBy('created_at','desc')
                                        ->max('no');

            if (!$no_urut) {
                $input['no'] = sprintf("%03s",(int)substr('001', 0, 3));
            }else{
                $input['no'] = sprintf("%03s",(int)substr($no_urut+1, 0, 3));
            }

            $input['status'] = 'Waiting';

            // dd($input);

            $save_ijin_absen = $this->ijin_absen->create($input);

            if ($save_ijin_absen) {
                $this->ijin_absen_ttd->create([
                    'id' => Str::uuid()->toString(),
                    'ijin_absen_id' => $input['id'],
                    'signature_bersangkutan' => $request->manager_bagian.'|Waiting',
                    'signature_saksi_1' => $request->saksi_1.'|'.'Waiting',
                    'signature_saksi_2' => $request->saksi_2.'|'.'Waiting',
                ]);

                foreach ($request->file_attachment as $key => $attachment) {
                    $pathFileKaryawanAbsensi = public_path('ijin_absensi/'.$request->nik.'/'.Carbon::now()->format('Ymd'));

                    if(!File::isDirectory($pathFileKaryawanAbsensi)){
                        File::makeDirectory($pathFileKaryawanAbsensi, 0777, true, true);
                    }

                    $file = $attachment;
                    $fileName = $input['nik'].'-'.$input['nama'].'-'.rand(100,999).'.'.$file->getClientOriginalExtension();
                    // $tujuanFile = public_path('')
                    $saveFile = $file->move($pathFileKaryawanAbsensi,$fileName);
                    $inputAttachment['attachment'][] = $fileName;
                }

                $this->ijin_absen_attachment->create([
                    'id' => Str::uuid()->toString(),
                    'ijin_absen_id' => $input['id'],
                    'attachment' => json_encode($inputAttachment['attachment'])
                ]);

                $message_title="Berhasil !";
                $message_content="Formulir Ijin Absen Berhasil Dibuat.";
                $message_type="success";
                $message_succes = true;

                return redirect(route('b_ijin_absen'));
            }

        }

        return redirect()->back()->with('errors',$validator->errors())
                                ->withInput();

    }

    public function b_detail($id)
    {
        $data['ijinAbsen'] = $this->ijin_absen->with('ijin_absen_attachment')
                                            ->where('id',$id)
                                            ->first();

        if (empty($data['ijinAbsen'])) {
            return redirect()->back()->with('error','Ijin Absensi Tidak Ditemukan');
        }

        // dd($data['ijinAbsen']);

        // dd(explode('|',$data['ijinAbsen']['signature_saksi_1']));

        return view('backend.ijin_absen.v2.detail',$data);
    }

    public function b_validasi($id)
    {
        $data['ijinAbsen'] = $this->ijin_absen->with('ijin_absen_attachment','ijin_absen_ttd')
                                            ->where('id',$id)
                                            ->first();

        if (empty($data['ijinAbsen'])) {
            return redirect()->back()->with('error','Ijin Absensi Tidak Ditemukan');
        }

        return view('backend.ijin_absen.v2.validasi',$data);
    }

    public function b_validasi_simpan(Request $request, $id)
    {
        $dataIjinAbsen = $this->ijin_absen->with('ijin_absen_attachment','ijin_absen_ttd')
                                            ->where('id',$id)
                                            ->first();

        if (empty($dataIjinAbsen)) {
            return redirect()->back()->with('error','Ijin Absensi Tidak Ditemukan');
        }

        // if ($signature_manager) {
        //     if (!empty($dataIjinAbsen->ijin_absen_ttd->signature_manager)) {
        //         $explode_validasi_manager_bagian = explode('|',$data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_manager);
        //         $input['signature_manager'] = $explode_validasi_manager_bagian[0].'|'.$explode_validasi_manager_bagian[1].'|'.$request->signature_manager;
        //         $input['tgl_signature_manager'] = Carbon::now();
        //     }
        // }

        // dd($request->signature_hr);

        if ($request->signature_bersangkutan) {
            $explodeSignatureBersangkutan = explode('|',$dataIjinAbsen->ijin_absen_ttd->signature_bersangkutan);
            $input['signature_bersangkutan'] = $explodeSignatureBersangkutan[0].'|'.$explodeSignatureBersangkutan[1].'|'.$request->signature_bersangkutan;
            $input['tgl_signature_bersangkutan'] = Carbon::now();
        }

        if ($request->signature_hr) {
            if (!empty($dataIjinAbsen->ijin_absen_ttd->signature_hr)) {
                $explodeSignatureHr = explode('|',$dataIjinAbsen->ijin_absen_ttd->signature_hr);
                $input['signature_manager'] = $explodeSignatureHr[0].'|'.$explodeSignatureHr[1].'|'.$request->signature_hr;
                $input['tgl_signature_manager'] = Carbon::now();
            }else{
                $input['signature_manager'] = auth()->user()->name.'|'.auth()->user()->nik.'|'.$request->signature_hr;
                $input['tgl_signature_manager'] = Carbon::now();
            }
        }

        if ($request->signature_saksi_1) {
            $explodeSignatureSaksi1 = explode('|',$dataIjinAbsen->ijin_absen_ttd->signature_saksi_1);
            $input['signature_saksi_1'] = $explodeSignatureSaksi1[0].'|'.$explodeSignatureSaksi1[1].'|'.$request->signature_saksi_1;
            $input['tgl_signature_saksi_1'] = Carbon::now();
        }

        if ($request->signature_saksi_2) {
            $explodeSignatureSaksi2 = explode('|',$dataIjinAbsen->ijin_absen_ttd->signature_saksi_2);
            $input['signature_saksi_2'] = $explodeSignatureSaksi2[0].'|'.$explodeSignatureSaksi2[1].'|'.$request->signature_saksi_2;
            $input['tgl_signature_saksi_2'] = Carbon::now();
        }

        $updateTtd = $dataIjinAbsen->ijin_absen_ttd->update($input);

        if ($updateTtd) {
            if (!empty($dataIjinAbsen->ijin_absen_ttd->signature_manager)) {
                $explode_status_signature_manager = explode('|',$dataIjinAbsen->ijin_absen_ttd->signature_manager);
                $status_manager = $explode_status_signature_manager[2];
            }else{
                $status_manager = 'Waiting';
            }

            if (!empty($dataIjinAbsen->ijin_absen_ttd->signature_bersangkutan)) {
                $explode_status_signature_bersangkutan = explode('|',$dataIjinAbsen->ijin_absen_ttd->signature_bersangkutan);
                $status_bersangkutan = $explode_status_signature_bersangkutan[2];
            }else{
                $status_bersangkutan = 'Waiting';
            }

            if (!empty($dataIjinAbsen->ijin_absen_ttd->signature_saksi_1)) {
                $explode_status_signature_saksi_1 = explode('|',$dataIjinAbsen->ijin_absen_ttd->signature_saksi_1);
                $status_saksi_1 = $explode_status_signature_saksi_1[2];
            }else{
                $status_saksi_1 = 'Waiting';
            }

            if (!empty($dataIjinAbsen->ijin_absen_ttd->signature_saksi_2)) {
                $explode_status_signature_saksi_2 = explode('|',$dataIjinAbsen->ijin_absen_ttd->signature_saksi_2);
                $status_saksi_2 = $explode_status_signature_saksi_2[2];
            }else{
                $status_saksi_2 = 'Waiting';
            }

            if ($status_manager == 'Approved' && $status_bersangkutan == 'Approved' && $status_saksi_1 == 'Approved' && $status_saksi_2 == 'Approved') {
                $dataIjinAbsen->update([
                    'status' => 'Approved'
                ]);

                // for ($i=1; $i <= $dataIjinAbsen->selama ; $i++) {
                //     DB::connection('presensi')->table('att_presensi_info')->insert([
                //         'att_id' => Carbon::now()->format('YmdHis'),
                //         'scan_date' =>
                //     ]);
                // }
                $datas = \Carbon\CarbonPeriod::create($dataIjinAbsen->tgl_mulai,$dataIjinAbsen->tgl_berakhir);
                foreach ($datas as $key => $value) {
                    switch ($dataIjinAbsen->kategori_izin) {
                        case 'IS':
                            $kodeStatus = 4;
                            $keteranganStatus = 'Sakit@@@';
                            break;
                        case 'IP':
                            $kodeStatus = 9;
                            $keteranganStatus = 'Pulang Awal@@@';
                            break;
                        case 'CT':
                            $kodeStatus = 13;
                            $keteranganStatus = 'Cuti@@@';
                            break;

                        default:
                            # code...
                            break;
                    }
                    \DB::connection('presensi')->table('att_presensi_info')
                                            ->insert([
                                                'att_id' => \Carbon\Carbon::now()->format('YmdHis'),
                                                'scan_date' => $value,
                                                'inoutmode' => 1,
                                                'pin' => $dataIjinAbsen->biodata_karyawan->pin,
                                                'status' => $kodeStatus,
                                                'keterangan' => $keteranganStatus
                                            ]);
                }

            }
            elseif($status_manager == 'Approved' && $status_bersangkutan == 'Approved' && $status_saksi_1 == 'Rejected' && $status_saksi_2 == 'Rejected') {
                $dataIjinAbsen->update([
                    'status' => 'Rejected'
                ]);
            }
            elseif($status_manager == 'Approved' && $status_bersangkutan == 'Approved' && $status_saksi_1 == 'Rejected' && $status_saksi_2 == 'Rejected') {
                $dataIjinAbsen->update([
                    'status' => 'Rejected'
                ]);
            }
            elseif($status_manager == 'Approved' && $status_bersangkutan == 'Rejected' && $status_saksi_1 == 'Rejected' && $status_saksi_2 == 'Rejected') {
                $dataIjinAbsen->update([
                    'status' => 'Rejected'
                ]);
            }
            elseif($status_manager == 'Rejected' && $status_bersangkutan == 'Rejected' && $status_saksi_1 == 'Rejected' && $status_saksi_2 == 'Rejected') {
                $dataIjinAbsen->update([
                    'status' => 'Rejected'
                ]);
            }

            return redirect(route('b_ijin_absen.detail',['id' => $dataIjinAbsen->id]))->with('success', 'Validasi Izin Absen telah disimpan');
        }

        return redirect()->back()->with('error', 'Validasi Gagal, Silahkan Dicoba Kembali');
    }
}
