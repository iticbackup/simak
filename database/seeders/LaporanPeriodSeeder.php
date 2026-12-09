<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

use App\Jobs\DownloadRekapLemburJob;

use App\Models\LemburPeriod;
use App\Models\AbsenPeriod;

use \Carbon\Carbon;
use \Carbon\CarbonPeriod;

class LaporanPeriodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $cekAbsenPeriod = AbsenPeriod::whereMonth('created_at',Carbon::now()->format('m'))
                                    ->whereYear('created_at',Carbon::now()->format('Y'))
                                    ->first();

                                    // return $cekAbsenPeriod;

        if (empty($cekAbsenPeriod)) {
            AbsenPeriod::create([
                'id' => Str::uuid()->toString(),
                'tanggal_mulai' => Carbon::now()->startOfMonth()->format('Y-m-d'),
                'tanggal_berakhir' => Carbon::now()->endOfMonth()->format('Y-m-d'),
                'status' => 'Open'
            ]);
        }

        $cekLemburPeriod = LemburPeriod::whereMonth('created_at',Carbon::now()->format('m'))
                                    ->whereYear('created_at',Carbon::now()->format('Y'))
                                    ->first();

        if (empty($cekLemburPeriod)) {
            LemburPeriod::create([
                'id' => Str::uuid()->toString(),
                'tanggal_mulai' => Carbon::create(date('Y'),date('m'),26)->startOfDay()->format('Y-m-d'),
                'tanggal_berakhir' => Carbon::create(date('Y'),date('m'),25)->addMonth()->endOfDay()->format('Y-m-d'),
                'status' => 'Open'
            ]);
        }

        dispatch(new DownloadRekapLemburJob());
    }
}
