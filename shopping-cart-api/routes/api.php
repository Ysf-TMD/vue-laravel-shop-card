<?php
use Illuminate\Support\Facades\Route;

Route::post("/register",\App\Http\Controllers\Api\AuthController::class."@register");
Route::post("/login",[\App\Http\Controllers\Api\AuthController::class,"login"]);
Route::get("/products",\App\Http\Controllers\Api\ProductController::class."@index");
Route::get("/products/{show}" , [\App\Http\Controllers\Api\ProductController::class."@show"]);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
    Route::get('/user', [\App\Http\Controllers\Api\AuthController::class, 'user']);
// Cart routes
    Route::get('/cart', [\App\Http\Controllers\Api\CartController::class, 'index']);
    Route::post('/cart/add', [\App\Http\Controllers\Api\CartController::class, 'add']);
    Route::put('/cart/items/{item}', [\App\Http\Controllers\Api\CartController::class, 'update']);
    Route::delete('/cart/items/{item}', [\App\Http\Controllers\Api\CartController::class, 'remove']);
    Route::delete('/cart/clear', [\App\Http\Controllers\Api\CartController::class, 'clear']);
});
