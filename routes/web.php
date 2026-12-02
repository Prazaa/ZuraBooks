<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookCatalogController;
use Illuminate\Support\Facades\Route;

// Halaman utama publik.
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Katalog dan detail buku.
Route::get('/books', [BookCatalogController::class, 'index'])
    ->name('books.index');

Route::get('/books/{book}', [BookCatalogController::class, 'show'])
    ->name('books.show');

// Route untuk pengunjung yang belum login.
Route::middleware('guest')->group(function () {

    Route::get('/admin/login', [AuthController::class, 'showLoginForm'])
        ->name('admin.login');

    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('admin.login.submit');
});

// Route khusus Admin yang sudah login.
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});