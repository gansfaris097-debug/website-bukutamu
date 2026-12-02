<!doctype html>
<html lang="id">
<head>@include('partials.head')</head>
<body>
<div class="publik">
  <aside class="sisi">
    <div>
      <p>Selamat datang di</p>
      <h1>{{ config('buku_tamu.nama_sekolah') }}</h1>
      <p>Isi buku tamu digital sebelum bertemu dengan guru atau staf kami.</p>
    </div>
    <div class="jam" id="jam">--:--</div>
    <div class="tanggal" id="tanggal"></div>
    <div class="tautan">
      <a href="{{ route('tamu.create') }}">Isi buku tamu</a>
      <a href="{{ route('tamu.checkout.form') }}">Sudah selesai? Check-out</a>
      <a href="{{ route('login') }}">Masuk untuk staf</a>
    </div>
  </aside>
  <main class="utama">
    @include('partials.pesan')
    @yield('content')
  </main>
</div>
<script>
  (function () {
    const j = document.getElementById('jam'), t = document.getElementById('tanggal');
    function tik() {
      const n = new Date();
      j.textContent = n.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'}).replace('.', ':');
      t.textContent = n.toLocaleDateString('id-ID', {weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'});
    }
    tik(); setInterval(tik, 15000);
  })();
</script>
@stack('scripts')
</body>
</html>
