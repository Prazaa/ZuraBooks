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
          {{ $book->jumlah_koleksi }} buku
        </span>

        <a href="{{ route('books.show', $book) }}" class="detail-link">
          Detail Buku &rarr;
        </a>

      </div>

    </div>

  </article>

@empty

  <div class="empty-catalog">
    <h2>Buku Tidak Ditemukan</h2>

    <p>
      Maaf, buku yang kamu cari tidak ditemukan
      dalam katalog ZuraBooks.
    </p>
  </div>

@endforelse