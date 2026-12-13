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

## 2026-12-08, Fase 7: pengujian dan tinjauan keamanan

- Bantuan AI: membaca ulang seluruh berkas back-end dan menjalankan pengujian pada Apache 2.4, PHP 8.3, MariaDB 10.11 (102 pemeriksaan API, 53 pemeriksaan admin, 10 pemeriksaan `cleanString`, 36 pemeriksaan Chromium, serta uji unggahan berbahaya dan `.htaccess`). Perbaikan: `.htaccess` akar, `docs/.htaccess`, `uploads/.htaccess`, bawaan `APP_ENV` menjadi production, pembersihan karakter kontrol dan spasi Unicode di `cleanString`, header `nosniff`, SRI Bootstrap, HEAD pada API. Dokumen: `docs/SECURITY-REVIEW.md`, `docs/TEST-CASES.md`, `docs/TESTING-GUIDE.md`, pembaruan README dan TESTING.
- Batas hasil: semua hasil di atas dari lingkungan pengembangan AI. Tidak ada yang diuji di XAMPP saya atau InfinityFree. Kolom Actual result di `docs/TEST-CASES.md` sengaja kosong.
- Keputusan saya yang masih ditunggu: K1 sampai K4, halaman ganti password, pengalihan HTTPS, penanganan formulir kontak, dan penerimaan risiko di `docs/SECURITY-REVIEW.md`.
- Yang perlu saya lakukan sendiri: menjalankan skenario di `docs/TEST-CASES.md` di XAMPP dan InfinityFree, mengisi hasilnya apa adanya, dan membaca ulang `auth.php`, `validation.php`, `upload.php`, dan `produk-cari.php` sampai bisa menjelaskannya.

## 2026-12-09, Fase 8: persiapan deployment ke InfinityFree

- Bantuan AI: riset batas dan perilaku InfinityFree dari forum resminya (PHP 8.4, host MySQL `sqlXXX.infinityfree.com`, pemeriksaan browser yang memblokir `curl`, SSL subdomain gratis, batas berkas); menarik front-end terbaru dari GitHub dan menguji ulang integrasi; menulis `api/produk-detail.php` dan pembungkus `lihatDetail` di `pencarian.js`; paginasi memakai markup Selly; `buat-admin.php` memakai bcrypt cost 10; `admin/cek-unggah.php` menampilkan ekstensi, APP_ENV, dan status HTTPS; `database/seed-kategori.sql`; paket deploy; `docs/DEPLOYMENT.md`, `docs/BACKUP-RECOVERY.md`.
- Pengujian oleh AI di lingkungan pengembangan: regresi API 102/102, admin 53/53, browser 44/44; paket deploy dipasang ulang dalam mode production dengan MySQL lewat TCP, nama berawalan `if0_`, dan password berkarakter khusus (smoke 25/25, browser 8/8); aturan HTTPS diuji dengan header proxy simulasi; prosedur backup dan pemulihan disimulasikan.
- Batas hasil: tidak ada yang dijalankan pada akun InfinityFree saya, PHP 8.4, phpMyAdmin InfinityFree, FTP, atau HTTPS asli. Kolom Actual result di `docs/TEST-CASES.md` kelompok Deployment di InfinityFree harus saya isi sendiri.
- Yang perlu saya lakukan sendiri: membuat akun dan database, mengimpor SQL, mengunggah berkas, menjalankan IF-01 sampai IF-16, mengambil cadangan pertama, dan memberi tahu Reza bahwa `pencarian.js` kini membungkus `lihatDetail`, `cariProduk`, dan `halaman`.

## 2026-12-13, Fase 7: perbaikan tampilan dashboard admin (Selly dan Reza)

- Bantuan AI: meninjau dan membandingkan HTML, CSS, dan JavaScript admin Padi Elektro; menyesuaikan fondasi `admin.html` dengan Bootstrap 5.3.3; menyusun ulang `admin.js` agar lebih ringkas dan mudah dipahami; menghapus ketergantungan pada data dummy dan `localStorage`; menyiapkan pengambilan data produk melalui `padielektro/api/produk-list.php` dan kategori melalui `padielektro/api/kategori-list.php`; menyiapkan pencarian, filter kategori, pengurutan, pagination, notifikasi, preview gambar, dan tampilan tabel menggunakan manipulasi DOM.
- Kondisi dan batasan saat ini: halaman admin berhasil dibuka melalui PHP server di `localhost:8000`. Login belum terhubung ke autentikasi backend. Operasi tambah, ubah, dan hapus produk juga belum terhubung ke endpoint API.

## 2026-12-13, Fase 8: optimasi responsivitas CSS Padi Elektro (Selly)

- Bantuan AI: meninjau bagian CSS responsif; menyesuaikan breakpoint `1100px`, `768px`, dan `360px` untuk mengatur tampilan produk, header, layout halaman, detail produk, kontak, dan footer pada berbagai ukuran layar.
- Kondisi dan batasan saat ini: CSS utama tetap dipertahankan. Perubahan hanya difokuskan pada bagian responsif agar tampilan desktop tidak terganggu.

## 2026-12-13, penggabungan pembaruan tim ke versi Fase 8

- Bantuan AI: membandingkan commit `df40259`, `0c6af62`, `3c770d6`, `ecbe2b3`, dan `6a55939` dengan versi Fase 8. Menggabungkan header, footer, login, daftar produk, dan `ubah-password.php` baru dengan mempertahankan SRI Bootstrap (CSS dan JS), bcrypt cost 10, jeda 1 detik pada password lama yang salah, `session_regenerate_id` sesudah ganti password, hasil lewat pesan flash, dan tautan Produk dan Kategori di navbar. Menambahkan atribut autocomplete dan label pada formulir ubah password. Mengecilkan logo dashboard dari 369 KB menjadi sekitar 22 KB dan hanya membawa tiga ikon yang dipakai.
- Keputusan saya: fitur spesifikasi produk ditunda (opsi B) karena `createProduk` memakai tabel `spesifikasi_produk` yang tidak ada di `database/schema.sql`; perubahan skema harus disetujui dulu. `produk-tambah.php`, `produk-data.php`, dan `form-produk.php` tetap versi Fase 8.
- Pengujian oleh AI di lingkungan pengembangan: regresi admin 53/53, ubah password 22/22 (termasuk hash cost 10, sesi diganti, password lama tidak bisa login), browser publik 44/44 dengan `index.html` dan `style.css` baru, tangkapan layar dashboard dan modal pada 1280 px dan 390 px tanpa error konsol. Test case baru AD-01 sampai AD-14 di `docs/TEST-CASES.md`.
- Batas hasil: tidak diuji di InfinityFree, PHP 8.4, atau HTTPS asli. Bootstrap saat pengujian disajikan dari paket npm yang sama dengan hash SRI.
- Yang perlu saya lakukan sendiri: mengunggah paket update backend ke server, menjalankan AD-01 sampai AD-14 di server, membuat password admin baru lewat halaman Ubah Password, dan memutuskan nasib fitur spesifikasi produk bersama Reza.
