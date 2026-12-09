<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BiodataKaryawan; // Sesuaikan namespace model karyawan Anda
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            // Ambil parameter ?bulan=YYYY-MM atau default ke bulan berjalan (WIB)
            $bulanInput = $request->query('bulan', now('Asia/Jakarta')->format('Y-m'));

            try {
                $tanggalAwal = Carbon::createFromFormat('Y-m', $bulanInput, 'Asia/Jakarta')->startOfMonth();
            } catch (\Exception $e) {
                $tanggalAwal = now('Asia/Jakarta')->startOfMonth();
            }

            $tanggalBerakhir = $tanggalAwal->copy()->endOfMonth();
            $periods = CarbonPeriod::create($tanggalAwal, $tanggalBerakhir);

            // Eager loading relasi FinPro, Presensi, dan Izin hanya pada rentang bulan terpilih
            // Pastikan kolom 'pin' ikut di-select agar relasi Eloquent tidak terputus
            $biodataKaryawans = BiodataKaryawan::query()
                ->select([
                    'id',
                    'pin',
                    'nik',
                    'nama',
                    'departemen_dept',
                    // Tambahkan kolom jabatan jika ada, misal: 'jabatan_nama'
                ])
                ->with([
                    'newFinProKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                        $query->whereBetween('scan_date', [
                            $tanggalAwal->copy()->startOfDay(),
                            $tanggalBerakhir->copy()->endOfDay(),
                        ]);
                    },
                    'newPresensiKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                        $query->whereBetween('scan_date', [
                            $tanggalAwal->copy()->startOfDay(),
                            $tanggalBerakhir->copy()->endOfDay(),
                        ]);
                    },
                    'newAbsenKaryawans' => function ($query) use ($tanggalAwal, $tanggalBerakhir) {
                        $query->whereBetween('created_at', [
                            $tanggalAwal->copy()->startOfDay(),
                            $tanggalBerakhir->copy()->endOfDay(),
                        ]);
                    },
                ])
                ->whereIn('status_karyawan',['A','K'])
                ->orderBy('nama')
                ->get();


            return view('backend.v2.dashboardAdmin',compact(
                'biodataKaryawans',
                'periods',
                'tanggalAwal',
                'tanggalBerakhir'
            ));
        }else{
            return view('backend.v2.dashboard');
        }
    }
}
