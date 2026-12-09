<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AbsenOnline extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection= 'portal_office';
    public $table = 'absensi_online';
    protected $dates = ['deleted_at'];

    protected $guarded = [

    ];

}
