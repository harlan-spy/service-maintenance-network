<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\TeknisiApiController;
use App\Http\Controllers\TeknisiController;

Route::post('/login', [AuthApiController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get(
        '/teknisi/dashboard',
        [TeknisiApiController::class, 'dashboard']
    );

    Route::get(
        '/teknisi/tugas',
        [TeknisiApiController::class, 'tugas']
    );

    Route::get(
        '/teknisi/tugas/{id}',
        [TeknisiApiController::class, 'detailTugas']
    );

    Route::post(
    '/teknisi/tugas/{id}/ambil',
    [TeknisiApiController::class, 'ambil']
    );

    Route::post(
        '/teknisi/tugas/{id}/selesai',
        [TeknisiApiController::class, 'selesai']
    );

    Route::post('/logout', [AuthApiController::class, 'logout']);
});