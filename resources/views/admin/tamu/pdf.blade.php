<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
  body{font-family:DejaVu Sans,sans-serif;font-size:9px;color:#1b2a2f}
  h1{font-size:15px;margin:0 0 2px}
  p{margin:0 0 8px;color:#5b6b70}
  table{width:100%;border-collapse:collapse}
  th{background:#1f5f5b;color:#fff;text-align:left;padding:4px 5px}
  td{padding:4px 5px;border-bottom:1px solid #d5dcd6;vertical-align:top}
</style>
</head>
<body>
<h1>Rekap Buku Tamu · {{ config('buku_tamu.nama_sekolah') }}</h1>
<p>Dicetak {{ now()->translatedFormat('d F Y H:i') }} · {{ $rows->count() }} data</p>
<table>
  <thead><tr><th>No</th><th>Nama</th><th>Telepon</th><th>Instansi</th><th>Tujuan</th><th>Keperluan</th><th>Masuk</th><th>Pulang</th></tr></thead>
  <tbody>
  @foreach ($rows as $i => $t)
    <tr>
      <td>{{ $i + 1 }}</td><td>{{ $t->nama }}</td><td>{{ $t->telepon }}</td><td>{{ $t->instansi }}</td>
      <td>{{ $t->tujuan }}</td><td>{{ $t->keperluan }}</td>
      <td>{{ $t->check_in_at->format('d/m/Y H:i') }}</td><td>{{ $t->check_out_at?->format('d/m/Y H:i') ?? '–' }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
</body>
</html>
