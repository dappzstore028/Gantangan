<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JudgeController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store']);
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->middleware('throttle:6,1');
});
Route::post('/keluar', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Publik
Route::get('/lomba', [EventController::class, 'index'])->name('events.index');
Route::get('/lomba/{event}', [EventController::class, 'show'])->whereNumber('event')->name('events.show');
Route::get('/lomba/{event}/papan-skor', [LeaderboardController::class, 'show'])->name('leaderboard.show');

// Peserta
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/pendaftaran-saya', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::post('/lomba/{event}/daftar', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::delete('/pendaftaran/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});

// Juri
Route::middleware(['auth', 'role:juri'])->prefix('juri')->name('judge.')->group(function () {
    Route::get('/lomba/{event}', [JudgeController::class, 'show'])->name('show');
    Route::post('/pendaftaran/{registration}/skor', [JudgeController::class, 'store'])->name('scores.store');
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('events', Admin\EventController::class)->except(['index', 'show']);
    Route::get('/events/{event}/pendaftaran', [Admin\RegistrationController::class, 'index'])->name('registrations.index');
    Route::patch('/pendaftaran/{registration}/setujui', [Admin\RegistrationController::class, 'approve'])->name('registrations.approve');
    Route::patch('/pendaftaran/{registration}/tolak', [Admin\RegistrationController::class, 'reject'])->name('registrations.reject');
    Route::resource('classes', Admin\BirdClassController::class)
        ->only(['index', 'store', 'destroy'])
        ->parameters(['classes' => 'birdClass']);
});
