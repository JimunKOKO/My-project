<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\StockInController;
use App\Http\Controllers\Admin\StockOutController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/welcome', function () {
    return view('welcome');
});
# HOME → redirect to admin dashboard
Route::get('/', function () {
    return redirect('/admin/dashboard');
});


# AFTER LOGIN (Breeze default)
Route::get('/dashboard', function () {
    return redirect('/admin/dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


# ===============================
# ADMIN (PROTECTED)
# ===============================
Route::middleware(['auth'])->prefix('admin')->group(function () {

    # Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::middleware(['admin'])->group(function(){
        Route::get('/categories/delete/{id}', [CategoryController::class, 'delete'])->name('categories.delete');
        Route::get('/products/delete/{id}', [ProductController::class, 'delete'])->name('products.delete');
        Route::get('/suppliers/delete/{id}', [SupplierController::class, 'delete'])->name('suppliers.delete');
        Route::get('/customers/delete/{id}', [CustomerController::class, 'delete'])->name('customers.delete');

    });

    # CATEGORY
    Route::controller(CategoryController::class)->group(function () {
        Route::get('/categories', 'index')->name('categories.index');
        Route::get('/categories/create', 'create')->name('categories.create');
        Route::post('/categories/store', 'store')->name('categories.store');
        Route::get('/categories/edit/{id}', 'edit')->name('categories.edit');
        Route::post('/categories/update/{id}', 'update')->name('categories.update');
        Route::get('/categories/delete/{id}', 'delete')->name('categories.delete');
    });


    # PRODUCT
    Route::controller(ProductController::class)->group(function () {
        Route::get('/products', 'index')->name('products.index');
        Route::get('/products/create', 'create')->name('products.create');
        Route::post('/products/store', 'store')->name('products.store');
        Route::get('/products/edit/{id}', 'edit')->name('products.edit');
        Route::post('/products/update/{id}', 'update')->name('products.update');
        Route::get('/products/delete/{id}', 'delete')->name('products.delete');
    });


    # SUPPLIER
    Route::controller(SupplierController::class)->group(function () {
        Route::get('/suppliers', 'index')->name('suppliers.index');
        Route::get('/suppliers/create', 'create')->name('suppliers.create');
        Route::post('/suppliers/store', 'store')->name('suppliers.store');
        Route::get('/suppliers/delete/{id}', 'delete')->name('suppliers.delete');
    });


    # CUSTOMER
    Route::controller(CustomerController::class)->group(function () {
        Route::get('/customers', 'index')->name('customers.index');
        Route::get('/customers/create', 'create')->name('customers.create');
        Route::post('/customers/store', 'store')->name('customers.store');
        Route::get('/customers/delete/{id}', 'delete')->name('customers.delete');
    });


    # STOCK IN
    Route::controller(StockInController::class)->group(function () {
        Route::get('/stock-in', 'index')->name('stockin.index');
        Route::get('/stock-in/create', 'create')->name('stockin.create');
        Route::post('/stock-in/store', 'store')->name('stockin.store');
    });


    # STOCK OUT
    Route::controller(StockOutController::class)->group(function () {
        Route::get('/stock-out', 'index')->name('stockout.index');
        Route::get('/stock-out/create', 'create')->name('stockout.create');
        Route::post('/stock-out/store', 'store')->name('stockout.store');
    });

});


# ===============================
# BREEZE AUTH (DO NOT DELETE)
# ===============================
require __DIR__.'/auth.php';
