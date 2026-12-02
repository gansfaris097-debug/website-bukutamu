<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kartu tamu {{ $tamu->kode }}</title>
<style>
  body{margin:0;font-family:"Plus Jakarta Sans",system-ui,sans-serif;background:#eef1ed;display:flex;flex-direction:column;align-items:center;gap:1rem;padding:2rem}
  .kartu{width:90mm;height:58mm;background:#fff;border:1px solid #cfd6d0;border-radius:3mm;display:grid;grid-template-columns:1fr 26mm;grid-template-rows:auto 1fr;overflow:hidden}
  .band{background:#1f5f5b;color:#fff;padding:2mm 4mm;font-size:8pt;font-weight:700;grid-column:1/-1}
  .kiri{padding:4mm}
  .tamu{font-size:7pt;color:#5b6b70;margin:0}
  .nama{font-size:14pt;font-weight:800;margin:1mm 0;line-height:1.15}
  .info{font-size:8pt;margin:0;line-height:1.4}
  .kanan{padding:3mm;text-align:center;font-size:7pt}
  .kanan svg{width:20mm;height:20mm}
  .kode{font-weight:800;letter-spacing:.12em;font-size:8pt}
  button{padding:.6rem 1.2rem;font:inherit;font-weight:700;border:0;border-radius:8px;background:#1f5f5b;color:#fff;cursor:pointer}
  @media print{body{background:#fff;padding:0}button{display:none}.kartu{border:1px solid #000}}
  @page{size:auto;margin:8mm}
</style>
</head>
<body>
<div class="kartu">
  <div class="band">{{ strtoupper(config('buku_tamu.nama_sekolah')) }} · TAMU</div>
  <div class="kiri">
    <p class="tamu">Nama</p>
    <p class="nama">{{ $tamu->nama }}</p>
    <p class="info">{{ $tamu->instansi }}</p>
    <p class="info">Menemui: {{ $tamu->tujuan }}</p>
    <p class="info">{{ $tamu->check_in_at->translatedFormat('d F Y') }}, {{ $tamu->check_in_at->format('H:i') }}</p>
  </div>
  <div class="kanan">
    {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(90)->generate(route('tamu.checkout.show', $tamu->kode)) !!}
    <div class="kode">{{ $tamu->kode }}</div>
    <div>Scan saat pulang</div>
  </div>
</div>
<button onclick="window.print()">Cetak kartu</button>
</body>
</html>
