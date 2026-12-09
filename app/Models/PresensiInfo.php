<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PresensiInfo extends Model
{
    use HasFactory;
    protected $connection= 'presensi';

    public $table = 'att_presensi_info';
    public $timestamps = false;

    protected $guarded = [

    ];

    public function statusAbsensi()
    {
        return $this->belongsTo(\App\Models\PresensiStatus::class, 'status','id');
    }
}
