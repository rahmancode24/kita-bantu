@extends('layouts.penerima')

@section('title', 'Ajukan Bantuan Baru')

@section('content')
<div class="container-fluid">
  <div class="card shadow-sm border-0">
    <div class="card-body p-4">
      <h4 class="fw-bold text-success mb-4">📝 Form Pengajuan Bantuan</h4>

      {{-- Pesan --}}
      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert alert-danger">
          <strong>Terjadi kesalahan:</strong>
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      {{-- Form --}}
      <form action="{{ route('penerima.bantuan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
          {{-- Judul --}}
          <div class="col-md-6">
            <label for="judul" class="form-label fw-semibold">Judul Bantuan</label>
            <input type="text" name="judul" id="judul"
              value="{{ old('judul') }}"
              class="form-control @error('judul') is-invalid @enderror"
              placeholder="Contoh: Bantuan Dana Pendidikan" required>
            @error('judul')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- Target Dana --}}
          <div class="col-md-6">
            <label for="target_dana" class="form-label fw-semibold">Target Dana (Rp)</label>
            <input type="number" name="target_dana" id="target_dana"
              value="{{ old('target_dana') }}"
              class="form-control @error('target_dana') is-invalid @enderror"
              min="10000" placeholder="Minimal 10.000" required>
            @error('target_dana')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- Deskripsi --}}
          <div class="col-12">
            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Bantuan</label>
            <textarea name="deskripsi" id="deskripsi" rows="5"
              class="form-control @error('deskripsi') is-invalid @enderror"
              placeholder="Jelaskan kebutuhan bantuan Anda secara detail..." required>{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- Gambar --}}
          <div class="col-12">
            <label for="gambar" class="form-label fw-semibold">Upload Gambar (opsional)</label>
            <input type="file" name="gambar" id="gambar"
              class="form-control @error('gambar') is-invalid @enderror"
              accept="image/*">
            @error('gambar')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
          <a href="{{ route('penerima.bantuan.index') }}" class="btn btn-secondary px-4">
            ← Kembali
          </a>
          <button type="submit" class="btn btn-success px-4">
            <i class="bi bi-send me-1"></i> Kirim Pengajuan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
