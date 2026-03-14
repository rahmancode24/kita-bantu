@extends('layouts.admin')

@section('title', 'Catat Penyaluran Dana')

@section('content')
<h4 class="fw-bold mb-3">➕ Catat Penyaluran Dana</h4>

@if ($errors->any())
  <div class="alert alert-danger">
    <div class="fw-semibold mb-1">Ada error:</div>
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card shadow-sm">
  <div class="card-body">
    <form action="{{ route('admin.penyaluran.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label class="form-label fw-semibold">Pilih Bantuan</label>
        <select name="bantuan_id" class="form-select" required>
          <option value="">-- Pilih --</option>
          @foreach($bantuans as $b)
            <option value="{{ $b->id }}" {{ (old('bantuan_id', $selected) == $b->id) ? 'selected' : '' }}>
              {{ $b->judul }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label fw-semibold">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
        </div>

        <div class="col-md-8">
          <label class="form-label fw-semibold">Jumlah (Rp)</label>
          <input type="number" name="jumlah" class="form-control" min="1000" value="{{ old('jumlah') }}" required>
        </div>
      </div>

      <div class="mt-3">
        <label class="form-label fw-semibold">Bukti (jpg/png/pdf) (opsional)</label>
        <input type="file" name="bukti" class="form-control">
        <small class="text-muted">Max 2MB. Jika sering PostTooLarge, kecilkan file atau naikkan limit upload di hosting.</small>
      </div>

      <div class="mt-3">
        <label class="form-label fw-semibold">Catatan (opsional)</label>
        <textarea name="catatan" class="form-control" rows="3">{{ old('catatan') }}</textarea>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-success">
          <i class="bi bi-save"></i> Simpan
        </button>
        <a href="{{ route('admin.penyaluran.index') }}" class="btn btn-outline-secondary">
          Kembali
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
