@extends('layouts.publik')
@section('title', 'Check-out')

@section('content')
<h1>Check-out</h1>
<div class="panel" style="max-width:460px">
  <form method="POST" action="{{ route('tamu.checkout.cari') }}">
    @csrf
    <label for="kode">Kode kunjungan</label>
    <input type="text" id="kode" name="kode" value="{{ old('kode') }}" maxlength="8" required autofocus style="text-transform:uppercase;letter-spacing:.15em">
    <p class="bantu">Kode 8 karakter ada di layar setelah check-in dan di kartu tamu.</p>
    <button class="btn lebar">Cari kunjungan</button>
  </form>
</div>
@endsection
