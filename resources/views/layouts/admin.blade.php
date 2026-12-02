<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>@yield('title', 'Panel Admin - ZuraBooks')</title>

  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

  @stack('styles')
</head>

<body>
  <div class="admin-shell">

    @include('admin.partials.sidebar')

    <div class="admin-main">

      <header class="admin-topbar">
        <div>
          <p class="admin-topbar-eyebrow">ZURABOOKS / PANEL ADMIN</p>
          <h1>@yield('page-title', 'Dashboard')</h1>
        </div>

        <span class="admin-user-name">
          {{ auth()->user()->name }}
        </span>
      </header>

      <main class="admin-content">

        @if (session('success'))
          <div class="admin-alert admin-alert-success">
            {{ session('success') }}
          </div>
        @endif

        @yield('content')

      </main>

    </div>
  </div>

  @stack('scripts')
</body>

</html>