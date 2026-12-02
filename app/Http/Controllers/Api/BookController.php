<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Menampilkan daftar buku dengan pencarian dan filter.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        // Memvalidasi parameter pencarian dan kategori.
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
        ]);

        // Mengambil data buku beserta kategorinya.
        $query = Book::with('category');

        // Mencari berdasarkan judul atau nama penulis.
        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Memfilter berdasarkan kategori.
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Mengurutkan dan membatasi hasil menjadi 10 buku per halaman.
        $books = $query
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        // Mengembalikan hasil dalam format JSON.
        return BookResource::collection($books);
    }

    /**
     * Menampilkan detail satu buku.
     */
    public function show(string $id): BookResource
    {
        // Mencari buku berdasarkan ID beserta kategorinya.
        $book = Book::with('category')->findOrFail($id);

        return new BookResource($book);
    }

    /**
     * Menambahkan buku baru.
     */
    public function store(Request $request): JsonResponse
    {
        // Memvalidasi data buku.
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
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

        // Mengunggah sampul jika tersedia.
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')
                ->store('books', 'public');
        } else {
            $validated['cover'] = null;
        }

        // Menyimpan buku ke database.
        $book = Book::create($validated);

        // Mengembalikan data buku dengan status HTTP 201.
        return (new BookResource($book->load('category')))
            ->response()
            ->setStatusCode(201);
    }


    /**
     * Memperbarui data buku.
     */
    public function update(Request $request, string $id): BookResource
    {
        // Mencari buku berdasarkan ID.
        $book = Book::findOrFail($id);

        // Membedakan validasi PUT dan PATCH.
        $isPatch = $request->isMethod('patch');

        $requiredOrSometimes = $isPatch ? 'sometimes' : 'required';

        // Memvalidasi data yang dikirim.
        $validated = $request->validate([
            'title' => [
                $requiredOrSometimes,
                'string',
                'max:255',
            ],
            'author' => [
                $requiredOrSometimes,
                'string',
                'max:255',
            ],
            'category_id' => [
                $requiredOrSometimes,
                'integer',
                'exists:categories,id',
            ],
            'publication_year' => [
                ...($isPatch ? ['sometimes'] : []),
                'nullable',
                'integer',
                'min:1000',
                'max:' . date('Y'),
            ],
            'description' => [
                $requiredOrSometimes,
                'string',
            ],
            'jumlah_koleksi' => [
                $requiredOrSometimes,
                'integer',
                'min:0',
            ],
            'cover' => [
                ...($isPatch ? ['sometimes'] : []),
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Menyimpan lokasi sampul lama.
        $oldCover = $book->cover;

        // Mengunggah sampul baru jika tersedia.
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')
                ->store('books', 'public');
        }

        // Memperbarui data buku.
        $book->update($validated);

        // Menghapus sampul lama setelah pembaruan berhasil.
        if ($request->hasFile('cover') && $oldCover) {
            Storage::disk('public')->delete($oldCover);
        }

        return new BookResource($book->load('category'));
    }


    /**
     * Menghapus buku beserta sampulnya.
     */
    public function destroy(string $id): JsonResponse
    {
        // Mencari buku berdasarkan ID.
        $book = Book::findOrFail($id);

        // Menyimpan lokasi sampul sebelum buku dihapus.
        $coverPath = $book->cover;

        // Menghapus data buku dari database.
        $book->delete();

        // Menghapus file sampul dari storage.
        if ($coverPath) {
            Storage::disk('public')->delete($coverPath);
        }

        return response()->json([
            'message' => 'Buku berhasil dihapus.',
        ]);
    }
}