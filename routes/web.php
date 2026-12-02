<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookCatalogController;
use Illuminate\Support\Facades\Route;

// =========================================
// HALAMAN PUBLIK
// =========================================

// Halaman utama.
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Katalog buku.
Route::get('/books', [BookCatalogController::class, 'index'])
    ->name('books.index');

// Pencarian dan filter buku menggunakan AJAX.
// Harus diletakkan sebelum route detail buku.
Route::get('/books/search', [BookCatalogController::class, 'search'])
    ->name('books.search');

// Detail buku untuk pengunjung umum.
Route::get('/books/{book}', [BookCatalogController::class, 'show'])
    ->name('books.show');


// =========================================
// AUTENTIKASI ADMIN
// =========================================

// Hanya pengunjung yang belum login yang dapat membuka login.
Route::middleware('guest')->group(function () {

    Route::get('/admin/login', [AuthController::class, 'showLoginForm'])
        ->name('admin.login');

    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('admin.login.submit');
});


// =========================================
// HALAMAN ADMIN
// =========================================

// Semua route di dalam kelompok ini membutuhkan login.
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin.
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');


    // -------------------------------------
    // PENGELOLAAN BUKU
    // -------------------------------------

    // Daftar seluruh buku.
    Route::get('/books', [BookController::class, 'index'])
        ->name('books.index');

    // Formulir tambah buku.
    Route::get('/books/create', [BookController::class, 'create'])
        ->name('books.create');

    // Menyimpan buku baru.
    Route::post('/books', [BookController::class, 'store'])
        ->name('books.store');

    // Formulir edit buku.
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])
        ->name('books.edit');

    // Menyimpan perubahan data buku.
    Route::put('/books/{book}', [BookController::class, 'update'])
        ->name('books.update');

    // Menghapus buku.
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy');

    // Detail buku khusus Admin.
    Route::get('/books/{book}', [BookController::class, 'show'])
        ->name('books.show');

    // -------------------------------------
    // LOGOUT
    // -------------------------------------

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
