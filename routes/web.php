<?php

use App\Models\ReceivedItem;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StorageController;
use App\Http\Controllers\StoreHouseController;
use App\Http\Controllers\ConsumablesController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\TemperatureController;
use App\Http\Controllers\ReceivedItemController;
use App\Http\Controllers\ProductStatusController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\UserController;

Route::get('/', fn() => redirect()->route('dashboard'));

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
    Route::get('consumables/actions', [ConsumablesController::class, 'actions'])->name('actions')->can('is-admin');
    Route::get('select_main_tab/{id}', [ConsumablesController::class, 'select_main_tab'])->name('select_main_tab');
    Route::get('/sanitize', [ConsumablesController::class, 'sanitize'])->name('sanitize');

    //
    Route::post('/store_storage_type', [ConsumablesController::class, 'store_storage_type'])->name('store_storage_type');
    Route::get('selected_tab/{id}', [ConsumablesController::class, 'selected_tab'])->name('selected_tab');
    // Storage Type
    Route::get('storagetype_edit/{id}', [ConsumablesController::class, 'edit_stor_type'])->name('module.it_consumables.action.storagetype_edit');
    // Storage
    Route::post('store_storage', [StoreHouseController::class, 'store'])->name('store_storage');
    Route::get('storage_edit/{id}', [StoreHouseController::class, 'edit'])->name('storage_edit');
    // Brand
    Route::post('store_brand', [BrandController::class, 'store'])->name('store_brand');
    Route::get('brand_edit/{id}', [BrandController::class, 'edit'])->name('brand_edit');
    // Product Status
    Route::post('store_product_status', [ProductStatusController::class, 'store'])->name('store_product_status');
    Route::get('product_status_edit/{id}', [ProductStatusController::class, 'edit'])->name('product_status_edit');
    // Product Category
    Route::post('store_product_category', [ProductCategoryController::class, 'store'])->name('store_product_cat');
    Route::get('product_category_edit/{id}', [ProductCategoryController::class, 'edit'])->name('product_category_edit');

    // Product
    Route::post('store_product', [ProductController::class, 'store'])->name('store_product');
    Route::get('edit_product/{id}', [ProductController::class, 'edit'])->name('edit_product');
    // filterinf product page
    Route::get('fiterStorage/{id}', [ProductController::class, 'fiter_storage']);
    Route::get('fiterBrand/{id}', [ProductController::class, 'fiter_brand']);
    Route::get('filterProdCat/{id}', [ProductController::class, 'filter_prod_cat']);
    // Procurement

    // filtering
    Route::get('filter_dt_cat/{cat}/{brand}', [ProcurementController::class, 'filter_dt_cat']);
    // Route::get('filter_dt_brand/{id}', [ProcurementController::class,'filter_dt_brand']);
    Route::post('store_request', [ProcurementController::class, 'store'])->name('store_request');
    // Received Items
    Route::post('store_items', [ReceivedItemController::class, 'store'])->name('store_items');
    // Assigning
    Route::get('destroy_procurement/{id}', [ProcurementController::class, 'destroy'])->name('destroy_procurement');
    Route::get('restore_procurement/{id}', [ProcurementController::class, 'restore'])->name('restore_procurement');

    Route::get('assign_item/{id}', [ReceivedItemController::class, 'index'])->name('assign_item');
    Route::get('get_item/{id}', [ReceivedItemController::class, 'get_data'])->name('get_item');
    Route::post('/update_items', [ReceivedItemController::class, 'update'])->name('update_items');

    // History
    Route::get('/assign_his/{id}', [ReceivedItemController::class, 'history']);

    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register')->can('is-admin');

    Route::post('register', [RegisteredUserController::class, 'store'])->can('is-admin');
    // Employee
    Route::post('store_employee', [EmployeeController::class, 'store'])->name('store_employee');
    Route::get('get_emp/{id}', [EmployeeController::class, 'edit']);

    Route::get('/view_items/{id}', [EmployeeController::class, 'view_items']);
    Route::get('/archived_employee/{id}', [EmployeeController::class, 'destroy']);
    Route::get('/restore_archived_employee/{id}', [EmployeeController::class, 'restore']);
    Route::post('store_file', [EmployeeController::class, 'store_file'])->name('store_file');


    Route::post('store_user', [UserController::class, 'store'])->name('store_user');
    Route::get('user_edit/{id}', [UserController::class, 'edit']);
});

Route::middleware(['auth', 'can:is-admin'])->group(
    function () {}
);

require __DIR__ . '/auth.php';


###

  ##Route::get('/consumables/{id}', [ConsumablesController::class, 'index'])->name('module.consumables.index');

//   Route::get('storage_type', [ConsumablesController::class,'index'])->name('storage.type.index');
//   Route::post('storage_type', [ConsumablesController::class,'store'])->name('storage.type.store');
//   Route::post('storate_type/search', [ConsumablesController::class,''])->name();




//   Route::get('Brands', [ConsumablesController::class,'index';])->name('');