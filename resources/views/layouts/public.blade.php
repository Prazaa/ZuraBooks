<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>@yield('title', 'ZuraBooks - Perpustakaan')</title>

  <meta name="description" content="ZuraBooks, sistem informasi katalog dan pengelolaan koleksi buku perpustakaan.">

  <link rel="stylesheet" href="{{ asset('css/zurabooks.css') }}">

  @stack('styles')
</head>

<body>

  {{-- Navbar publik --}}
  @include('partials.navbar')

  {{-- Konten masing-masing halaman --}}
  <main id="main-content">
    @yield('content')
  </main>

  {{-- Footer --}}
  @include('partials.footer')

  {{-- Tempat CSS dan JavaScript tambahan --}}
  @stack('scripts')

</body>

</html>