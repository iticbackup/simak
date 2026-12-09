<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HrgaBiodataKaryawan extends Model
{
    use HasFactory, SoftDeletes;
    protected $connection= 'hrga';
    protected $primaryKey = 'nik';
    public $table = 'hrga_biodata_karyawan_new';
    // protected $dates = ['deleted_at'];

    public $incrementing = false;

    public $fillable = [
        'id',
        // 'no_urut_level',
        // 'no_urut_departemen',
        'nik',
        'no_npwp',
        'no_telepon',
        'no_bpjs_ketenagakerjaan',
        'no_bpjs_kesehatan',
        'no_rekening_mandiri',
        'no_rekening_bws',
        'no_rekening_bca',
        'departemen_dept',
        'departemen_bagian',
        // 'departemen_jml',
        'departemen_level',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'kecamatan',
        'kelurahan',
        'kab_kota',
        'provinsi',
        'jenis_kelamin',
        'status_keluarga',
        'golongan_darah',
        'pendidikan',
        'email',
        'kunci_loker',
        'sim_kendaraan',
        'foto_karyawan',
        'status_karyawan',
        'tanggal_resign',
    ];
}
