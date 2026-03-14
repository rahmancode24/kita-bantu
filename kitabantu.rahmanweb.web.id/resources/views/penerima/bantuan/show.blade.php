@extends('layouts.penerima')

@section('title', 'Detail Bantuan')

@section('content')
<div class="container py-4">

  <a href="{{ route('penerima.bantuan.index') }}" class="btn btn-outline-success mb-3">
    ← Kembali ke Daftar Bantuan
  </a>

  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <h3 class="fw-bold text-success mb-3">{{ $bantuan->judul }}</h3>

      @if($bantuan->gambar)
        <img src="{{ asset('storage/'.$bantuan->gambar) }}" class="img-fluid rounded mb-3" style="max-height:300px;object-fit:cover;">
      @endif

      <p><strong>🎯 Target Dana:</strong> Rp{{ number_format($bantuan->target_dana, 0, ',', '.') }}</p>
      <p><strong>📅 Diajukan:</strong> {{ $bantuan->created_at->format('d M Y') }}</p>

      <p class="mt-3"><strong>📝 Deskripsi:</strong></p>
      <p class="text-secondary">{{ $bantuan->deskripsi }}</p>

      <p><strong>📌 Status:</strong>
        @if($bantuan->status === 'pending')
          <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
        @elseif($bantuan->status === 'disetujui')
          <span class="badge bg-success">Disetujui</span>
        @else
          <span class="badge bg-danger">Ditolak</span>
        @endif
      </p>
    </div>
  </div>

  @if($bantuan->status === 'disetujui')
  {{-- 💰 Daftar Donasi Masuk --}}
  <div class="card shadow-sm border-success">
    <div class="card-header bg-success text-white fw-bold">
      💰 Donasi Masuk
    </div>
    <div class="card-body">
      @if($bantuan->donasis->isEmpty())
        <p class="text-muted text-center mb-0">Belum ada donasi masuk untuk bantuan ini.</p>
      @else
        <h5 class="text-center mb-4 fw-bold text-success">
          Total Donasi: Rp {{ number_format($total_donasi, 0, ',', '.') }}
        </h5>
        <div class="table-responsive">
          <table class="table table-bordered align-middle">
            <thead class="table-success">
              <tr class="text-center">
                <th>No</th>
                <th>Nama Donatur</th>
                <th>Jumlah Donasi</th>
                <th>Tanggal Donasi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($bantuan->donasis as $index => $donasi)
                <tr class="text-center">
                  <td>{{ $index + 1 }}</td>
                  <td>{{ $donasi->user->name ?? 'Anonim' }}</td>
                  <td>Rp {{ number_format($donasi->jumlah, 0, ',', '.') }}</td>
                  <td>{{ $donasi->created_at->format('d M Y') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>
  @endif
</div>
@endsection
