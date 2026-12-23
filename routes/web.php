<?php

use App\Http\Controllers\AcademicEventController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\PortalSettingController;
use App\Http\Controllers\StudyProgramController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/kalender-akademik', [PortalController::class, 'kalenderAkademik'])->name('portal.kalender');
Route::get('/kalender-akademik/{slug}', [PortalController::class, 'kalenderDetail'])->name('portal.kalender.detail');
Route::get('/berita', [PortalController::class, 'berita'])->name('portal.berita');
Route::get('/berita/{slug}', [PortalController::class, 'beritaDetail'])->name('portal.berita.detail');
Route::get('/pengumuman', [PortalController::class, 'pengumuman'])->name('portal.pengumuman');
Route::get('/pengumuman/{slug}', [PortalController::class, 'pengumumanDetail'])->name('portal.pengumuman.detail');
Route::get('/program-studi', [PortalController::class, 'programStudi'])->name('portal.prodi');
Route::get('/program-studi/{slug}', [PortalController::class, 'programStudiDetail'])->name('portal.prodi.detail');
Route::get('/fasilitas', [PortalController::class, 'fasilitas'])->name('portal.fasilitas');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Shared Admin & Editor Routes
    Route::middleware(['role:admin,editor'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('berita', NewsController::class)->except(['show'])->parameters(['berita' => 'news']);
        Route::resource('pengumuman', AnnouncementController::class)->except(['show'])->parameters(['pengumuman' => 'announcement']);
        Route::resource('kalender-akademik', AcademicEventController::class)->except(['show'])->parameters(['kalender-akademik' => 'academicEvent']);
    });

    // Admin Only Routes (Editor access returns 403)
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/pengaturan', [PortalSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [PortalSettingController::class, 'update'])->name('settings.update');
        Route::resource('program-studi', StudyProgramController::class)->except(['show'])->parameters(['program-studi' => 'studyProgram']);
        Route::resource('fasilitas', FacilityController::class)->except(['show'])->parameters(['fasilitas' => 'facility']);
    });
});
