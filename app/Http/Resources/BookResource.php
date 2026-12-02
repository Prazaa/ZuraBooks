<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Mengubah data buku menjadi format JSON.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Identitas buku.
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,

            // Informasi kategori buku.
            'category' => [
                'id' => $this->category?->id,
                'name' => $this->category?->name,
            ],

            // Informasi tambahan buku.
            'publication_year' => $this->publication_year,
            'description' => $this->description,
            'jumlah_koleksi' => $this->jumlah_koleksi,

            // URL sampul buku.
            'cover' => $this->cover
                ? asset('storage/' . $this->cover)
                : null,

            // Waktu pencatatan data.
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}