@extends('layouts.admin')

@section('title', 'Daftar Buku - ZuraBooks')

@section('page-title', 'Daftar Buku')

@section('content')

  {{-- HEADER HALAMAN --}}
  <section class="admin-page-heading">

    <div>
      <h2>Pengelolaan Buku</h2>

      <p>
        Lihat dan kelola seluruh koleksi buku
        yang tersimpan di perpustakaan ZuraBooks.
      </p>
    </div>

    <div class="admin-detail-actions">

      <span class="admin-book-count">
        Total {{ $books->total() }} buku
      </span>

      <a href="{{ route('admin.books.create') }}" class="admin-edit-button">
        + Tambah Buku
      </a>

    </div>

  </section>


  {{-- PENCARIAN DAN FILTER --}}
  <form action="{{ route('admin.books.index') }}" method="GET" class="admin-book-filters">

    {{-- Pencarian judul atau penulis --}}
    <div class="admin-filter-group">
      <label for="admin-book-search">Cari Buku</label>

      <input type="search" id="admin-book-search" name="search" value="{{ $search }}"
        placeholder="Masukkan judul atau nama penulis..." maxlength="100">
    </div>


    {{-- Filter kategori --}}
    <div class="admin-filter-group">
      <label for="admin-category-filter">Kategori</label>

      <select name="category_id" id="admin-category-filter">
        <option value="">Semua Kategori</option>

        @foreach ($categories as $category)
          <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>
            {{ $category->name }}
          </option>
        @endforeach

      </select>
    </div>


    {{-- Tombol pencarian dan reset --}}
    <div class="admin-filter-actions">

      <button type="submit" class="admin-submit-button">
        Cari Buku
      </button>

      <a href="{{ route('admin.books.index') }}" class="admin-cancel-button">
        Reset
      </a>

    </div>

  </form>


  {{-- TABEL DATA BUKU --}}
  <section class="admin-table-card">

    <div class="admin-table-header">
      <h3>Data Koleksi Buku</h3>

      <span>
        Menampilkan {{ $books->count() }} dari
        {{ $books->total() }} buku
      </span>
    </div>


    <div class="admin-table-wrapper">

      <table class="admin-table">

        <thead>
          <tr>
            <th>No.</th>
            <th>Informasi Buku</th>
            <th>Kategori</th>
            <th>Tahun Terbit</th>
            <th>Jumlah Koleksi</th>
            <th>Detail</th>
          </tr>
        </thead>


        <tbody>

          @forelse ($books as $book)

            <tr>

              {{-- Nomor urut --}}
              <td>
                {{ $books->firstItem() + $loop->index }}
              </td>


              {{-- Informasi buku --}}
              <td>

                <div class="admin-book-info">

                  @if ($book->cover)

                    <img src="{{ asset('storage/' . $book->cover) }}" alt="Sampul {{ $book->title }}"
                      class="admin-book-cover">

                  @else

                    <div class="admin-book-cover-placeholder">
                      B
                    </div>

                  @endif

                  <div>
                    <strong>
                      {{ $book->title }}
                    </strong>

                    <span>
                      {{ $book->author }}
                    </span>
                  </div>

                </div>

              </td>


              {{-- Kategori --}}
              <td>
                <span class="admin-category-label">
                  {{ $book->category->name }}
                </span>
              </td>


              {{-- Tahun terbit --}}
              <td>
                {{ $book->publication_year ?? '-' }}
              </td>


              {{-- Jumlah koleksi --}}
              <td>
                {{ $book->jumlah_koleksi }} buku
              </td>


              {{-- Detail --}}
              <td>
                <a href="{{ route('admin.books.show', $book) }}" class="admin-detail-link">
                  Lihat Detail
                </a>
              </td>

            </tr>

          @empty

            {{-- Tampilan ketika hasil pencarian kosong --}}
            <tr>
              <td colspan="6">

                <div class="admin-empty-state">

                  @if ($search || $selectedCategory)

                    <strong>
                      Buku tidak ditemukan
                    </strong>

                    <p>
                      Tidak ada buku yang sesuai
                      dengan pencarian atau filter kategori.
                    </p>

                  @else

                    <strong>
                      Belum ada buku
                    </strong>

                    <p>
                      Data buku belum tersedia di database.
                    </p>

                  @endif

                </div>

              </td>
            </tr>

          @endforelse

        </tbody>

      </table>

    </div>


    {{-- PAGINATION --}}
    @if ($books->hasPages())

      <div class="admin-pagination">

        {{-- Sebelumnya --}}
        @if ($books->onFirstPage())

          <span class="is-disabled">
            Sebelumnya
          </span>

        @else

          <a href="{{ $books->previousPageUrl() }}">
            Sebelumnya
          </a>

        @endif


        {{-- Informasi halaman --}}
        <span>
          Halaman {{ $books->currentPage() }}
          dari {{ $books->lastPage() }}
        </span>


        {{-- Berikutnya --}}
        @if ($books->hasMorePages())

          <a href="{{ $books->nextPageUrl() }}">
            Berikutnya
          </a>

        @else

          <span class="is-disabled">
            Berikutnya
          </span>

        @endif

      </div>

    @endif

  </section>

@endsection