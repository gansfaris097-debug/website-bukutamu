<!doctype html>
<html lang="id">
<head>@include('partials.head')</head>
<body>
<nav class="bar">
  <strong>{{ config('buku_tamu.nama_sekolah') }} · Buku Tamu</strong>
  <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}">Dashboard</a>
  <a href="{{ route('admin.tamu.index') }}" class="{{ request()->routeIs('admin.tamu.*') ? 'aktif' : '' }}">Data tamu</a>
  <a href="{{ route('tamu.create') }}" target="_blank" rel="noopener">Halaman tamu</a>
  <span>{{ auth()->user()->name }} ({{ str_replace('_', ' ', auth()->user()->role) }})</span>
  <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn kecil">Keluar</button></form>
</nav>
<main class="konten">
  @include('partials.pesan')
  @yield('content')
</main>
@stack('scripts')
</body>
</html>
