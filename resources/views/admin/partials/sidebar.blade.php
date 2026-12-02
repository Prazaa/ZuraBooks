<aside class="admin-sidebar">

  <a href="{{ route('admin.dashboard') }}" class="admin-brand">
    <span class="admin-brand-mark">Z</span>

    <span class="admin-brand-text">
      <strong>ZuraBooks</strong>
      <small>ADMIN PANEL</small>
    </span>
  </a>

  <nav class="admin-nav" aria-label="Navigasi Admin">

    <p class="admin-nav-label">MENU UTAMA</p>

    <a href="{{ route('admin.dashboard') }}"
      class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">

      <span class="admin-nav-icon">DB</span>
      <span>Dashboard</span>

    </a>

    <a href="{{ route('admin.books.index') }}"
      class="admin-nav-link {{ request()->routeIs('admin.books.*') ? 'is-active' : '' }}">

      <span class="admin-nav-icon">IB</span>
      <span>Data Buku</span>

    </a>

  </nav>

  <div class="admin-sidebar-bottom">

    <a href="{{ route('home') }}" class="admin-site-link">
      Lihat Website
    </a>

    <form action="{{ route('admin.logout') }}" method="POST">
      @csrf

      <button type="submit" class="admin-logout-button">
        Keluar
      </button>
    </form>

  </div>

</aside>