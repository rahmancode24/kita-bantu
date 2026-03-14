@extends('layouts.admin')

@section('title', 'Kelola Role Pengguna - Admin Panel')

@section('content')
<div class="container-fluid py-4">

  {{-- Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-2 mb-md-0 text-primary">👥 Kelola Role Pengguna</h3>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">
      ← Kembali ke Dashboard
    </a>
  </div>

  {{-- Notifikasi --}}
  @if (session('success'))
    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
  @endif

  {{-- Tabel Pengguna --}}
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-gradient text-white" style="background: linear-gradient(90deg,#4f46e5,#9333ea);">
      <h5 class="mb-0 fw-semibold">📋 Daftar Pengguna</h5>
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle mb-0">
          <thead class="table-primary text-center">
            <tr>
              <th>ID</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Role Saat Ini</th>
              <th style="min-width: 230px;">Ubah Role</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($users as $user)
            <tr>
              <td class="text-center">{{ $user->id }}</td>
              <td>{{ $user->name }}</td>
              <td>{{ $user->email }}</td>
              <td class="text-center">
                <span class="badge bg-{{
                  $user->role === 'admin' ? 'danger' :
                  ($user->role === 'donatur' ? 'success' : 'info text-dark') }}">
                  {{ ucfirst($user->role) }}
                </span>
              </td>
              <td>
                <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST" class="d-flex flex-wrap gap-2 justify-content-center">
                  @csrf
                  <select name="role" class="form-select form-select-sm w-auto" required>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="donatur" {{ $user->role === 'donatur' ? 'selected' : '' }}>Donatur</option>
                    <option value="penerima" {{ $user->role === 'penerima' ? 'selected' : '' }}>Penerima</option>
                  </select>
                  <button type="submit" class="btn btn-success btn-sm">Simpan</button>
                </form>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">Belum ada pengguna terdaftar.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Footer --}}
  <div class="text-center mt-4 text-muted small">
    KitaBantu © 2025
  </div>
</div>

{{-- Style tambahan --}}
<style>
  .table td, .table th {
    vertical-align: middle;
  }

  @media (max-width: 768px) {
    .table-responsive {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    .btn {
      font-size: 0.8rem;
      padding: 4px 8px;
    }

    select.form-select-sm {
      min-width: 100px;
    }
  }
</style>
@endsection
