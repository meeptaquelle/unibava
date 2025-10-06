<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
use App\Http\Controllers\TagihanBrivaController;

Route::apiResource('tagihan-brivas', TagihanBrivaController::class);

use App\Http\Controllers\TagihanBrivaCopyController;

Route::apiResource('tagihanbriva_copy', TagihanBrivaCopyController::class);

use App\Http\Controllers\KelasController;

Route::apiResource('kelas', KelasController::class);

use App\Http\Controllers\MahasiswaController;

Route::apiResource('mahasiswas', MahasiswaController::class);

use App\Http\Controllers\JurusanController;

Route::apiResource('jurusans', JurusanController::class);


use App\Http\Controllers\SemesterAktifController;

Route::apiResource('semester_aktif', SemesterAktifController::class);

use App\Http\Controllers\TagihanManualController;

Route::apiResource('tagihan_manual', TagihanManualController::class);

use App\Http\Controllers\KomponenBiayaController;

Route::apiResource('komponen_biaya', KomponenBiayaController::class);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});