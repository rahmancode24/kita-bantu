@extends('layouts.penerima')

@section('title', 'Edit Bantuan')

@section('content')
<div class="container py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-success text-white">
      <h5 class="mb-0">✏️ Edit Pengajuan Bantuan</h5>
    </div>
    <div class="card-body">
      <form action="{{ route('penerima.bantuan.update', $bantuan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
          <label class="form-label fw-semibold">Judul Bantuan</label>
          <input type="text" name="judul" class="form-control" value="{{ old('judul', $bantuan->judul) }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Target Dana</label>
          <input type="number" name="target_dana" class="form-control" value="{{ old('target_dana', $bantuan->target_dana) }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Deskripsi</label>
          <textarea name="deskripsi" rows="5" class="form-control" required>{{ old('deskripsi', $bantuan->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Gambar (opsional)</label>
          <input type="file" name="gambar" class="form-control">
          @if($bantuan->gambar)
            <img src="{{ asset('storage/'.$bantuan->gambar) }}" class="mt-2 rounded" width="200">
          @endif
        </div>

        <div class="d-flex justify-content-between">
          <a href="{{ route('penerima.bantuan.index') }}" class="btn btn-secondary">← Kembali</a>
          <button type="submit" class="btn btn-success">💾 Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
