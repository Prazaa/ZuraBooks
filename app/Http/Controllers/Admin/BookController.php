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
     * Menampilkan daftar buku dengan pencarian dan filter kategori.
     */
    public function index(Request $request): View
    {
        // Memvalidasi parameter pencarian dan kategori.
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        // Membuat query dasar untuk mengambil data buku.
        $query = Book::with('category');

        // Pencarian berdasarkan judul atau nama penulis.
        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori.
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Mengurutkan dan membatasi hasil menjadi 10 buku per halaman.
        $books = $query
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        // Mengambil daftar kategori untuk pilihan filter.
        $categories = Category::orderBy('name')->get();

        // Menyiapkan nilai pencarian dan kategori yang sedang dipilih.
        $search = $filters['search'] ?? '';
        $selectedCategory = $filters['category_id'] ?? '';

        return view('admin.books.index', compact(
            'books',
            'categories',
            'search',
            'selectedCategory'
        ));
    }

    /**
     * Menampilkan formulir tambah buku.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.books.create', compact('categories'));
    }

    /**
     * Menyimpan buku baru.
     */
    public function store(Request $request): RedirectResponse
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

        // Mengunggah sampul jika Admin memilih gambar.
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')
                ->store('books', 'public');
        } else {
            $validated['cover'] = null;
        }

        // Menyimpan data buku baru ke database.
        $book = Book::create($validated);

        return redirect()
            ->route('admin.books.show', $book)
            ->with('success', 'Buku berhasil ditambahkan.');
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

        // Menyimpan lokasi sampul lama.
        $oldCover = $book->cover;

        // Jika Admin mengunggah sampul baru.
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')
                ->store('books', 'public');
        }

        // Memperbarui data buku di database.
        $book->update($validated);

        // Menghapus sampul lama setelah data berhasil diperbarui.
        if ($request->hasFile('cover') && $oldCover) {
            Storage::disk('public')->delete($oldCover);
        }

        return redirect()
            ->route('admin.books.show', $book)
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    /**
     * Menghapus buku dan file sampulnya.
     */
    public function destroy(Book $book): RedirectResponse
    {
        // Menyimpan lokasi sampul sebelum data buku dihapus.
        $coverPath = $book->cover;

        // Menghapus data buku dari database.
        $book->delete();

        // Menghapus salinan sampul dari Laravel Storage.
        if ($coverPath) {
            Storage::disk('public')->delete($coverPath);
        }

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}