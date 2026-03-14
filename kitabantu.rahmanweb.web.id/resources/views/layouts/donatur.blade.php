<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') - KitaBantu Donatur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.jpg') }}">
        <link rel="apple-touch-icon" href="{{ asset('assets/logo.jpg') }}">

  <style>
    body {
      background: #f8fafc;
      font-family: 'Poppins', sans-serif;
    }

    /* Sidebar */
    .sidebar {
      background: linear-gradient(180deg, #00995c, #006f43);
      color: white;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      width: 240px;
      padding-top: 20px;
      transition: all 0.3s ease;
      z-index: 1030;
    }

    .sidebar h5 {
      font-weight: 700;
      margin-left: 15px;
    }

    .sidebar a {
      display: block;
      padding: 10px 20px;
      color: #eaf8f2;
      text-decoration: none;
      border-radius: 8px;
      margin: 5px 10px;
      transition: all 0.3s ease;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background: #ffffff;
      color: #009a5e;
      font-weight: 600;
    }

    .content {
      margin-left: 240px;
      padding: 20px;
      transition: all 0.3s ease;
    }

    .navbar {
      background: white;
      border-bottom: 1px solid #ddd;
    }

    /* Toggle sidebar (mobile) */
    .toggle-btn {
      background: #00995c;
      color: white;
      border: none;
      font-size: 1.2rem;
      padding: 6px 10px;
      border-radius: 5px;
    }

    @media (max-width: 992px) {
      .sidebar {
        left: -240px;
      }

      .sidebar.show {
        left: 0;
      }

      .content {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>

  {{-- Navbar --}}
  <nav class="navbar navbar-light d-flex justify-content-between px-3">
    <div class="d-flex align-items-center">
      <button class="toggle-btn d-lg-none me-3" id="toggleSidebar"><i class="bi bi-list"></i></button>
      <span class="fw-bold text-success">💚 KitaBantu Donatur</span>
    </div>
    <div>
      <span class="me-3 text-secondary">👋 Halo, {{ Auth::user()->name }}</span>
      <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
      </form>
    </div>
  </nav>

  {{-- Sidebar --}}
  <div class="sidebar" id="sidebarMenu">
    <h5 class="mb-4 ms-2"><i class="bi bi-heart-fill"></i> KitaBantu</h5>
    <a href="{{ route('donatur.dashboard') }}" class="{{ request()->routeIs('donatur.dashboard') ? 'active' : '' }}">
      <i class="bi bi-house-door"></i> Dashboard
    </a>
    <a href="{{ route('donatur.bantuan.index') }}" class="{{ request()->routeIs('donatur.bantuan.*') ? 'active' : '' }}">
      <i class="bi bi-hand-index-thumb"></i> Lihat Bantuan
    </a>
    <a href="{{ route('donatur.donasi.index') }}" class="{{ request()->routeIs('donatur.donasi.*') ? 'active' : '' }}">
      <i class="bi bi-cash-coin"></i> Donasi Saya
    </a>
    <a href="{{ route('donatur.verifikasi.index') }}"
        class="{{ request()->routeIs('donatur.verifikasi.*') ? 'active' : '' }}">
        <i class="bi bi-person-check"></i> Ajukan Diri Jadi Penerima
    </a>
    <hr class="text-white mx-3">

    <a href="{{ url('/') }}">
      <i class="bi bi-arrow-left-circle"></i> Kembali ke Halaman Utama
    </a>


  </div>

  {{-- Konten --}}
  <div class="content">
    <main class="mt-4">
      @yield('content')
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebarMenu');

    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('show');
    });
  </script>
</body>
</html>
