<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class BookSeeder extends Seeder
{
    /**
     * Menambahkan data buku contoh beserta sampulnya.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'category' => 'Drama',
                'description' => 'Kisah perjuangan sekelompok anak dalam memperoleh pendidikan dan mengejar impian di tengah keterbatasan.',
                'publication_year' => 2005,
                'jumlah_koleksi' => 3,
                'cover_file' => 'Laskar Pelangi.webp',
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'category' => 'Pengembangan Diri',
                'description' => 'Buku yang membahas bagaimana perubahan kecil dan kebiasaan sederhana dapat memberikan dampak besar dalam kehidupan.',
                'publication_year' => 2018,
                'jumlah_koleksi' => 2,
                'cover_file' => 'Atomic Habits.jpg',
            ],
            [
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'category' => 'Fantasi',
                'description' => 'Petualangan Bilbo Baggins dalam perjalanan bersama para kurcaci untuk mendapatkan kembali harta mereka.',
                'publication_year' => 1937,
                'jumlah_koleksi' => 2,
                'cover_file' => 'The Hobbit.jpg',
            ],
            [
                'title' => 'The Martian',
                'author' => 'Andy Weir',
                'category' => 'Science Fiction',
                'description' => 'Kisah seorang astronaut yang berusaha bertahan hidup seorang diri di planet Mars.',
                'publication_year' => 2011,
                'jumlah_koleksi' => 1,
                'cover_file' => 'The Martian.jpg',
            ],
            [
                'title' => 'The Shining',
                'author' => 'Stephen King',
                'category' => 'Horor',
                'description' => 'Cerita tentang sebuah keluarga yang tinggal di hotel terpencil dan mengalami berbagai kejadian misterius.',
                'publication_year' => 1977,
                'jumlah_koleksi' => 2,
                'cover_file' => 'The Shining.jpg',
            ],
        ];

        foreach ($books as $bookData) {

            // Mencari kategori berdasarkan nama.
            $category = Category::where(
                'name',
                $bookData['category']
            )->first();

            // Menghentikan proses jika kategori tidak ditemukan.
            if (!$category) {
                throw new RuntimeException(
                    "Kategori {$bookData['category']} belum tersedia. Jalankan CategorySeeder terlebih dahulu."
                );
            }

            // Membuat buku jika belum tersedia.
            $book = Book::firstOrCreate(
                [
                    'title' => $bookData['title'],
                    'author' => $bookData['author'],
                ],
                [
                    'category_id' => $category->id,
                    'description' => $bookData['description'],
                    'publication_year' => $bookData['publication_year'],
                    'jumlah_koleksi' => $bookData['jumlah_koleksi'],
                    'cover' => null,
                ]
            );

            // Mengisi sampul hanya jika buku belum memiliki sampul.
            if (!$book->cover) {

                // Lokasi gambar bawaan di dalam repository.
                $sourcePath = database_path(
                    'seeders/assets/books/' . $bookData['cover_file']
                );

                // Memastikan file gambar tersedia.
                if (!is_file($sourcePath)) {
                    throw new RuntimeException(
                        "File sampul {$bookData['cover_file']} tidak ditemukan."
                    );
                }

                // Membuat nama file penyimpanan yang lebih rapi.
                $extension = strtolower(
                    pathinfo($bookData['cover_file'], PATHINFO_EXTENSION)
                );

                $coverPath = 'books/'
                    . Str::slug($bookData['title'])
                    . '.'
                    . $extension;

                // Menyalin gambar ke Laravel Storage jika belum tersedia.
                if (!Storage::disk('public')->exists($coverPath)) {

                    $contents = file_get_contents($sourcePath);

                    if ($contents === false) {
                        throw new RuntimeException(
                            "Gagal membaca file sampul {$bookData['cover_file']}."
                        );
                    }

                    $stored = Storage::disk('public')->put(
                        $coverPath,
                        $contents
                    );

                    if (!$stored) {
                        throw new RuntimeException(
                            "Gagal menyimpan sampul {$bookData['title']}."
                        );
                    }
                }

                // Menyimpan lokasi sampul ke database.
                $book->update([
                    'cover' => $coverPath,
                ]);
            }
        }
    }
}