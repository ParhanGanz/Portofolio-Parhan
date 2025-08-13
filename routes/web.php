<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\informasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KemampuanController;
use App\Http\Controllers\ProjekController;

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
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


Route::resource('/informasi', InformasiController::class)->middleware('auth');
Route::get('/', [HomeController::class, 'index']);
Route::middleware(['auth'])->group(function () {
Route::resource('kemampuan', KemampuanController::class);
});
Route::resource('projek', ProjekController::class);

require __DIR__.'/auth.php';






