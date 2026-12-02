
@extends('layouts.public')

@section('title', 'Beranda - ZuraBooks')

@section('content')

    <section class="welcome-preview">

        <div class="welcome-eyebrow">
            LIBRARY & READING SPACE
        </div>

        <h1>
            Selamat datang di <span>ZuraBooks.</span>
        </h1>

        <p>
            Temukan beragam koleksi buku menarik untuk menambah wawasan,
            memperoleh inspirasi, dan menikmati pengalaman membaca
            di perpustakaan kami.
        </p>

        <a href="{{ url('/books') }}" class="welcome-button">
            Jelajahi Katalog
        </a>

    </section>

@endsection
