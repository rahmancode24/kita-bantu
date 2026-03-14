@extends('layouts.donatur')

@section('title', 'Donasi Saya')

@section('content')
<div class="container-fluid">
  <h4 class="fw-bold text-success mb-4">💸 Riwayat Donasi Saya</h4>

  {{-- Pesan notifikasi --}}
  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  @if ($donasis->isEmpty())
    <div class="alert alert-info text-center">
      Belum ada donasi yang Anda lakukan.
      <a href="{{ route('donatur.bantuan.index') }}" class="fw-bold text-success">
        Lihat Bantuan Sekarang!
      </a>
    </div>
  @else
    <div class="table-responsive">
      <table class="table table-bordered align-middle bg-white shadow-sm">
        <thead class="table-success text-center">
          <tr>
            <th>No</th>
            <th>Judul Bantuan</th>
            <th>Jumlah Donasi</th>
            <th>Status</th>
            <th>Tanggal</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($donasis as $index => $donasi)
            <tr>
              <td class="text-center">{{ $index + 1 }}</td>
              <td>{{ $donasi->bantuan->judul ?? '-' }}</td>
              <td>Rp {{ number_format($donasi->jumlah, 0, ',', '.') }}</td>

              <td class="text-center">
                @if ($donasi->status === 'sukses')
                  <span class="badge bg-success">Sukses</span>
                @elseif ($donasi->status === 'pending')
                  <span class="badge bg-warning text-dark">Pending</span>
                @elseif ($donasi->status === 'gagal')
                  <span class="badge bg-danger">Ditolak</span>
                @else
                  <span class="badge bg-secondary">Tidak Diketahui</span>
                @endif
              </td>

              <td class="text-center">{{ $donasi->created_at->format('d M Y') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
