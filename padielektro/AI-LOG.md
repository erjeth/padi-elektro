# AI-LOG

Catatan penggunaan AI pada bagian back-end. Setiap kode dari AI harus dapat saya jelaskan pada ujian lisan.

## 2026-12-06, Fase 0: analisis dan perencanaan

- Bantuan AI: membaca proposal, mencantumkan kebutuhan back-end, ketidaksesuaian proposal (D1 dan D4, minggu 6, wireframe keranjang, dan lainnya), struktur folder, rancangan tabel, alur data, daftar keamanan, peta jalan fase, dan usulan kontrak integrasi front-end dan back-end.
- Hasil: dokumen rencana di percakapan, belum ada kode.

## 2026-12-06, Fase 1: desain basis data

- Bantuan AI: usulan skema (admin, kategori, produk), penjelasan kolom, kunci, dan indeks, pembuatan `create-database-local.sql`, `schema.sql`, `seed-dummy.sql`, serta panduan phpMyAdmin dan pemecahan masalah. AI menjalankan skrip pada MariaDB 10.11 di lingkungannya, termasuk uji kegagalan foreign key, unique, dan nilai negatif.
- Keputusan saya: tidak memakai tabel `login_attempts`.

## 2026-12-06, Fase 2: fondasi back-end

- Bantuan AI: struktur folder, `includes/config.example.php`, `includes/database.php`, `includes/helpers.php`, `includes/init.php`, `tests/test-koneksi.php`, `.htaccess` pelindung folder, README, dan `docs/DATABASE.md`. AI menjalankan pengujian koneksi, input berbahaya, kata sandi salah, konfigurasi hilang, dan mode produksi.
- Yang perlu saya lakukan sendiri: menjalankan tes di XAMPP saya dan membaca ulang setiap berkas sampai bisa menjelaskannya.

## 2026-12-06, Fase 3: autentikasi admin

- Bantuan AI: alur autentikasi, `includes/auth.php`, `includes/csrf.php`, fungsi `redirect()` di `helpers.php`, `admin/login.php`, `admin/index.php`, `admin/logout.php`, `database/buat-admin.php`, pembaruan README, dan `docs/TESTING.md`. AI menjalankan pengujian login berhasil dan gagal, CSRF, regenerasi ID sesi, session fixation, batas waktu tidak aktif, logout, akses tanpa login, dan input injeksi SQL.
- Keputusan saya: tidak memakai tabel pembatasan percobaan login. Perlindungan brute force hanya berupa jeda 1 detik setiap login gagal.
- Yang perlu saya lakukan sendiri: membuat akun admin di database saya, mengulang pengujian di XAMPP, dan membaca ulang setiap berkas sampai bisa menjelaskannya.

## 2026-12-06, Fase 4: CRUD produk dan kategori

- Bantuan AI: rancangan alur CRUD, `includes/produk-data.php`, `includes/kategori-data.php`, `includes/validation.php`, penambahan fungsi di `helpers.php`, seluruh halaman `admin/` untuk produk, stok, dan kategori beserta `admin/partials/`, serta pembaruan README dan `docs/TESTING.md`. AI menjalankan pengujian akses tanpa login, CSRF, validasi setiap kolom, tambah, ubah, ubah stok, hapus, paginasi, kategori, dan input berbahaya.
- Keputusan saya: foto produk dikerjakan pada fase tersendiri; produk dihapus permanen; kategori yang masih dipakai tidak dapat dihapus.
- Yang perlu saya lakukan sendiri: mengulang skenario di `docs/TESTING.md` pada XAMPP saya dan membaca ulang setiap berkas sampai bisa menjelaskannya.

## 2026-12-07, Fase 5: pencarian dan filter produk

- Bantuan AI: rancangan alur dan kontrak permintaan-respons, `includes/produk-cari.php`, `jsonResponse()` di `helpers.php`, `api/produk-list.php`, `api/kategori-list.php`, `assets/js/pencarian.js`, `tests/demo-pencarian.php`, `docs/INTEGRATION-CONTRACT.md`, dan pembaruan `docs/TESTING.md` serta README. AI menjalankan pengujian setiap filter sendiri dan gabungan, kasus tepi, karakter khusus dan injeksi SQL, serta pengujian JavaScript di browser (debounce, pembatalan permintaan lama, XSS, kegagalan jaringan).
- Yang perlu saya lakukan sendiri: mengulang skenario di `docs/TESTING.md` pada XAMPP saya, membaca ulang `produk-cari.php` dan `pencarian.js` baris demi baris sampai bisa menjelaskannya, dan menyerahkan `docs/INTEGRATION-CONTRACT.md` kepada Reza.

## 2026-12-07, Fase 6: unggah foto produk dan integrasi front-end

- Bantuan AI: membaca repositori front-end dan mencocokkannya dengan kontrak back-end; `includes/upload.php`, perubahan `produk-data.php`, `produk-cari.php`, halaman admin tambah, ubah, hapus, dan daftar produk, `admin/cek-unggah.php`, `uploads/produk/.htaccess`, penulisan ulang `assets/js/pencarian.js` agar cocok dengan markup Reza dan Selly, `assets/css/pencarian.css`, `docs/frontend-integration.patch`, `docs/INTEGRATION-CONTRACT.md`, `docs/FRONTEND-REVIEW.md`, `docs/TROUBLESHOOTING-UPLOAD.md`, dan pembaruan TESTING dan README. AI menjalankan pengujian unggah, penggantian, penghapusan, berkas berbahaya, kegagalan basis data, dan integrasi di browser pada Apache.
- Keputusan saya yang masih ditunggu: K1 sampai K4 di `docs/FRONTEND-REVIEW.md` (galeri foto, spesifikasi, endpoint detail, tampilan admin).
- Yang perlu saya lakukan sendiri: mengulang skenario unggah di XAMPP dan InfinityFree, memeriksa `admin/cek-unggah.php` di InfinityFree, dan membaca ulang `includes/upload.php` sampai bisa menjelaskan setiap pemeriksaan.

## 2026-12-13, Fase 7: Perbaikan tampilan dashboard admin

- Bantuan AI: meninjau dan membandingkan HTML, CSS, dan JavaScript admin Padi Elektro; menyesuaikan fondasi `admin.html` dengan Bootstrap 5.3.3; menyusun ulang `admin.js` agar lebih ringkas dan mudah dipahami; menghapus ketergantungan pada data dummy dan `localStorage`; menyiapkan pengambilan data produk melalui `padielektro/api/produk-list.php` dan kategori melalui `padielektro/api/kategori-list.php`; menyiapkan pencarian, filter kategori, pengurutan, pagination, notifikasi, preview gambar, dan tampilan tabel menggunakan manipulasi DOM.
- Kondisi dan batasan saat ini: halaman admin berhasil dibuka melalui PHP server di `localhost:8000`. Struktur HTML telah diperiksa dan tag `<head>` serta `<body>` lengkap. Live Server tidak lagi menjadi server yang digunakan. Login belum terhubung ke autentikasi backend. Operasi tambah, ubah, dan hapus produk juga belum terhubung ke endpoint API. API yang diperiksa sejauh ini hanya menyediakan pengambilan daftar produk dan kategori.
- Keputusan saya yang masih ditunggu: menentukan integrasi login menggunakan autentikasi PHP yang sudah tersedia; mempertahankan desain admin berbasis Bootstrap; memastikan mekanisme CRUD mengikuti backend yang sudah ada tanpa membuat backend baru yang tidak diperlukan.
- Yang perlu saya lakukan sendiri: memastikan koneksi database MySQL berjalan; menguji tampilan daftar produk dan kategori melalui PHP server; menguji pencarian, filter, dan pengurutan; memeriksa error melalui Console dan Network di browser.

## 2026-12-13, Fase 8: Optimasi responsivitas CSS Padi Elektro

- Bantuan AI: meninjau bagian CSS responsif; menyesuaikan breakpoint `1100px`, `768px`, dan `360px` untuk mengatur tampilan produk, header, layout halaman, detail produk, kontak, dan footer pada berbagai ukuran layar.
- Kondisi dan batasan saat ini: CSS utama tetap dipertahankan. Perubahan hanya difokuskan pada bagian responsif agar kode tidak terlalu panjang dan tampilan desktop tidak terganggu.
- Yang perlu saya lakukan sendiri: menguji tampilan pada beberapa ukuran layar melalui Chrome DevTools dan memperbaiki bagian yang masih berantakan.