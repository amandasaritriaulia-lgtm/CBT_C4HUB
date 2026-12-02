<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalKegiatanController;
use App\Http\Controllers\PengumumanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest')->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest')->name('register.post');

Route::get('/profil', fn () => view('user.profile'))->name('profile');
Route::get('/pengumuman', [PengumumanController::class, 'publicIndex'])->name('announcements.index');
Route::get('/pengumuman/{pengumuman}', [PengumumanController::class, 'show'])->name('announcements.show');
Route::get('/jadwal', [JadwalKegiatanController::class, 'index'])->name('schedule');
Route::view('/galeri', 'user.gallery')->name('gallery');

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/password', [AuthController::class, 'showPasswordForm'])->name('password.edit');
    Route::put('/password', [AuthController::class, 'updatePassword'])->name('password.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/dashboard', [PengumumanController::class, 'index'])->name('dashboard');
        Route::get('/jadwal', [JadwalKegiatanController::class, 'adminIndex'])->name('schedule.index');
        Route::get('/jadwal/create', [JadwalKegiatanController::class, 'create'])->name('schedule.create');
        Route::post('/jadwal', [JadwalKegiatanController::class, 'store'])->name('schedule.store');
        Route::get('/jadwal/{jadwalKegiatan}/edit', [JadwalKegiatanController::class, 'edit'])->name('schedule.edit');
        Route::put('/jadwal/{jadwalKegiatan}', [JadwalKegiatanController::class, 'update'])->name('schedule.update');
        Route::delete('/jadwal/{jadwalKegiatan}', [JadwalKegiatanController::class, 'destroy'])->name('schedule.destroy');
        Route::get('/pengumuman/create', [PengumumanController::class, 'create'])->name('announcements.create');
        Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('announcements.store');
        Route::get('/pengumuman/{pengumuman}/edit', [PengumumanController::class, 'edit'])->name('announcements.edit');
        Route::put('/pengumuman/{pengumuman}', [PengumumanController::class, 'update'])->name('announcements.update');
        Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->name('announcements.destroy');
    });
