<header class="site-header">
  <div class="navbar-container">

    {{-- Logo dan nama aplikasi --}}
    <a href="{{ route('home') }}" class="brand">
      <span class="brand-mark">Z</span>

      <span class="brand-text">
        <strong>ZuraBooks</strong>
        <small>LIBRARY & READING SPACE</small>
      </span>
    </a>

    {{-- Navigasi utama --}}
    <nav class="main-nav" aria-label="Navigasi utama">

      <a href="{{ route('home') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
        Beranda
      </a>

      <a href="{{ url('/books') }}" class="nav-link {{ request()->is('books*') ? 'active' : '' }}">
        Katalog
      </a>

    </nav>

  </div>
</header>