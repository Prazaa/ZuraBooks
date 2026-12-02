@extends('layouts.admin')

@section('title', 'Daftar Buku - ZuraBooks')

@section('page-title', 'Daftar Buku')

@section('content')

  {{-- =========================================
  HEADER HALAMAN
  ========================================= --}}

  <section class="admin-page-heading">

    <div>
      <h2>Pengelolaan Buku</h2>

      <p>
        Lihat dan kelola seluruh koleksi buku
        yang tersimpan di perpustakaan ZuraBooks.
      </p>
    </div>

    <span class="admin-book-count">
      Total {{ $books->total() }} buku
    </span>

  </section>


  {{-- =========================================
  TABEL DATA BUKU
  ========================================= --}}

  <section class="admin-table-card">

    <div class="admin-table-header">
      <h3>Data Koleksi Buku</h3>

      <span>
        Daftar buku perpustakaan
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

              {{-- Nomor urut buku --}}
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


              {{-- Kategori buku --}}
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


              {{-- Detail buku khusus Admin --}}
              <td>

                <a href="{{ route('admin.books.show', $book) }}" class="admin-detail-link">
                  Lihat Detail
                </a>

              </td>

            </tr>

          @empty

            {{-- Tampilan jika belum ada buku --}}
            <tr>
              <td colspan="6">

                <div class="admin-empty-state">

                  <strong>
                    Belum ada buku
                  </strong>

                  <p>
                    Data buku belum tersedia di database.
                  </p>

                </div>

              </td>
            </tr>

          @endforelse

        </tbody>

      </table>

    </div>


    {{-- =========================================
    PAGINATION
    ========================================= --}}

    @if ($books->hasPages())

      <div class="admin-pagination">

        {{-- Tombol sebelumnya --}}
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


        {{-- Tombol berikutnya --}}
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