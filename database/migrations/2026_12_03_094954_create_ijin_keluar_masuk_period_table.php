<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIjinKeluarMasukPeriodTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('portal_office')->create('ijin_keluar_masuk_period', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('tanggal_mulai');
            $table->date('tanggal_berakhir');
            $table->enum('status',['Open','Close']);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('portal_office')->dropIfExists('ijin_keluar_masuk_period');
    }
}
