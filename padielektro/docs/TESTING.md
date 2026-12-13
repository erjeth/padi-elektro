# Dokumentasi Pengujian

Pengujian manual. Setiap baris dapat diulang di komputer lokal. Kolom hasil adalah hasil yang diharapkan.

## Koneksi database (Fase 2)

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| K1 | Buka `tests/test-koneksi.php` | "Koneksi database berhasil", jumlah baris tiga tabel tampil |
| K2 | Tambahkan `?nama=x' OR '1'='1` | "Tidak ada produk", tanpa error |
| K3 | Tambahkan `?nama=<script>alert(1)</script>` | Tampil sebagai teks, tidak dijalankan |
| K4 | Ubah `DB_PASS` di `config.php` menjadi salah | Halaman error HTTP 500 dengan pesan koneksi (mode development) |
| K5 | Set `APP_ENV` ke `production` | Halaman tes mengembalikan 404 |
| K6 | Hapus `config.php` sementara | Pesan agar menyalin `config.example.php` |

## Autentikasi admin (Fase 3)

Siapkan satu akun admin lebih dulu dengan `database/buat-admin.php`.

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| A1 | Buka `/admin/index.php` tanpa login | Dialihkan ke `/admin/login.php` |
| A2 | Buka `/admin/login.php` | Form tampil, ada kolom tersembunyi `csrf_token`, cookie `PADISESS` berlabel HttpOnly dan SameSite=Lax |
| A3 | Kirim form tanpa atau dengan token salah | "Sesi formulir tidak valid", tidak masuk |
| A4 | Username kosong dan password kosong | "Username wajib diisi." dan "Password wajib diisi." |
| A5 | Password salah untuk username yang ada | "Username atau password salah." |
| A6 | Username yang tidak ada | Pesan yang sama persis dengan A5, waktu respons hampir sama |
| A7 | Username `' OR 1=1 -- ` | "Username atau password salah.", tanpa error |
| A8 | Password lebih dari 72 karakter | "Username atau password salah.", tanpa error |
| A9 | Login dengan data benar | Dialihkan ke dashboard, ID sesi berubah dari sebelum login |
| A10 | Pakai ID sesi lama (sebelum login) ke dashboard | Dialihkan ke login |
| A11 | Buka `/admin/login.php` saat sudah login | Dialihkan ke dashboard |
| A12 | Buka `/admin/logout.php` lewat alamat (GET) | Dialihkan ke dashboard, tetap login |
| A13 | Kirim logout tanpa token | HTTP 403, tetap login |
| A14 | Klik tombol Keluar | Dialihkan ke `login.php?keluar=1`, pesan "Anda sudah keluar." |
| A15 | Pakai ID sesi lama setelah logout | Dialihkan ke login |
| A16 | Kirim cookie `PADISESS` dengan nilai buatan sendiri | Server menolak dan membuat ID baru |
| A17 | Diam 30 menit lalu buka dashboard | Dialihkan ke `login.php?sesi=habis` |
| A18 | Cek tabel `admin` | Kolom `password_hash` berawalan `$2y$`, bukan password asli |

Hasil yang dicatat pada pengembangan: A1 sampai A18 sesuai harapan di PHP 8.3 dengan MariaDB 10.11. A17 diuji dengan batas dua detik. Pengujian di XAMPP dan InfinityFree dilakukan terpisah.

## CRUD produk dan kategori (Fase 4)

Login lebih dulu. Semua skenario POST juga harus dicoba tanpa token CSRF (hasil: HTTP 403 atau pesan "Sesi formulir tidak valid", data tidak berubah).

### Akses tanpa login

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| H1 | Buka setiap halaman `admin/` tanpa login | Dialihkan ke login |
| H2 | Kirim POST langsung ke `produk-hapus.php`, `stok-update.php`, `produk-tambah.php`, `kategori.php`, `kategori-hapus.php` tanpa login | Dialihkan ke login, data di database tidak berubah |

### Produk

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| P1 | Buka daftar produk | Semua produk tampil dengan kategori, harga berformat rupiah, stok, waktu pembaruan. Teks produk berisi `<b>` tampil sebagai teks |
| P2 | Tambah produk dengan data benar, deskripsi kosong | Pesan sukses, baris baru, `deskripsi` NULL, `gambar` NULL, spasi di awal dan akhir nama terpotong |
| P3 | Tambah produk dengan nama berisi huruf beraksen, emoji, HTML, dan kutip | Tersimpan apa adanya, tampil sebagai teks |
| P4 | Nama kosong, nama 151 karakter | Pesan error di bawah kolom, tidak ada baris baru |
| P5 | Kategori kosong, 999, atau `abc` | "Pilih kategori." atau "Kategori tidak ditemukan." |
| P6 | Harga `85.000`, `-5`, `0`, `1e3`, `100000001`, kosong | Pesan error harga |
| P7 | Stok `-1`, `1.5`, `100001` | Pesan error stok |
| P8 | Deskripsi 5001 karakter | "Deskripsi maksimal 5000 karakter." |
| P9 | Kirim parameter berupa array atau teks UTF-8 rusak | Pesan "wajib diisi", tanpa error server |
| P10 | Isian salah | Form tampil lagi dengan isian yang sudah diketik |
| P11 | Nama `x'); DROP TABLE produk; --` | Tersimpan sebagai teks biasa, tabel utuh |
| P12 | Buka form ubah produk | Form terisi data produk |
| P13 | Ubah semua kolom dengan data benar | Pesan sukses, nilai di database berubah, `updated_at` berubah, `created_at` tetap |
| P14 | Ubah dengan data salah | Pesan error, data di database tidak berubah |
| P15 | Buka ubah produk dengan id 99999, 0, `abc`, `-1`, kosong, `1 OR 1=1` | Dialihkan ke daftar dengan pesan "Produk tidak ditemukan." |
| P16 | Simpan tanpa perubahan | Tidak error |
| P17 | Kosongkan deskripsi | Tersimpan sebagai NULL |
| P18 | Daftar 31 produk, buka `halaman` 1, 2, 999, 0, `abc`, `-3` | 15, 15, dan 1 baris; nomor di luar rentang dipaksa ke halaman valid; produk terbaru di atas |

### Stok

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| S1 | Ubah stok ke 55, 0, 100000 | Pesan sukses, nilai berubah, kembali ke halaman daftar yang sama |
| S2 | Stok `-1`, `1.5`, `abc`, `100001`, kosong, `1e2` | Pesan error, stok tidak berubah |
| S3 | Id produk 99999, 0, `abc` | "Produk tidak ditemukan." |
| S4 | Buka `stok-update.php` lewat GET | Dialihkan, stok tidak berubah |
| S5 | Parameter `halaman` berisi teks dan tag | Diabaikan, kembali ke halaman 1 |
| S6 | Ubah stok | `updated_at` berubah |

### Hapus produk

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| D1 | Buka `produk-hapus.php` lewat GET | Dialihkan, tidak ada yang terhapus |
| D2 | Id `0`, `abc`, `-1`, kosong, `1 OR 1=1`, 99999 | "Produk tidak ditemukan.", tidak ada yang terhapus |
| D3 | Hapus produk yang ada | Pesan sukses, baris hilang |
| D4 | Hapus id yang sama lagi | "Produk tidak ditemukan.", tanpa error |
| D5 | Periksa tombol Hapus | Berupa form POST dengan dialog konfirmasi |

### Kategori

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| K1 | Buka daftar kategori | Nama dan jumlah produk benar; tombol Hapus nonaktif jika masih dipakai |
| K2 | Tambah kategori `   Kategori Uji   ` | Tersimpan tanpa spasi tepi |
| K3 | Nama kosong, hanya spasi, 101 karakter | Pesan error, tidak ada baris baru |
| K4 | Nama sama, atau sama dengan huruf besar berbeda | "Nama kategori sudah ada." |
| K5 | Nama berisi HTML dan kutip | Tersimpan apa adanya, tampil sebagai teks |
| K6 | Ubah nama kategori | Berhasil; produk tetap terhubung dengan nama baru |
| K7 | Ubah ke nama yang sudah ada, atau kosong | Pesan error |
| K8 | Buka ubah kategori dengan id 99999, 0, `abc` | Dialihkan dengan pesan "Kategori tidak ditemukan." |
| K9 | Hapus kategori yang masih dipakai produk | Ditolak dengan jumlah produk, data utuh |
| K10 | Hapus kategori kosong | Berhasil |
| K11 | Pindahkan produk ke kategori lain, hapus kategori lama | Berhasil |
| K12 | Hapus langsung lewat SQL kategori yang dipakai | Error #1451 (foreign key menahan) |
| K13 | Database tanpa data | Daftar produk menampilkan "Belum ada produk."; tambah produk meminta membuat kategori lebih dulu |

Hasil yang dicatat pada pengembangan: seluruh skenario Fase 4 sesuai harapan di PHP 8.3 dengan MariaDB 10.11, tanpa peringatan PHP. Pengujian di XAMPP dan InfinityFree dilakukan terpisah.

## Pencarian dan filter (Fase 5)

Tanpa login. Alamat dasar: `http://localhost/padielektro/api/produk-list.php`. Data yang dipakai: `database/seed-dummy.sql` (9 produk, 4 kategori). Skenario dapat ditempel langsung ke bilah alamat browser. Skenario J dijalankan pada katalog di `index.html` yang sudah dipasangi `pencarian.js` (lihat `docs/INTEGRATION-CONTRACT.md`).

Catatan data uji: semua nama produk berawalan `[DUMMY]` dan deskripsinya memuat "Data dummy untuk pengujian", sehingga kata `dummy` cocok dengan semua produk. Produk "Konektor jack DC" masuk kategori "Kabel dan Konektor", jadi kata `kabel` mengembalikan dua produk (satu dari nama, satu dari kategori).

### Setiap filter sendiri

| No | Parameter | Hasil yang diharapkan |
|---|---|---|
| F1 | (kosong) | 9 produk, `total_halaman` 1 |
| F2 | `?q=kabel` | 2 produk; produk bernama "Kabel audio" lebih dulu |
| F3 | `?q=KABEL` dan `?q=kapasit%C3%B3r` | Huruf besar dan huruf beraksen tidak berpengaruh (2 produk; 1 produk) |
| F4 | `?q=solder+40W` dan `?q=40W+solder` | Hasil sama, 1 produk (setiap kata harus cocok, urutan bebas) |
| F5 | `?q=komponen` | 2 produk (cocok lewat nama kategori) |
| F6 | `?q=pengujian` | 8 produk (cocok lewat deskripsi) |
| F7 | `?kategori=1` dan `?kategori[]=1&kategori[]=3` | 2 produk; 4 produk |
| F8 | `?harga_min=50000` | 4 produk, termasuk yang tepat Rp 50.000 dan Rp 100.000 |
| F9 | `?harga_max=50000` | 6 produk, termasuk yang tepat Rp 50.000 |
| F10 | `?harga_min=50000&harga_max=50000` | 1 produk |
| F11 | `?stok=1` | 8 produk; produk stok 0 tidak muncul |
| F12 | `?urut=harga_asc`, `harga_desc`, `nama_asc`, `terbaru` | Urutan sesuai nama; harga sama diurutkan menurut id |

### Kombinasi

| No | Parameter | Hasil yang diharapkan |
|---|---|---|
| C1 | `?q=dummy&kategori=4&stok=1` | 3 produk |
| C2 | `?kategori[]=1&kategori[]=4&harga_min=20000&harga_max=100000` | 3 produk |
| C3 | `?q=dummy&kategori[]=3&kategori[]=4&harga_min=3500&harga_max=60000&stok=1&urut=harga_asc` | 3 produk, urutan harga naik |
| C4 | `?q=kabel&kategori=1` | 0 produk, HTTP 200 |
| C5 | `?q=jack&stok=1` | 0 produk (satu-satunya yang cocok stoknya 0) |

### Kasus tepi

| No | Parameter | Hasil yang diharapkan |
|---|---|---|
| E1 | `?q=` dan `?q=%20%20` | Sama seperti tanpa kata kunci (9 produk) |
| E2 | `?q=tidakada` | HTTP 200, daftar kosong, `total` 0, `total_halaman` 0 |
| E3 | `?harga_min=100000&harga_max=50000` | HTTP 400, error pada `harga_min` |
| E4 | `?harga_min=abc`, `-5`, `1.5`, `1e3`, `85.000`, `1000000000` | HTTP 400, error pada `harga_min` |
| E5 | `?harga_max=0` | 0 produk (tidak ada produk berharga 0) |
| E6 | `?kategori=999` | HTTP 200, 0 produk (id benar bentuknya tetapi tidak ada) |
| E7 | `?kategori=abc`, `0`, `-1`, `1,2`, `1 OR 1=1`, `kategori[a][]=1` | HTTP 400, error pada `kategori` |
| E8 | `?stok=2`, `?stok=true` | HTTP 400; `stok=0` dan `stok=` berarti semua |
| E9 | `?urut=harga`, `?urut=harga_asc;DROP TABLE produk` | HTTP 400 |
| E10 | `?halaman=0`, `abc`, `-1`; `?per_halaman=0`, `25`, `abc` | HTTP 400 |
| E11 | `?per_halaman=4&halaman=99` | Dipaksa ke halaman terakhir (3), 1 produk |
| E12 | `?q[]=x`, `?q=%FF%FE`, `q` 101 karakter | HTTP 400; `q` tepat 100 karakter diterima |
| E13 | `?q=%25`, `?q=_`, `?q=50%25_` | Dibaca sebagai karakter biasa: hanya produk "Uji karakter" yang cocok |
| E14 | `?q=!` dan `?q=%5C` | 0 produk, tanpa error |
| E15 | `?q=' OR '1'='1`, `?q=x'); DROP TABLE produk; --`, `?q=%' OR 1=1 --` | 0 produk, tanpa error, tabel utuh |
| E16 | `?q=<b>` | Produk "Uji karakter" tampil; teks dikembalikan apa adanya dalam JSON |
| E17 | `?foo=bar` | Diabaikan, 9 produk |
| E18 | POST atau DELETE ke `produk-list.php` dan `kategori-list.php` | HTTP 405, header `Allow: GET, HEAD`; HEAD dijawab HTTP 200 |
| E19 | Ubah `DB_PASS` salah | HTTP 500 berformat JSON; mode development menyertakan `detail`, production tidak |

### Paginasi

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| G1 | `?per_halaman=4&urut=harga_asc` halaman 1, 2, 3 | 4, 4, 1 produk; gabungan tiga halaman = 9 produk berbeda, tanpa tumpang tindih |
| G2 | Halaman 2 pada demo | Info "7 sampai 9 dari 9 produk", tombol Berikutnya nonaktif |
| G3 | Ubah filter ketika berada di halaman 2 | Kembali ke halaman 1 |

### JavaScript di browser (katalog di index.html)

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| J1 | Buka halaman, lihat tab Network | Dua permintaan `produk-list.php` (katalog dan produk unggulan) dan satu `kategori-list.php` |
| J2 | Ketik "kabel" cepat-cepat | Tepat 1 permintaan, terkirim sekitar 400 ms sesudah huruf terakhir |
| J3 | Ketik "sol", tunggu sekitar 1 detik, ketik "der" | 2 permintaan |
| J4 | Centang kategori atau ubah urutan | Permintaan langsung, tanpa jeda |
| J5 | Isi harga minimum lebih besar dari maksimum | Kotak peringatan kuning; hasil lama tetap |
| J6 | Cari `%` | 1 kartu; "<b>tebal</b>" tampil sebagai teks, tidak ada huruf tebal, tidak ada dialog |
| J7 | Cari kata tanpa hasil | Pesan "Tidak ada produk yang cocok", paginasi hilang |
| J8 | Matikan server MySQL, cari sesuatu | Kotak merah "Produk gagal dimuat", halaman tidak rusak |
| J9 | Klik Reset filter | Semua kolom kosong, 9 produk |
| J10 | Tahan respons lama (Network throttling) lalu ketik kata baru | Hasil kata baru yang tampil, bukan hasil lama |

Hasil yang dicatat pada pengembangan: F1 sampai G3 sesuai harapan (102 pemeriksaan otomatis lewat HTTP) di PHP 8.3 dengan MariaDB 10.11, dan diulang tanpa perbedaan sesudah Fase 6. J1 sampai J10 diuji pada Chromium tanpa tampilan; J2 dan J10 juga dibuktikan dengan percobaan negatif: bila pembatalan permintaan lama dimatikan, hasil lama menimpa hasil baru; bila debounce dimatikan, 5 huruf menghasilkan 5 permintaan. Pengujian di XAMPP dan InfinityFree dilakukan terpisah.

## Unggah foto produk (Fase 6)

Login lebih dulu. Siapkan berkas uji: JPG, PNG, dan WebP sungguhan; satu berkas `.jfif` yang isinya JPEG; berkas PHP yang diberi nama `.jpg`; berkas teks yang diberi nama `.jpg`; GIF; BMP; SVG; berkas kosong; gambar lebar 7000 piksel; gambar di atas 2 MB.

### Tambah produk dengan foto

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| U1 | Tambah produk tanpa memilih foto | Berhasil, kolom `gambar` NULL, tidak ada berkas baru |
| U2 | Tambah dengan JPG, PNG, atau WebP sungguhan | Berhasil; `gambar` berisi nama acak dengan ekstensi sesuai isi; berkas ada di `uploads/produk/` |
| U3 | Tambah dengan berkas `.jfif` berisi JPEG | Berhasil, disimpan sebagai `.jpg` |
| U4 | Berkas PHP, berkas PHP berawalan `GIF89a`, berkas teks, atau SVG, semuanya bernama `.jpg` atau `.png` | "Berkas harus berupa gambar JPG, PNG, atau WebP.", tidak ada baris dan tidak ada berkas baru |
| U5 | GIF dan BMP sungguhan | Ditolak dengan pesan yang sama |
| U6 | Berkas kosong | "Berkas gambar kosong." |
| U7 | Gambar lebar 7000 piksel | "Dimensi gambar maksimal 6000 x 6000 piksel." |
| U8 | Gambar 3 MB | "Ukuran gambar melebihi batas server..." (batas bawaan PHP 2 MB) |
| U9 | Gambar 9 MB atau lebih (di atas `post_max_size` bawaan 8 MB) | "Ukuran data yang dikirim melebihi batas server...", bukan pesan sesi tidak valid |
| U10 | Naikkan `upload_max_filesize` dan `post_max_size`, lalu kirim gambar PNG 3 MB | "Ukuran gambar maksimal 2 MB." (batas aplikasi) |
| U11 | Isian lain salah, foto valid | Pesan error isian; tidak ada berkas tersimpan; foto perlu dipilih ulang |
| U12 | Kirim tanpa login, atau tanpa token CSRF, dengan foto | Dialihkan ke login, atau "Sesi formulir tidak valid"; tidak ada berkas tersimpan |
| U13 | Kirim `gambar[]` (larik) | "Berkas gambar tidak valid." |
| U14 | JPEG valid dengan kode PHP ditambahkan di akhir berkas | Diterima sebagai gambar; saat dibuka lewat alamatnya terkirim sebagai `image/jpeg` dan kode PHP tidak dijalankan |

### Ubah dan hapus

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| R1 | Ubah produk tanpa memilih foto | `gambar` tidak berubah |
| R2 | Ubah dengan foto baru valid | `gambar` berganti, berkas lama terhapus dari disk, jumlah berkas tetap |
| R3 | Ubah dengan foto tidak valid dan harga berbeda | Pesan error; harga, `gambar`, dan berkas lama tidak berubah |
| R4 | Centang "Hapus foto saat ini" tanpa foto baru | `gambar` NULL, berkas terhapus |
| R5 | Centang hapus dan pilih foto baru sekaligus | Foto baru dipakai, foto lama terhapus |
| R6 | Centang hapus pada produk yang tidak punya foto | Tidak error |
| R7 | Buka form ubah | Foto saat ini tampil; kotak "Hapus foto" hanya ada bila produk punya foto; form memakai `enctype="multipart/form-data"` |
| R8 | Hapus produk berfoto | Baris dan berkas hilang |
| R9 | Hapus produk tanpa foto, dan id yang tidak ada | Berhasil; "Produk tidak ditemukan." |
| R10 | Ubah nilai `gambar` di database menjadi `../sentinel.txt`, nama berkas lain di folder yang sama, atau jalur absolut, lalu hapus produknya | Baris terhapus, berkas lain tidak tersentuh; API mengembalikan `gambar` dan `gambar_url` null |
| R11 | Buat `TRIGGER` yang membuat INSERT gagal, lalu tambah produk berfoto | Halaman error 500, berkas yang sempat tersimpan dibersihkan |
| R12 | Buat `TRIGGER` yang membuat UPDATE gagal, lalu ganti foto | Halaman error 500, foto baru dibersihkan, foto lama tetap ada dan tetap terhubung |
| R13 | Setelah semua skenario, bandingkan isi `uploads/produk/` dengan kolom `gambar` | Sama persis, tidak ada berkas yatim |

### Penyajian dan konfigurasi

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| V1 | Buka alamat foto yang valid | HTTP 200, `Content-Type` gambar |
| V2 | Buka `uploads/produk/` (daftar folder) dan `uploads/produk/.htaccess` | HTTP 403 |
| V3 | Letakkan `evil.php`, berkas PHP bernama 32 heksadesimal, dan `.jpg` bernama bebas di folder itu, lalu buka | HTTP 403 untuk ketiganya (hanya nama acak dengan ekstensi gambar yang dilayani) |
| V4 | `api/produk-list.php` | Setiap produk memiliki `gambar` dan `gambar_url`; produk tanpa foto bernilai null |
| V5 | Daftar produk admin | Kolom Foto menampilkan gambar kecil atau "Tanpa foto" |
| V6 | Jadikan `uploads/produk` tidak dapat ditulis, lalu unggah | "Gambar gagal disimpan di server...", tidak ada baris baru, ada catatan di log kesalahan |
| V7 | Pindahkan folder `uploads/produk`, lalu unggah | Pesan yang sama dengan V6 |
| V8 | Buka `admin/cek-unggah.php` | Tabel pengaturan; baris bermasalah berlatar merah; tanpa login dialihkan ke login |

### Integrasi dengan front-end (Chromium tanpa tampilan)

Skenario J1 sampai J10 di atas diulang pada `index.html` asli milik Reza dan Selly, ditambah: gambar unggahan termuat (`naturalWidth` lebih dari 0), produk tanpa foto memakai gambar pengganti, kategori berupa nama dipetakan ke id, kotak "Semua Kategori" saling meniadakan, `halaman('katalog', 'Power Supply')` memilih kategori, kategori yang belum ada di database memberi hasil kosong tanpa error, lima produk terbaru tampil di beranda, nama produk berisi `<b>` tampil sebagai teks.

Hasil yang dicatat pada pengembangan: seluruh skenario di atas sesuai harapan di Apache 2.4 dengan `mod_php` 8.3 dan MariaDB 10.11 (termasuk pemeriksaan `.htaccess` V2 dan V3, yang sebelumnya tidak dapat diuji); 36 pemeriksaan otomatis pada front-end lolos. Pemeriksaan `.htaccess` folder lain (`includes/`, `database/`, `admin/partials/`) juga memberi HTTP 403 di Apache. Belum diuji: XAMPP di Windows dan InfinityFree.

## Tambahan Fase 8

Endpoint `api/produk-detail.php` dan integrasi detail diuji otomatis di lingkungan pengembangan (kode 200, 400, 404, 405, HEAD; detail, tautan `#detail-N`, tombol Back, tombol WhatsApp, id tidak ada). Skenario untuk Anda jalankan ada di `docs/TEST-CASES.md`: SR-23 sampai SR-26, FE-14 sampai FE-20, dan kelompok Deployment di InfinityFree (IF-01 sampai IF-16).
