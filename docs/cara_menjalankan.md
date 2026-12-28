# Cara Menjalankan Aplikasi UAS Paket C

1. Pastikan PHP dan Composer tersedia.
2. Masuk ke folder proyek.
3. Jalankan `composer install`.
4. Salin `.env.example` menjadi `.env`.
5. Jalankan `php artisan key:generate`.
6. Atur database lokal pada `.env`.
7. Tambahkan variabel password lokal yang tidak disimpan ke repository:

```env
UAS_ADMIN_PASSWORD=password-lokal-admin
UAS_READER_PASSWORD=password-lokal-pembaca
```

8. Jalankan `php artisan migrate:fresh --seed`.
9. Jalankan `php artisan serve`.
10. Buka `http://127.0.0.1:8000/login`.

Jangan menampilkan `.env`, password, hash, atau token sesi pada video.
