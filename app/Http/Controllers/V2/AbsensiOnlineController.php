<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AbsenOnline;

use \Carbon\Carbon;
use DB;

class AbsensiOnlineController extends Controller
{
    function __construct(
        AbsenOnline $absenOnline
    ){
        $this->absenOnline = $absenOnline;
    }

    public function data()
    {
        $today = now()->toDateString();
        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth = now()->endOfMonth()->toDateString();

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $records = $this->absenOnline->query()
                ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
                ->orderByDesc('tanggal')
                ->get();
        }else{
            $pin = auth()->user()->biodata_karyawan->pin;
            $records = $this->absenOnline->query()
                ->where('pin', $pin)
                ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
                ->orderByDesc('tanggal')
                ->get();
        }

        $serialized = $records->map(fn (AbsenOnline $record) => $this->serializeRecord($record));
        $todayRecord = $serialized->firstWhere('rawDate', $today);

        return response()->json([
            'records' => $serialized->values(),
            'today' => $todayRecord,
            'stats' => [
                'hadir' => $records->whereIn('status', ['Tepat Waktu', 'Terlambat'])->count(),
                'izin' => $records->where('status', 'Izin / Sakit')->count(),
            ],
            'serverDate' => $today,
        ]);
    }

    public function checkIn(Request $request)
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:WFO,WFH,Dinas Luar'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'lokasi' => ['nullable', 'string', 'max:255'],
        ]);

        $pin = auth()->user()->biodata_karyawan->pin;
        $now = now();
        $tanggal = $now->toDateString();
        $status = $now->format('H:i:s') > '08:15:00' ? 'Terlambat' : 'Tepat Waktu';

        $record = DB::transaction(function () use ($pin, $tanggal, $now, $status, $validated) {
            $existing = $this->absenOnline->query()
                ->where('pin', $pin)
                ->whereDate('tanggal', $tanggal)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return null;
            }

            return $this->absenOnline->create([
                'tanggal' => $tanggal,
                'jam_masuk' => $now->format('H:i:s'),
                'jam_pulang' => null,
                'pin' => $pin,
                'mode' => $validated['mode'],
                'status' => $status,
                'catatan' => $validated['catatan'] ?? null,
                'lokasi_masuk' => $validated['lokasi'] ?? null,
                'lokasi_pulang' => null,
            ]);
        });

        if (!$record) {
            return response()->json([
                'message' => 'Anda sudah melakukan presensi masuk hari ini.',
            ], 409);
        }

        return response()->json([
            'message' => 'Presensi masuk berhasil dicatat.',
            'record' => $this->serializeRecord($record),
        ], 201);
    }

    public function checkOut(Request $request)
    {
        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:2000'],
            'lokasi' => ['nullable', 'string', 'max:255'],
        ]);

        $pin = auth()->user()->biodata_karyawan->pin;
        $now = now();
        $tanggal = $now->toDateString();

        $result = DB::transaction(function () use ($pin, $tanggal, $now, $validated) {
            $record = $this->absenOnline->query()
                ->where('pin', $pin)
                ->whereDate('tanggal', $tanggal)
                ->lockForUpdate()
                ->first();

            if (!$record) {
                return ['error' => 'Anda belum melakukan presensi masuk hari ini.', 'code' => 404];
            }

            if ($record->jam_pulang) {
                return ['error' => 'Anda sudah melakukan presensi pulang hari ini.', 'code' => 409];
            }

            $record->jam_pulang = $now->format('H:i:s');
            $record->lokasi_pulang = $validated['lokasi'] ?? null;

            $catatanPulang = trim((string) ($validated['catatan'] ?? ''));
            if ($catatanPulang !== '') {
                $record->catatan = trim(implode(' | ', array_filter([
                    $record->catatan,
                    'Catatan pulang: ' . $catatanPulang,
                ])));
            }

            $record->save();

            return ['record' => $record];
        });

        if (isset($result['error'])) {
            return response()->json(['message' => $result['error']], $result['code']);
        }

        return response()->json([
            'message' => 'Presensi pulang berhasil dicatat.',
            'record' => $this->serializeRecord($result['record']),
        ]);
    }

    private function serializeRecord(AbsenOnline $record)
    {
        $tanggal = $record->tanggal instanceof Carbon
            ? $record->tanggal
            : Carbon::parse($record->tanggal);

        $lokasiParts = [];
        if ($record->lokasi_masuk) {
            $lokasiParts[] = 'Masuk: ' . $record->lokasi_masuk;
        }
        if ($record->lokasi_pulang) {
            $lokasiParts[] = 'Pulang: ' . $record->lokasi_pulang;
        }

        return [
            'id' => $record->id,
            'dateStr' => $tanggal->locale('id')->translatedFormat('l, j F Y'),
            'rawDate' => $tanggal->format('Y-m-d'),
            'mode' => $record->mode,
            'checkIn' => $record->jam_masuk ? substr((string) $record->jam_masuk, 0, 8) : '-',
            'checkOut' => $record->jam_pulang ? substr((string) $record->jam_pulang, 0, 8) : '-',
            'status' => $record->status,
            'note' => $record->catatan ?: '-',
            'location' => $lokasiParts ? implode(' | ', $lokasiParts) : 'Lokasi tidak direkam',
        ];
    }
}
