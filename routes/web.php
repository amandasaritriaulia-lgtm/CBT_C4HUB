<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\PortalContentController;
use App\Http\Controllers\Admin\PortalSettingController;
use App\Http\Controllers\FotoGaleriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalKegiatanController;
use App\Http\Controllers\PengumumanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest')->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest')->name('register.post');

Route::get('/profil', [HomeController::class, 'profile'])->name('profile');
Route::get('/pengumuman', [PengumumanController::class, 'publicIndex'])->name('announcements.index');
Route::get('/pengumuman/{pengumuman}', [PengumumanController::class, 'show'])->name('announcements.show');
Route::get('/jadwal', [JadwalKegiatanController::class, 'index'])->name('schedule');
Route::get('/galeri', [FotoGaleriController::class, 'index'])->name('gallery');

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
        Route::get('/konten/halaman', [PortalSettingController::class, 'edit'])->name('portal-settings.edit');
        Route::put('/konten/halaman', [PortalSettingController::class, 'update'])->name('portal-settings.update');
        Route::get('/konten/{section}', [PortalContentController::class, 'index'])->name('portal-content.index');
        Route::get('/konten/{section}/create', [PortalContentController::class, 'create'])->name('portal-content.create');
        Route::post('/konten/{section}', [PortalContentController::class, 'store'])->name('portal-content.store');
        Route::get('/konten/{section}/{portalContent}/edit', [PortalContentController::class, 'edit'])->name('portal-content.edit');
        Route::put('/konten/{section}/{portalContent}', [PortalContentController::class, 'update'])->name('portal-content.update');
        Route::delete('/konten/{section}/{portalContent}', [PortalContentController::class, 'destroy'])->name('portal-content.destroy');
        Route::get('/galeri', [FotoGaleriController::class, 'adminIndex'])->name('gallery.index');
        Route::get('/galeri/create', [FotoGaleriController::class, 'create'])->name('gallery.create');
        Route::post('/galeri', [FotoGaleriController::class, 'store'])->name('gallery.store');
        Route::get('/galeri/{fotoGaleri}/edit', [FotoGaleriController::class, 'edit'])->name('gallery.edit');
        Route::put('/galeri/{fotoGaleri}', [FotoGaleriController::class, 'update'])->name('gallery.update');
        Route::delete('/galeri/{fotoGaleri}', [FotoGaleriController::class, 'destroy'])->name('gallery.destroy');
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
