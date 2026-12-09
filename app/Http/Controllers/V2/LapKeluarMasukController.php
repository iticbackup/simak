<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\IjinKeluarMasukPeriod;

use \Carbon\Carbon;
use \Carbon\CarbonPeriod;

class LapKeluarMasukController extends Controller
{
    function __construct(
        IjinKeluarMasukPeriod $ijinKeluarMasukPeriod
    ){
        $this->ijinKeluarMasukPeriod = $ijinKeluarMasukPeriod;
    }

    public function index()
    {
        if (auth()->user()->no_telp == null || auth()->user()->email == null) {
            return redirect()->route('profile.setting');
        }

        if (auth()->user()->hasRole(['Administrator', 'HRGA Admin'])) {
            $data['ijinKeluarMasuks'] = $this->ijinKeluarMasukPeriod->orderBy('created_at','desc')->get();
            return view('backend.v2.laporan.keluarMasuk.index',$data);
        }
    }
}
