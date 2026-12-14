<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LapanganOlahragaController;
use App\Models\LapanganOlahraga;

// ==========================
// HALAMAN PUBLIK
// ==========================

Route::get('/', [LapanganOlahragaController::class, 'publicIndex'])
    ->name('public.index');

Route::get('/about', function () {
    return view('public.about');
})->name('about');

Route::get('/project', [LapanganOlahragaController::class, 'projectIndex'])
    ->name('project');

Route::get('/contact', function () {
    return view('public.contact');
})->name('contact');

// ==========================
// LOGIN ADMIN
// ==========================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==========================
// HALAMAN ADMIN
// ==========================

Route::middleware('auth')->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {

        $totalLapangan = LapanganOlahraga::count();

        $lapanganBaik = LapanganOlahraga::where('kondisi', 'Baik')->count();

        $lapanganRusak = LapanganOlahraga::where('kondisi', 'Rusak')->count();

        $lapangans = LapanganOlahraga::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalLapangan',
            'lapanganBaik',
            'lapanganRusak',
            'lapangans'
        ));

    })->name('admin.dashboard');

    // Export PDF
    Route::get('/lapangan/export-pdf', [
        LapanganOlahragaController::class,
        'exportPdf'
    ])->name('lapangan.exportPdf');

    // CRUD Lapangan
    Route::resource('lapangan', LapanganOlahragaController::class)
        ->except(['show']);
});
