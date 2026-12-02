<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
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
     * Mencari dan memfilter buku menggunakan AJAX.
     */
    public function search(Request $request): JsonResponse
    {
        // Memvalidasi input pencarian dan kategori.
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        // Menyiapkan query buku beserta kategorinya.
        $query = Book::with('category')
            ->orderBy('title');

        // Mencari berdasarkan judul atau nama penulis.
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Memfilter berdasarkan kategori yang dipilih.
        if (!empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        $books = $query->get();

        // Mengirim hasil pencarian dalam bentuk JSON.
        return response()->json([
            'html' => view('books.partials.list', compact('books'))->render(),
            'total' => $books->count(),
        ]);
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