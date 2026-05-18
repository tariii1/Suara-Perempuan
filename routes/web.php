<?php

use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// DASHBOARD LAPORAN
Route::get('/report', [ReportController::class, 'index'])->name('report.index');

// CREATE
Route::post('/report', [ReportController::class, 'store'])->name('report.store');

// EDIT FORM (optional kalau pakai halaman terpisah)
Route::get('/report/{id}/edit', [ReportController::class, 'edit'])->name('report.edit');

// UPDATE
Route::put('/report/{id}', [ReportController::class, 'update'])->name('report.update');

// DELETE
Route::delete('/report/{id}', [ReportController::class, 'destroy'])->name('report.destroy');

