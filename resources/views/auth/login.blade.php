@extends('layouts.publik')
@section('title', 'Masuk staf')

@section('content')
<h1>Masuk untuk staf</h1>
<div class="panel" style="max-width:420px">
  <form method="POST" action="{{ route('login.proses') }}">
    @csrf
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
    <label for="password" style="margin-top:.8rem">Kata sandi</label>
    <input type="password" id="password" name="password" required autocomplete="current-password">
    <label style="font-weight:400;margin:.8rem 0"><input type="checkbox" name="ingat" value="1"> Ingat saya di perangkat ini</label>
    <button class="btn lebar">Masuk</button>
  </form>
</div>
@endsection
