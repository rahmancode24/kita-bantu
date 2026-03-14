@extends('layouts.donatur')

@section('title', 'Daftar Bantuan yang Tersedia')

@section('content')
<div class="container-fluid">
  <h4 class="fw-bold text-success mb-4">🎯 Daftar Bantuan yang Tersedia</h4>

  {{-- ✅ Pesan sukses/error --}}
  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  {{-- ✅ Jika tidak ada bantuan --}}
  @if ($bantuans->isEmpty())
    <div class="alert alert-info text-center">
      Belum ada bantuan yang disetujui untuk didonasikan.
    </div>
  @else
    <div class="row">
      @foreach ($bantuans as $bantuan)
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            @if($bantuan->gambar)
              <img src="{{ asset('storage/'.$bantuan->gambar) }}" class="card-img-top" style="height:200px;object-fit:cover;">
            @else
              <div class="bg-light text-center py-5 text-muted">Tidak ada gambar</div>
            @endif

            <div class="card-body">
              <h5 class="card-title fw-semibold">{{ $bantuan->judul }}</h5>
              <p class="mb-2 text-muted" style="min-height:60px;">{{ Str::limit($bantuan->deskripsi, 80) }}</p>
              <p class="mb-2"><strong>🎯 Target:</strong> Rp{{ number_format($bantuan->target_dana,0,',','.') }}</p>
              <p><strong>📌 Status:</strong>
                <span class="badge bg-{{ $bantuan->status === 'disetujui' ? 'success' : 'secondary' }}">
                  {{ ucfirst($bantuan->status) }}
                </span>
              </p>
            </div>

            <div class="card-footer bg-white border-0 text-center">
              <a href="{{ route('donatur.bantuan.show', $bantuan->id) }}" class="btn btn-success">
                <i class="bi bi-eye"></i> Lihat Detail
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
