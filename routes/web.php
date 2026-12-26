<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CouponController;

/*
|--------------------------------------------------------------------------
| Home Page
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    // Admin Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Protected Admin Routes
    Route::middleware(['auth', 'admin'])->group(function () {

       // Dashboard
Route::get('/dashboard', [
    \App\Http\Controllers\Admin\DashboardController::class,
    'index'
])->name('dashboard');

        // Logout
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        // Category Management
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        // Product Management
        Route::resource('products', ProductController::class)
            ->except(['show']);

        // Product Variant Management
        Route::resource('variants', ProductVariantController::class)
            ->except(['show']);

        // Inventory Management
        Route::get('/inventory', [InventoryController::class, 'index'])
            ->name('inventory.index');

        Route::get('/inventory/create', [InventoryController::class, 'create'])
            ->name('inventory.create');

        Route::post('/inventory', [InventoryController::class, 'store'])
            ->name('inventory.store');

       // Order Management
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');
            });
            Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
    ->name('orders.status');
    Route::resource('coupons', CouponController::class)
    ->except(['show']);

});