<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\LeadIntentController;
use App\Http\Controllers\AdminController;

// AUTH
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/profile', [AuthController::class, 'profile']);

// PUBLIC CATALOG
Route::get('/public/products', [PublicProductController::class, 'index']);
Route::get('/public/products/{id}', [PublicProductController::class, 'show']);

// AUTH-REQUIRED GROUP
Route::middleware('auth:sanctum')->group(function () {

    // PRODUCTS (role-aware)
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);

    // OWNER ONLY
    Route::middleware('role:owner')->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
    });

    // SALES ONLY
    Route::middleware('role:sales')->group(function () {
        // favorites
        Route::get('/favorites', [FavoriteController::class, 'index']);
        Route::post('/favorites', [FavoriteController::class, 'store']);

        // lead intents
        Route::get('/lead-intents', [LeadIntentController::class, 'index']);
        Route::post('/lead-intents', [LeadIntentController::class, 'store']);
    });

    // ADMIN ONLY
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/products', [AdminController::class, 'listProducts']);
        Route::put('/admin/products/{id}/approve', [AdminController::class, 'approve']);
        Route::put('/admin/products/{id}/suspend', [AdminController::class, 'suspend']);

        Route::get('/admin/users', [AdminController::class, 'listUsers']);
        Route::put('/admin/users/{id}/status', [AdminController::class, 'updateUserStatus']);
    });
});
