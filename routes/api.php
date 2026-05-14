<?php

use App\Http\Controllers\Api\V1\CategoriesController;
use App\Http\Controllers\Api\V1\FiltersController;
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('throttle:catalog-api')->prefix('v1')->group(function () {
    Route::get('/home', [HomeController::class, 'index']);

    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product:slug}', [ProductController::class, 'show']);

    Route::get('/categories', [CategoriesController::class, 'index']);
    Route::get('/categories/{category:slug}', [CategoriesController::class, 'show']);

    Route::get('/filters', [FiltersController::class, 'index']);
});