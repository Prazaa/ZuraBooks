<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - ZuraBooks</title>

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      background: #f3f4f6;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .login-card {
      background: white;
      width: 100%;
      max-width: 420px;
      padding: 38px;
      border-radius: 14px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    .brand {
      color: #275c45;
      font-size: 27px;
      font-weight: bold;
      margin-bottom: 8px;
    }

    .subtitle {
      color: #6b7280;
      font-size: 14px;
      margin-bottom: 30px;
    }

    h1 {
      font-size: 23px;
      margin-bottom: 22px;
      color: #1f2937;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-size: 14px;
      font-weight: bold;
      color: #374151;
    }

    input {
      width: 100%;
      padding: 12px;
      border: 1px solid #d1d5db;
      border-radius: 7px;
      margin-bottom: 18px;
      font-size: 14px;
    }

    input:focus {
      outline: none;
      border-color: #275c45;
    }

    button {
      width: 100%;
      padding: 13px;
      border: none;
      border-radius: 7px;
      background: #275c45;
      color: white;
      font-size: 15px;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background: #1e4937;
    }

    .error {
      color: #dc2626;
      font-size: 13px;
      margin: -10px 0 15px;
    }

    .success {
      color: #166534;
      background: #dcfce7;
      padding: 11px;
      border-radius: 7px;
      font-size: 14px;
      margin-bottom: 18px;
    }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 22px;
      color: #275c45;
      text-decoration: none;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <main class="login-card">
    <div class="brand">ZuraBooks</div>

    <p class="subtitle">
      Sistem Informasi Katalog Perpustakaan
    </p>

    <h1>Login Admin</h1>

    @if (session('success'))
      <div class="success">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
      @csrf

      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email Admin"
        autocomplete="username" required autofocus>

      @error('email')
        <div class="error">{{ $message }}</div>
      @enderror

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Masukkan password"
        autocomplete="current-password" required>

      @error('password')
        <div class="error">{{ $message }}</div>
      @enderror

      <button type="submit">Masuk</button>
    </form>

    <a href="{{ route('home') }}" class="back-link">
      Kembali ke halaman utama
    </a>
  </main>
</body>

</html>