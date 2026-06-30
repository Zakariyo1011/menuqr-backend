<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\DishController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\TableController;
use Illuminate\Support\Facades\Route;

// ─── PUBLIC — auth shart emas ────────────────────────────────────

// Ro'yxatdan o'tish va kirish
Route::prefix('v1/auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
});

// Mijoz: QR skanerladi → menyu va buyurtma
Route::prefix('v1')->group(function () {
    Route::get('menu/{qr_token}',    [TableController::class, 'publicMenu']);
    Route::post('orders',            [OrderController::class, 'store']);
});

// ─── PROTECTED — token kerak ──────────────────────────────────────
Route::middleware(['auth:sanctum', 'resolve.tenant', 'check.subscription'])->prefix('v1')->group(function () {

    // Auth
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me',      [AuthController::class, 'me']);

    // Categories
    Route::apiResource('categories', CategoryController::class);
    Route::put('categories/reorder', [CategoryController::class, 'reorder']);

    // Dishes
    Route::apiResource('dishes', DishController::class);
    Route::patch('dishes/{dish}/toggle', [DishController::class, 'toggle']);

    // Tables
    Route::apiResource('tables', TableController::class)->only(['index', 'store', 'destroy']);

    // Orders
    Route::get('orders',                       [OrderController::class, 'index']);
    Route::get('orders/live',                  [OrderController::class, 'live']);
    Route::get('orders/stats',                 [OrderController::class, 'stats']);
    Route::patch('orders/{order}/status',      [OrderController::class, 'updateStatus']);
});

