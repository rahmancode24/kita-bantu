<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Bantuan - KitaBantu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f8fafc; }
    .navbar { background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .hero-img { border-radius: 12px; object-fit: cover; max-height: 400px; width: 100%; }
    .card { border: none; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
    .btn-success { background: #00995c; border: none; }
    footer { background: #00995c; color: white; text-align: center; padding: 15px; margin-top: 50px; }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold text-success" href="{{ url('/') }}">💚 KitaBantu</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          @auth
            <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a></li>
          @else
            <li class="nav-item"><a href="{{ route('login') }}" class="btn btn-outline-success me-2">Login</a></li>
            <li class="nav-item"><a href="{{ route('register') }}" class="btn btn-success">Register</a></li>
          @endauth
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-5 pt-5">
    <div class="row">
      <div class="col-lg-6 mb-4">
        @if ($bantuan->gambar)
          <img src="{{ asset('storage/'.$bantuan->gambar) }}" class="hero-img" alt="Gambar Bantuan">
        @else
          <img src="https://via.placeholder.com/600x400?text=Tidak+Ada+Gambar" class="hero-img" alt="Tidak ada gambar">
        @endif
      </div>

      <div class="col-lg-6">
        <h2 class="fw-bold text-success">{{ $bantuan->judul }}</h2>
        <p class="text-muted mb-3"><i class="bi bi-calendar-event"></i> Diajukan: {{ $bantuan->created_at->format('d M Y') }}</p>

        <div class="card p-3 mb-3">
          <p class="mb-2"><strong>🎯 Target Dana:</strong> Rp {{ number_format($target, 0, ',', '.') }}</p>
          <p class="mb-2 text-success"><strong>💰 Dana Terkumpul:</strong> Rp {{ number_format($terkumpul, 0, ',', '.') }}</p>

          <div class="progress mb-2" style="height: 10px;">
            <div class="progress-bar" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <small class="text-muted d-block">{{ $percent }}% tercapai</small>

          <hr>

          <p class="mb-2"><strong>📌 Status:</strong> <span class="badge bg-success">Disetujui</span></p>
        </div>

        <h5 class="fw-semibold mt-3 mb-2">📝 Deskripsi:</h5>
        <p class="text-secondary">{{ $bantuan->deskripsi }}</p>

        {{-- ✅ Riwayat Penyaluran Dana --}}
        <div class="card p-3 mt-4">
          <h5 class="fw-bold mb-3">📦 Penyaluran Dana</h5>

          @if($bantuan->penyaluranDanas->isEmpty())
            <p class="text-muted mb-0">Belum ada penyaluran dana yang dicatat.</p>
          @else
            <ul class="list-group list-group-flush">
              @foreach($bantuan->penyaluranDanas as $p)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <div>
                    <div class="fw-semibold">
                      {{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}
                      — Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                    </div>
                    @if($p->catatan)
                      <small class="text-muted">{{ $p->catatan }}</small>
                    @endif
                  </div>

                  @if($p->bukti)
                    <a href="{{ route('public.penyaluran.bukti', $p->id) }}" target="_blank" class="btn btn-sm btn-outline-success">
                      Lihat Bukti
                    </a>
                  @else
                    <span class="badge bg-secondary">Tidak ada bukti</span>
                  @endif
                </li>
              @endforeach
            </ul>
          @endif
        </div>

        <div class="mt-4">
          @auth
            @if(Auth::user()->role == 'donatur')
              <a href="{{ route('donatur.donasi.create', $bantuan->id) }}" class="btn btn-success px-4">💸 Donasikan Sekarang</a>
            @else
              <p class="text-muted">Hanya donatur yang bisa melakukan donasi.</p>
            @endif
          @else
            <a href="{{ route('login') }}" class="btn btn-outline-success px-4">Login untuk Donasi</a>
          @endauth

          <a href="{{ url('/') }}" class="btn btn-secondary px-4 ms-2">⬅ Kembali</a>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <p class="mb-0">© {{ date('Y') }} KitaBantu — Bersama Membantu Sesama 🌿</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
