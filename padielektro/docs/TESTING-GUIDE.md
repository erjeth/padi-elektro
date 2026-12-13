# Panduan Pengujian dan Pencatatan Hasil (Fase 7)

Dokumen ini berisi daftar periksa praktis dan aturan mencatat hasil. Tabel skenario lengkap ada di `docs/TEST-CASES.md` (juga tersedia sebagai `padielektro-test-cases.xlsx` untuk diisi).

## 1. Persiapan

1. Pasang proyek di XAMPP (lihat README).
2. Buat `includes/config.php` dari `config.example.php`. Ubah `APP_ENV` menjadi `'development'` selama menguji di komputer sendiri.
3. Impor `schema.sql` dan `seed-dummy.sql`. Tambahkan enam kategori yang dipakai filter katalog Reza.
4. Buat satu akun admin dengan `database/buat-admin.php`.
5. Siapkan berkas uji unggahan: JPG, PNG, WebP asli; berkas PHP yang diganti nama menjadi `.jpg`; berkas teks `.jpg`; GIF; BMP; SVG; berkas kosong; PNG lebar 7000 piksel; gambar 3 MB; gambar di atas 9 MB.
6. Siapkan dua browser (atau satu jendela biasa dan satu jendela samaran) untuk uji sesi.

## 2. Urutan pengujian yang disarankan

| Urutan | Bagian di TEST-CASES.md | Alasan |
|---|---|---|
| 1 | Koneksi database | Semua yang lain bergantung pada koneksi |
| 2 | Autentikasi admin, Sesi, Kontrol akses | Memastikan pintu admin tertutup sebelum menguji fitur |
| 3 | CRUD produk, Kategori, Validasi | Fungsi inti dashboard |
| 4 | Unggah foto | Bagian paling berisiko |
| 5 | Pencarian dan filter, Prepared statement | API publik |
| 6 | Pelolosan output, CSRF | Keamanan lintas fitur |
| 7 | Integrasi front-end | Membutuhkan semua yang di atas |
| 8 | Penanganan error, Izin berkas, Perbaikan Fase 7 | Ubah `APP_ENV` dan periksa `.htaccess` |
| 9 | Sebelum penayangan | Dijalankan di InfinityFree, bukan di komputer lokal |

## 3. Daftar periksa sebelum penayangan di InfinityFree

- [ ] `includes/config.php` di server berisi `APP_ENV` bernilai `'production'`.
- [ ] `includes/config.php` tidak ada di repositori GitHub (`git ls-files | grep config` hanya menampilkan `config.example.php`).
- [ ] Data `[DUMMY]` dihapus dari tabel `produk` dan `kategori` yang tidak dipakai.
- [ ] Kategori sesuai label filter katalog (nama harus sama persis).
- [ ] Akun admin dibuat dengan `buat-admin.php`; password bukan password uji; password diganti pemilik toko saat serah terima.
- [ ] Semua `.htaccess` ikut terunggah (File Manager InfinityFree menyembunyikan berkas berawalan titik, jadi periksa lewat FTP atau pengaturan tampilan berkas tersembunyi).
- [ ] README.md, AI-LOG.md, `docs/`, `uploads/`, `includes/`, `database/` menjawab HTTP 403 dari browser.
- [ ] `tests/test-koneksi.php` menjawab 404.
- [ ] Unggah satu foto 2 MB lewat dashboard; foto tampil di katalog.
- [ ] Situs dibuka dengan `https://`; cookie `PADISESS` berlabel Secure.
- [ ] Ekspor database dari phpMyAdmin disimpan.

## 4. Cara mencatat hasil dengan jujur

Aturan pencatatan:

1. Jalankan skenario sendiri. Hasil yang dijalankan AI di lingkungannya tidak boleh disalin sebagai hasil Anda.
2. Isi **Actual result** dengan hal yang benar-benar terlihat: pesan yang muncul, kode HTTP, isi baris di database. Jangan menyalin kolom Expected result.
3. Status hanya tiga: **Lulus** (Actual sama dengan Expected), **Gagal** (berbeda), **Belum diuji** (tidak dijalankan). Skenario yang belum dijalankan tetap berstatus Belum diuji, bukan Lulus.
4. Catat tanggal, lingkungan (XAMPP lokal atau InfinityFree), dan satu bukti (tangkapan layar atau hasil `curl`).
5. Hasil yang gagal tidak dihapus. Catat langkah persisnya, perbaiki, lalu jalankan ulang dan catat hasil ulangnya sebagai baris tambahan atau catatan di kolom Bukti.
6. Hasil di XAMPP dan di InfinityFree dicatat terpisah, karena perilaku `.htaccess`, batas unggahan, dan HTTPS bisa berbeda.

Contoh pencatatan yang benar:

| Test ID | Actual result | Status |
|---|---|---|
| UP-10 | Pesan "Ukuran data yang dikirim melebihi batas server" tampil, tidak ada baris baru | Lulus |
| AC-05 | README.md terbuka, isinya tampil (HTTP 200) | Gagal |
| FE-13 | Tidak dijalankan | Belum diuji |

## 5. Yang sudah dan belum diuji oleh AI

Dijalankan AI di lingkungan pengembangan (Apache 2.4 dengan `mod_php` 8.3, MariaDB 10.11, Chromium tanpa tampilan):

- 102 pemeriksaan otomatis pada API pencarian dan filter.
- 53 pemeriksaan regresi pada halaman admin (login, sesi, CSRF, CRUD, kategori, unggahan).
- 10 pemeriksaan pembersihan teks (`cleanString`).
- 36 pemeriksaan di Chromium pada `index.html` terintegrasi.
- Pemeriksaan `.htaccess`, header, dan unggahan berbahaya (lihat `docs/SECURITY-REVIEW.md`).

Belum diuji siapa pun:

- XAMPP di Windows.
- InfinityFree (batas unggahan, `.htaccess`, HTTPS, izin berkas).
- Hash SRI Bootstrap terhadap CDN asli di browser (hash dicocokkan dengan paket npm).
- Tampilan visual dan perangkat ponsel sungguhan.
- Peramban selain Chromium.

Hasil di atas membuktikan kode berjalan di lingkungan pengembangan. Itu bukan pengganti pengujian Anda sendiri.
