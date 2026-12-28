# UAS Praktikum Pemrograman Web — Paket C

Aplikasi Arsip Dokumen Program Studi untuk NIM 2401020157.

## Fitur

- Login dan logout berbasis session.
- Role admin dan pembaca.
- Relasi Kategori–Dokumen.
- CRUD dokumen untuk admin.
- Pencarian judul dan filter kategori melalui GET.
- Validasi nomor unik, judul wajib, dan kategori wajib ada.
- CSRF pada form mutasi data.
- Middleware server-side `can:kelola-dokumen`.
- Escaping output Blade.
- Feature test akses dan validasi.

## Menjalankan lokal

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Atur database pada `.env`, kemudian tambahkan dua variabel lokal berikut. Nilainya tidak disimpan di repository:

```env
UAS_ADMIN_PASSWORD=isi-password-lokal
UAS_READER_PASSWORD=isi-password-lokal
```

Jalankan:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://127.0.0.1:8000/login`.

Aplikasi ini dibuat untuk demonstrasi lokal. Jangan menampilkan password, hash, `.env`, APP_KEY, atau token sesi saat merekam video.
