@extends('layouts.admin')

@section('title', 'Verifikasi Penerima')

@section('content')
<div class="container">
    <h3 class="mb-4 fw-bold">Verifikasi Penerima</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Status</th>
                        <th style="width:120px;">Detail</th>
                        <th style="width:180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($requests as $req)
                    <tr>
                        <td>{{ $req->user->name ?? '-' }}</td>
                        <td>{{ $req->user->email ?? '-' }}</td>
                        <td>{{ $req->no_hp }}</td>
                        <td>
                            @if($req->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($req->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <button
                                class="btn btn-sm btn-outline-primary"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#detail{{ $req->id }}"
                                aria-expanded="false"
                                aria-controls="detail{{ $req->id }}"
                            >
                                Lihat
                            </button>
                        </td>

                        <td class="text-center">
                            @if($req->status == 'pending')
                                <form action="{{ route('admin.verifikasi.approve', $req->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Setujui</button>
                                </form>

                                <form action="{{ route('admin.verifikasi.reject', $req->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                            @else
                                <span class="text-muted fst-italic">Selesai</span>
                            @endif
                        </td>
                    </tr>

                    <tr class="collapse" id="detail{{ $req->id }}">
                        <td colspan="6">
                            <div class="p-3 bg-light rounded">
                                <p class="mb-1"><strong>Alamat:</strong> {{ $req->alamat }}</p>
                                <p class="mb-1"><strong>Alasan:</strong> {{ $req->alasan }}</p>

                                <p class="mb-0">
                                    <strong>Dokumen:</strong>
                                    @if($req->dokumen)
                                        <a href="{{ route('admin.verifikasi.dokumen', $req->id) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-secondary ms-2">
                                            Lihat Dokumen
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak ada dokumen</span>
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada pengajuan verifikasi.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
