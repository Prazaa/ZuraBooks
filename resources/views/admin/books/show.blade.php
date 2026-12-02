@extends('layouts.admin')

@section('title', 'Detail Buku - ZuraBooks')

@section('page-title', 'Detail Buku')

@section('content')

  <div class="admin-detail-heading">

    <div>
      <h2>Informasi Buku</h2>
      <p>Detail koleksi buku yang tersimpan di ZuraBooks.</p>
    </div>

    <div class="admin-detail-actions">

      {{-- Tombol Edit --}}
      <a href="{{ route('admin.books.edit', $book) }}" class="admin-edit-button">
        Edit Buku
      </a>

      {{-- Formulir Hapus --}}
      <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="admin-delete-form"
        onsubmit="return confirm('Apakah kamu yakin ingin menghapus buku ini? Data buku dan sampulnya akan dihapus secara permanen.')">
        @csrf
        @method('DELETE')

        <button type="submit" class="admin-delete-button">
          Hapus Buku
        </button>
      </form>

      {{-- Kembali ke daftar --}}
      <a href="{{ route('admin.books.index') }}" class="admin-back-button">
        Kembali ke Daftar
      </a>

    </div>

  </div>

  <section class="admin-book-detail-card">

    <div class="admin-detail-cover">
      @if ($book->cover)
        <img src="{{ asset('storage/' . $book->cover) }}" alt="Sampul {{ $book->title }}">
      @else
        <div class="admin-detail-cover-placeholder">
          <span>B</span>
          <p>{{ $book->title }}</p>
        </div>
      @endif
    </div>

    <div class="admin-detail-information">

      <span class="admin-category-label">
        {{ $book->category->name }}
      </span>

      <h2>{{ $book->title }}</h2>

      <p class="admin-detail-author">
        Ditulis oleh {{ $book->author }}
      </p>

      <div class="admin-detail-divider"></div>

      <h3>Identitas Buku</h3>

      <div class="admin-detail-metadata">

        <div>
          <span>ID Buku</span>
          <strong>{{ $book->id }}</strong>
        </div>

        <div>
          <span>Kategori</span>
          <strong>{{ $book->category->name }}</strong>
        </div>

        <div>
          <span>Tahun Terbit</span>
          <strong>{{ $book->publication_year ?? '-' }}</strong>
        </div>

        <div>
          <span>Jumlah Koleksi</span>
          <strong>{{ $book->jumlah_koleksi }} buku</strong>
        </div>

      </div>

    </div>

  </section>

  <section class="admin-description-card">
    <h3>Deskripsi Buku</h3>

    <p>{{ $book->description }}</p>
  </section>

@endsection