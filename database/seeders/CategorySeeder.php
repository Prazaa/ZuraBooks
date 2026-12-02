<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Menambahkan kategori buku awal.
     */
    public function run(): void
    {
        $categories = [
            'Komedi',
            'Drama',
            'Fiksi',
            'Fantasi',
            'Horor',
            'Romansa',
            'Science Fiction',
            'Misteri',
            'Pengembangan Diri',
            'Pendidikan',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate([
                'name' => $category,
            ]);
        }
    }
}