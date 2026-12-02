<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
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

    /**
     * Menampilkan formulir edit buku.
     */
    public function edit(Book $book): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * Memperbarui data buku.
     */
    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'publication_year' => [
                'nullable',
                'integer',
                'min:1000',
                'max:' . date('Y'),
            ],
            'description' => ['required', 'string'],
            'jumlah_koleksi' => ['required', 'integer', 'min:0'],
            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Simpan lokasi sampul lama.
        $oldCover = $book->cover;

        // Jika Admin mengunggah sampul baru.
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')
                ->store('books', 'public');
        }

        // Perbarui data buku di database.
        $book->update($validated);

        // Hapus sampul lama setelah data berhasil diperbarui.
        if ($request->hasFile('cover') && $oldCover) {
            Storage::disk('public')->delete($oldCover);
        }

        return redirect()
            ->route('admin.books.show', $book)
            ->with('success', 'Data buku berhasil diperbarui.');
    }
}