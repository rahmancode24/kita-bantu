<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notifikasi Donasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="mb-4 fw-bold text-success text-center">🔔 Notifikasi Donasi</h3>

      @if ($notifications->isEmpty())
        <div class="alert alert-info text-center">
          Belum ada notifikasi saat ini.
        </div>
      @else
        <div class="list-group">
          @foreach ($notifications as $notif)
            @php
              $data = $notif->data;
              $judul = $data['judul_bantuan'] ?? 'Donasi';
              $status = $data['status'] ?? '-';
              $jumlah = $data['jumlah'] ?? 0;
            @endphp

            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-start">
              <div>
                <h6 class="fw-bold mb-1">{{ $judul }}</h6>
                <p class="mb-1">Status:
                  @if ($status === 'disetujui')
                    <span class="badge bg-success">Disetujui</span>
                  @elseif ($status === 'ditolak')
                    <span class="badge bg-danger">Ditolak</span>
                  @else
                    <span class="badge bg-secondary">{{ ucfirst($status) }}</span>
                  @endif
                </p>
                <small>Jumlah: Rp{{ number_format($jumlah, 0, ',', '.') }}</small>
              </div>
              <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
            </div>
          @endforeach
        </div>
      @endif

      <div class="text-center mt-4">
        <a href="{{ route('donatur.donasi.index') }}" class="btn btn-secondary px-4">← Kembali ke Donasi</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
