@extends('layouts.donatur')

@section('title', 'Dashboard Donatur')

@section('content')
<div class="container-fluid py-4">
  <h3 class="fw-bold text-success mb-4">
    Selamat Datang, {{ Auth::user()->name }} 👋
  </h3>

  <div class="card shadow-sm border-0">
    <div class="card-body text-center">
      <h5 class="fw-semibold mb-3">Terima kasih telah menjadi bagian dari KitaBantu 🙏</h5>
      <p class="text-muted">
        Anda dapat melihat berbagai bantuan yang sedang berjalan dan berkontribusi melalui donasi Anda.
      </p>
      <a href="{{ route('donatur.bantuan.index') }}" class="btn btn-success px-4">
        <i class="bi bi-hand-index-thumb"></i> Lihat Bantuan yang Tersedia
      </a>
    </div>
  </div>
</div>
@endsection
