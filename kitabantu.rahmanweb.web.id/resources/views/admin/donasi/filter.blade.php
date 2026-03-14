@extends('layouts.admin')

@section('content')
<div class="container py-4">
  <h3 class="mb-3">📊 Hasil Filter Donasi</h3>

  <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">← Kembali</a>

  <table class="table table-bordered">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Donatur</th>
        <th>Bantuan</th>
        <th>Jumlah</th>
        <th>Status</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      @forelse($donasis as $donasi)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $donasi->user->name ?? '-' }}</td>
          <td>{{ $donasi->bantuan->judul ?? '-' }}</td>
          <td>Rp {{ number_format($donasi->jumlah, 0, ',', '.') }}</td>
          <td>
            @if($donasi->status == 'sukses')
              <span class="badge bg-success">Sukses</span>
            @elseif($donasi->status == 'pending')
              <span class="badge bg-warning text-dark">Pending</span>
            @else
              <span class="badge bg-danger">Ditolak</span>
            @endif
          </td>
          <td>{{ $donasi->created_at->format('d M Y') }}</td>
        </tr>
      @empty
        <tr><td colspan="6" class="text-center text-muted">Tidak ada data</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
