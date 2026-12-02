<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * Menampilkan daftar seluruh buku.
     */
    public function index(): View
    {
        $books = Book::with('category')
            ->orderBy('title')
            ->paginate(10);

        return view('admin.books.index', compact('books'));
    }

    /**
     * Menampilkan detail buku untuk Admin.
     */
    public function show(Book $book): View
    {
        $book->load('category');

        return view('admin.books.show', compact('book'));
    }
}