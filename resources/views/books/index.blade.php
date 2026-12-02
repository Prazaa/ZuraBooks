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

    </div>

    {{-- Pencarian dan filter buku --}}
    <div class="catalog-tools" id="catalog-tools" data-search-url="{{ route('books.search') }}">

      <div class="catalog-control">
        <label for="book-search">Cari Buku</label>

        <input type="search" id="book-search" placeholder="Cari judul atau nama penulis..." autocomplete="off">
      </div>

      <div class="catalog-control">
        <label for="category-filter">Kategori Buku</label>

        <select id="category-filter">
          <option value="">Semua Kategori</option>

          @foreach ($categories as $category)
            <option value="{{ $category->id }}">
              {{ $category->name }}
            </option>
          @endforeach

        </select>
      </div>

    </div>

    {{-- Informasi jumlah hasil --}}
    <div class="catalog-total" aria-live="polite">
      Menampilkan <strong id="book-total">{{ $books->count() }}</strong>
      buku.
      <span id="catalog-status"></span>
    </div>

    {{-- Daftar buku --}}
    <div class="book-grid" id="book-results">

      @include('books.partials.list', ['books' => $books])

    </div>

  </section>

@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {

      // Mengambil elemen HTML yang diperlukan.
      const catalogTools = document.getElementById('catalog-tools');
      const searchInput = document.getElementById('book-search');
      const categoryFilter = document.getElementById('category-filter');
      const bookResults = document.getElementById('book-results');
      const bookTotal = document.getElementById('book-total');
      const catalogStatus = document.getElementById('catalog-status');

      // Mengambil alamat route pencarian dari Laravel.
      const searchUrl = catalogTools.dataset.searchUrl;

      // Menyimpan timer pencarian dan request yang sedang berjalan.
      let searchTimer = null;
      let activeRequest = null;

      /**
       * Mengambil hasil pencarian buku dari Laravel.
       */
      async function loadBooks() {

        // Membatalkan request sebelumnya jika masih berjalan.
        if (activeRequest) {
          activeRequest.abort();
        }

        activeRequest = new AbortController();

        const controller = activeRequest;

        // Menyiapkan parameter pencarian.
        const params = new URLSearchParams();

        const search = searchInput.value.trim();
        const categoryId = categoryFilter.value;

        if (search !== '') {
          params.append('search', search);
        }

        if (categoryId !== '') {
          params.append('category_id', categoryId);
        }

        const queryString = params.toString();

        const url = queryString
          ? `${searchUrl}?${queryString}`
          : searchUrl;

        try {

          catalogStatus.textContent = 'Memuat buku...';

          bookResults.setAttribute('aria-busy', 'true');

          // Mengirim request AJAX menggunakan Fetch API.
          const response = await fetch(url, {
            headers: {
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            },
            signal: controller.signal
          });

          if (!response.ok) {
            throw new Error('Gagal mengambil data buku.');
          }

          // Mengubah response JSON menjadi objek JavaScript.
          const data = await response.json();

          // Mengganti daftar buku tanpa memuat ulang halaman.
          bookResults.innerHTML = data.html;

          // Memperbarui jumlah buku yang ditemukan.
          bookTotal.textContent = data.total;

          catalogStatus.textContent =
            `${data.total} buku ditemukan.`;

        } catch (error) {

          // Request yang dibatalkan tidak perlu dianggap error.
          if (error.name !== 'AbortError') {
            console.error(error);

            catalogStatus.textContent =
              'Terjadi kesalahan saat mengambil data buku.';
          }

        } finally {

          // Hanya request terbaru yang mengubah status tampilan.
          if (!controller.signal.aborted) {
            bookResults.removeAttribute('aria-busy');
            activeRequest = null;
          }

        }
      }

      // Pencarian dilakukan setelah pengguna berhenti mengetik.
      searchInput.addEventListener('input', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
          loadBooks();
        }, 350);

      });

      // Filter langsung dijalankan ketika kategori berubah.
      categoryFilter.addEventListener('change', function () {

        loadBooks();

      });

    });
  </script>
@endpush