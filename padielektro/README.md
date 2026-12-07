# Website Katalog Produk Toko Padi Elektro

Proyek akhir ER234302 Pemrograman Web, Kelompok 8. Website katalog produk sparepart elektronik untuk Toko Padi Elektro (Sidoarjo). Pengunjung dapat melihat, mencari, dan memfilter produk, lalu menghubungi toko lewat WhatsApp. Pemilik toko mengelola produk, kategori, harga, stok, dan foto lewat dashboard admin.

Website ini hanya katalog. Tidak ada keranjang, checkout, pembayaran, akun pelanggan, pesanan, atau integrasi pengiriman.

## Teknologi

HTML, CSS, JavaScript, PHP, MySQL/MariaDB, PDO, Bootstrap 5.

## Pembagian peran

| Anggota | Peran |
|---|---|
| Selly Aisyah | UI/UX, wireframe, CSS, aset gambar, konten produk |
| Reza | Front-end: Beranda, Katalog, Detail Produk, Kontak, validasi formulir |
| Achmad Mirza Arzheta Rahman | Back-end: basis data, autentikasi admin, search/filter, dashboard CRUD |

## Menjalankan di komputer lokal (XAMPP)

1. Salin folder proyek ke `htdocs/padielektro`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Buka phpMyAdmin, impor `database/create-database-local.sql`, pilih database `padi_elektro`, lalu impor `database/schema.sql`. Impor `database/seed-dummy.sql` bila ingin data uji (semua bertanda `[DUMMY]`).
4. Salin `includes/config.example.php` menjadi `includes/config.php`, lalu sesuaikan isinya. File `config.php` tidak boleh di-commit.
5. Buka `http://localhost/padielektro/tests/test-koneksi.php`. Halaman harus menampilkan "Koneksi database berhasil".

## Membuat akun admin pertama

Akun admin tidak ada di data uji. Buat dengan skrip baris perintah di komputer sendiri (XAMPP menyertakan PHP di `C:\xampp\php\php.exe`):

```
php database/buat-admin.php
```

Skrip meminta username dan password (8 sampai 72 karakter), lalu mencetak satu perintah `INSERT` berisi hash password. Jalankan perintah itu di tab SQL phpMyAdmin pada database aplikasi, baik lokal maupun di InfinityFree. Password asli tidak pernah disimpan di berkas atau database. Saat serah terima, pemilik toko mengganti password.

Halaman admin: `/admin/login.php`. Setelah masuk, menu Produk (`admin/index.php`) dan Kategori (`admin/kategori.php`) tersedia.

## Memasang front-end

Salin isi `designUI/PadiElektroUI/` ke akar proyek lalu terapkan `docs/frontend-integration.patch` (dua baris di `index.html`). Langkah lengkap ada di `docs/INTEGRATION-CONTRACT.md`. Kategori di database harus bernama sama dengan label di filter katalog.

## Struktur folder

| Folder atau file | Isi |
|---|---|
| `index.php`, `katalog.php`, `produk.php`, `kontak.php` | Halaman publik (front-end) |
| `api/` | Endpoint JSON untuk JavaScript |
| `admin/` | Halaman dashboard admin |
| `includes/` | Kode inti back-end: konfigurasi, koneksi, helper |
| `tests/` | Halaman uji untuk pengembangan |
| `database/` | Skrip SQL |
| `assets/` | CSS, JavaScript, gambar statis |
| `uploads/produk/` | Foto produk yang diunggah admin (nama acak, hanya gambar yang dapat diakses) |
| `docs/` | Dokumentasi |

## Catatan ruang lingkup

Deskripsi dashboard di bagian D1 proposal (daftar pesanan, verifikasi pembayaran, info pengiriman) dan luaran minggu 6 (keranjang, checkout, RajaOngkir) bertentangan dengan bagian D4. Yang dikerjakan mengikuti D4: dashboard hanya untuk produk, kategori, stok, foto, dan akun admin.

## Status

- Fase 0: analisis proposal dan perencanaan, selesai.
- Fase 1: desain basis data, selesai.
- Fase 2: fondasi back-end (koneksi PDO, konfigurasi), selesai.
- Fase 3: autentikasi admin (login, logout, sesi, CSRF), selesai.
- Fase 4: CRUD produk, stok, dan kategori di dashboard admin, selesai. Unggah foto produk belum dikerjakan.
- Fase 5: pencarian dan filter produk (`api/produk-list.php`, `api/kategori-list.php`, `assets/js/pencarian.js`), selesai. Kontrak untuk front-end ada di `docs/INTEGRATION-CONTRACT.md`.
- Fase 6: unggah foto produk (satu foto per produk) dan integrasi dengan front-end, selesai. Tinjauan front-end dan keputusan yang terbuka ada di `docs/FRONTEND-REVIEW.md`; panduan masalah unggahan di `docs/TROUBLESHOOTING-UPLOAD.md`.
