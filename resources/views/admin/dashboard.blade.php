@extends('layouts.admin')

@section('title', 'Dashboard Admin - ZuraBooks')

@section('page-title', 'Dashboard')

@section('content')

  <section class="admin-welcome-card">
    <p class="admin-welcome-label">DASHBOARD</p>

    <h2>
      Selamat datang, {{ auth()->user()->name }}!
    </h2>

    <p>
      Selamat datang di panel Admin ZuraBooks.
      Melalui halaman ini, Admin dapat mengelola katalog
      dan koleksi buku perpustakaan.
    </p>

    <p>
      Gunakan menu navigasi di sebelah kiri untuk mengakses
      fitur pengelolaan yang tersedia.
    </p>
  </section>

@endsection