<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PresensiStatus extends Model
{
    use HasFactory;
    protected $connection= 'presensi';

    public $table = 'att_status';

    protected $guarded = [

    ];
}
