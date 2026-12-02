<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - ZuraBooks</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f4f6;
      margin: 0;
      padding: 30px;
    }

    .container {
      max-width: 900px;
      margin: auto;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 15px;
    }

    .logout-button {
      background: #dc2626;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    .card {
      background: white;
      padding: 25px;
      margin-top: 25px;
      border-radius: 10px;
      box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
    }

    .success {
      background: #dcfce7;
      color: #166534;
      padding: 12px;
      border-radius: 6px;
      margin-top: 20px;
    }
  </style>
</head>

<body>
  <main class="container">
    <header class="header">
      <div>
        <h1>ZuraBooks</h1>
        <p>Dashboard Admin</p>
      </div>

      <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-button">
          Logout
        </button>
      </form>
    </header>

    @if (session('success'))
      <div class="success">
        {{ session('success') }}
      </div>
    @endif

    <section class="card">
      <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>

      <p>
        Kamu berhasil masuk ke halaman Admin ZuraBooks.
      </p>

      <p>
        Halaman ini nantinya digunakan untuk mengelola
        koleksi buku dan jumlah koleksi perpustakaan.
      </p>
    </section>
  </main>
</body>

</html>