<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin') - KitaBantu</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { background: #f5f7fb; }
    .sidebar {
      height: 100vh;
      position: fixed;
      width: 230px;
      background: linear-gradient(180deg, #5b2be0, #6a2be0);
      padding-top: 20px;
      color: white;
    }
    .sidebar a {
      display: block;
      padding: 12px 20px;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      margin: 5px 10px;
      transition: 0.3s;
    }
    .sidebar a:hover, .sidebar a.active {
      background: rgba(255,255,255,0.2);
    }
    .content {
      margin-left: 240px;
      padding: 25px;
    }
  </style>
</head>
<body>

  {{-- Sidebar --}}
  <div class="sidebar">
    <h4 class="text-center fw-bold mb-4">⚙️ KitaBantu</h4>

    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="{{ route('admin.donasi.index') }}" class="{{ request()->routeIs('admin.donasi.*') ? 'active' : '' }}">
      <i class="bi bi-cash-coin"></i> Donasi
    </a>

    {{-- ✅ MENU BARU: Penyaluran Dana --}}
    <a href="{{ route('admin.penyaluran.index') }}" class="{{ request()->routeIs('admin.penyaluran.*') ? 'active' : '' }}">
      <i class="bi bi-send-check"></i> Penyaluran Dana
    </a>

    <a href="{{ route('admin.bantuan.index') }}" class="{{ request()->routeIs('admin.bantuan.*') ? 'active' : '' }}">
      <i class="bi bi-folder2-open"></i> Bantuan
    </a>

    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
      <i class="bi bi-people"></i> Pengguna
    </a>

    <a href="{{ route('admin.verifikasi.index') }}" class="{{ request()->routeIs('admin.verifikasi.*') ? 'active' : '' }}">
      <i class="bi bi-person-check"></i> Verifikasi Penerima
    </a>

    <hr class="text-white">

    <a href="{{ route('public.home') }}">
      <i class="bi bi-arrow-left-circle"></i> Kembali ke Halaman Utama
    </a>
  </div>

  {{-- Konten --}}
  <div class="content">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm rounded mb-4 px-3">
      <div class="container-fluid">
        <span class="navbar-brand fw-bold">Panel Admin</span>

        <div class="d-flex align-items-center">
          <span class="me-3">👋 Halo, {{ Auth::user()->name }}</span>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger btn-sm">Logout</button>
          </form>
        </div>
      </div>
    </nav>

    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
