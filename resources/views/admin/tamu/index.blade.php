@extends('layouts.admin')
@section('title', 'Data tamu')

@section('content')
<h1>Data tamu</h1>

<form method="GET" class="panel filter">
  <div><label for="q">Cari</label><input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Nama, instansi, tujuan, kode"></div>
  <div><label for="dari">Dari tanggal</label><input type="date" id="dari" name="dari" value="{{ request('dari') }}"></div>
  <div><label for="sampai">Sampai tanggal</label><input type="date" id="sampai" name="sampai" value="{{ request('sampai') }}"></div>
  <div>
    <label for="status">Status</label>
    <select id="status" name="status">
      <option value="">Semua</option>
      <option value="di_tempat" @selected(request('status') === 'di_tempat')>Masih di tempat</option>
      <option value="pulang" @selected(request('status') === 'pulang')>Sudah pulang</option>
    </select>
  </div>
  <button class="btn">Terapkan</button>
</form>

@if (in_array(auth()->user()->role, ['super_admin', 'resepsionis']))
<div class="ekspor">
  <span class="bantu" style="align-self:center">Unduh hasil filter:</span>
  @foreach (['xlsx' => 'Excel', 'csv' => 'CSV', 'pdf' => 'PDF'] as $f => $l)
    <a class="btn garis kecil" href="{{ route('admin.tamu.export', array_merge(['format' => $f], request()->query())) }}">{{ $l }}</a>
  @endforeach
</div>
@endif

<div class="panel">
  <div class="tabel-bungkus">
  <table>
    <thead><tr><th></th><th>Nama</th><th>Instansi</th><th>Tujuan</th><th>Masuk</th><th>Pulang</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($tamu as $t)
      <tr>
        <td>@if ($t->foto_url)<img class="mini" src="{{ $t->foto_url }}" alt="">@endif</td>
        <td><a href="{{ route('admin.tamu.show', $t) }}"><strong>{{ $t->nama }}</strong></a><br><span class="bantu">{{ $t->telepon }}</span></td>
        <td>{{ $t->instansi }}</td>
        <td>{{ $t->tujuan }}</td>
        <td>{{ $t->check_in_at->format('d/m/Y H:i') }}</td>
        <td>{{ $t->check_out_at?->format('H:i') ?? '–' }}</td>
        <td><span class="lencana {{ $t->status === 'pulang' ? 'pulang' : 'tempat' }}">{{ $t->status === 'pulang' ? 'Sudah pulang' : 'Di tempat' }}</span></td>
        <td>
          @unless ($t->check_out_at)
            <form method="POST" action="{{ route('admin.tamu.checkout', $t) }}">@csrf<button class="btn kecil garis">Catat pulang</button></form>
          @endunless
        </td>
      </tr>
    @empty
      <tr><td colspan="8" class="bantu">Tidak ada data yang cocok dengan filter.</td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
  {{ $tamu->links('pagination::default') }}
</div>
@endsection
