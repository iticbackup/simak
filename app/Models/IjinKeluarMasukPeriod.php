<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IjinKeluarMasukPeriod extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection= 'portal_office';
    protected $primaryKey = 'id';
    public $table = 'ijin_keluar_masuk_period';

    public $incrementing = false;

    protected $guarded = [

    ];

}
