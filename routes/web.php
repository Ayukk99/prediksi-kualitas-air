<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\ExportController;

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| DATA SENSOR (10 DATA TERBARU)
|--------------------------------------------------------------------------
*/
Route::get('/data-sensor', [SensorController::class, 'index'])->name('sensor.index');

/*
|--------------------------------------------------------------------------
| INPUT DATA SENSOR
|--------------------------------------------------------------------------
*/
Route::post('/sensor', [SensorController::class, 'store'])->name('sensor.store');

/*
|--------------------------------------------------------------------------
| HAPUS DATA SENSOR
|--------------------------------------------------------------------------
*/
Route::delete('/riwayat-sensor/{id}', [RiwayatController::class, 'destroy'])->name('riwayat.destroy');

/*
|--------------------------------------------------------------------------
| RIWAYAT DATA SENSOR (SEMUA DATA + PAGINATION)
|--------------------------------------------------------------------------
*/
Route::get('/riwayat-sensor', [RiwayatController::class, 'index'])->name('riwayat.sensor');

/*
|--------------------------------------------------------------------------
| GRAFIK
|--------------------------------------------------------------------------
*/
Route::get('/grafik-realtime', [DashboardController::class, 'grafikRealtime']);

/*
|--------------------------------------------------------------------------
| PENGATURAN
|--------------------------------------------------------------------------
*/
Route::get('/pengaturan', [DashboardController::class, 'pengaturan']);

Route::get('/export/data-sensor-pdf',
    [ExportController::class, 'dataSensorPdf']
)->name('export.data-sensor.pdf');

Route::get('/export/riwayat-sensor-pdf',
    [ExportController::class, 'riwayatSensorPdf']
)->name('export.riwayat-sensor.pdf');