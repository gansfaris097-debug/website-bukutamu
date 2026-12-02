@if (session('ok'))<div class="pesan ok" role="status">{{ session('ok') }}</div>@endif
@if ($errors->any())
  <div class="pesan galat" role="alert">
    <strong>Periksa kembali isian Anda:</strong>
    <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
@endif
