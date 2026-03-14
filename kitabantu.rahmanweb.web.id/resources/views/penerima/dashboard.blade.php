@extends('layouts.penerima')

@section('title', 'Dashboard Penerima')

@section('content')
<div class="container-fluid">
  <div class="mb-4">
    <h4 class="fw-bold text-success">👋 Selamat Datang, {{ Auth::user()->name }}</h4>
    <p class="text-muted">Kelola dan pantau pengajuan bantuan Anda di sini.</p>
  </div>

  {{-- Statistik Bantuan --}}
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card bg-warning text-dark shadow-sm text-center p-3">
        <h2 class="fw-bold">{{ $bantuan_pending ?? 0 }}</h2>
        <p class="mb-0">🕓 Bantuan Pending</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card bg-success text-white shadow-sm text-center p-3">
        <h2 class="fw-bold">{{ $bantuan_disetujui ?? 0 }}</h2>
        <p class="mb-0">✅ Bantuan Disetujui</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card bg-danger text-white shadow-sm text-center p-3">
        <h2 class="fw-bold">{{ $bantuan_ditolak ?? 0 }}</h2>
        <p class="mb-0">❌ Bantuan Ditolak</p>
      </div>
    </div>
  </div>

  {{-- 💰 Total Donasi Masuk --}}
    <div class="card shadow-sm mb-4 border-success">
    <div class="card-body text-center">
        <h4 class="fw-bold text-success">💰 Total Donasi Masuk</h4>
        <h2 class="fw-bold text-dark mt-2">Rp {{ number_format($total_donasi_masuk ?? 0, 0, ',', '.') }}</h2>
        <p class="text-muted mb-0">dari seluruh bantuan yang telah disetujui</p>
    </div>
    </div>

  {{-- Aksi Cepat --}}
  <div class="card shadow-sm p-4">
    <h5 class="fw-semibold mb-3 text-success">⚙️ Aksi Cepat</h5>
    <div class="d-flex flex-wrap gap-3">
      <a href="{{ route('penerima.bantuan.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Ajukan Bantuan Baru
      </a>
      <a href="{{ route('penerima.bantuan.index') }}" class="btn btn-outline-success">
        <i class="bi bi-list-ul me-1"></i> Lihat Daftar Bantuan Saya
      </a>
    </div>
  </div>
</div>
@endsection
