<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AbsenPeriod;
use App\Models\BiodataKaryawan;
use App\Models\PresensiInfo;
use App\Models\PresensiStatus;

use \Carbon\Carbon;
use \Carbon\CarbonPeriod;

use DB;
use Validator;

class PresensiKaryawanController extends Controller
{
    function __construct(
        AbsenPeriod $absenPeriod,
        PresensiInfo $presensiInfo,
        PresensiStatus $presensiStatus,
        BiodataKaryawan $biodata_karyawan
    ){
        $this->absenPeriod = $absenPeriod;
        $this->presensiInfo = $presensiInfo;
        $this->presensiStatus = $presensiStatus;
        $this->biodata_karyawan = $biodata_karyawan;

        $this->middleware('permission:presensi-list', ['only' => ['index']]);

    }

    public function index()
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            // Ambil bulan dari query string: ?bulan=2026-12
            // Jika tidak diisi / format salah, gunakan bulan berjalan.
            $bulan = request()->query('bulan');

            if (!is_string($bulan) || !preg_match('/^\\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
                $bulan = Carbon::now()->format('Y-m');
            }

            $periode = Carbon::createFromFormat('Y-m-d', $bulan . '-01') ?: Carbon::now();

            // Rentang satu bulan penuh.
            $tanggalAwal = $periode->copy()->startOfMonth()->startOfDay();
            $tanggalBerakhir = $periode->copy()->endOfMonth()->endOfDay();

            $data['tanggalAwal'] = $tanggalAwal;
            $data['tanggalBerakhir'] = $tanggalBerakhir;
            $data['periodeBulan'] = $periode->format('Y-m');

            // CarbonPeriod menghasilkan setiap tanggal dari awal sampai akhir bulan.
            $data['periods'] = CarbonPeriod::create(
                $tanggalAwal->copy()->startOfDay(),
                '1 day',
                $tanggalBerakhir->copy()->startOfDay()
            );

            $data['biodataKaryawans'] = $this->biodata_karyawan
                ->newQuery()
                // `nik` wajib ikut di-select apabila relasi memakai nik sebagai local key.
                // Nama kolom asli dipertahankan karena Blade membaca nama/departemen_dept.
                ->select([
                    'id',
                    'nik',
                    'pin',
                    'nama',
                    'departemen_dept',
                ])
                ->with([
                    'newAbsenKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                        $query->whereBetween('created_at', [
                            $tanggalAwal,
                            $tanggalBerakhir,
                        ])->orderBy('created_at', 'asc');
                    },
                    'newFinProKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                        $query->whereBetween('scan_date', [
                            $tanggalAwal,
                            $tanggalBerakhir,
                        ])->orderBy('scan_date', 'asc');
                    },
                    'newPresensiKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                        $query->whereBetween('scan_date', [
                            $tanggalAwal,
                            $tanggalBerakhir,
                        ])->orderBy('scan_date', 'asc');
                    },
                ])
                // ->where('id_posisi', '<=', 11)
                ->whereIn('status_karyawan', ['A', 'K'])
                ->orderBy('departemen_dept', 'asc')
                ->get();

                // dd($data);

            return view('backend.v2.presensi.index',$data);
        }else{
            // Ambil bulan dari query string: ?bulan=2026-12
            // Jika tidak diisi / format salah, gunakan bulan berjalan.
            $bulan = request()->query('bulan');

            if (!is_string($bulan) || !preg_match('/^\\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
                $bulan = Carbon::now()->format('Y-m');
            }

            $periode = Carbon::createFromFormat('Y-m-d', $bulan . '-01') ?: Carbon::now();

            // Rentang satu bulan penuh.
            $tanggalAwal = $periode->copy()->startOfMonth()->startOfDay();
            $tanggalBerakhir = $periode->copy()->endOfMonth()->endOfDay();

            $data['tanggalAwal'] = $tanggalAwal;
            $data['tanggalBerakhir'] = $tanggalBerakhir;
            $data['periodeBulan'] = $periode->format('Y-m');

            // CarbonPeriod menghasilkan setiap tanggal dari awal sampai akhir bulan.
            $data['periods'] = CarbonPeriod::create(
                $tanggalAwal->copy()->startOfDay(),
                '1 day',
                $tanggalBerakhir->copy()->startOfDay()
            );

            $data['biodataKaryawans'] = $this->biodata_karyawan
                ->newQuery()
                // `nik` wajib ikut di-select apabila relasi memakai nik sebagai local key.
                // Nama kolom asli dipertahankan karena Blade membaca nama/departemen_dept.
                ->select([
                    'id',
                    'nik',
                    'pin',
                    'nama',
                    'departemen_dept',
                ])
                ->with([
                    'newAbsenKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                        $query->whereBetween('created_at', [
                            $tanggalAwal,
                            $tanggalBerakhir,
                        ])->orderBy('created_at', 'asc');
                    },
                    'newFinProKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                        $query->whereBetween('scan_date', [
                            $tanggalAwal,
                            $tanggalBerakhir,
                        ])->orderBy('scan_date', 'asc');
                    },
                    'newPresensiKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                        $query->whereBetween('scan_date', [
                            $tanggalAwal,
                            $tanggalBerakhir,
                        ])->orderBy('scan_date', 'asc');
                    },
                ])
                // ->where('id_posisi', '<=', 11)
                ->where('nik',auth()->user()->nik)
                ->whereIn('status_karyawan', ['A', 'K'])
                ->orderBy('departemen_dept', 'asc')
                ->get();

                // dd($data);

            return view('backend.v2.presensi.index',$data);
        }
    }

    public function data_karyawan()
    {
        $biodata_karyawan = $this->biodata_karyawan->where('status_karyawan','!=','R')->get();
        return $biodata_karyawan;
    }

    public function create()
    {
        $biodata_karyawans = $this->biodata_karyawan->where('status_karyawan','!=','R')->get();
        $status_absensis = $this->presensiStatus->get();

        return view('backend.v2.presensi.create',compact('biodata_karyawans','status_absensis'));
    }

    public function simpan(Request $request)
    {
        $rules = [
            'nik'                => 'required',
            'tanggal'            => 'required|date',
            'waktu_datang_jam'   => 'required',
            'waktu_datang_menit' => 'required',
            'status'             => 'required',
            'keterangan'         => 'required',
        ];

        $messages = [
            'nik.required'                => 'NIK Karyawan wajib diisi (silakan cari dan pilih karyawan terlebih dahulu).',
            'tanggal.required'            => 'Tanggal Ijin wajib diisi.',
            'waktu_datang_jam.required'   => 'Jam Datang / Ijin wajib dipilih.',
            'waktu_datang_menit.required' => 'Menit Datang / Ijin wajib dipilih.',
            'status.required'             => 'Status Kehadiran wajib dipilih.',
            'keterangan.required'         => 'Keterangan wajib diisi.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()->with('errors',$validator->errors()->all());
            // return response()->json([
            //     'success' => false,
            //     'error'   => $validator->errors()->all()
            // ]);
        }

        try {
            $biodata_karyawan = $this->biodata_karyawan->select('pin')->where('nik', $request->nik)->first();

            if (!$biodata_karyawan) {
                return response()->json([
                    'success' => false,
                    'error'   => ['Data PIN karyawan tidak ditemukan untuk NIK tersebut.']
                ]);
            }

            $norut = $this->presensiInfo->max('att_rec') ?? 0;

            $penyesuaian_jam_masuk = (!empty($request->jam_masuk_jam) && !empty($request->jam_masuk_menit))
                ? $request->jam_masuk_jam . ':' . $request->jam_masuk_menit
                : null;

            $penyesuaian_jam_istirahat = (!empty($request->jam_istirahat_jam) && !empty($request->jam_istirahat_menit))
                ? $request->jam_istirahat_jam . ':' . $request->jam_istirahat_menit
                : null;

            $penyesuaian_jam_pulang = (!empty($request->jam_pulang_jam) && !empty($request->jam_pulang_menit))
                ? $request->jam_pulang_jam . ':' . $request->jam_pulang_menit
                : null;

            $input = [
                'att_id'     => Carbon::now()->format('Y') . ($norut + 1),
                'scan_date'  => $request->tanggal . ' ' . $request->waktu_datang_jam . ':' . $request->waktu_datang_menit . ':00',
                'pin'        => $biodata_karyawan->pin,
                'inoutmode'  => 1,
                'status'     => $request->status,
                'keterangan' => $request->keterangan . '@' . $penyesuaian_jam_masuk . '@' . $penyesuaian_jam_istirahat . '@' . $penyesuaian_jam_pulang,
            ];

            $presensi_info = $this->presensiInfo->create($input);

            if ($presensi_info) {
                return response()->json([
                    'success'         => true,
                    'message_title'   => 'Berhasil !',
                    'message_content' => 'Presensi Ijin / Terlambat Berhasil Dibuat',
                    'message_type'    => 'success',
                ]);
            }

            return response()->json([
                'success'         => false,
                'message_title'   => 'Gagal !',
                'message_content' => 'Presensi Ijin / Terlambat Gagal Dibuat',
                'message_type'    => 'error',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error'   => ['Terjadi kesalahan sistem: ' . $e->getMessage()]
            ]);
        }
    }
}
