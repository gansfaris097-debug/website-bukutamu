@extends('layouts.admin')
@section('title', $tamu->nama)

@php $bisaEdit = in_array(auth()->user()->role, ['super_admin', 'resepsionis']); @endphp

@section('content')
<p><a href="{{ route('admin.tamu.index') }}">← Kembali ke data tamu</a></p>
<h1>{{ $tamu->nama }} <span class="lencana {{ $tamu->status === 'pulang' ? 'pulang' : 'tempat' }}">{{ $tamu->status === 'pulang' ? 'Sudah pulang' : 'Di tempat' }}</span></h1>

<div class="detail">
  <div>
    <div class="panel">
      <h2>Foto</h2>
      @if ($tamu->foto_url)<img src="{{ $tamu->foto_url }}" alt="Foto {{ $tamu->nama }}">@endif
      <h2 style="margin-top:1rem">Tanda tangan</h2>
      @if ($tamu->tanda_tangan_url)<img src="{{ $tamu->tanda_tangan_url }}" alt="Tanda tangan {{ $tamu->nama }}">@endif
    </div>
  </div>

  <div>
    <div class="panel">
      <p style="margin-top:0">Kode <strong>{{ $tamu->kode }}</strong> · masuk {{ $tamu->check_in_at->translatedFormat('d F Y H:i') }}
        @if ($tamu->check_out_at) · pulang {{ $tamu->check_out_at->format('H:i') }} ({{ $tamu->durasi }}) @endif</p>

      @if ($bisaEdit)
      <form method="POST" action="{{ route('admin.tamu.update', $tamu) }}" class="grid2">
        @csrf @method('PUT')
        <div class="span2"><label for="nama">Nama lengkap</label><input type="text" id="nama" name="nama" value="{{ old('nama', $tamu->nama) }}" required></div>
        <div><label for="telepon">Nomor HP</label><input type="tel" id="telepon" name="telepon" value="{{ old('telepon', $tamu->telepon) }}" required></div>
        <div><label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email', $tamu->email) }}"></div>
        <div class="span2"><label for="instansi">Instansi / alamat</label><input type="text" id="instansi" name="instansi" value="{{ old('instansi', $tamu->instansi) }}" required></div>
        <div>
          <label for="tujuan">Tujuan</label>
          <select id="tujuan" name="tujuan">
            @foreach ($tujuan as $t)<option value="{{ $t }}" @selected(old('tujuan', $tamu->tujuan) === $t)>{{ $t }}</option>@endforeach
          </select>
        </div>
        <div>
          <label for="status">Status kunjungan</label>
          <select id="status" name="status">
            <option value="di_tempat" @selected(old('status', $tamu->status) === 'di_tempat')>Masih di tempat</option>
            <option value="pulang" @selected(old('status', $tamu->status) === 'pulang')>Sudah pulang</option>
          </select>
        </div>
        <div class="span2"><label for="keperluan">Keperluan</label><textarea id="keperluan" name="keperluan" required>{{ old('keperluan', $tamu->keperluan) }}</textarea></div>
        <div class="span2 aksi">
          <button class="btn">Simpan perubahan</button>
          <a class="btn garis" href="{{ route('admin.tamu.badge', $tamu) }}" target="_blank" rel="noopener">Cetak kartu tamu</a>
        </div>
      </form>
      @else
        <dl>
          <dt class="bantu">Nomor HP</dt><dd>{{ $tamu->telepon }}</dd>
          <dt class="bantu">Instansi</dt><dd>{{ $tamu->instansi }}</dd>
          <dt class="bantu">Tujuan</dt><dd>{{ $tamu->tujuan }}</dd>
          <dt class="bantu">Keperluan</dt><dd>{{ $tamu->keperluan }}</dd>
        </dl>
        @unless ($tamu->check_out_at)
          <form method="POST" action="{{ route('admin.tamu.checkout', $tamu) }}">@csrf<button class="btn">Catat pulang</button></form>
        @endunless
      @endif
    </div>

    @if (auth()->user()->role === 'super_admin')
    <div class="panel">
      <h2>Hapus data</h2>
      <p class="bantu">Foto dan tanda tangan ikut terhapus. Tindakan ini tidak bisa dibatalkan.</p>
      <form method="POST" action="{{ route('admin.tamu.destroy', $tamu) }}" onsubmit="return confirm('Hapus data tamu ini secara permanen?')">
        @csrf @method('DELETE')
        <button class="btn bahaya">Hapus data tamu</button>
      </form>
    </div>
    @endif
  </div>
</div>
@endsection
