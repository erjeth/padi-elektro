# Tinjauan Keamanan dan Bug Back-End (Fase 7)

Tinjauan dilakukan terhadap berkas yang ada, bukan terhadap rancangan. Pengujian dijalankan pada Apache 2.4 dengan `mod_php` 8.3 dan MariaDB 10.11. Pengujian di XAMPP dan InfinityFree belum dilakukan.

Hasil ringkas: tidak ditemukan celah tingkat kritis atau tinggi yang dapat dieksploitasi. Ada dua temuan tingkat sedang dan empat tingkat rendah. Semuanya sudah diperbaiki.

## Temuan yang diperbaiki

| ID | Tingkat | Temuan | Perbaikan terkecil |
|---|---|---|---|
| S1 | Sedang | `README.md`, `AI-LOG.md`, `.gitignore`, folder `docs/`, dan daftar isi `uploads/` dapat dibuka dari browser. Dokumen memuat struktur sistem dan keputusan keamanan. | `.htaccess` di akar menolak berkas titik, `.md`, `.patch`, `.sql`, `.log`, `.bak`, `.ini`, dan `error_log`. `.htaccess` baru di `docs/` dan `uploads/`. `uploads/produk/` tetap melayani foto. |
| S2 | Sedang | `config.example.php` berisi `APP_ENV = 'development'`. Bila disalin ke server tanpa diubah, pesan error rinci tampil ke publik. | Bawaan diubah ke `'production'`. Pengembang mengubahnya sendiri di komputer lokal. |
| B1 | Rendah | Nama berisi hanya spasi tak putus (U+00A0) atau karakter kontrol diterima. | `cleanString()` membuang karakter kontrol dan memangkas spasi Unicode. |
| S3 | Rendah | Bootstrap dari CDN dimuat tanpa Subresource Integrity. | Atribut `integrity` dan `crossorigin` pada `<link>` di `login.php` dan `partials/header.php`. |
| S4 | Rendah | Tidak ada header `X-Content-Type-Options: nosniff`. | Ditambahkan di sesi admin, `jsonResponse()`, dan penanganan error JSON. |
| B2 | Rendah | Permintaan HEAD ke API dijawab 405. | API menerima GET dan HEAD; 405 mengirim `Allow: GET, HEAD`. |

## Risiko yang diketahui dan diterima

| Hal | Penjelasan | Dampak |
|---|---|---|
| Pembatasan login hanya `sleep(1)` | Keputusan Anda untuk tidak memakai tabel `login_attempts`. Permintaan paralel melewati jeda, dan setiap percobaan gagal menahan satu proses PHP selama satu detik. | Brute force tetap mungkin dengan password lemah. Gunakan password panjang. |
| Sesi tidak dicek ulang ke database dan tidak punya umur mutlak | Hanya batas waktu tidak aktif 30 menit. | Admin yang dihapus dari database tetap masuk sampai sesinya habis. |
| Tiga query konstan tanpa prepared statement | `COUNT(*)`, daftar kategori, `SET time_zone`. Tidak memuat input pengguna. | Proposal menulis "semua query"; secara teknis aman. |
| Keunikan nama kategori tidak peka aksen | "cafe" ditolak bila "Café" ada. | Kecil, dan sengaja mengikuti aturan collation. |
| Hapus kategori yang berlomba dengan tambah produk | Dua admin bersamaan dapat memunculkan error 500 umum. | Data tetap utuh karena foreign key. |
| Daftar folder `api/` dan `assets/` masih terbuka | Tidak memakai `Options -Indexes` agar tidak memicu error 500 di hosting yang membatasi `AllowOverride`. | Hanya berkas publik yang terlihat. |
| `HTTP_X_FORWARDED_PROTO` dipercaya | Hanya untuk menentukan flag Secure pada cookie. | Tidak memengaruhi keputusan akses. |
| Unggahan tidak diolah ulang | JPEG yang sah dengan data tambahan di akhir diterima. Berkas disajikan sebagai gambar dan tidak pernah dijalankan karena `.htaccess` hanya melayani 32 heksadesimal berekstensi gambar. | Aman selama `.htaccess` terbaca server. Periksa di InfinityFree. |
| Dummy hash login | Diselesaikan di Fase 8: `buat-admin.php` memakai bcrypt cost 10 secara eksplisit, sama dengan hash dummy, sehingga PHP 8.4 (cost bawaan 12) tidak membedakan waktu respons. Hash admin lama berbiaya berbeda perlu dibuat ulang. | Tidak ada lagi. |

## Ketidaksesuaian dengan proposal dan keputusan yang menunggu

| Hal | Keadaan | Keputusan |
|---|---|---|
| Detail Produk | Diselesaikan di Fase 8 dengan `api/produk-detail.php` (satu foto, tanpa spesifikasi) | K1 dan K2 terbuka |
| Foto lebih dari satu dan spesifikasi | Sistem mendukung satu foto; tidak ada data spesifikasi | K1, K2 |
| Tampilan dashboard | Dashboard Bootstrap buatan back-end, bukan desain Selly | K4 |
| Ganti password admin | Halaman `admin/ubah-password.php` dari anggota tim digabungkan 13 Desember: POST saja, CSRF, password lama diperiksa dengan jeda 1 detik bila salah, 8 sampai 72 byte, bcrypt cost 10, `session_regenerate_id` sesudah berhasil, hasil lewat flash | Sesi lain yang masih terbuka tidak dicabut karena sesi tidak dicocokkan ulang ke database (risiko yang sudah diterima) |
| HTTPS | Aturan pengalihan siap dan diuji lokal dengan header proxy simulasi; dipasang setelah HTTPS terbukti berfungsi | `docs/DEPLOYMENT.md` bagian 8 |
| Formulir kontak | Front-end membuka `wa.me` dengan isi pesan; tidak ada penanganan di server | Selesai; sesuai ruang lingkup tanpa fitur pesan |
| `admin.html` dan `data.js` | `admin.html`, `admin.js`, `admin.css` tidak masuk paket deploy. `data.js` tetap diperlukan oleh `script.js` | Tercatat |
| Data dummy | Harus dihapus sebelum penayangan | Lihat daftar periksa |

## Area yang diperiksa tanpa temuan

| Area | Hasil pemeriksaan |
|---|---|
| Koneksi database | PDO dengan mode exception, `EMULATE_PREPARES` mati, pesan error produksi disembunyikan. |
| Autentikasi | `password_verify`, pesan error sama untuk username salah dan password salah, `session_regenerate_id(true)` saat login. |
| Sesi | Cookie HttpOnly, SameSite=Lax, mode ketat, batas tidak aktif. |
| Kontrol akses | Semua berkas `admin/` selain `login.php` dan `logout.php` memanggil `requireLogin()` di awal; kedua berkas itu mengatur aksesnya sendiri. |
| CSRF | Token `random_bytes` dan `hash_equals` pada setiap POST. |
| Injeksi SQL | Semua nilai pengguna dikirim lewat `?`; urutan memakai daftar putih; wildcard LIKE di-escape. |
| XSS | Data pengguna di HTML lewat `e()` atau diubah ke angka; `pencarian.js` tidak memakai `innerHTML`. |
| Unggahan | Deteksi isi dengan `getimagesize` dan `finfo`, nama acak, batas ukuran dan dimensi, urutan simpan lalu perbarui lalu hapus. |
