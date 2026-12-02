@extends('layouts.public')

@section('title', $book->title . ' - ZuraBooks')

@section('content')

  <section class="detail-section">

    <a href="{{ route('books.index') }}" class="back-catalog">
      ← Kembali ke Katalog
    </a>

    <div class="book-detail-container">

      {{-- Sampul buku --}}
      <div class="detail-cover">

        @if ($book->cover)
          <img src="{{ asset('storage/' . $book->cover) }}" alt="Sampul {{ $book->title }}">
        @else
          <div class="detail-cover-placeholder">
            <span>Z</span>
            <p>{{ $book->title }}</p>
          </div>
        @endif

      </div>

      {{-- Informasi buku --}}
      <div class="detail-information">

        <span class="book-category">
          {{ $book->category->name }}
        </span>

        <h1>{{ $book->title }}</h1>

        <p class="detail-author">
          Ditulis oleh <strong>{{ $book->author }}</strong>
        </p>

        <div class="detail-divider"></div>

        <h3>Tentang Buku</h3>

        <p class="detail-description">
          {{ $book->description }}
        </p>

        <div class="detail-metadata">

          <div>
            <span>Tahun Terbit</span>
            <strong>
              {{ $book->publication_year ?? 'Tidak diketahui' }}
            </strong>
          </div>

          <div>
            <span>Kategori</span>
            <strong>{{ $book->category->name }}</strong>
          </div>

          <div>
            <span>Jumlah Koleksi</span>
            <strong>
              {{ $book->jumlah_koleksi }} Buku
            </strong>
          </div>

        </div>

        @if ($book->jumlah_koleksi > 0)
          <div class="collection-status available">
            Buku tercatat dalam koleksi perpustakaan.
          </div>
        @else
          <div class="collection-status unavailable">
            Buku belum tersedia dalam koleksi perpustakaan.
          </div>
        @endif

      </div>

    </div>

  </section>

@endsection