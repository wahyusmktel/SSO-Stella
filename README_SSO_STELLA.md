# SSO STELLA

SSO STELLA adalah aplikasi Laravel terpisah untuk login satu pintu di `sso.smktelkom-lpg.id`.

## Alur

1. Pengguna mendaftar di SSO.
2. Pegawai diverifikasi dengan `NIP + tanggal_lahir`.
3. Siswa diverifikasi dengan `NIS + tanggal_lahir`.
4. SSO mengambil email dan nama dari akun lokal SISFO/Aset yang sudah tertaut ke data induk.
5. Aplikasi klien mengarahkan user ke `/authorize`.
6. SSO mengembalikan authorization code ke `/auth/sso/callback`.
7. Aplikasi klien menukar code ke `/api/token`, lalu login user lokal berdasarkan email.

## Konfigurasi Penting

Salin `.env.example` ke `.env`, lalu set:

- `DB_*`: database utama SSO.
- `SISFO_DB_*`: database aplikasi SISFO.
- `ASET_DB_*`: database aplikasi Manajemen Aset.
- `SSO_CLIENT_ASSET_SECRET`: secret yang sama dengan `.env` aplikasi aset.
- `SSO_CLIENT_SISFO_SECRET`: secret yang sama dengan `.env` aplikasi SISFO.
- `SSO_CLIENT_*_REDIRECTS`: daftar callback URL yang diizinkan.

Jalankan:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan config:cache
php artisan route:cache
```

Pastikan server menggunakan HTTPS.
