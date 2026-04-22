<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Admin protegido
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pos', fn() => view('admin.pos'))->name('pos');
    Route::resource('products', ProductController::class);
    Route::patch('/products/{product}/toggle', [ProductController::class, 'toggle'])
    ->name('products.toggle');
    Route::patch('/products/{product}/toggle-visibility', [ProductController::class, 'toggleVisibility'])
    ->name('products.toggle-visibility');
    Route::resource('categories', CategoryController::class);
    Route::resource('sizes', SizeController::class);
    Route::post('sales', [SaleController::class, 'store'])->name('sales.store');
    Route::post('products/{product}/images', [ProductImageController::class, 'store'])
        ->name('products.images.store');
    Route::delete('products/{product}/images/{image}', [ProductImageController::class, 'destroy'])
        ->name('products.images.destroy');
    Route::patch('products/{product}/images/{image}/main', [ProductImageController::class, 'setMain'])
        ->name('products.images.set-main');
    Route::get('products/{product}/images', [ProductController::class, 'images'])
    ->name('products.images');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/products', function () {
    return \App\Models\Product::with('stock.size')->get();
});

require __DIR__.'/auth.php';
