# Backup dan Pemulihan

Aplikasi menyimpan data di dua tempat yang harus dicadangkan bersamaan:

| Data | Lokasi | Cara cadangan |
|---|---|---|
| Produk, kategori, akun admin | Database MySQL | Ekspor SQL lewat phpMyAdmin |
| Foto produk | Folder `htdocs/uploads/produk/` | Unduh lewat FTP |
| Konfigurasi | `htdocs/includes/config.php` | Salinan di pengelola password, bukan di repositori |
| Kode | GitHub | Sudah ada di repositori |

Database hanya menyimpan nama berkas foto. Cadangan database tanpa foto menghasilkan gambar rusak, dan foto tanpa database tidak berguna. Ambil keduanya pada hari yang sama dan simpan dalam satu folder bertanggal, misalnya `cadangan-2026-12-09/`.

## Jadwal

InfinityFree gratis tidak menyediakan cron, jadi cadangan dilakukan manual.

| Kapan | Tindakan |
|---|---|
| Sesudah deployment pertama | Cadangan lengkap |
| Sebelum mengubah `schema.sql` atau mengimpor apa pun | Cadangan lengkap |
| Setiap minggu saat toko aktif menambah produk | Cadangan lengkap |
| Sebelum serah terima kepada pemilik toko | Cadangan lengkap, simpan dua salinan |

Simpan cadangan di dua tempat yang bukan hosting (misalnya komputer dan penyimpanan awan pribadi). Cadangan memuat hash password admin, jadi jangan masukkan ke GitHub.

## Mengambil cadangan

Database:

1. Buka phpMyAdmin, pilih database.
2. Tab Export, metode Custom.
3. Pilih semua tabel (`admin`, `kategori`, `produk`). Format SQL.
4. Pada Object creation options, centang "Add DROP TABLE / VIEW / PROCEDURE / FUNCTION / EVENT / TRIGGER statement". Pada Data creation options, pilih INSERT. Set karakter utf8mb4.
5. Go. Simpan berkas `.sql`. Buka berkas dengan editor teks dan pastikan memuat `CREATE TABLE` dan `INSERT INTO` untuk ketiga tabel.

Foto:

1. Sambungkan FileZilla, aktifkan Force showing hidden files.
2. Unduh seluruh isi `htdocs/uploads/produk/` (selain `.htaccess`) ke folder cadangan.
3. Bandingkan jumlah berkas dengan jumlah baris `produk` yang `gambar`-nya tidak NULL:

   ```
   SELECT COUNT(*) FROM produk WHERE gambar IS NOT NULL;
   ```

## Memulihkan

Gunakan untuk kasus: data terhapus, impor salah, atau pindah ke database baru.

1. Pastikan berkas `config.php` benar (bagian 5 `docs/DEPLOYMENT.md`). Pemulihan database tidak menyentuh `config.php`.
2. Di phpMyAdmin, pilih database, tab Structure, Check all, With selected: Drop. Konfirmasi. Langkah ini menghapus tabel lama.
3. Tab Import, pilih berkas `.sql` cadangan, format SQL, set karakter utf8mb4. Jalankan.
4. Periksa tab Structure: tiga tabel, jumlah baris sama dengan catatan sebelum bencana.
5. Unggah ulang isi folder foto cadangan ke `htdocs/uploads/produk/` lewat FTP. Pastikan `uploads/produk/.htaccess` masih ada.
6. Login ke dashboard, buka daftar produk: kolom Foto menampilkan gambar. Buka katalog di browser: foto tampil.
7. Bila akun admin hilang atau password lupa: jalankan `php database/buat-admin.php` di komputer sendiri dan jalankan perintah `UPDATE` atau `INSERT` yang sesuai di tab SQL.

Bila server hilang sepenuhnya (akun ditangguhkan): buat akun dan database baru, ikuti `docs/DEPLOYMENT.md` dari bagian 4, lalu langkah 3 sampai 7 di atas. Ubah `config.php` sesuai host dan kredensial baru.

## Hasil simulasi

Prosedur ini disimulasikan di lingkungan pengembangan saya dengan MariaDB 10.11, pengguna yang hanya punya hak atas satu database, dan alat `mariadb-dump` sebagai pengganti ekspor phpMyAdmin: ekspor, penghapusan seluruh tabel dan folder foto, impor ulang, lalu perbandingan. Jumlah baris di tiga tabel dan checksum seluruh isi tabel `produk` (termasuk huruf beraksen dan tag HTML) sama sebelum dan sesudah. Berkas foto pulih dengan checksum SHA-256 yang sama. Mengimpor dump ke tabel yang masih ada ditolak dengan "table already exists", sehingga langkah 2 wajib.

Belum diuji: ekspor dan impor lewat antarmuka phpMyAdmin InfinityFree, dan unduhan foto lewat FTP. Lakukan satu kali uji pemulihan (IF-16) di database uji sebelum mengandalkan prosedur ini.
