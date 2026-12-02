@extends('layouts.public')

@section('title', 'Katalog Buku - ZuraBooks')

@section('content')

  <section class="catalog-section">

    <div class="catalog-header">
      <span class="section-label">JELAJAHI KOLEKSI</span>

      <h1>Katalog Buku</h1>

      <p>
        Temukan berbagai koleksi buku yang tersedia
        di perpustakaan ZuraBooks.
      </p>

      <div class="catalog-total">
        Terdapat <strong>{{ $books->count() }} buku</strong>
        dalam katalog kami.
      </div>
    </div>

    <div class="book-grid">

      @forelse ($books as $book)

        <article class="book-card">

          {{-- Sampul buku --}}
          <a href="{{ route('books.show', $book) }}" class="book-cover">

            @if ($book->cover)
              <img src="{{ asset('storage/' . $book->cover) }}" alt="Sampul {{ $book->title }}">
            @else
              <div class="book-cover-placeholder">
                <span class="cover-icon">Z</span>
                <span>{{ $book->title }}</span>
              </div>
            @endif

          </a>

          {{-- Informasi buku --}}
          <div class="book-information">

            <span class="book-category">
              {{ $book->category->name }}
            </span>

            <h2>
              <a href="{{ route('books.show', $book) }}">
                {{ $book->title }}
              </a>
            </h2>

            <p class="book-author">
              {{ $book->author }}
            </p>

            <div class="book-card-bottom">
              <span class="book-stock">
                {{ $book->jumlah_koleksi }} Buku
              </span>

              <a href="{{ route('books.show', $book) }}" class="detail-link">
                Detail Buku →
              </a>
            </div>

          </div>

        </article>

      @empty

        <div class="empty-catalog">
          <h2>Belum Ada Koleksi Buku</h2>

          <p>
            Saat ini belum ada buku yang tercatat
            dalam katalog ZuraBooks.
          </p>
        </div>

      @endforelse

    </div>

  </section>

@endsection