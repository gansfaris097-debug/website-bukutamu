<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use App\Services\NotifikasiTamu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TamuController extends Controller
{
    public function create()
    {
        return view('tamu.form', ['tujuan' => array_keys(config('buku_tamu.tujuan'))]);
    }

    public function store(Request $request, NotifikasiTamu $notifikasi)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'email' => ['nullable', 'email:rfc', 'max:100'],
            'instansi' => ['required', 'string', 'max:150'],
            'tujuan' => ['required', Rule::in(array_keys(config('buku_tamu.tujuan')))],
            'keperluan' => ['required', 'string', 'max:500'],
            'foto' => ['required', 'string'],
            'tanda_tangan' => ['required', 'string'],
            'website' => ['nullable', 'max:0'], // honeypot anti-bot
        ], [
            'telepon.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'foto.required' => 'Ambil foto wajah terlebih dahulu.',
            'tanda_tangan.required' => 'Tanda tangan wajib diisi.',
            'website.max' => 'Permintaan ditolak.',
        ]);

        $this->cekCaptcha($request);

        $kode = $this->buatKode();

        $tamu = Tamu::create([
            'kode' => $kode,
            'nama' => $data['nama'],
            'telepon' => $data['telepon'],
            'email' => $data['email'] ?? null,
            'instansi' => $data['instansi'],
            'tujuan' => $data['tujuan'],
            'keperluan' => $data['keperluan'],
            'foto_path' => $this->simpanGambar($data['foto'], 'tamu/foto'),
            'tanda_tangan_path' => $this->simpanGambar($data['tanda_tangan'], 'tamu/ttd'),
            'check_in_at' => now(),
        ]);

        $notifikasi->kirim($tamu);

        return redirect()->route('tamu.sukses', $tamu->kode);
    }

    public function sukses(Tamu $tamu)
    {
        return view('tamu.sukses', compact('tamu'));
    }

    public function formCheckout()
    {
        return view('tamu.checkout-cari');
    }

    public function cariCheckout(Request $request)
    {
        $request->validate(['kode' => ['required', 'string', 'max:8']]);

        $tamu = Tamu::where('kode', Str::upper(trim($request->kode)))->first();
        if (! $tamu) {
            return back()->withErrors(['kode' => 'Kode tidak ditemukan. Periksa kembali kode pada kartu tamu.'])->withInput();
        }

        return redirect()->route('tamu.checkout.show', $tamu->kode);
    }

    public function tampilCheckout(Tamu $tamu)
    {
        return view('tamu.checkout', compact('tamu'));
    }

    public function checkout(Tamu $tamu)
    {
        if (! $tamu->check_out_at) {
            $tamu->update(['check_out_at' => now()]);
        }

        return redirect()->route('tamu.checkout.show', $tamu->kode)->with('ok', 'Check-out berhasil. Terima kasih atas kunjungan Anda.');
    }

    private function buatKode(): string
    {
        do {
            $kode = Str::upper(Str::random(8));
        } while (Tamu::where('kode', $kode)->exists());

        return $kode;
    }

    private function simpanGambar(string $dataUrl, string $folder): string
    {
        if (! preg_match('#^data:image/(png|jpeg);base64,#', $dataUrl, $m)) {
            throw ValidationException::withMessages(['foto' => 'Format gambar tidak valid.']);
        }

        $biner = base64_decode(substr($dataUrl, strpos($dataUrl, ',') + 1), true);
        if ($biner === false || strlen($biner) > 2 * 1024 * 1024) {
            throw ValidationException::withMessages(['foto' => 'Gambar rusak atau lebih dari 2 MB.']);
        }

        $path = $folder . '/' . Str::random(40) . '.' . ($m[1] === 'jpeg' ? 'jpg' : 'png');
        Storage::disk('public')->put($path, $biner);

        return $path;
    }

    private function cekCaptcha(Request $request): void
    {
        $secret = config('buku_tamu.recaptcha_secret');
        if (! $secret) {
            return; // CAPTCHA nonaktif (cocok untuk jaringan lokal sekolah)
        }

        $res = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $secret,
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        if (! $res->json('success')) {
            throw ValidationException::withMessages(['captcha' => 'Verifikasi CAPTCHA gagal, coba lagi.']);
        }
    }
}
