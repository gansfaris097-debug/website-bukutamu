@extends('layouts.publik')
@section('title', 'Check-in berhasil')

@section('content')
<div class="panel tengah">
  <h1>Check-in berhasil</h1>
  <p>Terima kasih, {{ $tamu->nama }}. Staf yang Anda tuju sudah diberi tahu.</p>
  <p class="bantu" style="margin-bottom:0">Kode kunjungan Anda</p>
  <div class="kode">{{ $tamu->kode }}</div>
  <div style="margin:1rem auto;width:150px">{!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(150)->generate(route('tamu.checkout.show', $tamu->kode)) !!}</div>
  <p class="bantu">Simpan kode atau foto layar QR ini. Saat pulang, buka halaman check-out dan masukkan kode tersebut.</p>
  <a class="btn" href="{{ route('tamu.checkout.show', $tamu->kode) }}">Buka halaman check-out</a>
  <a class="btn garis" href="{{ route('tamu.create') }}">Tamu berikutnya</a>
</div>
@endsection
