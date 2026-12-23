<?php

use App\Http\Controllers\AcademicCalendarController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/profil', [PageController::class, 'profile'])->name('profile');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show');

// Modul khusus Project 1: kalender akademik dengan filter semester.
Route::get('/kalender-akademik', [AcademicCalendarController::class, 'index'])->name('calendar.index');
Route::get('/kalender-akademik/{slug}', [AcademicCalendarController::class, 'show'])->name('calendar.show');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('programs.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('programs.show');

Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Panel admin
|--------------------------------------------------------------------------
| - role:admin,editor : Kalender Akademik, Berita, Pengumuman
| - role:admin        : Program Studi, Fasilitas, Pengaturan, Pengguna
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('academic-events', Admin\AcademicEventController::class)->except('show');
        Route::resource('news', Admin\NewsController::class)->except('show');
        Route::resource('announcements', Admin\AnnouncementController::class)->except('show');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('study-programs', Admin\StudyProgramController::class)->except('show');
        Route::resource('facilities', Admin\FacilityController::class)->except('show');
        Route::resource('users', Admin\UserController::class)->except('show');
        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
