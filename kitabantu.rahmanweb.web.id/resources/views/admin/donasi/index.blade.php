@extends('layouts.admin')

@section('title', 'Kelola Donasi - Admin Panel')

@section('content')
<div class="container-fluid py-4">

  {{-- Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-2 mb-md-0 text-primary">💰 Daftar Donasi Masuk</h3>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">
      ← Kembali ke Dashboard
    </a>
  </div>

  {{-- Notifikasi --}}
  @if (session('success'))
    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
  @endif

  {{-- Card Container --}}
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">

      {{-- Responsive Table --}}
      @if($donasis->isEmpty())
        <p class="text-center text-muted py-4 mb-0">Belum ada donasi yang tercatat.</p>
      @else
        <div class="table-responsive">
          <table class="table table-hover table-bordered align-middle mb-0">
            <thead class="table-primary text-center">
              <tr>
                <th>ID</th>
                <th>Donatur</th>
                <th>Bantuan</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($donasis as $donasi)
                <tr>
                  <td class="text-center">{{ $donasi->id }}</td>
                  <td>{{ $donasi->user->name ?? '-' }}</td>
                  <td>{{ $donasi->bantuan->judul ?? '-' }}</td>
                  <td>Rp {{ number_format($donasi->jumlah, 0, ',', '.') }}</td>
                  <td>{{ ucfirst($donasi->metode) }}</td>
                  <td class="text-center">
                    <span class="badge
                      @if($donasi->status === 'sukses') bg-success
                      @elseif($donasi->status === 'pending') bg-warning text-dark
                      @else bg-danger @endif">
                      {{ ucfirst($donasi->status) }}
                    </span>
                  </td>
                  <td>{{ $donasi->created_at->format('d M Y') }}</td>
                  <td class="text-center">
                    @if($donasi->status === 'pending')
                      <form action="{{ route('admin.donasi.approve', $donasi->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                      </form>
                      <form action="{{ route('admin.donasi.reject', $donasi->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                      </form>
                    @else
                      <span class="text-muted">Terverifikasi</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>
</div>

{{-- Style Tambahan --}}
<style>
  .table td, .table th {
    vertical-align: middle;
  }

  /* Responsive Fix */
  @media (max-width: 768px) {
    .table-responsive {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    .table th, .table td {
      white-space: nowrap;
    }

    .btn {
      font-size: 0.8rem;
      padding: 4px 8px;
    }
  }
</style>
@endsection
