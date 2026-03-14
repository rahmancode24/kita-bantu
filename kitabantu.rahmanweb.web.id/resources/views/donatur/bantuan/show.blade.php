@extends('layouts.donatur')

@section('title', 'Detail Bantuan')

@section('content')
@php
  $terkumpul = (int) ($bantuan->total_terkumpul ?? 0);
  $target = (int) ($bantuan->target_dana ?? 0);
  $percent = ($target > 0)
    ? min(100, (int) round(($terkumpul / $target) * 100))
    : 0;

  if ($percent < 30) {
    $barColor = 'bg-danger';
  } elseif ($percent < 70) {
    $barColor = 'bg-warning';
  } else {
    $barColor = 'bg-success';
  }
@endphp

<div class="container">
  <div class="card shadow-sm mb-4">

    {{-- HEADER --}}
    <div class="card-body">
      <h4 class="fw-bold text-success mb-3">{{ $bantuan->judul }}</h4>

      @if($bantuan->gambar)
        <img src="{{ asset('storage/'.$bantuan->gambar) }}"
             class="img-fluid rounded mb-3"
             style="max-height:300px;object-fit:cover;">
      @endif

      {{-- TARGET & TERKUMPUL --}}
      <p class="mb-1">
        <strong>🎯 Target Dana:</strong>
        Rp {{ number_format($target, 0, ',', '.') }}
      </p>

      <small class="text-muted d-block mb-1">
        Rp {{ number_format($terkumpul, 0, ',', '.') }}
        <span class="text-secondary">dari</span>
        Rp {{ number_format($target, 0, ',', '.') }}
      </small>

      {{-- PROGRESS BAR OPSI B --}}
      <div class="d-flex align-items-center gap-2 mb-3">
        <div class="progress flex-grow-1" style="height:10px; border-radius:20px;">
          <div class="progress-bar {{ $barColor }}"
               role="progressbar"
               style="width: {{ $percent }}%; border-radius:20px;">
          </div>
        </div>
        <span class="fw-semibold text-muted" style="min-width:40px;">
          {{ $percent }}%
        </span>
      </div>

      <p class="mb-2">
        <strong>📅 Diajukan:</strong>
        {{ $bantuan->created_at->format('d M Y') }}
      </p>

      <p class="mb-1"><strong>📝 Deskripsi:</strong></p>
      <p class="text-secondary">{{ $bantuan->deskripsi }}</p>
    </div>

    {{-- FOOTER ACTION --}}
    <div class="card-footer text-center bg-white">
      <a href="{{ route('donatur.donasi.create', $bantuan->id) }}"
         class="btn btn-success px-4">
        <i class="bi bi-cash-stack"></i> Donasi Sekarang
      </a>

      <a href="{{ route('donatur.bantuan.index') }}"
         class="btn btn-outline-secondary px-4 ms-2">
        Kembali
      </a>
    </div>

  </div>
</div>
@endsection
