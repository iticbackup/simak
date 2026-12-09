<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LemburExport implements FromView, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $lemburs;
    protected array $filters;

    // public function __construct($lemburs, array $filters = [])
    // {
    //     $this->lemburs = $lemburs;
    //     $this->filters = $filters;
    // }
    public function __construct($lemburs)
    {
        $this->lemburs = $lemburs;
    }

    // public function collection()
    // {
    //     //
    // }

    public function view(): View
    {
        // return view('backend.lemburs.v2.rekapExcel', [
        //     'lemburs' => $this->lemburs,
        //     'filters' => $this->filters,
        // ]);
        return view('backend.lemburs.v2.rekapExcel', $this->lemburs);
    }
}
