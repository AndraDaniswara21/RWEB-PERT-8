<?php

use Illuminate\Support\Facades\Route;
// App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\PegawaiController;



Route::prefix('pegawai')->group(function () {
    Route::get('/', [PegawaiController::class, 'index']);
    Route::get('/{id}', [PegawaiController::class, 'show']);
    Route::post('/', [PegawaiController::class, 'store']);
    Route::put('/{id}', [PegawaiController::class, 'update']);
    Route::delete('/{id}', [PegawaiController::class, 'destroy']);
});