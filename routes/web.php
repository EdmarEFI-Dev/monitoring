<?php

use App\Http\Controllers\BackupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TemperatureController;
use App\Http\Controllers\ConsumablesController;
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


    // Route::get('/', fn() => view('dashboard'))->name('dashboard');
    Route::get('/temperature', [TemperatureController::class, 'index'])->name('module.temperature.index')->can('is-admin');
    Route::get('/temperature/records', [TemperatureController::class, 'records'])->name('module.temperature.records');
    Route::post('/temperature', [TemperatureController::class, 'store'])->name('module.temperature.store');
    // Route::get('/temeperature/{id?}', [TemperatureController::class, 'edit'])->name('module.temperature.edit');



    Route::get('/backup', [BackupController::class, 'index'])->name('module.backup.index');
    Route::get('/backup/records', [BackupController::class, 'records'])->name('module.backup.records');
    Route::post('/backup', [BackupController::class, 'store'])->name('module.backup.store');
    // Route::get('/backup/{id?}', [BackupController::class, 'edit'])->name('module.backup.edit');


    Route::get('/consumables', [ConsumablesController::class, 'index'])->name('module.consumables.index');


});

require __DIR__ . '/auth.php';
