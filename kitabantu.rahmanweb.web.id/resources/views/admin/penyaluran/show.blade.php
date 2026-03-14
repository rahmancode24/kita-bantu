@extends('layouts.admin')

@section('title', 'Riwayat Penyaluran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="fw-bold mb-0">📄 Riwayat Penyaluran</h4>
    <div class="text-muted">{{ $bantuan->judul }}</div>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.penyaluran.create', ['bantuan_id' => $bantuan->id]) }}" class="btn btn-success btn-sm">
      <i class="bi bi-plus-circle"></i> Catat Penyaluran
    </a>
    <a href="{{ route('admin.penyaluran.index') }}" class="btn btn-outline-secondary btn-sm">
      Kembali
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

@php
  $target = (int) ($bantuan->target_dana ?? 0);
  $terkumpul = (int) ($bantuan->total_terkumpul ?? 0);
  $total_disalurkan = (int) ($penyalurans->sum('jumlah'));
  $sisa = max(0, $terkumpul - $total_disalurkan);
@endphp

<div class="card shadow-sm mb-3">
  <div class="card-body">
    <div class="row g-2">
      <div class="col-md-3">
        <div class="text-muted small">Target</div>
        <div class="fw-bold">Rp {{ number_format($target, 0, ',', '.') }}</div>
      </div>
      <div class="col-md-3">
        <div class="text-muted small">Terkumpul</div>
        <div class="fw-bold text-success">Rp {{ number_format($terkumpul, 0, ',', '.') }}</div>
      </div>
      <div class="col-md-3">
        <div class="text-muted small">Total Disalurkan</div>
        <div class="fw-bold text-primary">Rp {{ number_format($total_disalurkan, 0, ',', '.') }}</div>
      </div>
      <div class="col-md-3">
        <div class="text-muted small">Sisa</div>
        <div class="fw-bold">Rp {{ number_format($sisa, 0, ',', '.') }}</div>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:60px;">#</th>
            <th style="width:140px;">Tanggal</th>
            <th style="width:180px;">Jumlah</th>
            <th>Catatan</th>
            <th style="width:140px;">Bukti</th>
          </tr>
        </thead>
        <tbody>
          @forelse($penyalurans as $i => $p)
            <tr>
              <td>{{ $i + 1 }}</td>
              <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
              <td class="fw-semibold">Rp {{ number_format((int)$p->jumlah, 0, ',', '.') }}</td>
              <td class="text-muted">{{ $p->catatan ?? '-' }}</td>
              <td>
                @if($p->bukti)
                  <a class="btn btn-outline-primary btn-sm"
                     href="{{ route('public.penyaluran.bukti', $p->id) }}"
                     target="_blank">
                    <i class="bi bi-file-earmark"></i> Lihat
                  </a>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                Belum ada penyaluran dana yang dicatat.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
