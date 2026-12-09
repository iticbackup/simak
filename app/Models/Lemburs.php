<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lemburs extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection= 'portal_office';
    protected $primaryKey = 'id';
    public $table = 'lemburs';

    public $incrementing = false;

    protected $guarded = [

    ];

    // public function lemburDetail()
    // {
    //     return $this->belongsTo(\App\Models\LemburDetail::class, 'id', 'lembur_id');
    // }

    // public function lemburDetailTotalJam()
    // {
    //     $relation = $this->hasMany(\App\Models\LemburDetail::class, 'lembur_id', 'id');

    //     if ($tanggal) {
    //         $relation->whereDate('tanggal_lembur', $tanggal);
    //     }

    //     return $relation;

    //     // return $this->hasMany(\App\Models\LemburDetail::class, 'lembur_id', 'id');
    // }

    public function listGroupDepartemenBiodataKaryawan()
    {
        return $this->hasMany(\App\Models\BiodataKaryawan::class)->whereIn('status_karyawan',['A','K']);
    }

}
