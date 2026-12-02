@extends('layouts.publik')
@section('title', 'Check-out')

@section('content')
<h1>Check-out</h1>
<div class="panel" style="max-width:520px">
  <h2>{{ $tamu->nama }}</h2>
  <p style="margin:0">{{ $tamu->instansi }} · menemui {{ $tamu->tujuan }}</p>
  <p class="bantu">Masuk pukul {{ $tamu->check_in_at->format('H:i') }}, {{ $tamu->check_in_at->translatedFormat('d F Y') }}</p>

  @if ($tamu->check_out_at)
    <div class="pesan ok" style="margin:0">Sudah check-out pukul {{ $tamu->check_out_at->format('H:i') }} (durasi {{ $tamu->durasi }}).</div>
  @else
    <form method="POST" action="{{ route('tamu.checkout', $tamu->kode) }}">
      @csrf
      <button class="btn lebar pensil">Saya sudah selesai, check-out</button>
    </form>
  @endif
</div>
@endsection
