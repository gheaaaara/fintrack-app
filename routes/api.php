<?php
// routes/api.php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TransaksiController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Protected (JWT)
Route::middleware('auth:api')->group(function () {
    Route::post('/logout',  [AuthController::class, 'logout']);
    Route::get('/me',       [AuthController::class, 'me']);

    Route::get('/transaksi',          [TransaksiController::class, 'index']);
    Route::post('/transaksi',         [TransaksiController::class, 'store']);
    Route::put('/transaksi/{id}',     [TransaksiController::class, 'update']);
    Route::delete('/transaksi/{id}',  [TransaksiController::class, 'destroy']);

    // Admin only
    Route::get('/admin/users', [TransaksiController::class, 'userList']);
});
