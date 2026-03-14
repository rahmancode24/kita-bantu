<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KitaBantu - Bersama Kita Bisa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.jpg') }}">
        <link rel="apple-touch-icon" href="{{ asset('assets/logo.jpg') }}">
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f8fafc; }
    .hero { background: linear-gradient(135deg, #00995c, #007847); color: white; text-align: center; padding: 100px 20px; }
    .hero h1 { font-weight: 700; font-size: 2.5rem; }
    .hero p { font-size: 1.1rem; }
    .card { border: none; transition: all 0.3s ease; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 6px 15px rgba(0,0,0,0.1); }
    footer { background: #00995c; color: white; text-align: center; padding: 15px; margin-top: 40px; }
  </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
      <img src="{{ asset('assets/logo.jpg') }}"
           alt="KitaBantu"
           style="height:36px;">
      <span class="fw-bold text-success">KitaBantu</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        @auth
          <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
          </li>
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="btn btn-outline-danger btn-sm ms-2">Logout</button>
            </form>
          </li>
        @else
          <li class="nav-item">
            <a class="btn btn-outline-success me-2" href="{{ route('login') }}">Login</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-success" href="{{ route('register') }}">Register</a>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
<nav></nav>

{{-- HERO --}}
<section class="hero">
  <div class="container">
    <h1>Bersama Kita Bisa Membantu Sesama 🤝</h1>
    <p class="mt-3">
      KitaBantu adalah platform donasi untuk membantu mereka yang membutuhkan bantuan
      secara transparan dan mudah.
    </p>
    <a href="#bantuan" class="btn btn-light mt-3 px-4 fw-semibold">
      Jelajahi Bantuan <i class="bi bi-arrow-down"></i>
    </a>
  </div>
</section>

{{-- LIST BANTUAN --}}
<div class="container my-5" id="bantuan">
  <h3 class="fw-bold text-success text-center mb-4">💰 Bantuan yang Sedang Berjalan</h3>

  <div class="row g-4">
    @forelse ($bantuans as $bantuan)

      @php
        $terkumpul = (int) ($bantuan->total_terkumpul ?? 0);
        $target = (int) ($bantuan->target_dana ?? 0);
        $percent = ($target > 0)
          ? min(100, (int) round(($terkumpul / $target) * 100))
          : 0;

        if ($percent < 30) {
          $barColor = 'bg-danger';
        } elseif ($percent < 70) {
          $barColor = 'bg-warning';
        } else {
          $barColor = 'bg-success';
        }
      @endphp

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">

          @if($bantuan->gambar)
            <img src="{{ asset('storage/'.$bantuan->gambar) }}"
                 class="card-img-top"
                 style="height:200px;object-fit:cover;">
          @else
            <div class="d-flex align-items-center justify-content-center bg-light"
                 style="height:200px;">
              <span class="text-muted">Tidak ada gambar</span>
            </div>
          @endif

          <div class="card-body">
            <h5 class="card-title fw-semibold text-success">
              {{ $bantuan->judul }}
            </h5>

            <p class="card-text text-muted">
              {{ \Illuminate\Support\Str::limit($bantuan->deskripsi, 100) }}
            </p>

            <small class="text-muted d-block mb-1">
              Rp {{ number_format($terkumpul, 0, ',', '.') }}
              <span class="text-secondary">dari</span>
              Rp {{ number_format($target, 0, ',', '.') }}
            </small>

            <div class="d-flex align-items-center gap-2 mb-3">
              <div class="progress flex-grow-1"
                   style="height:10px; border-radius:20px;">
                <div class="progress-bar {{ $barColor }}"
                     role="progressbar"
                     style="width: {{ $percent }}%; border-radius:20px;">
                </div>
              </div>
              <span class="fw-semibold text-muted" style="min-width:40px;">
                {{ $percent }}%
              </span>
            </div>

            <a href="{{ route('public.detail', $bantuan->id) }}"
               class="btn btn-success w-100">
              Lihat Detail
            </a>
          </div>

        </div>
      </div>

    @empty
      <div class="text-center text-muted py-5">
        Belum ada bantuan yang tersedia.
      </div>
    @endforelse
  </div>
</div>

{{-- FOOTER --}}
<footer>
  <p class="mb-0">
    © {{ date('Y') }} KitaBantu — Bersama Membantu Sesama 🌿
  </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
