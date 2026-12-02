@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h1>Dashboard</h1>

<div class="statistik">
  <div class="panel"><b>{{ $hariIni }}</b><span>Tamu hari ini</span></div>
  <div class="panel"><b>{{ $mingguIni }}</b><span>Tamu minggu ini</span></div>
  <div class="panel"><b>{{ $bulanIni }}</b><span>Tamu bulan ini</span></div>
  <div class="panel"><b>{{ $diTempat->count() }}</b><span>Masih di lokasi</span></div>
</div>

<div class="dua">
  <div class="panel">
    <div class="tab">
      @foreach (['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'] as $k => $l)
        <a href="{{ route('admin.dashboard', ['periode' => $k]) }}" class="{{ $periode === $k ? 'aktif' : '' }}">{{ $l }}</a>
      @endforeach
    </div>
    <canvas id="grafik" height="130"></canvas>
  </div>
  <div class="panel">
    <h2>Tujuan paling sering</h2>
    <ul class="daftar">
      @forelse ($topTujuan as $t)
        <li><span>{{ $t->tujuan }}</span><strong>{{ $t->total }}</strong></li>
      @empty
        <li class="bantu">Belum ada data kunjungan.</li>
      @endforelse
    </ul>
  </div>
</div>

<div class="panel" style="margin-top:1rem">
  <h2>Tamu yang masih berada di lokasi</h2>
  <div class="tabel-bungkus">
  <table>
    <thead><tr><th>Nama</th><th>Instansi</th><th>Tujuan</th><th>Masuk</th><th></th></tr></thead>
    <tbody>
    @forelse ($diTempat as $t)
      <tr>
        <td><a href="{{ route('admin.tamu.show', $t) }}">{{ $t->nama }}</a></td>
        <td>{{ $t->instansi }}</td>
        <td>{{ $t->tujuan }}</td>
        <td>{{ $t->check_in_at->format('H:i') }}</td>
        <td>
          <form method="POST" action="{{ route('admin.tamu.checkout', $t) }}">@csrf
            <button class="btn kecil garis">Catat pulang</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="bantu">Tidak ada tamu di lokasi saat ini.</td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('grafik'), {
  type: 'bar',
  data: {labels: @json($labels), datasets: [{label: 'Jumlah tamu', data: @json($grafik), backgroundColor: '#1f5f5b', borderRadius: 4}]},
  options: {plugins: {legend: {display: false}}, scales: {y: {beginAtZero: true, ticks: {precision: 0}}}}
});
</script>
@endpush
