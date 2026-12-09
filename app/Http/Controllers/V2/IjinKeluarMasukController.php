<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

use App\Models\IjinKeluarMasukPeriod;
use App\Models\IjinKeluarMasuk;
use App\Models\IjinKeluarMasukTTD;
use App\Models\BiodataKaryawan;
use \Carbon\Carbon;

use App\Mail\IjinKeluarMasukNotif;
use App\Mail\IjinKeluarMasukNotifV1;

use Auth;
use DB;
use PDF;
use Validator;
use DataTables;
use Mail;

class IjinKeluarMasukController extends Controller
{
    function __construct(
        IjinKeluarMasukPeriod $ijin_keluar_masuk_period,
        IjinKeluarMasuk $ijin_keluar_masuk,
        IjinKeluarMasukTTD $ijin_keluar_masuk_ttd,
        BiodataKaryawan $biodata_karyawan
    ){
        $this->ijin_keluar_masuk_period = $ijin_keluar_masuk_period;
        $this->ijin_keluar_masuk = $ijin_keluar_masuk;
        $this->ijin_keluar_masuk_ttd = $ijin_keluar_masuk_ttd;
        $this->biodata_karyawan = $biodata_karyawan;
        $this->addDay = 0;

        $this->middleware('permission:ijinkeluarmasuk-list', ['only' => ['b_ijinKeluarMasukPeriod','index']]);
        $this->middleware('permission:ijinkeluarmasuk-verifikasi', ['only' => ['b_validasi','b_validasi_simpan']]);
        $this->middleware('permission:ijinkeluarmasuk-store', ['only' => ['b_create','b_store','b_ijinKeluarMasukPeriodSimpan']]);
    }

    public function b_ijinKeluarMasukPeriod()
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['ijinKeluarMasukPeriods'] = $this->ijin_keluar_masuk_period->orderBy('created_at','desc')->get();
            return view('backend.ijin_keluar_masuk.v2.period.admin',$data);
        }else{
            return redirect(route('b_ijin_keluar_masuk'));
        }
    }

    public function b_ijinKeluarMasukPeriodSimpan(Request $request)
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

            $this->ijin_keluar_masuk_period->create($input);
        }

        return redirect()->back()->with('errors',$validator->errors())
                                ->withInput();

    }

    public function b_ijinKeluarMasukPeriodStatus(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'status' => 'required|in:Open,Close',
        ]);

        $data = $this->ijin_keluar_masuk_period->where('id',$request->id)->first();

        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message' => 'Data Ijin Keluar Masuk Period Tidak Ditemukan',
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

    public function b_ijinKeluarMasukPeriodDetail($tanggalAwal, $tanggalBerakhir)
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['ijinKeluarMasuks'] = $this->ijin_keluar_masuk->select([
                                                                    'ijin_keluar_masuk.id as id',
                                                                    'ijin_keluar_masuk.no as no',
                                                                    'ijin_keluar_masuk.nik as nik',
                                                                    'ijin_keluar_masuk.nama as nama',
                                                                    'ijin_keluar_masuk.jabatan as jabatan',
                                                                    'ijin_keluar_masuk.unit_kerja as unit_kerja',
                                                                    'ijin_keluar_masuk.keperluan as keperluan',
                                                                    'ijin_keluar_masuk.kendaraan as kendaraan',
                                                                    'ijin_keluar_masuk.kategori_izin as kategori_izin',
                                                                    'ijin_keluar_masuk.jam_kerja as jam_kerja',
                                                                    'ijin_keluar_masuk.jam_rencana_keluar as jam_rencana_keluar',
                                                                    'ijin_keluar_masuk.jam_datang as jam_datang',
                                                                    'ijin_keluar_masuk.status_jam_istirahat as status_jam_istirahat',
                                                                    'ijin_keluar_masuk.jam_istirahat_awal as jam_istirahat_awal',
                                                                    'ijin_keluar_masuk.jam_istirahat_selesai as jam_istirahat_selesai',
                                                                    'ijin_keluar_masuk.kategori_keperluan as kategori_keperluan',
                                                                    'ijin_keluar_masuk.status as status',
                                                                    'ijin_keluar_masuk.created_at as created_at',
                                                                    'ijin_keluar_masuk.updated_at as updated_at',
                                                                ])
                                                                ->leftJoin('portal_office.ijin_keluar_masuk_period', function($join) use($tanggalAwal, $tanggalBerakhir){
                                                                    if ($tanggalAwal && $tanggalBerakhir) {
                                                                        $join->where('ijin_keluar_masuk_period.tanggal_mulai', $tanggalAwal)
                                                                            ->where('ijin_keluar_masuk_period.tanggal_berakhir', $tanggalBerakhir);
                                                                    }
                                                                })
                                                                ->whereBetween('ijin_keluar_masuk.created_at',[$tanggalAwal,$tanggalBerakhir])
                                                                ->get();

            $data['totalIzinKeluarMasuk'] = $this->ijin_keluar_masuk->selectRaw("
                                                                        SUM(CASE WHEN kategori_izin = 'TL' THEN 1 ELSE 0 END) as total_terlambat,
                                                                        SUM(CASE WHEN kategori_izin = 'KL' THEN 1 ELSE 0 END) as total_keluar_masuk,
                                                                        SUM(CASE WHEN kategori_izin = 'PA' THEN 1 ELSE 0 END) as total_pulang_awal,
                                                                        COUNT(*) as total_keseluruhan
                                                                    ")
                                                                    ->whereBetween('ijin_keluar_masuk.created_at',[$tanggalAwal,$tanggalBerakhir])
                                                                    // ->where('status','Approved')
                                                                    ->first();

            return view('backend.ijin_keluar_masuk.v2.admin',$data);
        }
    }

    public function index(Request $request)
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['totalIzinKeluarMasuk'] = $this->ijin_keluar_masuk->selectRaw("
                                                                    SUM(CASE WHEN kategori_izin = 'TL' THEN 1 ELSE 0 END) as total_terlambat,
                                                                    SUM(CASE WHEN kategori_izin = 'KL' THEN 1 ELSE 0 END) as total_keluar_masuk,
                                                                    SUM(CASE WHEN kategori_izin = 'PA' THEN 1 ELSE 0 END) as total_pulang_awal,
                                                                    COUNT(*) as total_keseluruhan
                                                                ")
                                                                // ->where('status','Approved')
                                                                ->first();
                                                                // dd($data);
            $data['ijinKeluarMasuks'] = $this->ijin_keluar_masuk->select(
                                                                        'id',
                                                                        'no',
                                                                        'nik',
                                                                        'nama',
                                                                        'jabatan',
                                                                        'unit_kerja',
                                                                        'keperluan',
                                                                        'kendaraan',
                                                                        'kategori_izin',
                                                                        'jam_kerja',
                                                                        'jam_rencana_keluar',
                                                                        'jam_datang',
                                                                        'status_jam_istirahat',
                                                                        'jam_istirahat_awal',
                                                                        'jam_istirahat_selesai',
                                                                        'kategori_keperluan',
                                                                        'status',
                                                                        'created_at',
                                                                        'updated_at',
                                                                    )
                                                                ->selectRaw(
                                                                    "
                                                                    CASE
                                                                        WHEN kategori_izin = 'TL' THEN 'Terlambat'
                                                                        WHEN kategori_izin = 'KL' THEN 'Keluar Masuk'
                                                                        WHEN kategori_izin = 'PA' THEN 'Pulang Awal'
                                                                    END as jenis_izin
                                                                    "
                                                                )
                                                                ->orderBy('created_at','desc')
                                                                ->get();
        }else{
            $data['totalIzinKeluarMasuk'] = $this->ijin_keluar_masuk->selectRaw("
                                                                    SUM(CASE WHEN kategori_izin = 'TL' THEN 1 ELSE 0 END) as total_terlambat,
                                                                    SUM(CASE WHEN kategori_izin = 'KL' THEN 1 ELSE 0 END) as total_keluar_masuk,
                                                                    SUM(CASE WHEN kategori_izin = 'PA' THEN 1 ELSE 0 END) as total_pulang_awal,
                                                                    COUNT(*) as total_keseluruhan
                                                                ")
                                                                ->where('nik',auth()->user()->nik)
                                                                // ->where('status','Approved')
                                                                ->first();

            $data['ijinKeluarMasukAlls'] = $this->ijin_keluar_masuk->select(
                                                                        'id',
                                                                        'no',
                                                                        'nik',
                                                                        'nama',
                                                                        'jabatan',
                                                                        'unit_kerja',
                                                                        'keperluan',
                                                                        'kendaraan',
                                                                        'kategori_izin',
                                                                        'jam_kerja',
                                                                        'jam_rencana_keluar',
                                                                        'jam_datang',
                                                                        'status_jam_istirahat',
                                                                        'jam_istirahat_awal',
                                                                        'jam_istirahat_selesai',
                                                                        'kategori_keperluan',
                                                                        'status',
                                                                        'created_at',
                                                                        'updated_at',
                                                                    )
                                                                ->selectRaw(
                                                                    "
                                                                    CASE
                                                                        WHEN kategori_izin = 'TL' THEN 'Terlambat'
                                                                        WHEN kategori_izin = 'KL' THEN 'Keluar Masuk'
                                                                        WHEN kategori_izin = 'PA' THEN 'Pulang Awal'
                                                                    END as jenis_izin
                                                                    "
                                                                )
                                                                ->whereHas('ijin_keluar_masuk_ttd', function($ikmt){
                                                                    if (!auth()->user()->hasRole(['Satpam'])) {
                                                                        $ikmt->where('signature_manager','like','%'.auth()->user()->nik.'%');
                                                                    }
                                                                })
                                                                ->orderBy('created_at','desc')
                                                                ->get();

            $data['ijinKeluarMasuks'] = $this->ijin_keluar_masuk->select(
                                                                        'id',
                                                                        'no',
                                                                        'nik',
                                                                        'nama',
                                                                        'jabatan',
                                                                        'unit_kerja',
                                                                        'keperluan',
                                                                        'kendaraan',
                                                                        'kategori_izin',
                                                                        'jam_kerja',
                                                                        'jam_rencana_keluar',
                                                                        'jam_datang',
                                                                        'status_jam_istirahat',
                                                                        'jam_istirahat_awal',
                                                                        'jam_istirahat_selesai',
                                                                        'kategori_keperluan',
                                                                        'status',
                                                                        'created_at',
                                                                        'updated_at',
                                                                    )
                                                                ->selectRaw(
                                                                    "
                                                                    CASE
                                                                        WHEN kategori_izin = 'TL' THEN 'Terlambat'
                                                                        WHEN kategori_izin = 'KL' THEN 'Keluar Masuk'
                                                                        WHEN kategori_izin = 'PA' THEN 'Pulang Awal'
                                                                    END as jenis_izin
                                                                    "
                                                                )
                                                                ->where('nik',auth()->user()->nik)
                                                                ->orderBy('created_at','desc')
                                                                ->get();
        }

        // dd($data);

        return view('backend.ijin_keluar_masuk.v2.index',$data);
    }

    public function b_create()
    {
        $data['biodata_karyawan'] = $this->biodata_karyawan->with('hrga_biodata_karyawan')->select('nik','nama')
                                                            ->where('nik',auth()->user()->nik)
                                                            ->first();

        if (empty($data['biodata_karyawan'])) {
            return redirect()->back();
        }

        $data['managers'] = $this->biodata_karyawan->select('nik','nama')->whereNotIn('nik',['1000001','1000002','1000003'])
                                                            ->where('status_karyawan','!=','R')
                                                            // ->orwhere('status_karyawan',null)
                                                            ->where('id_jabatan','<=',10)
                                                            ->get();

        return view('backend.ijin_keluar_masuk.v2.create',$data);
    }

    public function b_store(Request $request)
    {
        $rules = [
            'nik' => 'required',
            'kendaraan' => 'required',
            // 'kategori_keperluan' => 'required',
            'keperluan' => 'required',
            'kategori_izin' => 'required',
            'jam_kerja' => 'required',
            'status_jam_istirahat' => 'required',
        ];

        $messages = [
            'nik.required'  => 'NIK wajib diisi.',
            'kendaraan.required'  => 'Kendaraan wajib diisi.',
            // 'kategori_keperluan.required'  => 'Kategori Keperluan wajib diisi.',
            'keperluan.required'  => 'Keperluan User wajib diisi.',
            'kategori_izin.required'  => 'Kategori Ijin Keluar Masuk wajib diisi.',
            'jam_kerja.required'  => 'Jam Kerja wajib diisi.',
            'status_jam_istirahat.required'  => 'Status Jam Istirahat wajib diisi.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->passes()) {
            $input['id'] = Str::uuid()->toString();
            $input['nik'] = $request->nik;
            $input['nama'] = $request->nama;
            $input['jabatan'] = $request->jabatan;
            $input['unit_kerja'] = $request->unit_kerja;
            $input['email'] = auth()->user()->email;
            $input['keperluan'] = $request->keperluan;
            $input['kendaraan'] = $request->kendaraan;
            $input['kategori_izin'] = $request->kategori_izin;
            $input['jam_kerja'] = $request->jam_kerja;
            $input['jam_rencana_keluar'] = $request->jam_rencana_keluar;
            $input['status_jam_istirahat'] = $request->status_jam_istirahat;
            $input['kategori_keperluan'] = 'Pribadi';

            if ($request->status_jam_istirahat == "Ya") {
                $input['jam_istirahat_awal'] = $request->jam_istirahat_awal;
                $input['jam_istirahat_selesai'] = $request->jam_istirahat_selesai;
            }

            switch ($request->kategori_izin) {
                case 'TL':
                    $input['jam_datang'] = $request->jam_datang;
                    $input['jam_rencana_keluar'] = null;
                    $kategori_izin = 'Terlambat';
                    break;
                case 'KL':
                    $input['jam_rencana_keluar'] = $request->jam_rencana_keluar;
                    $kategori_izin = 'Keluar Masuk';
                    break;
                case 'PA':
                    $input['jam_rencana_keluar'] = $request->jam_rencana_keluar;
                    $kategori_izin = 'Pulang Awal';
                    break;

                default:
                    # code...
                    break;
            }

            $live_date = Carbon::now()->addDay($this->addDay);
            $no_urut = $this->ijin_keluar_masuk->where('created_at','like','%'.$live_date->format('Y-m').'%')
                                                    ->orderBy('created_at','desc')
                                                    ->max('no');

            if (!$no_urut) {
                $input['no'] = sprintf("%03s",(int)substr('001', 0, 3));
            }else{
                $input['no'] = sprintf("%03s",(int)substr($no_urut+1, 0, 3));
            }

            $input['status'] = 'Waiting';

            // dd($this->biodata_karyawan->select('nik','nama')->where('nama',$request->signature_manager)->first());

            if (env('NOTIF') == true) {
                // dd(env('NOTIF'));
                if (env('WA_STATUS') == true) {
                    switch ($input['status']) {
                        case 'Waiting':
                            $status_keluar_masuk = 'Menunggu Verifikasi';
                            break;

                        case 'Rejected':
                            $status_keluar_masuk = 'Ditolak';
                            break;

                        case 'Approved':
                            $status_keluar_masuk = 'Disetujui';
                            break;

                        default:
                            # code...
                            break;
                    }

                    $no_telp_user = sprintf((int)substr('628', 0, 3)).sprintf((int)substr(auth()->user()->no_telp, 2, 13));

                    $curl = curl_init();
                    curl_setopt_array($curl, [
                        CURLOPT_FRESH_CONNECT  => true,
                        CURLOPT_URL            => env('WA_URL').'/send-message',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_HEADER         => false,
                        // CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
                        CURLOPT_FAILONERROR    => false,
                        CURLOPT_POST           => true,
                        CURLOPT_POSTFIELDS     => http_build_query([
                            'api_key' => env('WA_API_KEY'),
                            'sender' => env('WA_SENDER'),
                            'number' => $no_telp_user,
                            'message' => 'Kepada Yth. *'.$input['nama'].'*,'."\n".
                                        'Terimakasih telah melakukan pengisian Ijin Keluar Masuk di *Portal HRD*. Berikut detail pengajuan Ijin Absen :'."\n\n".
                                        'ID : '.$input['no'].'-'.Carbon::now()->format('Ymd')."\n".
                                        'NIK : '.$input['nik']."\n".
                                        'Nama : '.$input['nama']."\n".
                                        'Jabatan : '.$input['jabatan']."\n".
                                        'Unit Kerja : '.$input['unit_kerja']."\n".
                                        'Keperluan : '.$input['keperluan']."\n".
                                        'Jenis Izin : '.$kategori_izin."\n".
                                        'Status : *'.$status_keluar_masuk.'*'."\n\n".
                                        'Silahkan cek secara berkala di aplikasi Portal HRD untuk mendapatkan informasi lanjut. Terimakasih'."\n\n".
                                        'Hormat Kami,'."\n".
                                        'Team HRD PT Indonesian Tobacco Tbk.',
                        ]),
                        CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
                    ]);

                    $response = curl_exec($curl);
                    $error = curl_error($curl);

                    curl_close($curl);

                    if (json_decode($response)->status == true) {
                        $save_ijin_keluar_masuk = $this->ijin_keluar_masuk->create($input);
                        if ($save_ijin_keluar_masuk) {
                            $biodataKaryawan = $this->biodata_karyawan->select('nik','nama')->where('nama',$request->signature_manager)->first();
                            $this->ijin_keluar_masuk_ttd->create([
                                'id' => Str::uuid()->toString(),
                                'ijin_keluar_masuk_id' => $input['id'],
                                'signature_manager' => $biodataKaryawan->nama.'|'.$biodataKaryawan->nik.'|Waiting'
                            ]);
                            $message_title="Berhasil !";
                            $message_content="Formulir Ijin Keluar Masuk Berhasil Dibuat, Silahkan cek notifikasi Anda secara berkala.";
                            $message_type="success";
                            $message_succes = true;
                        }
                        $array_message = array(
                            'success' => $message_succes,
                            'message_title' => $message_title,
                            'message_content' => $message_content,
                            'message_type' => $message_type,
                        );
                        return response()->json($array_message);
                    }
                }else{
                    Mail::to($input['email'])
                        ->send(new IjinKeluarMasukNotifV1(
                            'Konfirmasi Ijin Keluar Masuk',
                            $input['nama'],
                            $input['no'].'-'.$live_date->format('Ymd'),
                            $input['nama'].' ('.$input['nik'].')',
                            $input['jabatan'],
                            $input['unit_kerja'],
                            $input['kategori_keperluan'],
                            $input['keperluan'],
                            $input['kendaraan'],
                            $input['kategori_izin'],
                            $input['jam_kerja'],
                            $input['jam_rencana_keluar'],
                            $request->jam_datang,
                            $input['status'],
                            'HRD'
                    ));

                    $save_ijin_keluar_masuk = $this->ijin_keluar_masuk->create($input);
                    if ($save_ijin_keluar_masuk) {
                        $biodataKaryawan = $this->biodata_karyawan->select('nik','nama')->where('nama',$request->signature_manager)->first();
                        $this->ijin_keluar_masuk_ttd->create([
                            'id' => Str::uuid()->toString(),
                            'ijin_keluar_masuk_id' => $input['id'],
                            'signature_manager' => $biodataKaryawan->nama.'|'.$biodataKaryawan->nik.'|Waiting'
                        ]);
                        $message_title="Berhasil !";
                        $message_content="Formulir Ijin Keluar Masuk Berhasil Dibuat, Silahkan cek notifikasi Anda secara berkala.";
                        $message_type="success";
                        $message_succes = true;
                    }
                    $array_message = array(
                        'success' => $message_succes,
                        'message_title' => $message_title,
                        'message_content' => $message_content,
                        'message_type' => $message_type,
                    );
                    return response()->json($array_message);

                }
            }else{
                $save_ijin_keluar_masuk = $this->ijin_keluar_masuk->create($input);
                if ($save_ijin_keluar_masuk) {
                    $biodataKaryawan = $this->biodata_karyawan->select('nik','nama')->where('nama',$request->signature_manager)->first();
                    $this->ijin_keluar_masuk_ttd->create([
                        'id' => Str::uuid()->toString(),
                        'ijin_keluar_masuk_id' => $input['id'],
                        'signature_manager' => $biodataKaryawan->nama.'|'.$biodataKaryawan->nik.'|Waiting'
                    ]);
                    // $message_title="Berhasil !";
                    // $message_content="Formulir Ijin Keluar Masuk Berhasil Dibuat, Silahkan cek notifikasi Anda secara berkala.";
                    // $message_type="success";
                    // $message_succes = true;
                }
                return redirect(route('b_ijin_keluar_masuk'))->with('success','Formulir Ijin Keluar Masuk Berhasil Dibuat, Silahkan cek notifikasi Anda secara berkala.');
                // $array_message = array(
                //     'success' => $message_succes,
                //     'message_title' => $message_title,
                //     'message_content' => $message_content,
                //     'message_type' => $message_type,
                // );
                // return response()->json($array_message);
            }
        }
        return redirect()->back()->with('error',$validator->errors()->all());
        // return response()->json(
        //     [
        //         'success' => false,
        //         'message_content' => $validator->errors()->all()
        //     ]
        // );
    }

    public function b_input_jam_datang_update(Request $request)
    {
        $data = $this->ijin_keluar_masuk->find($request->detail_jam_datang_id);

        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message_title' => 'Gagal',
                'message_content' => 'Data tidak ditemukan'
            ]);
        }

        $data->update([
            'jam_datang' => $request->detail_jam_datang
        ]);

        if ($data) {
            return response()->json([
                'succcess' => true,
                'message_title' => 'Berhasil',
                'message_content' => 'Jam Datang Berhasil Disimpan'
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => 'Server Error'
        ]);
    }

    public function b_validate($id)
    {
        return view('backend.ijin_keluar_masuk.v2.validasi');
    }

    public function b_download_rekap(Request $request)
    {
        $data['ijin_keluar_masuks'] = $this->ijin_keluar_masuk->whereDate('created_at','>=',$request->mulai_tanggal)
                                                            ->whereDate('created_at','<=',$request->sampai_tanggal)
                                                            ->orderBy('created_at','asc')
                                                            // ->whereBetween('created_at',["$request->mulai_tanggal", "$request->sampai_tanggal"])
                                                            ->get();
        $customPaper = array(0,0,812.5,378);
        $pdf = PDF::loadView('backend.ijin_keluar_masuk.download_rekap',$data);
        $pdf->setPaper($customPaper);
        return $pdf->stream('Rekap Ijin Keluar Masuk Tgl '.Carbon::parse($request->mulai_tanggal)->format('d-m-Y').' sd '.Carbon::parse($request->sampai_tanggal)->format('d-m-Y').'.pdf');
    }

    public function b_download_rekap_karyawan(Request $request)
    {
        $data['ijin_keluar_masuks'] = $this->ijin_keluar_masuk->select('nik',
                                                                DB::raw('count(CASE kategori_izin WHEN "KL" THEN 1 ELSE NULL END) as keluar_masuk'),
                                                                DB::raw('count(CASE kategori_izin WHEN "PA" THEN 1 ELSE NULL END) as pulang_awal'),
                                                                DB::raw('count(CASE kategori_izin WHEN "TL" THEN 1 ELSE NULL END) as terlambat'),
                                                                )
                                                            ->whereDate('created_at','>=',$request->rekap_karyawan_mulai_tanggal)
                                                            ->whereDate('created_at','<=',$request->rekap_karyawan_sampai_tanggal)
                                                            ->groupBy('nik')
                                                            // ->whereBetween('created_at',[$request->mulai_tanggal, $request->sampai_tanggal])
                                                            ->get();
                                                            // dd($data);
        $pdf = PDF::loadView('backend.ijin_keluar_masuk.download_rekap_karyawan',$data);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->stream('Laporan Ijin Keluar Masuk Tgl '.Carbon::parse($request->rekap_karyawan_mulai_tanggal)->format('d-m-Y').' sd '.Carbon::parse($request->rekap_karyawan_sampai_tanggal)->format('d-m-Y').'.pdf');
    }

    public function b_detail($id)
    {
        $data['ijin_keluar_masuk'] = $this->ijin_keluar_masuk->with('ijin_keluar_masuk_ttd')->find($id);
        if (empty($data['ijin_keluar_masuk'])) {
            return redirect()->back()->with('error','Ijin Keluar Masuk Tidak Ditemukan');
        }
        return view('backend.ijin_keluar_masuk.v2.detail',$data);
    }

    public function b_resend_mail($id)
    {
        $data_ijin_keluar_masuk = $this->ijin_keluar_masuk->find($id);
        if (empty($data_ijin_keluar_masuk)) {
            return response()->json([
                'success' => false,
                'message_title' => 'Gagal',
                'message_content' => 'Data Ijin Keluar Masuk Tidak Ditemukan'
            ]);
        }

        if (env('WA_STATUS') == true) {
            $no_telp_user = sprintf((int)substr('628', 0, 3)).sprintf((int)substr($data_ijin_keluar_masuk->telepon->no_telp, 2, 13));

            switch ($data_ijin_keluar_masuk->kategori_izin) {
                case 'TL':
                    $kategori_izin = 'Terlambat';
                    break;

                case 'KL':
                    $kategori_izin = 'Keluar Masuk';
                    break;

                case 'PA':
                    $kategori_izin = 'Pulang Awal';
                    break;

                default:
                    # code...
                    break;
            }

            switch ($data_ijin_keluar_masuk->status) {
                case 'Waiting':
                    $status_keluar_masuk = 'Menunggu Verifikasi';
                    break;

                case 'Rejected':
                    $status_keluar_masuk = 'Ditolak';
                    break;

                case 'Approved':
                    $status_keluar_masuk = 'Disetujui';
                    break;

                default:
                    # code...
                    break;
            }

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_FRESH_CONNECT  => true,
                CURLOPT_URL            => env('WA_URL').'/send-message',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HEADER         => false,
                // CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
                CURLOPT_FAILONERROR    => false,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => http_build_query([
                    'api_key' => env('WA_API_KEY'),
                    'sender' => env('WA_SENDER'),
                    'number' => $no_telp_user,
                    'message' => 'Kepada Yth. *'.$data_ijin_keluar_masuk->nama.'*,'."\n".
                                'Terimakasih telah melakukan pengisian Ijin Keluar Masuk di *Portal HRD*. Berikut detail pengajuan Ijin Absen :'."\n\n".
                                'ID : '.$data_ijin_keluar_masuk->no.'-'.$data_ijin_keluar_masuk->created_at->format('Ymd')."\n".
                                'NIK : '.$data_ijin_keluar_masuk->nik."\n".
                                'Nama : '.$data_ijin_keluar_masuk->nama."\n".
                                'Jabatan : '.$data_ijin_keluar_masuk->jabatan."\n".
                                'Unit Kerja : '.$data_ijin_keluar_masuk->unit_kerja."\n".
                                'Keperluan : '.$data_ijin_keluar_masuk->keperluan."\n".
                                'Jenis Izin : '.$kategori_izin."\n".
                                'Jam Kerja : '.Carbon::create($data_ijin_keluar_masuk->jam_kerja)->format('H:i')."\n".
                                'Jam Rencana Keluar : '.Carbon::create($data_ijin_keluar_masuk->jam_rencana_keluar)->format('H:i')."\n".
                                'Jam Datang : '.Carbon::create($data_ijin_keluar_masuk->jam_datang)->format('H:i')."\n".
                                'Status : *'.$status_keluar_masuk.'*'."\n\n".
                                'Silahkan cek secara berkala di aplikasi Portal HRD untuk mendapatkan informasi lanjut. Terimakasih'."\n\n".
                                'Hormat Kami,'."\n".
                                'Team HRD PT Indonesian Tobacco Tbk.',
                ]),
                CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
            ]);

            $response = curl_exec($curl);
            $error = curl_error($curl);

            curl_close($curl);

            if (json_decode($response)->status == true) {
                $message_title="Berhasil !";
                $message_content="Data Berhasil Dikirim";
                $message_type="success";
                $message_succes = true;

                $array_message = array(
                    'success' => $message_succes,
                    'message_title' => $message_title,
                    'message_content' => $message_content,
                    'message_type' => $message_type,
                );
            }else{
                $message_title="Gagal !";
                $message_content="Data Gagal Dikirim";
                $message_type="success";
                $message_succes = true;

                $array_message = array(
                    'success' => $message_succes,
                    'message_title' => $message_title,
                    'message_content' => $message_content,
                    'message_type' => $message_type,
                );
            }

            return response()->json($array_message);

        }else{
            Mail::to(empty($data_ijin_keluar_masuk->email) ? auth()->user()->email : $data_ijin_keluar_masuk->email)
                ->send(new IjinKeluarMasukNotifV1(
                    'Konfirmasi Ijin Keluar Masuk',
                    $data_ijin_keluar_masuk->nama,
                    $data_ijin_keluar_masuk->no.'-'.$data_ijin_keluar_masuk->created_at->format('Ymd'),
                    $data_ijin_keluar_masuk->nama.' ('.$data_ijin_keluar_masuk->nik.')',
                    $data_ijin_keluar_masuk->jabatan,
                    $data_ijin_keluar_masuk->unit_kerja,
                    $data_ijin_keluar_masuk->kategori_keperluan,
                    $data_ijin_keluar_masuk->keperluan,
                    $data_ijin_keluar_masuk->kendaraan,
                    $data_ijin_keluar_masuk->kategori_izin,
                    $data_ijin_keluar_masuk->jam_kerja,
                    $data_ijin_keluar_masuk->jam_rencana_keluar == null ? "-" : $data_ijin_keluar_masuk->jam_rencana_keluar,
                    $data_ijin_keluar_masuk->jam_datang == null ? "-" : $data_ijin_keluar_masuk->jam_datang,
                    $data_ijin_keluar_masuk->status,
                    'HRD'
            ));

            $message_title="Berhasil !";
            $message_content="Data Berhasil Dikirim";
            $message_type="success";
            $message_succes = true;

            $array_message = array(
                'success' => $message_succes,
                'message_title' => $message_title,
                'message_content' => $message_content,
                'message_type' => $message_type,
            );

            return response()->json($array_message);
        }

    }

    public function b_input_jam_datang($id)
    {
        $data = $this->ijin_keluar_masuk->find($id);
        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message_title' => 'Gagal',
                'message_content' => 'Data tidak ditemukan'
            ]);
        }

        switch ($data->kategori_izin) {
            case 'TL':
                $kategori_izin = 'Terlambat';
                break;
            case 'KL':
                $kategori_izin = 'Keluar Masuk';
                break;
            case 'PA':
                $kategori_izin = 'Pulang Awal';
                break;
            default:
                # code...
                break;
        }
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $data->id,
                'no' => $data->no,
                'nik' => $data->nik,
                'nama' => $data->nama,
                'jabatan' => $data->jabatan,
                'unit_kerja' => $data->unit_kerja,
                'email' => $data->email,
                'keperluan' => $data->keperluan,
                'kendaraan' => $data->kendaraan,
                'kategori_izin' => $kategori_izin,
                'jam_kerja' => $data->jam_kerja,
                'jam_rencana_keluar' => $data->jam_rencana_keluar,
                'jam_datang' => $data->jam_datang,
                'kategori_keperluan' => $data->kategori_keperluan,
                'status' => $data->status,
            ]
        ]);
    }

    public function b_validasi($id)
    {
        $data['ijin_keluar_masuk'] = $this->ijin_keluar_masuk->with('ijin_keluar_masuk_ttd')->find($id);
        if (empty($data['ijin_keluar_masuk'])) {
            return redirect()->back()->with('error','Ijin Keluar Masuk Tidak Ditemukan');
        }
        return view('backend.ijin_keluar_masuk.v2.validasi',$data);
    }

    public function b_validasi_simpan(Request $request,$id)
    {
        $data_ijin_keluar_masuk = $this->ijin_keluar_masuk->with('ijin_keluar_masuk_ttd')->find($id);
        if (empty($data_ijin_keluar_masuk)) {
            return response()->json([
                'success' => false,
                'message_title' => 'Gagal',
                'message_content' => 'Data Ijin Keluar Masuk Tidak Ditemukan'
            ]);
        }

        if ($request->signature_manager) {
            if (!empty($data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_manager)) {
                $explode_validasi_manager_bagian = explode('|',$data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_manager);
                $input['signature_manager'] = $explode_validasi_manager_bagian[0].'|'.$explode_validasi_manager_bagian[1].'|'.$request->signature_manager;
                $input['tgl_signature_manager'] = Carbon::now();
                // $data_ijin_keluar_masuk->update([
                //     'status' => 'Manager '.$request->status_validasi_manager
                // ]);
            }
        }

        if ($request->signature_personalia) {
            if (empty($data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_personalia)) {
                $input['signature_personalia'] = auth()->user()->name.'|'.auth()->user()->nik.'|'.$request->signature_personalia;
                $input['tgl_signature_personalia'] = Carbon::now();
                // $data_ijin_keluar_masuk->update([
                //     'status' => 'HRD '.$request->status_validasi_personalia
                // ]);
            }
        }

        if ($request->signature_kend_satpam) {
            if (empty($data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_kend_satpam)) {
                $input['signature_kend_satpam'] = auth()->user()->name.'|'.auth()->user()->nik.'|'.$request->signature_kend_satpam;
                $input['tgl_signature_kend_satpam'] = Carbon::now();
                // $data_ijin_keluar_masuk->update([
                //     'status' => 'Satpam '.$request->status_validasi_kend_satpam
                // ]);
            }
        }

        // dd($request->all());
        // dd($request->all());
        $update_ttd = $data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->update($input);
        if ($update_ttd) {
            if (!empty($data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_manager)) {
                $explode_status_validasi_manager_bagian = explode('|',$data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_manager);
                $status_manager = $explode_status_validasi_manager_bagian[2];
            }else{
                $status_manager = 'Waiting';
            }

            if (!empty($data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_personalia)) {
                $explode_status_validasi_personalia = explode('|',$data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_personalia);
                $status_personalia = $explode_status_validasi_personalia[2];
            }else{
                $status_personalia = 'Waiting';
            }

            if (!empty($data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_kend_satpam)) {
                $explode_status_validasi_kend_satpam = explode('|',$data_ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_kend_satpam);
                $status_satpam = $explode_status_validasi_kend_satpam[2];
            }else{
                $status_satpam = 'Waiting';
            }

            if ($status_manager == 'Approved' && $status_personalia == 'Approved' && $status_satpam == 'Approved') {

                if (env('NOTIF') == true) {
                    if (env('WA_STATUS') == true) {
                        $no_telp_user = sprintf((int)substr('628', 0, 3)).sprintf((int)substr($data_ijin_keluar_masuk->telepon->no_telp, 2, 13));

                        switch ($data_ijin_keluar_masuk->kategori_izin) {
                            case 'TL':
                                $kategori_izin = 'Terlambat';
                                break;

                            case 'KL':
                                $kategori_izin = 'Keluar Masuk';
                                break;

                            case 'PA':
                                $kategori_izin = 'Pulang Awal';
                                break;
                            default:
                                # code...
                                break;
                        }

                        $curl = curl_init();
                        curl_setopt_array($curl, [
                            CURLOPT_FRESH_CONNECT  => true,
                            CURLOPT_URL            => env('WA_URL').'/send-message',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_HEADER         => false,
                            // CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
                            CURLOPT_FAILONERROR    => false,
                            CURLOPT_POST           => true,
                            CURLOPT_POSTFIELDS     => http_build_query([
                                'api_key' => env('WA_API_KEY'),
                                'sender' => env('WA_SENDER'),
                                'number' => $no_telp_user,
                                'message' => 'Kepada Yth. *'.$data_ijin_keluar_masuk->nama.'*,'."\n".
                                            'Terimakasih telah melakukan pengisian Ijin Keluar Masuk di *Portal HRD*. Berikut detail pengajuan Ijin Absen :'."\n\n".
                                            'ID : '.$data_ijin_keluar_masuk->no.'-'.$data_ijin_keluar_masuk->created_at->format('Ymd')."\n".
                                            'NIK : '.$data_ijin_keluar_masuk->nik."\n".
                                            'Nama : '.$data_ijin_keluar_masuk->nama."\n".
                                            'Jabatan : '.$data_ijin_keluar_masuk->jabatan."\n".
                                            'Unit Kerja : '.$data_ijin_keluar_masuk->unit_kerja."\n".
                                            'Keperluan : '.$data_ijin_keluar_masuk->keperluan."\n".
                                            'Jenis Izin : '.$kategori_izin."\n".
                                            'Status : *Disetujui*'."\n\n".
                                            'Silahkan cek secara berkala di aplikasi Portal HRD untuk mendapatkan informasi lanjut. Terimakasih'."\n\n".
                                            'Hormat Kami,'."\n".
                                            'Team HRD PT Indonesian Tobacco Tbk.',
                            ]),
                            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
                        ]);

                        $response = curl_exec($curl);
                        $error = curl_error($curl);

                        curl_close($curl);

                        if (json_decode($response)->status == true) {
                            $data_ijin_keluar_masuk->update([
                                'status' => 'Approved'
                            ]);
                        }
                    }else{
                        Mail::to(empty($data_ijin_keluar_masuk->email) ? auth()->user()->email : $data_ijin_keluar_masuk->email )
                            ->send(new IjinKeluarMasukNotifV1(
                                'Konfirmasi Ijin Keluar Masuk',
                                $data_ijin_keluar_masuk->nama,
                                $data_ijin_keluar_masuk->no.'-'.$data_ijin_keluar_masuk->created_at->format('Ymd'),
                                $data_ijin_keluar_masuk->nama.' ('.$data_ijin_keluar_masuk->nik.')',
                                $data_ijin_keluar_masuk->jabatan,
                                $data_ijin_keluar_masuk->unit_kerja,
                                $data_ijin_keluar_masuk->kategori_keperluan,
                                $data_ijin_keluar_masuk->keperluan,
                                $data_ijin_keluar_masuk->kendaraan,
                                $data_ijin_keluar_masuk->kategori_izin,
                                $data_ijin_keluar_masuk->jam_kerja,
                                $data_ijin_keluar_masuk->jam_rencana_keluar == null ? "-" : $data_ijin_keluar_masuk->jam_rencana_keluar,
                                $data_ijin_keluar_masuk->jam_datang == null ? "-" : $data_ijin_keluar_masuk->jam_datang,
                                'Approved',
                                'HRD'
                        ));

                        $data_ijin_keluar_masuk->update([
                            'status' => 'Approved'
                        ]);
                    }
                }else{
                    $data_ijin_keluar_masuk->update([
                        'status' => 'Approved'
                    ]);
                }

            }elseif ($status_manager == 'Approved' && $status_personalia == 'Approved' && $status_satpam == 'Rejected') {

                if (env('NOTIF') == true) {
                    if (env('WA_STATUS') == true) {
                        $no_telp_user = sprintf((int)substr('628', 0, 3)).sprintf((int)substr($data_ijin_keluar_masuk->telepon->no_telp, 2, 13));

                        switch ($data_ijin_keluar_masuk->kategori_izin) {
                            case 'TL':
                                $kategori_izin = 'Terlambat';
                                break;

                            case 'KL':
                                $kategori_izin = 'Keluar Masuk';
                                break;

                            case 'PA':
                                $kategori_izin = 'Pulang Awal';
                                break;
                            default:
                                # code...
                                break;
                        }

                        switch ($data_ijin_keluar_masuk->status) {
                            case 'Waiting':
                                $status_keluar_masuk = 'Menunggu Verifikasi';
                                break;

                            case 'Rejected':
                                $status_keluar_masuk = 'Ditolak';
                                break;

                            case 'Approved':
                                $status_keluar_masuk = 'Disetujui';
                                break;

                            default:
                                # code...
                                break;
                        }

                        $curl = curl_init();
                        curl_setopt_array($curl, [
                            CURLOPT_FRESH_CONNECT  => true,
                            CURLOPT_URL            => env('WA_URL').'/send-message',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_HEADER         => false,
                            // CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
                            CURLOPT_FAILONERROR    => false,
                            CURLOPT_POST           => true,
                            CURLOPT_POSTFIELDS     => http_build_query([
                                'api_key' => env('WA_API_KEY'),
                                'sender' => env('WA_SENDER'),
                                'number' => $no_telp_user,
                                'message' => 'Kepada Yth. *'.$data_ijin_keluar_masuk->nama.'*,'."\n".
                                            'Terimakasih telah melakukan pengisian Ijin Keluar Masuk di *Portal HRD*. Berikut detail pengajuan Ijin Absen :'."\n\n".
                                            'ID : '.$data_ijin_keluar_masuk->no.'-'.$data_ijin_keluar_masuk->created_at->format('Ymd')."\n".
                                            'NIK : '.$data_ijin_keluar_masuk->nik."\n".
                                            'Nama : '.$data_ijin_keluar_masuk->nama."\n".
                                            'Jabatan : '.$data_ijin_keluar_masuk->jabatan."\n".
                                            'Unit Kerja : '.$data_ijin_keluar_masuk->unit_kerja."\n".
                                            'Keperluan : '.$data_ijin_keluar_masuk->keperluan."\n".
                                            'Jenis Izin : '.$kategori_izin."\n".
                                            'Status : *'.$status_keluar_masuk.'*'."\n\n".
                                            'Silahkan cek secara berkala di aplikasi Portal HRD untuk mendapatkan informasi lanjut. Terimakasih'."\n\n".
                                            'Hormat Kami,'."\n".
                                            'Team HRD PT Indonesian Tobacco Tbk.',
                            ]),
                            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
                        ]);

                        $response = curl_exec($curl);
                        $error = curl_error($curl);

                        curl_close($curl);

                        if (json_decode($response)->status == true) {
                            $data_ijin_keluar_masuk->update([
                                'status' => 'Rejected'
                            ]);
                        }
                    }else{
                        Mail::to(empty($data_ijin_keluar_masuk->email) ? auth()->user()->email : $data_ijin_keluar_masuk->email)
                            ->send(new IjinKeluarMasukNotifV1(
                                'Konfirmasi Ijin Keluar Masuk',
                                $data_ijin_keluar_masuk->nama,
                                $data_ijin_keluar_masuk->no.'-'.$data_ijin_keluar_masuk->created_at->format('Ymd'),
                                $data_ijin_keluar_masuk->nama.' ('.$data_ijin_keluar_masuk->nik.')',
                                $data_ijin_keluar_masuk->jabatan,
                                $data_ijin_keluar_masuk->unit_kerja,
                                $data_ijin_keluar_masuk->kategori_keperluan,
                                $data_ijin_keluar_masuk->keperluan,
                                $data_ijin_keluar_masuk->kendaraan,
                                $data_ijin_keluar_masuk->kategori_izin,
                                $data_ijin_keluar_masuk->jam_kerja,
                                $data_ijin_keluar_masuk->jam_rencana_keluar == null ? "-" : $data_ijin_keluar_masuk->jam_rencana_keluar,
                                $data_ijin_keluar_masuk->jam_datang == null ? "-" : $data_ijin_keluar_masuk->jam_datang,
                                'Rejected',
                                'HRD'
                        ));

                        $data_ijin_keluar_masuk->update([
                            'status' => 'Rejected'
                        ]);
                    }
                }else{
                    $data_ijin_keluar_masuk->update([
                        'status' => 'Rejected'
                    ]);
                }

            }elseif ($status_manager == 'Approved' && $status_personalia == 'Rejected') {

                if (env('NOTIF') == true) {
                    if (env('WA_STATUS') == true) {
                        $no_telp_user = sprintf((int)substr('628', 0, 3)).sprintf((int)substr($data_ijin_keluar_masuk->telepon->no_telp, 2, 13));

                        switch ($data_ijin_keluar_masuk->kategori_izin) {
                            case 'TL':
                                $kategori_izin = 'Terlambat';
                                break;

                            case 'KL':
                                $kategori_izin = 'Keluar Masuk';
                                break;

                            case 'PA':
                                $kategori_izin = 'Pulang Awal';
                                break;
                            default:
                                # code...
                                break;
                        }

                        switch ($data_ijin_keluar_masuk->status) {
                            case 'Waiting':
                                $status_keluar_masuk = 'Menunggu Verifikasi';
                                break;

                            case 'Rejected':
                                $status_keluar_masuk = 'Ditolak';
                                break;

                            case 'Approved':
                                $status_keluar_masuk = 'Disetujui';
                                break;

                            default:
                                # code...
                                break;
                        }

                        $curl = curl_init();
                        curl_setopt_array($curl, [
                            CURLOPT_FRESH_CONNECT  => true,
                            CURLOPT_URL            => env('WA_URL').'/send-message',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_HEADER         => false,
                            // CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
                            CURLOPT_FAILONERROR    => false,
                            CURLOPT_POST           => true,
                            CURLOPT_POSTFIELDS     => http_build_query([
                                'api_key' => env('WA_API_KEY'),
                                'sender' => env('WA_SENDER'),
                                'number' => $no_telp_user,
                                'message' => 'Kepada Yth. *'.$data_ijin_keluar_masuk->nama.'*,'."\n".
                                            'Terimakasih telah melakukan pengisian Ijin Keluar Masuk di *Portal HRD*. Berikut detail pengajuan Ijin Absen :'."\n\n".
                                            'ID : '.$data_ijin_keluar_masuk->no.'-'.$data_ijin_keluar_masuk->created_at->format('Ymd')."\n".
                                            'NIK : '.$data_ijin_keluar_masuk->nik."\n".
                                            'Nama : '.$data_ijin_keluar_masuk->nama."\n".
                                            'Jabatan : '.$data_ijin_keluar_masuk->jabatan."\n".
                                            'Unit Kerja : '.$data_ijin_keluar_masuk->unit_kerja."\n".
                                            'Keperluan : '.$data_ijin_keluar_masuk->keperluan."\n".
                                            'Jenis Izin : '.$kategori_izin."\n".
                                            'Status : *'.$status_keluar_masuk.'*'."\n\n".
                                            'Silahkan cek secara berkala di aplikasi Portal HRD untuk mendapatkan informasi lanjut. Terimakasih'."\n\n".
                                            'Hormat Kami,'."\n".
                                            'Team HRD PT Indonesian Tobacco Tbk.',
                            ]),
                            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
                        ]);

                        $response = curl_exec($curl);
                        $error = curl_error($curl);

                        curl_close($curl);

                        if (json_decode($response)->status == true) {
                            $data_ijin_keluar_masuk->update([
                                'status' => 'Rejected'
                            ]);
                        }
                    }else{
                        Mail::to(empty($data_ijin_keluar_masuk->email) ? auth()->user()->email : $data_ijin_keluar_masuk->email)
                            ->send(new IjinKeluarMasukNotifV1(
                                'Konfirmasi Ijin Keluar Masuk',
                                $data_ijin_keluar_masuk->nama,
                                $data_ijin_keluar_masuk->no.'-'.$data_ijin_keluar_masuk->created_at->format('Ymd'),
                                $data_ijin_keluar_masuk->nama.' ('.$data_ijin_keluar_masuk->nik.')',
                                $data_ijin_keluar_masuk->jabatan,
                                $data_ijin_keluar_masuk->unit_kerja,
                                $data_ijin_keluar_masuk->kategori_keperluan,
                                $data_ijin_keluar_masuk->keperluan,
                                $data_ijin_keluar_masuk->kendaraan,
                                $data_ijin_keluar_masuk->kategori_izin,
                                $data_ijin_keluar_masuk->jam_kerja,
                                $data_ijin_keluar_masuk->jam_rencana_keluar == null ? "-" : $data_ijin_keluar_masuk->jam_rencana_keluar,
                                $data_ijin_keluar_masuk->jam_datang == null ? "-" : $data_ijin_keluar_masuk->jam_datang,
                                'Rejected',
                                'HRD'
                        ));

                        $data_ijin_keluar_masuk->update([
                            'status' => 'Rejected'
                        ]);
                    }
                }else{
                    $data_ijin_keluar_masuk->update([
                        'status' => 'Rejected'
                    ]);
                }

            }elseif ($status_manager == 'Rejected') {

                if (env('NOTIF') == true) {
                    if (env('WA_STATUS') == true) {
                        $no_telp_user = sprintf((int)substr('628', 0, 3)).sprintf((int)substr($data_ijin_keluar_masuk->telepon->no_telp, 2, 13));

                        switch ($data_ijin_keluar_masuk->kategori_izin) {
                            case 'TL':
                                $kategori_izin = 'Terlambat';
                                break;

                            case 'KL':
                                $kategori_izin = 'Keluar Masuk';
                                break;

                            case 'PA':
                                $kategori_izin = 'Pulang Awal';
                                break;
                            default:
                                # code...
                                break;
                        }

                        switch ($data_ijin_keluar_masuk->status) {
                            case 'Waiting':
                                $status_keluar_masuk = 'Menunggu Verifikasi';
                                break;

                            case 'Rejected':
                                $status_keluar_masuk = 'Ditolak';
                                break;

                            case 'Approved':
                                $status_keluar_masuk = 'Disetujui';
                                break;

                            default:
                                # code...
                                break;
                        }

                        $curl = curl_init();
                        curl_setopt_array($curl, [
                            CURLOPT_FRESH_CONNECT  => true,
                            CURLOPT_URL            => env('WA_URL').'/send-message',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_HEADER         => false,
                            // CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
                            CURLOPT_FAILONERROR    => false,
                            CURLOPT_POST           => true,
                            CURLOPT_POSTFIELDS     => http_build_query([
                                'api_key' => env('WA_API_KEY'),
                                'sender' => env('WA_SENDER'),
                                'number' => $no_telp_user,
                                'message' => 'Kepada Yth. *'.$data_ijin_keluar_masuk->nama.'*,'."\n".
                                            'Terimakasih telah melakukan pengisian Ijin Keluar Masuk di *Portal HRD*. Berikut detail pengajuan Ijin Absen :'."\n\n".
                                            'ID : '.$data_ijin_keluar_masuk->no.'-'.$data_ijin_keluar_masuk->created_at->format('Ymd')."\n".
                                            'NIK : '.$data_ijin_keluar_masuk->nik."\n".
                                            'Nama : '.$data_ijin_keluar_masuk->nama."\n".
                                            'Jabatan : '.$data_ijin_keluar_masuk->jabatan."\n".
                                            'Unit Kerja : '.$data_ijin_keluar_masuk->unit_kerja."\n".
                                            'Keperluan : '.$data_ijin_keluar_masuk->keperluan."\n".
                                            'Jenis Izin : '.$kategori_izin."\n".
                                            'Status : *'.$status_keluar_masuk.'*'."\n\n".
                                            'Silahkan cek secara berkala di aplikasi Portal HRD untuk mendapatkan informasi lanjut. Terimakasih'."\n\n".
                                            'Hormat Kami,'."\n".
                                            'Team HRD PT Indonesian Tobacco Tbk.',
                            ]),
                            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
                        ]);

                        $response = curl_exec($curl);
                        $error = curl_error($curl);

                        curl_close($curl);

                        if (json_decode($response)->status == true) {
                            $data_ijin_keluar_masuk->update([
                                'status' => 'Rejected'
                            ]);
                        }
                    }else{
                        Mail::to(empty($data_ijin_keluar_masuk->email) ? auth()->user()->email : $data_ijin_keluar_masuk->email)
                            ->send(new IjinKeluarMasukNotifV1(
                                'Konfirmasi Ijin Keluar Masuk',
                                $data_ijin_keluar_masuk->nama,
                                $data_ijin_keluar_masuk->no.'-'.$data_ijin_keluar_masuk->created_at->format('Ymd'),
                                $data_ijin_keluar_masuk->nama.' ('.$data_ijin_keluar_masuk->nik.')',
                                $data_ijin_keluar_masuk->jabatan,
                                $data_ijin_keluar_masuk->unit_kerja,
                                $data_ijin_keluar_masuk->kategori_keperluan,
                                $data_ijin_keluar_masuk->keperluan,
                                $data_ijin_keluar_masuk->kendaraan,
                                $data_ijin_keluar_masuk->kategori_izin,
                                $data_ijin_keluar_masuk->jam_kerja,
                                $data_ijin_keluar_masuk->jam_rencana_keluar == null ? "-" : $data_ijin_keluar_masuk->jam_rencana_keluar,
                                $data_ijin_keluar_masuk->jam_datang == null ? "-" : $data_ijin_keluar_masuk->jam_datang,
                                'Rejected',
                                'HRD'
                        ));

                        $data_ijin_keluar_masuk->update([
                            'status' => 'Rejected'
                        ]);
                    }
                }else{
                    $data_ijin_keluar_masuk->update([
                        'status' => 'Rejected'
                    ]);
                }

            }

            $message_title="Berhasil !";
            $message_content="Verifikasi Ijin Keluar Masuk Berhasil Dibuat";
            $message_type="success";
            $message_succes = true;
        }

        return redirect(route('b_ijin_keluar_masuk'));

        $array_message = array(
            'success' => $message_succes,
            'message_title' => $message_title,
            'message_content' => $message_content,
            'message_type' => $message_type,
        );
        return response()->json($array_message);
    }

    public function cetak_surat($id)
    {
        $data['ijin_keluar_masuk'] = $this->ijin_keluar_masuk->find($id);

        if (empty($data['ijin_keluar_masuk'])) {
            return redirect()->back()->with('error','Ijin Keluar Masuk Tidak Ditemukan');
        }

        $customPaper = array(0,0,812.5,415.7);
        $pdf = PDF::loadView('backend.ijin_keluar_masuk.cetak_surat',$data);
        $pdf->setPaper($customPaper);
        // $pdf->setEncryption($data['ijin_keluar_masuk']['nik'],$data['ijin_keluar_masuk']['nik'], ['print', 'modify', 'copy', 'add']);
        return $pdf->stream($data['ijin_keluar_masuk']->nama.' ('.$data['ijin_keluar_masuk']->nik.')'.' '.$data['ijin_keluar_masuk']->no.'-'.$data['ijin_keluar_masuk']->created_at->format('Ymd').'.pdf');
    }
}
