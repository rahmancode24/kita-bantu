@extends('layouts.penerima')

@section('title', 'Daftar Bantuan Saya')

@section('content')
<div class="container-fluid">
  {{-- ✅ Pesan sukses/error --}}
  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  {{-- ✅ Header --}}
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-success mb-0">📋 Daftar Bantuan Saya</h4>
    <a href="{{ route('penerima.bantuan.create') }}" class="btn btn-success">
      <i class="bi bi-plus-circle me-1"></i> Ajukan Bantuan Baru
    </a>
  </div>

  {{-- ✅ Jika tidak ada data --}}
  @if ($bantuans->isEmpty())
    <div class="alert alert-info text-center">
      Belum ada pengajuan bantuan.
      <a href="{{ route('penerima.bantuan.create') }}" class="fw-bold text-success">Ajukan sekarang!</a>

    </div>

  @else
    {{-- ✅ Tabel data --}}
    <div class="table-responsive">
      <table class="table table-bordered align-middle bg-white shadow-sm">
        <thead class="table-success text-center">
          <tr>
            <th style="width:5%">No</th>
            <th>Judul</th>
            <th>Target Dana</th>
            <th>Status</th>
            <th>Tanggal Diajukan</th>
            <th style="width:20%">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($bantuans as $index => $bantuan)
            <tr>
              <td class="text-center">{{ $index + 1 }}</td>
              <td>{{ $bantuan->judul }}</td>
              <td>Rp {{ number_format($bantuan->target_dana, 0, ',', '.') }}</td>
              <td class="text-center">
                @if ($bantuan->status == 'disetujui')
                  <span class="badge bg-success">Disetujui</span>
                @elseif ($bantuan->status == 'ditolak')
                  <span class="badge bg-danger">Ditolak</span>
                @else
                  <span class="badge bg-warning text-dark">Pending</span>
                @endif
              </td>
              <td class="text-center">{{ $bantuan->created_at->format('d M Y') }}</td>
              <td class="text-center d-flex justify-content-center gap-2">

                {{-- Tombol Edit (hanya jika pending) --}}
                @if ($bantuan->status === 'pending')
                  <a href="{{ route('penerima.bantuan.edit', $bantuan->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Edit
                  </a>

                  {{-- Tombol Hapus --}}
                <form action="{{ route('penerima.bantuan.destroy', $bantuan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bi bi-trash"></i> Hapus
                </button>
                </form>
                @endif

                {{-- Tombol Detail (popup modal) --}}
                <a href="{{ route('penerima.bantuan.show', $bantuan->id) }}" class="btn btn-info btn-sm">
                    <i class="bi bi-eye"></i> Detail
                </a>

              </td>
            </tr>

            {{-- === Modal Detail Bantuan === --}}
            <div class="modal fade" id="detailModal{{ $bantuan->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $bantuan->id }}" aria-hidden="true">
              <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalLabel{{ $bantuan->id }}">Detail Bantuan - {{ $bantuan->judul }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    @if($bantuan->gambar)
                      <img src="{{ asset('storage/'.$bantuan->gambar) }}" class="img-fluid rounded mb-3" style="max-height:300px;object-fit:cover;">
                    @endif

                    <p><strong>🎯 Target Dana:</strong> Rp{{ number_format($bantuan->target_dana, 0, ',', '.') }}</p>
                    <p><strong>📅 Diajukan:</strong> {{ $bantuan->created_at->format('d M Y') }}</p>
                    <p><strong>📝 Deskripsi:</strong></p>
                    <p class="text-secondary">{{ $bantuan->deskripsi }}</p>
                    <p><strong>📌 Status:</strong>
                      @if($bantuan->status === 'pending')
                        <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                      @elseif($bantuan->status === 'disetujui')
                        <span class="badge bg-success">Disetujui</span>
                      @else
                        <span class="badge bg-danger">Ditolak</span>
                      @endif
                    </p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                  </div>
                </div>
              </div>
            </div>
            {{-- === End Modal === --}}
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
