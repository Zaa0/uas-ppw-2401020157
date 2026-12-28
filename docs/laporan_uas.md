# Laporan Singkat UAS Praktikum Pemrograman Web

**Nama:** Andrian Yuza Swanda  
**NIM:** 2401020157  
**Paket:** C — Arsip Dokumen Program Studi  
**Kelas:** C

## Alur MVC dan basis data

Aplikasi menggunakan Laravel. Tabel `kategoris` menjadi tabel induk dan `dokumens` menjadi tabel anak. Satu kategori memiliki banyak dokumen (`hasMany`), sedangkan satu dokumen memiliki satu kategori (`belongsTo`). Route memanggil `DokumenController`, controller membaca model Eloquent, lalu menampilkan view Blade.

Tabel `dokumens` memiliki `nomor` unik, `judul`, dan foreign key `kategori_id`. Data awal adalah DK001 Panduan Praktikum kategori Akademik dan DK002 SOP Laboratorium kategori Operasional.

## Hasil pengujian

| Skenario | Hasil |
|---|---|
| Daftar dokumen normal | Berhasil |
| Pembaca mencari SOP | Hanya DK002 tampil |
| Filter Operasional | Hanya DK002 tampil |
| Filter gabungan | Hasil sesuai |
| Admin tambah/ubah/hapus DK003 | Berhasil |
| Nomor DK001 duplikat | Ditolak validasi |
| Pembaca membuka route tulis | Ditolak server dengan 403 |
| Feature test | 5 tes lulus |

## Masalah dan perbaikan

Pada pengujian awal, pesan validasi filter tidak terlihat jelas. Perbaikan dilakukan dengan menambahkan blok `@error` pada view daftar, kemudian request invalid diuji ulang.

## Keamanan dan deployment

Login menggunakan session dan password hashing. Route tulis dibatasi middleware server-side. Form menggunakan CSRF dan output Blade menggunakan escaping. Aplikasi didemonstrasikan secara lokal dengan `php artisan serve`; hosting publik tidak diwajibkan.
