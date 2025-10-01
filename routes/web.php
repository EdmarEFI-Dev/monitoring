<?php

use App\Http\Controllers\BackupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TemperatureController;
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


    Route::get('/temperature', [TemperatureController::class, 'index'])->name('module.temperature.index');
    Route::get('/temeperature/{id?}', [TemperatureController::class, 'edit'])->name('module.temperature.edit');



    Route::get('/backup', [BackupController::class, 'index'])->name('module.backup.index');
    Route::get('/backup/{id?}', [BackupController::class, 'edit'])->name('module.backup.edit');




});

require __DIR__ . '/auth.php';
