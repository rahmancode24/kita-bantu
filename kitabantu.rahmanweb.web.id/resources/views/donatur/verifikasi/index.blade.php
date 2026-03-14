@extends('layouts.donatur')

@section('title', 'Verifikasi Penerima')

@section('content')
<div class="container">
    <h4 class="fw-bold mb-4">Ajukan Verifikasi Penerima</h4>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Jika user sudah diverifikasi --}}
    @if($user->is_verified)
        <div class="alert alert-success">
            Akun Anda <strong>sudah diverifikasi</strong> sebagai penerima bantuan.
        </div>

    {{-- Jika sudah pernah mengajukan --}}
    @elseif($request)
        @if($request->status === 'pending')
            <div class="alert alert-warning">
                Pengajuan Anda sedang <strong>menunggu verifikasi admin</strong>.
            </div>
        @elseif($request->status === 'approved')
            <div class="alert alert-success">
                Pengajuan Anda <strong>disetujui</strong>. Akun Anda sudah menjadi penerima.
            </div>
        @elseif($request->status === 'rejected')
            <div class="alert alert-danger">
                Pengajuan Anda <strong>ditolak</strong>. Silakan ajukan ulang dengan data yang benar.
            </div>
        @endif

    {{-- Form pengajuan --}}
    @else
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('donatur.verifikasi.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Nama & Email (readonly) --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" readonly>
                    </div>

                    {{-- No HP --}}
                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" name="no_hp" class="form-control" required value="{{ old('no_hp') }}">
                        @error('no_hp')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Alasan --}}
                    <div class="mb-3">
                        <label class="form-label">Alasan Mengajukan Bantuan</label>
                        <textarea name="alasan" class="form-control" rows="4" required>{{ old('alasan') }}</textarea>
                        @error('alasan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Dokumen --}}
                    <div class="mb-3">
                        <label class="form-label">Dokumen Pendukung (Opsional)</label>
                        <input type="file" name="dokumen" class="form-control">
                        <small class="text-muted">Format: JPG, PNG, PDF (maks. 2MB)</small>
                        @error('dokumen')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">
                        Ajukan Verifikasi
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
