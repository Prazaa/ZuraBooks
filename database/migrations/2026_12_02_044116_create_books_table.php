<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel books.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel categories
            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('title');
            $table->string('author');
            $table->text('description');
            $table->unsignedSmallInteger('publication_year')->nullable();
            $table->unsignedInteger('jumlah_koleksi')->default(0);
            $table->string('cover')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Membatalkan pembuatan tabel books.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
