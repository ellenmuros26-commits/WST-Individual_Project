<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\UserProductsController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    Route::apiResource('products', ProductController::class)->only(['index', 'show', 'store', 'destroy']);

    Route::put('products/{product}', [ProductController::class, 'replace']);

    Route::patch('products/{product}', [ProductController::class, 'update']);

    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);

    // User management (managers only, enforced by UserPolicy)
    Route::apiResource('users', UserController::class)->except(['update']);

    Route::put('users/{user}', [UserController::class, 'replace']);

    Route::patch('users/{user}', [UserController::class, 'update']);

    Route::apiResource('users.products', UserProductsController::class)
        ->only(['index', 'store', 'destroy'])
        ->scoped();

    Route::put('users/{user}/products/{product}', [UserProductsController::class, 'replace'])
        ->scopeBindings();

    Route::patch('users/{user}/products/{product}', [UserProductsController::class, 'update'])
        ->scopeBindings();
});