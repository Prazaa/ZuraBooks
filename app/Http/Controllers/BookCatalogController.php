<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\View\View;

class BookCatalogController extends Controller
{
    /**
     * Menampilkan seluruh katalog buku.
     */
    public function index(): View
    {
        $books = Book::with('category')
            ->orderBy('title')
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories'));
    }

    /**
     * Menampilkan detail sebuah buku.
     */
    public function show(Book $book): View
    {
        $book->load('category');

        return view('books.show', compact('book'));
    }
}