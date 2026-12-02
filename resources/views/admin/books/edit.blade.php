@extends('layouts.admin')

@section('title', 'Edit Buku - ZuraBooks')

@section('page-title', 'Edit Buku')

@section('content')

  {{-- Header halaman --}}
  <section class="admin-page-heading">
    <div>
      <h2>Edit Identitas Buku</h2>
      <p>
        Ubah informasi buku yang tersimpan di koleksi ZuraBooks.
      </p>
    </div>

    <span class="admin-book-count">
      ID Buku: {{ $book->id }}
    </span>
  </section>


  {{-- Pesan validasi --}}
  @if ($errors->any())
    <div class="admin-form-errors">
      <strong>Periksa kembali data yang dimasukkan:</strong>

      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif


  {{-- Formulir edit buku --}}
  <section class="admin-form-card">

    <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="admin-form-grid">

        {{-- Judul buku --}}
        <div class="admin-form-group">
          <label for="title">Judul Buku</label>

          <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" maxlength="255" required>

          @error('title')
            <small class="admin-field-error">{{ $message }}</small>
          @enderror
        </div>


        {{-- Penulis --}}
        <div class="admin-form-group">
          <label for="author">Penulis</label>

          <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" maxlength="255"
            required>

          @error('author')
            <small class="admin-field-error">{{ $message }}</small>
          @enderror
        </div>


        {{-- Kategori --}}
        <div class="admin-form-group">
          <label for="category_id">Kategori</label>

          <select id="category_id" name="category_id" required>
            <option value="">Pilih Kategori</option>

            @foreach ($categories as $category)
              <option value="{{ $category->id }}" @selected(
                old('category_id', $book->category_id) == $category->id
              )>
                {{ $category->name }}
              </option>
            @endforeach

          </select>

          @error('category_id')
            <small class="admin-field-error">{{ $message }}</small>
          @enderror
        </div>


        {{-- Tahun terbit --}}
        <div class="admin-form-group">
          <label for="publication_year">Tahun Terbit</label>

          <input type="number" id="publication_year" name="publication_year"
            value="{{ old('publication_year', $book->publication_year) }}" min="1000" max="{{ date('Y') }}">

          @error('publication_year')
            <small class="admin-field-error">{{ $message }}</small>
          @enderror
        </div>


        {{-- Jumlah koleksi --}}
        <div class="admin-form-group">
          <label for="jumlah_koleksi">Jumlah Koleksi</label>

          <input type="number" id="jumlah_koleksi" name="jumlah_koleksi"
            value="{{ old('jumlah_koleksi', $book->jumlah_koleksi) }}" min="0" required>

          @error('jumlah_koleksi')
            <small class="admin-field-error">{{ $message }}</small>
          @enderror
        </div>


        {{-- Sampul buku --}}
        <div class="admin-form-group admin-form-full">

          <label for="cover">Sampul Buku</label>

          @if ($book->cover)
            <div class="admin-current-cover">
              <img src="{{ asset('storage/' . $book->cover) }}" alt="Sampul {{ $book->title }}">

              <span>Sampul saat ini</span>
            </div>
          @else
            <p class="admin-cover-note">
              Buku ini belum memiliki sampul.
            </p>
          @endif

          <input type="file" id="cover" name="cover" accept=".jpg,.jpeg,.png,.webp">

          <small class="admin-input-help">
            Kosongkan apabila tidak ingin mengganti sampul.
            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
          </small>

          @error('cover')
            <small class="admin-field-error">{{ $message }}</small>
          @enderror

        </div>


        {{-- Deskripsi --}}
        <div class="admin-form-group admin-form-full">
          <label for="description">Deskripsi Buku</label>

          <textarea id="description" name="description" rows="7"
            required>{{ old('description', $book->description) }}</textarea>

          @error('description')
            <small class="admin-field-error">{{ $message }}</small>
          @enderror
        </div>

      </div>


      {{-- Tombol aksi --}}
      <div class="admin-form-actions">

        <a href="{{ route('admin.books.show', $book) }}" class="admin-cancel-button">
          Batal
        </a>

        <button type="submit" class="admin-submit-button">
          Simpan Perubahan
        </button>

      </div>

    </form>

  </section>

@endsection