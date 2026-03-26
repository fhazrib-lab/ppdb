<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;

// ----------------------------------------------------
// 1. WEBSITE RESMI SEKOLAH (PUBLIC)
// ----------------------------------------------------
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/profil', [PublicController::class, 'profil'])->name('profil');
Route::get('/akademik', [PublicController::class, 'akademik'])->name('akademik');
Route::get('/berita', [PublicController::class, 'berita'])->name('berita');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('galeri');

// ----------------------------------------------------
// 2. PORTAL PPDB
// ----------------------------------------------------
Route::get('/ppdb', function () {
    return view('ppdb.landing');
})->name('ppdb.index');

Route::get('/ppdb/daftar', [ApplicantController::class, 'create'])->name('ppdb.register');
Route::post('/ppdb/daftar', [ApplicantController::class, 'store'])->name('ppdb.store');
Route::get('/ppdb/sukses', function () {
    return view('ppdb.success');
})->name('ppdb.success');

// ----------------------------------------------------
// 3. SISTEM LOGIN ADMIN
// ----------------------------------------------------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ----------------------------------------------------
// 4. AREA ADMIN CMS (Wajib Login)
// ----------------------------------------------------
Route::middleware('auth')->group(function () {
    
    // Fitur Kelola PPDB
    Route::get('/admin', [ApplicantController::class, 'index'])->name('ppdb.admin');
    Route::get('/admin/export', [ApplicantController::class, 'export'])->name('ppdb.export');
    Route::get('/admin/{applicant}/edit', [ApplicantController::class, 'edit'])->name('ppdb.edit');
    Route::put('/admin/{applicant}', [ApplicantController::class, 'update'])->name('ppdb.update');
    Route::delete('/admin/{applicant}', [ApplicantController::class, 'destroy'])->name('ppdb.destroy');
    
    // TODO: Nanti ditambahkan Route untuk Kelola Berita, Galeri, Guru di sini
});
