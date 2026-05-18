<?php

use App\Http\Controllers\Api\LaporanController;
use Illuminate\Support\Facades\Route;

// Membuat endpoint CRUD /api/laporan secara otomatis
Route::apiResource('laporan', LaporanController::class);