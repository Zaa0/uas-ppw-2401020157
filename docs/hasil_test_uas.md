# Hasil Pengujian UAS

Perintah:

```bash
php artisan test --filter=AksesDokumenTest
```

Skenario:

1. Tamu diarahkan ke halaman login.
2. Pembaca dapat melihat daftar dokumen.
3. Pembaca ditolak ketika membuka form tulis.
4. Admin dapat menyimpan dokumen.
5. Nomor dokumen duplikat ditolak.

Bukti hasil aktual dicatat setelah pengujian terakhir dan tidak memuat password, hash, atau token sesi.
