@extends('layouts.admin')

@section('title', 'Dashboard Admin - Statistik Donasi')

@section('content')
<div class="container-fluid">
  <h3 class="fw-bold mb-4">📊 Statistik Donasi</h3>

  {{-- Statistik Box --}}
  <div class="row text-center mb-4">
    <div class="col-md-3">
  <div class="card gradient-bg stat-box text-dark p-3">
    <h3>{{ number_format($total_donasi, 0, ',', '.') }}</h3>
    <p class="mb-0 fw-semibold">💰 Total Donasi Masuk</p>
  </div>
</div>

    <div class="col-md-3">
      <div class="card bg-success text-white stat-box p-3">
        <h3>{{ $donasi_sukses }}</h3>
        <p class="mb-0">✅ Donasi Sukses</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card bg-warning text-dark stat-box p-3">
        <h3>{{ $donasi_pending }}</h3>
        <p class="mb-0">🕓 Donasi Pending</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card bg-danger text-white stat-box p-3">
        <h3>{{ $donasi_ditolak }}</h3>
        <p class="mb-0">❌ Donasi Ditolak</p>
      </div>
    </div>
  </div>

  {{-- Filter Form --}}
  <div class="card p-3 mb-4">
    <form action="{{ route('admin.donasi.filter') }}" method="GET" class="row g-3 align-items-end">
      <div class="col-md-3">
        <label for="start_date" class="form-label">Dari Tanggal</label>
        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
      </div>

      <div class="col-md-3">
        <label for="end_date" class="form-label">Sampai Tanggal</label>
        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
      </div>

      <div class="col-md-3">
        <label for="status" class="form-label">Status Donasi</label>
        <select name="status" id="status" class="form-select">
          <option value="">Semua</option>
          <option value="sukses" {{ request('status') == 'sukses' ? 'selected' : '' }}>Sukses</option>
          <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>
      </div>

      <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100">🔍 Tampilkan</button>
      </div>
    </form>
  </div>

  {{-- Tombol Export --}}
  <div class="text-center mb-4">
    <a href="{{ route('admin.donasi.export.excel') }}" class="btn btn-success me-2">⬇️ Export Excel</a>
    <a href="{{ route('admin.donasi.export.pdf') }}" class="btn btn-danger">⬇️ Export PDF</a>
  </div>

  {{-- Chart Bar --}}
  <div class="card p-4">
    <h4 class="mb-3 fw-bold text-center">📊 Grafik Status Donasi</h4>
    <div class="chart-container" style="height:350px;">
      <canvas id="donasiChart"></canvas>
    </div>
  </div>

  {{-- Chart Line --}}
  <div class="card p-4 mt-4">
    <h4 class="mb-3 fw-bold text-center">📈 Tren Donasi 7 Hari Terakhir</h4>
    <div class="chart-container" style="height:350px;">
      <canvas id="donasiLineChart"></canvas>
    </div>
  </div>

  {{-- Chart Pie --}}
  <div class="card p-4 mt-4">
    <h4 class="mb-3 fw-bold text-center">🥧 Proporsi Status Donasi</h4>
    <div class="chart-container" style="height:350px;">
      <canvas id="donasiPieChart"></canvas>
    </div>
  </div>
</div>

{{-- ChartJS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Bar Chart
  new Chart(document.getElementById('donasiChart'), {
    type: 'bar',
    data: {
      labels: ['Sukses', 'Pending', 'Ditolak'],
      datasets: [{
        label: 'Jumlah Donasi',
        data: [{{ $donasi_sukses }}, {{ $donasi_pending }}, {{ $donasi_ditolak }}],
        backgroundColor: ['#16a34a', '#facc15', '#ef4444'],
        borderRadius: 10
      }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });

  // Line Chart
  new Chart(document.getElementById('donasiLineChart'), {
    type: 'line',
    data: {
      labels: {!! json_encode($tanggal) !!},
      datasets: [{
        label: 'Total Donasi per Hari (Rp)',
        data: {!! json_encode($total_per_hari) !!},
        borderColor: '#4f46e5',
        backgroundColor: 'rgba(147,51,234,0.1)',
        fill: true,
        tension: 0.3,
        pointRadius: 5,
        pointBackgroundColor: '#9333ea'
      }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });

  // Pie Chart
  new Chart(document.getElementById('donasiPieChart'), {
    type: 'doughnut',
    data: {
      labels: ['Sukses', 'Pending', 'Ditolak'],
      datasets: [{
        data: [{{ $donasi_sukses }}, {{ $donasi_pending }}, {{ $donasi_ditolak }}],
        backgroundColor: ['#22c55e', '#eab308', '#ef4444'],
        borderWidth: 0
      }]
    },
    options: { plugins: { legend: { position: 'bottom' } }, cutout: '65%' }
  });
</script>
@endsection
