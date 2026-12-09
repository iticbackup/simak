<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLembursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('portal_office')->create('lemburs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode_lembur');
            $table->string('nik');
            $table->string('nama');
            $table->string('email');
            $table->string('jabatan',100);
            $table->string('unit_kerja',100);
            $table->string('persetujuan_lembur');
            $table->dateTime('tgl_persetujuan_lembur')->nullable();
            $table->date('tanggal_lembur');
            $table->time('jam_mulai')->nullable();
            $table->time('jam_berakhir')->nullable();
            $table->string('kategori_hari_lembur')->nullable();
            $table->text('deskripsi_lembur');
            $table->text('syarat_ketentuan');
            $table->string('status');
            $table->timestamps();
            $table->softDeletes();
        });

        // Schema::connection('portal_office')->create('lembur_details', function (Blueprint $table) {
        //     $table->uuid('id')->primary();
        //     $table->uuid('lembur_id');
        //     $table->date('tanggal_lembur');
        //     $table->time('jam_mulai')->nullable();
        //     $table->time('jam_berakhir')->nullable();
        //     $table->string('kategori_hari_lembur')->nullable();
        //     $table->text('deskripsi_lembur');
        //     $table->text('syarat_ketentuan');
        //     $table->timestamps();
        //     $table->softDeletes();
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('portal_office')->dropIfExists('lemburs');
        // Schema::connection('portal_office')->dropIfExists('lembur_details');
    }
}
