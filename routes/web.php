<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\KuisController;
use App\Http\Controllers\ProgressController;

use App\Http\Controllers\Admin\AdminMateriController;
use App\Http\Controllers\Admin\AdminKuisController;
use App\Http\Controllers\Admin\AdminSoalController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
    Route::get('/materi/{materi}', [MateriController::class, 'show'])->name('materi.show');
    Route::get('/kuis/{kuis}', [KuisController::class, 'show'])->name('kuis.show');
    Route::post('/kuis/{kuis}/submit', [KuisController::class, 'submit'])->name('kuis.submit');
    Route::get('/kuis/{kuis}/hasil', [KuisController::class, 'hasil'])->name('kuis.hasil');
    Route::get('/progress', [ProgressController::class, 'index'])->name('progress.index');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.materi.index'));
    Route::resource('materi', AdminMateriController::class);
    Route::resource('kuis',   AdminKuisController::class);
    Route::resource('soal',   AdminSoalController::class);
    Route::resource('user',   AdminUserController::class);
});

require __DIR__.'/auth.php';
