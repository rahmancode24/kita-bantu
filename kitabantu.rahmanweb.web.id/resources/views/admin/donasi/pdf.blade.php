<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Donasi - KitaBantu</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h2 { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    th { background: #ddd; }
  </style>
</head>
<body>
  <h2>Laporan Donasi - KitaBantu</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Donatur</th>
        <th>Bantuan</th>
        <th>Jumlah (Rp)</th>
        <th>Status</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($donasis as $d)
      <tr>
        <td>{{ $d->id }}</td>
        <td>{{ $d->user->name ?? '-' }}</td>
        <td>{{ $d->bantuan->judul ?? '-' }}</td>
        <td>{{ number_format($d->jumlah, 0, ',', '.') }}</td>
        <td>{{ ucfirst($d->status) }}</td>
        <td>{{ $d->created_at->format('d M Y') }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
