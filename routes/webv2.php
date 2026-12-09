<?php

use Illuminate\Support\Facades\Route;

Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => true,
]);

Route::domain(parse_url(env('APP_URL'), PHP_URL_HOST))->group(function () {
    Route::get('/', function(){
        return redirect(route('login'));
    })->name('frontend');

    Route::group(['middleware' => 'auth'], function () {
        Route::get('home', [App\Http\Controllers\V2\DashboardController::class, 'index'])->name('home')->middleware('verified');
        Route::controller(App\Http\Controllers\V2\AbsensiOnlineController::class)->group(function () {
            Route::prefix('absenOnline')->group(function () {
                Route::get('data', 'data')->name('b_absenOnline.data')->middleware('verified');
                Route::post('masuk', 'checkIn')->name('b_absenOnline.masuk')->middleware('verified');
                Route::post('pulang', 'checkOut')->name('b_absenOnline.pulang')->middleware('verified');
            });
        });
        Route::controller(App\Http\Controllers\V2\PresensiKaryawanController::class)->group(function () {
            Route::prefix('presensi')->group(function () {
                Route::get('/', 'index')->name('b_presensiKaryawan')->middleware('verified');
                Route::get('create', 'create')->name('b_presensiKaryawan.create')->middleware('verified');
                Route::get('data_karyawan', 'data_karyawan')->name('b_presensiKaryawan.data_karyawan');
                Route::post('simpan', 'simpan')->name('b_presensiKaryawan.simpan')->middleware('verified');
            });
        });
        Route::controller(App\Http\Controllers\V2\IjinKeluarMasukController::class)->group(function () {
            Route::prefix('ijin_keluar_masuk_period')->group(function () {
                Route::get('/', 'b_ijinKeluarMasukPeriod')->name('b_ijinKeluarMasukPeriod')->middleware('verified');
                Route::post('simpanPeriod', 'b_ijinKeluarMasukPeriodSimpan')->name('b_ijinKeluarMasukPeriod.periodSimpan')->middleware('verified');
                Route::post('simpanStatusPeriod', 'b_ijinKeluarMasukPeriodStatus')->name('b_ijinKeluarMasukPeriod.statusPeriodSimpan')->middleware('verified');
                Route::get('{tanggalAwal}/{tanggalBerakhir}', 'b_ijinKeluarMasukPeriodDetail')->name('b_ijinKeluarMasukPeriod.detail')->middleware('verified');
            });
            Route::prefix('ijin_keluar_masuk')->group(function () {
                Route::get('/', 'index')->name('b_ijin_keluar_masuk')->middleware('verified');
                Route::get('create', 'b_create')->name('b_ijin_keluar_masuk.create')->middleware('verified');
                Route::post('simpan', 'b_store')->name('b_ijin_keluar_masuk.simpan')->middleware('verified');
                Route::post('input_jam_datang/update', 'b_input_jam_datang_update')->name('b_ijin_keluar_masuk.b_input_jam_datang_update')->middleware('verified');
                Route::get('download_rekap', 'b_download_rekap')->name('b_ijin_keluar_masuk.b_download_rekap')->middleware('verified');
                Route::get('download_rekap_karyawan', 'b_download_rekap_karyawan')->name('b_ijin_keluar_masuk.b_download_rekap_karyawan')->middleware('verified');
                Route::get('{id}', 'b_detail')->name('b_ijin_keluar_masuk.detail')->middleware('verified');
                Route::get('{id}/resend_mail', 'b_resend_mail')->name('b_ijin_keluar_masuk.b_resend_mail')->middleware('verified');
                Route::get('{id}/input_jam_datang', 'b_input_jam_datang')->name('b_ijin_keluar_masuk.b_input_jam_datang')->middleware('verified');
                Route::get('{id}/validasi', 'b_validasi')->name('b_ijin_keluar_masuk.b_validasi')->middleware('verified');
                Route::post('{id}/validasi/simpan', 'b_validasi_simpan')->name('b_ijin_keluar_masuk.b_validasi_simpan')->middleware('verified');
                Route::get('{id}/cetak_surat', 'cetak_surat')->name('b_ijin_keluar_masuk.cetak_surat')->middleware('verified');
            });
        });

        Route::controller(App\Http\Controllers\V2\IjinAbsenController::class)->group(function () {
            Route::prefix('ijin_absen_period')->group(function () {
                Route::get('/', 'b_ijinAbsenPeriod')->name('b_ijinAbsenPeriod')->middleware('verified');
                Route::post('simpanPeriod', 'b_ijinAbsenPeriodSimpan')->name('b_ijinAbsenPeriod.periodSimpan')->middleware('verified');
                Route::post('simpanStatusPeriod', 'b_ijinAbsenPeriodStatus')->name('b_ijinAbsenPeriod.statusPeriodSimpan')->middleware('verified');
                Route::get('{tanggalAwal}/{tanggalBerakhir}', 'b_ijinAbsenPeriodDetail')->name('b_ijinAbsenPeriod.detail')->middleware('verified');
            });
            Route::prefix('ijin_absen')->group(function () {
                Route::get('/', 'b_index')->name('b_ijin_absen')->middleware('verified');
                Route::get('create', 'b_create')->name('b_ijin_absen.create')->middleware('verified');
                Route::post('simpan', 'b_store')->name('b_ijin_absen.simpan')->middleware('verified');
                Route::get('{id}', 'b_detail')->name('b_ijin_absen.detail')->middleware('verified');
                Route::get('{id}/validasi', 'b_validasi')->name('b_ijin_absen.validasi')->middleware('verified');
                Route::post('{id}/validasi/simpan', 'b_validasi_simpan')->name('b_ijin_absen.b_validasi_simpan')->middleware('verified');
            });
        });

        Route::controller(App\Http\Controllers\V2\LemburController::class)->group(function () {
            Route::prefix('lembur_period')->group(function () {
                Route::get('/', 'b_lemburPeriod')->name('b_lemburPeriod')->middleware('verified');
                Route::post('simpanPeriod', 'b_lemburPeriodSimpan')->name('b_lemburPeriod.periodSimpan')->middleware('verified');
                Route::post('simpanStatusPeriod', 'b_lemburPeriodStatus')->name('b_lemburPeriod.statusPeriodSimpan')->middleware('verified');
                Route::get('{tanggalAwal}/{tanggalBerakhir}', 'b_lemburPeriodDetail')->name('b_lemburPeriod.detail')->middleware('verified');
            });
            Route::prefix('lemburs')->group(function () {
                Route::get('/', 'b_index')->name('b_lembur')->middleware('verified');
                Route::get('create', 'b_create')->name('b_lembur.create')->middleware('verified');
                Route::post('simpan', 'b_store')->name('b_lembur.simpan')->middleware('verified');
                Route::post('validasi', 'b_validasi')->name('b_lembur.validasi')->middleware('verified');
                Route::get('rekapExcel/{tanggalAwal}/{tanggalBerakhir}', 'rekapLemburExcel')->name('b_lembur.rekapLemburExcel')->middleware('verified');
            });
        });

        Route::prefix('laporan')->group(function () {
            Route::controller(App\Http\Controllers\V2\LapKeluarMasukController::class)->group(function () {
                Route::prefix('keluar_masuk')->group(function () {
                    Route::get('/', 'index')->name('b_lap.keluar_masuk')->middleware('verified');
                });
            });
            Route::controller(App\Http\Controllers\V2\LapAbsenController::class)->group(function () {
                Route::prefix('absen')->group(function () {
                    Route::get('/', 'index')->name('b_lap.absen')->middleware('verified');
                    Route::get('{tanggalAwal}/{tanggalBerakhir}/aktif/download', 'downloadRekapAbsenAktif')->name('b_lap.absen.downloadRekapAbsenAktif')->middleware('verified');
                    Route::get('{tanggalAwal}/{tanggalBerakhir}/nonaktif/download', 'downloadRekapAbsenNonAktif')->name('b_lap.absen.downloadRekapAbsenNonAktif')->middleware('verified');
                });
            });
            Route::controller(App\Http\Controllers\V2\LapLemburController::class)->group(function () {
                Route::prefix('lembur')->group(function () {
                    Route::get('/', 'index')->name('b_lap.lembur')->middleware('verified');
                    Route::get('{tanggalAwal}/{tanggalBerakhir}/staff', 'downloadRekapLemburStaff')->name('b_lap.lembur.downloadRekapLemburStaff')->middleware('verified');
                    Route::get('{tanggalAwal}/{tanggalBerakhir}/operator', 'downloadRekapLemburOperator')->name('b_lap.lembur.downloadRekapLemburOperator')->middleware('verified');
                });
            });
        });

        Route::controller(App\Http\Controllers\V2\UserController::class)
        ->prefix('users')
        ->group(function () {
            Route::get('/', 'b_index')
                ->name('b_user.index')
                ->middleware('verified');
            Route::post('simpan', 'b_simpan')
                ->name('b_user.simpan')
                ->middleware('verified');
            Route::post('reset-password/{generate}', 'reset_password')
                ->name('b_user.reset_password')
                ->middleware('verified');
            Route::put('{generate}/update', 'update')
                ->name('b_user.update')
                ->middleware('verified');
        });

        Route::resource('roles', App\Http\Controllers\V2\RoleController::class);

        Route::get('permissions', [App\Http\Controllers\V2\PermissionController::class, 'index'])->name('permissions.index');
        Route::post('permissions/simpan', [App\Http\Controllers\V2\PermissionController::class, 'simpan'])->name('permissions.simpan');
        Route::get('permissions/{id}/detail', [App\Http\Controllers\V2\PermissionController::class, 'detail'])->name('permissions.detail');
        Route::put('permissions/update', [App\Http\Controllers\V2\PermissionController::class, 'update'])->name('permissions.update');
        Route::delete('permissions/{id}', [App\Http\Controllers\V2\PermissionController::class, 'destroy'])->name('permissions.destroy');

    });

    Route::get('dashboard', [App\Http\Controllers\V2\DashboardController::class, 'index'])->name('v2.dashboard');

    // Route::get('dashboard', function(){
    //     return view('backend.v2.dashboard');
    // })->name('v2.dashboard');

    Route::get('testingNew', function(){
        $datas = \Carbon\CarbonPeriod::create('2026-12-04','2026-12-05');
        foreach ($datas as $key => $value) {
            // return $value;
            \DB::connection('presensi')->table('att_presensi_info')
                                    ->insert([
                                        'att_id' => \Carbon\Carbon::now()->format('YmdHis'),
                                        'scan_date' => $value,
                                        'inoutmode' => 1,
                                        'pin' => 1298,
                                        'status' => 4,
                                        'keterangan' => 'Sakit@@@'
                                    ]);
        }
    });

    Route::get('test_mesin', function(){
        header('Content-Type: application/json');

        $machineIP = '192.168.1.85';
        $machinePort = 5005;

        $socket = @fsockopen(
            $machineIP,
            $machinePort,
            $errno,
            $errstr,
            3
        );

        if ($socket) {

            fclose($socket);

            echo json_encode([
                'success' => true,
                'machine_ip' => $machineIP,
                'port' => $machinePort,
                'message' => 'Port TCP dapat diakses'
            ], JSON_PRETTY_PRINT);

        } else {

            http_response_code(503);

            echo json_encode([
                'success' => false,
                'machine_ip' => $machineIP,
                'port' => $machinePort,
                'error_code' => $errno,
                'message' => $errstr
            ], JSON_PRETTY_PRINT);
        }
    });

});
