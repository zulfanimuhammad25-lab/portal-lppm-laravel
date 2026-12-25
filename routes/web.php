<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\GrantController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicGrantController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

// Public portal
Route::get('/', [PublicPortalController::class, 'home'])->name('home');
Route::get('/profil', [PublicPortalController::class, 'profile'])->name('profile');
Route::get('/hibah', [PublicGrantController::class, 'index'])->name('grants.index');
Route::get('/hibah/{grant:slug}', [PublicGrantController::class, 'show'])->name('grants.show');
Route::get('/berita', [PublicPortalController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{news:slug}', [PublicPortalController::class, 'newsShow'])->name('news.show');
Route::get('/pengumuman', [PublicPortalController::class, 'announcementIndex'])->name('announcements.index');
Route::get('/pengumuman/{announcement:slug}', [PublicPortalController::class, 'announcementShow'])->name('announcements.show');
Route::get('/program-studi', [PublicPortalController::class, 'studyProgramIndex'])->name('study-programs.index');
Route::get('/fasilitas', [PublicPortalController::class, 'facilityIndex'])->name('facilities.index');
Route::get('/fasilitas/{facility:slug}', [PublicPortalController::class, 'facilityShow'])->name('facilities.show');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin panel (auth)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('grants', GrantController::class)->except('show');
    Route::resource('news', NewsController::class)->except('show');
    Route::resource('announcements', AnnouncementController::class)->except('show');
    Route::resource('facilities', FacilityController::class)->except('show');

    // Admin-only modules: editor gets HTTP 403
    Route::middleware('role:admin')->group(function () {
        Route::resource('study-programs', StudyProgramController::class)->except('show');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::resource('users', UserController::class)->except('show');
    });
});
