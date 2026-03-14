@extends('layouts.admin')

@section('title', 'Verifikasi Pengajuan Bantuan')

@section('content')
<div class="container-fluid py-4">

  {{-- Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-2 mb-md-0">📋 Daftar Pengajuan Bantuan</h3>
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
      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle mb-0">
          <thead class="table-primary text-center">
            <tr>
              <th style="width: 50px;">No</th>
              <th>Judul</th>
              <th>Pengaju</th>
              <th>Target Dana</th>
              <th style="min-width: 250px;">Deskripsi</th>
              <th>Status</th>
              <th style="min-width: 180px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($bantuans as $index => $bantuan)
            <tr>
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="fw-semibold">{{ $bantuan->judul }}</td>
              <td>{{ $bantuan->user->name }}</td>
              <td>Rp {{ number_format($bantuan->target_dana, 0, ',', '.') }}</td>
              <td style="white-space: normal; word-wrap: break-word;">{{ Str::limit($bantuan->deskripsi, 120) }}</td>
              <td class="text-center">
                <span class="badge bg-{{
                  $bantuan->status == 'disetujui' ? 'success' :
                  ($bantuan->status == 'ditolak' ? 'danger' : 'secondary') }}">
                  {{ ucfirst($bantuan->status) }}
                </span>
              </td>
              <td class="text-center">
                @if ($bantuan->status == 'pending')
                  <form action="{{ route('admin.bantuan.approve', $bantuan->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                  </form>
                  <form action="{{ route('admin.bantuan.reject', $bantuan->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                  </form>
                @else
                  <button class="btn btn-outline-secondary btn-sm" disabled>Terverifikasi</button>
                @endif
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">
                Belum ada pengajuan bantuan.
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

{{-- Styling tambahan --}}
<style>
  .table td, .table th {
    vertical-align: middle;
  }

  /* Responsive fix untuk mobile */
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
