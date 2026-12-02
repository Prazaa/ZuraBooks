<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use Illuminate\Support\Facades\Route;

// =========================================
// AUTENTIKASI API
// =========================================

// Login Admin untuk mendapatkan token.
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');
// =========================================
// API BUKU PUBLIK
// =========================================

// Daftar buku.
Route::get('/books', [BookController::class, 'index']);

// Detail buku.
Route::get('/books/{id}', [BookController::class, 'show']);

// =========================================
// API BUKU TERLINDUNGI
// =========================================

Route::middleware('auth:sanctum')->group(function () {

    // Logout dan mencabut token.
    Route::post('/logout', [AuthController::class, 'logout']);

    // Menambahkan buku.
    Route::post('/books', [BookController::class, 'store']);

    // Memperbarui buku.
    Route::put('/books/{id}', [BookController::class, 'update']);

    // Memperbarui sebagian data buku.
    Route::patch('/books/{id}', [BookController::class, 'update']);

    // Menghapus buku.
    Route::delete('/books/{id}', [BookController::class, 'destroy']);
});