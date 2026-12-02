<?php

namespace App\Services;

use App\Models\Tamu;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifikasiTamu
{
    public function kirim(Tamu $tamu): void
    {
        $kontak = config('buku_tamu.tujuan')[$tamu->tujuan] ?? null;
        if (! $kontak) {
            return;
        }

        $pesan = "Ada tamu untuk {$tamu->tujuan}.\n"
            . "Nama: {$tamu->nama} ({$tamu->instansi})\n"
            . "Keperluan: {$tamu->keperluan}\n"
            . "Check-in: " . $tamu->check_in_at->format('H:i');

        if (! empty($kontak['telepon']) && config('buku_tamu.fonnte_token')) {
            try {
                Http::withHeaders(['Authorization' => config('buku_tamu.fonnte_token')])
                    ->asForm()
                    ->post('https://api.fonnte.com/send', [
                        'target' => $kontak['telepon'],
                        'message' => $pesan,
                    ]);
            } catch (\Throwable $e) {
                Log::warning('Notifikasi WhatsApp gagal: ' . $e->getMessage());
            }
        }

        if (! empty($kontak['email'])) {
            try {
                Mail::raw($pesan, fn ($m) => $m->to($kontak['email'])->subject('Tamu baru: ' . $tamu->nama));
            } catch (\Throwable $e) {
                Log::warning('Notifikasi email gagal: ' . $e->getMessage());
            }
        }
    }
}
