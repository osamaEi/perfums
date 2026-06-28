<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

/*
| Storefront
*/
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/product/{product}', [ShopController::class, 'show'])->name('shop.show');

/*
| Admin authentication
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    /*
    | Admin dashboard (protected). Products/categories bind by id here.
    */
    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('products', [ProductController::class, 'index'])->name('products.index');
        Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::get('products/{product:id}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{product:id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product:id}', [ProductController::class, 'destroy'])->name('products.destroy');

        Route::delete('images/{image}', [ProductController::class, 'deleteImage'])->name('images.delete');
        Route::post('images/{image}/primary', [ProductController::class, 'setPrimaryImage'])->name('images.primary');

        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category:id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category:id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });
});
