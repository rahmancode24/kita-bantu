<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard Penerima - KitaBantu')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.jpg') }}">
        <link rel="apple-touch-icon" href="{{ asset('assets/logo.jpg') }}">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f5f6fa;
    }

    /* Sidebar */
    .sidebar {
      height: 100vh;
      width: 240px;
      background: linear-gradient(180deg, #16a34a, #0f766e);
      position: fixed;
      top: 0;
      left: 0;
      color: white;
      transition: all 0.3s;
      z-index: 100;
    }

    .sidebar .brand {
      font-weight: 700;
      text-align: center;
      padding: 18px;
      border-bottom: 1px solid rgba(255,255,255,0.2);
    }

    .sidebar a {
      display: block;
      padding: 12px 20px;
      color: #fff;
      text-decoration: none;
      transition: 0.2s;
    }

    .sidebar a:hover, .sidebar a.active {
      background: rgba(255,255,255,0.25);
      border-left: 4px solid #fff;
      padding-left: 16px;
    }

    /* Main */
    .main {
      margin-left: 240px;
      padding: 20px;
      transition: all 0.3s;
    }

    /* Topbar */
    .topbar {
      background: white;
      border-bottom: 1px solid #e5e7eb;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 99;
    }

    .toggle-btn {
      display: none;
      cursor: pointer;
      color: #16a34a;
    }

    /* Responsive */
    @media (max-width: 992px) {
      .sidebar {
        left: -240px;
      }
      .sidebar.active {
        left: 0;
      }
      .main {
        margin-left: 0;
      }
      .toggle-btn {
        display: block;
      }
    }
  </style>
</head>

<body>
  {{-- Sidebar --}}
  <div class="sidebar" id="sidebar">
    <div class="brand">🌿 KitaBantu</div>
    <a href="{{ route('penerima.dashboard') }}" class="{{ request()->routeIs('penerima.dashboard') ? 'active' : '' }}">
      <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>
    <a href="{{ route('penerima.bantuan.index') }}" class="{{ request()->routeIs('penerima.bantuan.index') ? 'active' : '' }}">
      <i class="bi bi-list-ul me-2"></i> Daftar Bantuan Saya
    </a>
    <a href="{{ route('penerima.bantuan.create') }}" class="{{ request()->routeIs('penerima.bantuan.create') ? 'active' : '' }}">
      <i class="bi bi-plus-circle me-2"></i> Ajukan Bantuan
    </a>
    <hr class="text-white mx-3">

    <a href="{{ url('/') }}">
      <i class="bi bi-arrow-left-circle"></i> Kembali ke Halaman Utama
    </a>

  </div>

  {{-- Main --}}
  <div class="main">
    {{-- Topbar --}}
    <div class="topbar">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-list fs-4 toggle-btn" id="toggleSidebar"></i>
        <h5 class="mb-0 fw-semibold text-success">@yield('title', 'Dashboard Penerima')</h5>
      </div>
      <div>
        <span class="me-3">👋 Halo, {{ Auth::user()->name ?? 'Penerima' }}</span>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="btn btn-outline-danger btn-sm">Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
      </div>
    </div>

    {{-- Konten Dinamis --}}
    <main class="mt-4">
      @yield('content')
    </main>
  </div>

  <script>
    document.getElementById('toggleSidebar').addEventListener('click', function () {
      document.getElementById('sidebar').classList.toggle('active');
    });
  </script>
</body>
</html>
