# Buku Tamu Digital Sekolah (Laravel 11/12)

File di folder ini adalah lapisan (overlay) di atas proyek Laravel baru.

## 1. Buat proyek & pasang paket (PowerShell)
```powershell
composer create-project laravel/laravel buku-tamu
cd buku-tamu
composer require maatwebsite/excel barryvdh/laravel-dompdf simplesoftwareio/simple-qrcode
```

## 2. Salin file
Salin semua isi folder overlay ini ke dalam folder `buku-tamu` (gabungkan folder `app`, `config`, `database`, `public`, `resources`, `routes`; timpa `routes/web.php`).

## 3. Daftarkan middleware role
Di `bootstrap/app.php`, di dalam `->withMiddleware(function (Middleware $middleware) { ... })` tambahkan:
```php
$middleware->alias([
    'role' => \App\Http\Middleware\RoleMiddleware::class,
]);
```

## 4. Atur .env
```
APP_NAME="Buku Tamu"
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://localhost:8000
SCHOOL_NAME="Nama Sekolah Anda"

DB_CONNECTION=sqlite        # atau mysql, isi DB_DATABASE dst.

# Opsional
FONNTE_TOKEN=               # notifikasi WhatsApp (fonnte.com)
RECAPTCHA_SITE_KEY=         # kosongkan jika dipakai di jaringan lokal
RECAPTCHA_SECRET_KEY=
MAIL_MAILER=smtp            # untuk notifikasi email
```
Timezone juga bisa diubah di `config/app.php`.

## 5. Migrasi, seed, jalankan
```powershell
php artisan migrate
php artisan db:seed --class=AkunAwalSeeder
php artisan storage:link
php artisan serve
```
- Halaman tamu: http://localhost:8000
- Login staf: http://localhost:8000/masuk

Akun awal (kata sandi `password`, **segera ganti**):
| Email | Role |
|---|---|
| admin@sekolah.test | super_admin |
| resepsionis@sekolah.test | resepsionis |
| satpam@sekolah.test | satpam |

## 6. Atur tujuan & kontak notifikasi
Edit `config/buku_tamu.php`: isi `telepon` (format `628xxxxxxxxxx`) dan/atau `email` per tujuan.

## Hak akses
| Fitur | Satpam | Resepsionis | Super admin |
|---|---|---|---|
| Dashboard, lihat & cari data, catat pulang | ✓ | ✓ | ✓ |
| Edit data/status, cetak kartu, ekspor | – | ✓ | ✓ |
| Hapus data | – | – | ✓ |

## Format QR undangan
QR berisi JSON: `{"nama":"Budi","telepon":"081234567890","email":"budi@mail.com","instansi":"Dinas Pendidikan"}`.
Tamu menekan "Pindai QR undangan" pada form dan isian terisi otomatis.

## Catatan
- Kamera browser hanya jalan di `localhost` atau HTTPS.
- Kartu tamu memuat QR menuju halaman check-out; satpam bisa memindainya saat tamu pulang.
