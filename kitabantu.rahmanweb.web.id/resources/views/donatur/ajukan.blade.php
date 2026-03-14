@extends('layouts.donatur')

@section('title', 'Ajukan Diri Jadi Penerima Bantuan')

@section('content')
<div class="container py-5 text-center">
  <h3 class="fw-bold text-success mb-3">🪪 Ajukan Diri Jadi Penerima Bantuan</h3>
  <div class="card shadow-sm p-4 mx-auto" style="max-width: 600px;">
    <p class="text-muted mb-4">
      Terima kasih atas niat baik Anda untuk menjadi penerima bantuan di platform <strong>KitaBantu</strong>.
    </p>
    <p class="mb-4">
      Untuk proses verifikasi dan kelengkapan data,
      <strong>silakan hubungi admin melalui kontak resmi</strong> agar mendapatkan panduan lebih lanjut.
    </p>
    <a href="mailto:admin@kitabantu.com" class="btn btn-success">
      ✉️ Hubungi Admin
    </a>
  </div>
</div>
@endsection
