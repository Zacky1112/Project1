<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JustifikasiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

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

Route::middleware('auth')->group(function () {
    Route::get('/justifikasi', [JustifikasiController::class, 'index'])->name('justifikasi.index');
    Route::get('/justifikasi/{id}/edit', [JustifikasiController::class, 'edit'])->name('justifikasi.edit');
    Route::patch('/justifikasi', [JustifikasiController::class, 'update']   )->name('justifikasi.update');
    Route::delete('/justifikasi/{id}', [JustifikasiController::class, 'destroy'])->name('justifikasi.destroy');
});

require __DIR__.'/auth.php';
