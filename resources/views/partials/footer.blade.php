<footer class="site-footer">
  <div class="footer-container">

    <div class="footer-brand">
      <a href="{{ route('home') }}" class="footer-logo">
        ZuraBooks
      </a>

      <p>
        Temukan berbagai koleksi buku menarik dan
        nikmati pengalaman membaca di perpustakaan kami.
      </p>
    </div>

    <div class="footer-links">
      <h3>Navigasi</h3>

      <a href="{{ route('home') }}">Beranda</a>
      <a href="{{ url('/books') }}">Katalog</a>
    </div>

    <div class="footer-links">
      <h3>Area Pengelola</h3>

      @auth
        <a href="{{ route('admin.dashboard') }}">
          Dashboard Admin
        </a>
      @else
        <a href="{{ route('admin.login') }}">
          Masuk Admin
        </a>
      @endauth
    </div>

  </div>

  <div class="footer-bottom">
    &copy; {{ date('Y') }} ZuraBooks.
    Sistem Informasi Katalog Perpustakaan.
  </div>
</footer>