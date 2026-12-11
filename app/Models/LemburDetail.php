<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LemburDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection= 'simak';
    protected $primaryKey = 'id';
    public $table = 'lembur_details';

    public $incrementing = false;

    protected $guarded = [

    ];
}
