@extends('layouts.admin')

@section('title', 'Penyaluran Dana')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold mb-0">📦 Penyaluran Dana</h4>
  <a href="{{ route('admin.penyaluran.create') }}" class="btn btn-success btn-sm">
    <i class="bi bi-plus-circle"></i> Catat Penyaluran
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:60px;">#</th>
            <th>Judul Bantuan</th>
            <th style="width:180px;">Target</th>
            <th style="width:180px;">Terkumpul</th>
            <th style="width:180px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($bantuans as $i => $b)
            @php
              $target = (int) ($b->target_dana ?? 0);
              $terkumpul = (int) ($b->total_terkumpul ?? 0);
            @endphp
            <tr>
              <td>{{ $i + 1 }}</td>
              <td class="fw-semibold">{{ $b->judul }}</td>
              <td>Rp {{ number_format($target, 0, ',', '.') }}</td>
              <td class="text-success fw-semibold">Rp {{ number_format($terkumpul, 0, ',', '.') }}</td>
              <td>
                <a class="btn btn-primary btn-sm" href="{{ route('admin.penyaluran.show', $b->id) }}">
                  <i class="bi bi-eye"></i> Riwayat
                </a>
                <a class="btn btn-outline-success btn-sm" href="{{ route('admin.penyaluran.create', ['bantuan_id' => $b->id]) }}">
                  <i class="bi bi-plus-circle"></i> Catat
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                Belum ada bantuan yang disetujui.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
