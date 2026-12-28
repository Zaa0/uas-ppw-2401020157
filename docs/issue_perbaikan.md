# Catatan Issue dan Perbaikan UAS

## Issue
Pada pemeriksaan awal, route `/` masih menampilkan halaman welcome bawaan Laravel sehingga belum mengarahkan pengguna ke alur login aplikasi UAS.

## Perbaikan
Route `/` diubah menjadi redirect ke route login melalui alur aplikasi dokumen. Test bawaan kemudian disesuaikan untuk memverifikasi redirect tersebut.

## Verifikasi
Pengujian route dan feature test dijalankan ulang. Tamu yang membuka `/` diarahkan ke `/login`, sedangkan user yang sudah login diarahkan ke daftar dokumen.
