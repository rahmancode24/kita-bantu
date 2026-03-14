<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Donasi - {{ $bantuan->judul }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow-sm">
    <div class="card-body">

      <h3 class="text-center text-success fw-bold">
        Donasi untuk: {{ $bantuan->judul }}
      </h3>

      <p class="text-center text-muted">
        Target: Rp{{ number_format($bantuan->target_dana, 0, ',', '.') }}
      </p>

      {{-- INFORMASI REKENING DUMMY --}}
      <div class="alert alert-info mt-3">
        <strong>Informasi Rekening Donasi</strong><br>
        Bank: {{ config('app.donation_account.bank') }}<br>
        No Rekening: {{ config('app.donation_account.number') }}<br>
        Atas Nama: {{ config('app.donation_account.name') }}
      </div>

      {{-- NOTIFIKASI --}}
      @if(session('success'))
        <div class="alert alert-success">
          {{ session('success') }}
        </div>
      @endif

      <form action="{{ route('donatur.donasi.store', $bantuan->id) }}" method="POST" class="mt-4">
        @csrf

        {{-- NOMINAL --}}
        <div class="mb-3">
          <label for="jumlah" class="form-label">Nominal Donasi (Rp)</label>
          <input
            type="number"
            name="jumlah"
            id="jumlah"
            class="form-control"
            min="1000"
            required
          >
        </div>

        {{-- METODE PEMBAYARAN (DIKUNCI) --}}
        <div class="mb-3">
          <label class="form-label">Metode Pembayaran</label>
          <input type="text" class="form-control" value="Transfer Bank" disabled>
          <input type="hidden" name="metode" value="transfer_bank">
        </div>

        <div class="d-flex justify-content-between mt-4">
          <a href="{{ route('donatur.bantuan.show', $bantuan->id) }}" class="btn btn-secondary">
            ← Kembali
          </a>
          <button type="submit" class="btn btn-success px-4">
            Kirim Donasi
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

</body>
</html>
