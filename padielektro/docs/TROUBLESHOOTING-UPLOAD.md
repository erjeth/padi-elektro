# Panduan Masalah Unggah Foto

Langkah pertama untuk semua masalah: login sebagai admin lalu buka `admin/cek-unggah.php`. Halaman itu memeriksa batas PHP, folder sementara, folder `uploads/produk`, dan berkas `.htaccess`. Baris berlatar merah menunjukkan sumber masalah.

## Alur pemeriksaan

1. Pesan yang tampil di form (tabel di bawah).
2. `admin/cek-unggah.php`.
3. Log kesalahan PHP. XAMPP: `C:\xampp\apache\logs\error.log` dan `C:\xampp\php\logs\php_error_log`. InfinityFree: halaman log kesalahan di panel kontrol hosting bila tersedia.
4. Kolom `gambar` di tabel `produk` dan isi folder `uploads/produk/`.

## Gejala dan penyebab

| Pesan atau gejala | Penyebab | Perbaikan |
|---|---|---|
| "Ukuran gambar melebihi batas server" | Berkas lebih besar dari `upload_max_filesize` | Kecilkan gambar (batas aplikasi 2 MB). Di XAMPP, naikkan nilainya di `php.ini` bila perlu, lalu restart Apache |
| "Ukuran data yang dikirim melebihi batas server" | Seluruh kiriman lebih besar dari `post_max_size`. PHP lalu mengosongkan `$_POST` dan `$_FILES`, sehingga token CSRF ikut hilang | Kecilkan gambar. Pastikan `post_max_size` lebih besar dari `upload_max_filesize` |
| "Ukuran gambar maksimal 2 MB." | Batas aplikasi (`MAX_UKURAN_GAMBAR` di `includes/upload.php`) | Kecilkan gambar |
| "Berkas harus berupa gambar JPG, PNG, atau WebP." | Isi berkas bukan JPEG, PNG, atau WebP, apa pun ekstensinya. GIF, BMP, SVG, HEIC ditolak | Ekspor ulang gambar sebagai JPG, PNG, atau WebP |
| "Dimensi gambar maksimal 6000 x 6000 piksel." | Gambar terlalu besar | Perkecil dimensinya |
| "Gambar gagal disimpan di server" | Folder `uploads/produk` tidak ada atau tidak dapat ditulis | Periksa baris "Folder dapat ditulis" di `cek-unggah.php`; buat folder atau atur izin (Linux: 755 untuk folder, 644 untuk berkas, pemilik sama dengan pemilik proses web) |
| "Server tidak memiliki folder sementara" | `upload_tmp_dir` tidak ada atau tidak dapat ditulis | XAMPP: pastikan `C:\xampp\tmp` ada. Hosting: hubungi dukungan hosting |
| "Sesi formulir tidak valid" saat mengunggah | Sesi habis, atau kiriman terlalu besar (lihat baris kedua) | Muat ulang halaman; coba gambar yang lebih kecil |
| Berhasil disimpan tetapi foto tidak tampil (404) | `BASE_URL` di `includes/config.php` tidak sesuai alamat situs | XAMPP: `/padielektro` (sesuai nama folder di `htdocs`). InfinityFree: kosong (`''`) bila situs di akar domain |
| Foto tidak tampil (403) | `uploads/produk/.htaccess` hilang, atau nama berkas tidak berpola 32 heksadesimal dan `.jpg`, `.png`, `.webp` | Pastikan `.htaccess` terunggah (berkas berawalan titik sering terlewat saat mengunggah folder). Berkas lama yang dimasukkan manual harus diunggah lewat form |
| Halaman error 500 setelah mengunggah | Kegagalan basis data setelah berkas tersimpan; berkas dibersihkan otomatis | Baca log kesalahan; periksa koneksi dan kolom `gambar` |
| Berkas yatim di folder uploads | Kegagalan saat penghapusan berkas lama (izin) | Periksa log ("Gagal menghapus berkas gambar"); hapus manual berkas yang tidak ada di kolom `gambar` |

## XAMPP (lokal)

- Lokasi `php.ini`: tombol Config pada baris Apache di XAMPP Control Panel, atau `C:\xampp\php\php.ini`. Cari `upload_max_filesize`, `post_max_size`, `file_uploads`. Restart Apache sesudah mengubah. `cek-unggah.php` menampilkan nilai yang benar-benar berlaku.
- `.htaccess` hanya bekerja bila `AllowOverride` bukan `None`. Bawaan XAMPP mengizinkannya. Bila foto tampil tetapi `uploads/produk/` dapat dibuka sebagai daftar berkas, `.htaccess` tidak terbaca.
- Setelah mengubah `BASE_URL`, muat ulang katalog dengan Ctrl+F5 agar alamat foto lama tidak tersimpan di cache.

## InfinityFree

- Batas yang dikenakan hosting tidak dapat diubah dari pihak kita. Menurut forum resmi InfinityFree, batas unggah PHP adalah 20 MB dan ukuran berkas non-kode lainnya dibatasi 10 MB; batas 2 MB aplikasi ini jauh di bawahnya, jadi tidak akan terkena. Ukuran `.htaccess` juga dibatasi (sekitar 10 KB); berkas milik proyek ini hanya sekitar 350 byte.
- Jangan menaruh `php_value` atau `php_flag` di `.htaccess`: pada hosting dengan PHP FastCGI direktif itu dapat menyebabkan error 500. Proyek ini tidak memakainya.
- Unggah berkas proyek dengan FTP atau File Manager ke folder `htdocs`. Pastikan `uploads/produk/.htaccess` ikut terunggah dan folder `uploads/produk` dapat ditulis oleh PHP (periksa lewat `cek-unggah.php`).
- Konfigurasi database di `includes/config.php` memakai nama host, pengguna, dan kata sandi dari panel hosting, bukan `localhost` dan `root`.
- Pengujian dengan `curl` atau skrip bisa mendapat halaman pemeriksaan browser dari hosting, bukan JSON. Uji lewat browser.
- Pengujian `.htaccess` di InfinityFree belum dilakukan; ulangi skenario V2 dan V3 di `docs/TESTING.md` setelah situs terpasang.
