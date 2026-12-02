@extends('layouts.publik')
@section('title', 'Isi Buku Tamu')

@section('content')
<h1>Isi buku tamu</h1>
<p class="bantu">Semua kolom bertanda * wajib diisi.</p>

<form method="POST" action="{{ route('tamu.store') }}" id="form-tamu" novalidate>
  @csrf
  <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

  <div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
      <h2 style="margin:0">Data diri</h2>
      <button type="button" class="btn garis kecil" id="btn-qr">Pindai QR undangan</button>
    </div>
    <div id="pemindai" hidden>
      <div id="qr-area" style="max-width:360px"></div>
      <button type="button" class="btn garis kecil" id="tutup-qr" style="margin-top:.5rem">Tutup pemindai</button>
    </div>

    <div class="grid2" style="margin-top:1rem">
      <div class="span2">
        <label for="nama">Nama lengkap *</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" maxlength="100" required autocomplete="name">
      </div>
      <div>
        <label for="telepon">Nomor HP *</label>
        <input type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}" placeholder="081234567890" inputmode="tel" required autocomplete="tel">
      </div>
      <div>
        <label for="email">Email <span class="bantu">(opsional)</span></label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="100" autocomplete="email">
      </div>
      <div class="span2">
        <label for="instansi">Instansi / alamat *</label>
        <input type="text" id="instansi" name="instansi" value="{{ old('instansi') }}" maxlength="150" required>
      </div>
      <div class="span2">
        <label for="tujuan">Bertemu dengan *</label>
        <select id="tujuan" name="tujuan" required>
          <option value="">Pilih orang atau bagian yang dituju</option>
          @foreach ($tujuan as $t)
            <option value="{{ $t }}" @selected(old('tujuan') === $t)>{{ $t }}</option>
          @endforeach
        </select>
      </div>
      <div class="span2">
        <label for="keperluan">Keperluan kunjungan *</label>
        <textarea id="keperluan" name="keperluan" maxlength="500" required>{{ old('keperluan') }}</textarea>
      </div>
    </div>
  </div>

  <div class="panel grid2">
    <div>
      <h2>Foto wajah *</h2>
      <div class="kamera">
        <video id="video" autoplay playsinline muted></video>
        <canvas id="foto-kanvas" width="640" height="480" hidden></canvas>
        <div class="aksi">
          <button type="button" class="btn kecil" id="btn-ambil">Ambil foto</button>
          <button type="button" class="btn garis kecil" id="btn-ulang" hidden>Foto ulang</button>
        </div>
        <p class="bantu" id="info-kamera" style="margin:.4rem 0 0"></p>
      </div>
      <input type="hidden" name="foto" id="foto">
    </div>
    <div>
      <h2>Tanda tangan *</h2>
      <div class="ttd">
        <canvas id="ttd-kanvas" width="600" height="240"></canvas>
        <div class="aksi"><button type="button" class="btn garis kecil" id="btn-hapus-ttd">Hapus tanda tangan</button></div>
      </div>
      <input type="hidden" name="tanda_tangan" id="tanda_tangan">
    </div>
  </div>

  @if (config('buku_tamu.recaptcha_site'))
    <div class="panel"><div class="g-recaptcha" data-sitekey="{{ config('buku_tamu.recaptcha_site') }}"></div></div>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  @endif

  <div id="galat-klien" class="pesan galat" role="alert" hidden style="margin-top:1rem"></div>
  <button class="btn lebar" style="margin-top:1rem">Check-in sekarang</button>
</form>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(function () {
  const $ = id => document.getElementById(id);

  /* ---------- Kamera ---------- */
  const video = $('video'), kanvas = $('foto-kanvas'), info = $('info-kamera');
  let stream = null;
  async function mulaiKamera() {
    try {
      stream = await navigator.mediaDevices.getUserMedia({video: {facingMode: 'user'}, audio: false});
      video.srcObject = stream;
    } catch (e) {
      info.textContent = 'Kamera tidak bisa diakses. Izinkan akses kamera pada browser (perlu HTTPS atau localhost).';
    }
  }
  $('btn-ambil').onclick = function () {
    if (!video.videoWidth) { info.textContent = 'Kamera belum siap.'; return; }
    kanvas.width = video.videoWidth; kanvas.height = video.videoHeight;
    kanvas.getContext('2d').drawImage(video, 0, 0);
    $('foto').value = kanvas.toDataURL('image/jpeg', 0.8);
    video.hidden = true; kanvas.hidden = false;
    $('btn-ambil').hidden = true; $('btn-ulang').hidden = false;
  };
  $('btn-ulang').onclick = function () {
    $('foto').value = ''; video.hidden = false; kanvas.hidden = true;
    $('btn-ambil').hidden = false; $('btn-ulang').hidden = true;
  };
  mulaiKamera();

  /* ---------- Tanda tangan ---------- */
  const ttd = $('ttd-kanvas'), ctx = ttd.getContext('2d');
  let menggambar = false, adaTinta = false;
  ctx.lineWidth = 3; ctx.lineCap = 'round'; ctx.strokeStyle = '#1b2a2f';
  function titik(e) {
    const r = ttd.getBoundingClientRect();
    return [(e.clientX - r.left) * ttd.width / r.width, (e.clientY - r.top) * ttd.height / r.height];
  }
  ttd.addEventListener('pointerdown', e => {
    menggambar = true; ttd.setPointerCapture(e.pointerId);
    const [x, y] = titik(e); ctx.beginPath(); ctx.moveTo(x, y);
  });
  ttd.addEventListener('pointermove', e => {
    if (!menggambar) return;
    const [x, y] = titik(e); ctx.lineTo(x, y); ctx.stroke(); adaTinta = true;
  });
  ['pointerup', 'pointercancel'].forEach(n => ttd.addEventListener(n, () => menggambar = false));
  $('btn-hapus-ttd').onclick = () => { ctx.clearRect(0, 0, ttd.width, ttd.height); adaTinta = false; $('tanda_tangan').value = ''; };

  /* ---------- Validasi sebelum kirim ---------- */
  $('form-tamu').addEventListener('submit', function (e) {
    const galat = [];
    if (!$('foto').value) galat.push('Ambil foto wajah terlebih dahulu.');
    if (!adaTinta) galat.push('Tanda tangan wajib diisi.');
    if (galat.length) {
      e.preventDefault();
      const kotak = $('galat-klien'); kotak.hidden = false; kotak.innerHTML = galat.join('<br>');
      kotak.scrollIntoView({behavior: 'smooth', block: 'center'});
      return;
    }
    const tmp = document.createElement('canvas'); tmp.width = ttd.width; tmp.height = ttd.height;
    const t = tmp.getContext('2d'); t.fillStyle = '#fff'; t.fillRect(0, 0, tmp.width, tmp.height); t.drawImage(ttd, 0, 0);
    $('tanda_tangan').value = tmp.toDataURL('image/png');
    if (stream) stream.getTracks().forEach(tr => tr.stop());
  });

  /* ---------- Pindai QR undangan ----------
     Isi QR berupa JSON, contoh:
     {"nama":"Budi Santoso","telepon":"081234567890","email":"budi@mail.com","instansi":"Dinas Pendidikan"} */
  let pemindai = null;
  $('btn-qr').onclick = function () {
    $('pemindai').hidden = false;
    if (typeof Html5QrcodeScanner === 'undefined') { $('qr-area').textContent = 'Pemindai QR tidak termuat (periksa koneksi internet).'; return; }
    pemindai = new Html5QrcodeScanner('qr-area', {fps: 10, qrbox: 220}, false);
    pemindai.render(function (teks) {
      try {
        const d = JSON.parse(teks);
        ['nama', 'telepon', 'email', 'instansi'].forEach(k => { if (d[k]) $(k).value = d[k]; });
        pemindai.clear(); $('pemindai').hidden = true;
      } catch (err) { alert('QR tidak dikenali sebagai undangan.'); }
    }, function () {});
  };
  $('tutup-qr').onclick = function () { if (pemindai) pemindai.clear(); $('pemindai').hidden = true; };
})();
</script>
@endpush
