<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinProAttLog extends Model
{
    use HasFactory;
    protected $connection= 'fin_pro';

    public $table = 'att_log';

    protected $guarded = [

    ];
}
