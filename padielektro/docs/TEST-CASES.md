# Test Case Table, Fase 7 dan 8

Kolom **Actual result** sengaja kosong. Isi sesudah Anda menjalankan sendiri skenarionya. Petunjuk pengisian ada di `docs/TESTING-GUIDE.md`.

Hasil pengujian otomatis di lingkungan pengembangan (Apache 2.4, PHP 8.3, MariaDB 10.11) bukan hasil Anda, jadi tidak dicatat di sini.


## Koneksi database

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| DB-01 | Koneksi berhasil | Buka tests/test-koneksi.php dengan config.php benar | Tidak ada | Tampil "Koneksi database berhasil" dan jumlah baris tiga tabel |  |
| DB-02 | Password database salah (development) | Ubah DB_PASS di config.php, buka halaman publik atau API | DB_PASS salah, APP_ENV=development | HTTP 500; pesan koneksi gagal; rincian teknis tampil hanya di mode development |  |
| DB-03 | Password database salah (production) | Sama seperti DB-02 dengan APP_ENV=production | DB_PASS salah, APP_ENV=production | HTTP 500 dengan pesan umum; tidak ada nama host, nama pengguna, atau rincian error |  |
| DB-04 | config.php hilang | Ubah nama config.php sementara, buka halaman admin | Tanpa config.php | HTTP 500 dengan pesan agar menyalin config.example.php menjadi config.php |  |
| DB-05 | Halaman uji disembunyikan di production | Buka tests/test-koneksi.php | APP_ENV=production | HTTP 404 |  |
| DB-06 | Input berbahaya di halaman uji | Buka tests/test-koneksi.php dengan parameter nama | ?nama=x' OR '1'='1 (mode development) | "Tidak ada produk", tanpa error SQL |  |

## Autentikasi admin

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| AU-01 | Login berhasil | Isi form login dengan akun yang benar | Username dan password admin yang dibuat dengan buat-admin.php | Dialihkan ke dashboard produk; ID sesi berbeda dari sebelum login |  |
| AU-02 | Password salah | Login dengan username benar dan password salah | owner / password acak | "Username atau password salah."; tetap di halaman login |  |
| AU-03 | Username tidak ada | Login dengan username yang tidak terdaftar | tidakada / apa saja | Pesan sama persis dengan AU-02; waktu respons hampir sama |  |
| AU-04 | Kolom kosong | Kirim form tanpa isi | Username dan password kosong | "Username wajib diisi." dan "Password wajib diisi." |  |
| AU-05 | Injeksi SQL pada username | Login dengan teks injeksi | Username: ' OR 1=1 -- ; password: apa saja | "Username atau password salah."; tidak masuk; tanpa error |  |
| AU-06 | Password sangat panjang | Login dengan password lebih dari 72 karakter | Password 100 karakter | "Username atau password salah."; tanpa error server |  |
| AU-07 | Jeda login gagal | Ukur waktu respons login gagal | Password salah | Respons sekitar 1 detik lebih lambat dari login biasa |  |
| AU-08 | Token CSRF hilang atau salah di login | Hapus kolom csrf_token lewat alat pengembang lalu kirim | Form login tanpa token | "Sesi formulir tidak valid"; tidak masuk |  |
| AU-09 | Logout lewat tombol | Klik tombol Keluar di dashboard | Klik Keluar | Dialihkan ke login.php?keluar=1 dengan pesan "Anda sudah keluar."; dashboard tidak bisa dibuka lagi |  |
| AU-10 | Logout lewat alamat (GET) | Buka /admin/logout.php langsung di bilah alamat | GET /admin/logout.php | Dialihkan ke dashboard; tetap login |  |
| AU-11 | Logout tanpa token | Kirim POST ke logout.php tanpa csrf_token | POST tanpa token | HTTP 403; tetap login |  |
| AU-12 | Login saat sudah login | Buka /admin/login.php setelah login | GET /admin/login.php | Dialihkan ke dashboard |  |
| AU-13 | Hash password di database | Lihat kolom password_hash tabel admin di phpMyAdmin | SELECT username, password_hash FROM admin | Hash berawalan $2y$; tidak ada password asli |  |
| AU-14 | Password awal sudah diganti | Cek bahwa password dari masa pengembangan tidak dipakai di server publik | Coba login dengan password uji | Login ditolak (password uji tidak dipakai di InfinityFree) |  |

## Sesi

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| SE-01 | Atribut cookie sesi | Buka login.php lalu lihat cookie PADISESS di alat pengembang | Tab Application, Cookies | HttpOnly aktif; SameSite=Lax; Secure aktif bila situs diakses lewat HTTPS |  |
| SE-02 | ID sesi berganti saat login | Catat PADISESS sebelum dan sesudah login | Nilai cookie | Nilai berbeda |  |
| SE-03 | ID sesi lama setelah logout | Salin PADISESS sebelum logout, logout, pasang kembali nilai lama, buka dashboard | Cookie lama | Dialihkan ke login |  |
| SE-04 | Cookie sesi buatan sendiri | Ubah PADISESS menjadi nilai karangan | PADISESS=abc123 | Server menolak dan membuat ID baru; tidak login |  |
| SE-05 | Batas waktu tidak aktif | Diam 30 menit setelah login lalu buka dashboard | Tunggu 30 menit | Dialihkan ke login.php?sesi=habis |  |
| SE-06 | Dua tab, logout di salah satunya | Login di dua tab, logout di tab 1, muat ulang tab 2 | Dua tab | Tab 2 dialihkan ke login |  |

## Kontrol akses

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| AC-01 | Halaman admin tanpa login | Buka setiap berkas admin/*.php tanpa login | index, kategori, kategori-edit, produk-tambah, produk-edit, cek-unggah | Semua dialihkan ke login.php |  |
| AC-02 | POST langsung tanpa login | Kirim POST ke produk-hapus, stok-update, produk-tambah, kategori, kategori-hapus tanpa cookie | curl -X POST tanpa cookie | Dialihkan ke login; data di database tidak berubah |  |
| AC-03 | API publik tanpa login | Buka api/produk-list.php dan api/kategori-list.php tanpa login | GET | HTTP 200 JSON tanpa login |  |
| AC-04 | Folder internal tidak dapat dibuka | Buka includes/config.php, includes/auth.php, database/schema.sql, admin/partials/header.php | GET langsung | HTTP 403 untuk semuanya |  |
| AC-05 | Dokumen proyek tidak dapat dibuka | Buka README.md, AI-LOG.md, .gitignore, docs/TESTING.md, docs/ | GET langsung | HTTP 403 untuk semuanya |  |
| AC-06 | Daftar folder tertutup | Buka /uploads/ dan /uploads/produk/ | GET langsung | HTTP 403 |  |
| AC-07 | Berkas aset tetap dapat dibuka | Buka assets/js/pencarian.js dan assets/css/pencarian.css | GET langsung | HTTP 200 |  |

## CRUD produk

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| PR-01 | Daftar produk | Buka admin/index.php | Login | Produk tampil dengan kategori, harga berformat rupiah, stok, kolom Foto; terbaru di atas |  |
| PR-02 | Tambah produk valid | Isi form tambah dengan data benar, deskripsi kosong | Nama: Kabel Uji; kategori; harga 15000; stok 10 | Pesan sukses; baris baru; deskripsi NULL; gambar NULL |  |
| PR-03 | Spasi tepi pada nama | Tambah dengan nama berspasi di awal dan akhir | "   Kabel Uji   " | Tersimpan tanpa spasi tepi |  |
| PR-04 | Nama kosong | Kosongkan nama produk | Nama kosong | Pesan error di bawah kolom; tidak ada baris baru |  |
| PR-05 | Nama terlalu panjang | Isi nama 151 karakter | 151 huruf a | Pesan error; tidak tersimpan |  |
| PR-06 | Nama hanya spasi tak terlihat | Isi nama dengan spasi tak putus (U+00A0) | Salin-tempel karakter NBSP | Ditolak sebagai nama kosong (perbaikan B1) |  |
| PR-07 | Karakter kontrol pada nama | Kirim nama berisi karakter kontrol lewat curl | Nama: a%01b | Karakter kontrol dibuang; tersimpan "ab" atau ditolak, tanpa error |  |
| PR-08 | Kategori tidak valid | Kirim kategori kosong, 999, dan abc | id_kategori = '', 999, abc | "Pilih kategori." atau "Kategori tidak ditemukan." |  |
| PR-09 | Harga tidak valid | Isi harga bermacam salah | 85.000, -5, 0, 1e3, 100000001, kosong | Pesan error harga untuk semuanya |  |
| PR-10 | Stok tidak valid | Isi stok bermacam salah | -1, 1.5, 100001 | Pesan error stok |  |
| PR-11 | Deskripsi terlalu panjang | Isi deskripsi 5001 karakter | 5001 karakter | "Deskripsi maksimal 5000 karakter." |  |
| PR-12 | Isian tetap setelah error | Kirim form dengan satu isian salah | Harga salah, kolom lain benar | Form tampil lagi dengan isian yang sudah diketik |  |
| PR-13 | Ubah produk valid | Buka produk-edit.php?id=..., ubah semua kolom | Data baru yang benar | Pesan sukses; nilai berubah; updated_at berubah; created_at tetap |  |
| PR-14 | Ubah dengan data salah | Ubah dengan harga salah | Harga abc | Pesan error; data lama tidak berubah |  |
| PR-15 | Id produk tidak sah | Buka produk-edit.php dengan id aneh | 99999, 0, abc, -1, kosong, 1 OR 1=1 | Dialihkan ke daftar dengan "Produk tidak ditemukan." |  |
| PR-16 | Ubah stok cepat | Ubah stok dari daftar produk | 55, 0, 100000 | Berhasil; kembali ke halaman daftar yang sama |  |
| PR-17 | Stok tidak valid | Ubah stok dengan nilai salah | -1, 1.5, abc, 100001, kosong | Pesan error; stok tidak berubah |  |
| PR-18 | Hapus produk | Klik Hapus lalu setujui konfirmasi | Produk uji | Pesan sukses; baris hilang; berkas foto (bila ada) ikut hilang |  |
| PR-19 | Hapus lewat GET | Buka produk-hapus.php?id=... di bilah alamat | GET | Dialihkan; produk tidak terhapus |  |
| PR-20 | Hapus id yang sudah tidak ada | Hapus id yang sama dua kali | Id yang sudah dihapus | "Produk tidak ditemukan."; tanpa error |  |
| PR-21 | Paginasi daftar admin | Dengan lebih dari 15 produk, buka halaman 1, 2, 999, 0, abc, -3 | ?halaman=... | 15 produk per halaman; nomor di luar rentang dipaksa ke halaman valid |  |
| PR-22 | Injeksi SQL pada nama produk | Tambah produk dengan nama berisi perintah SQL | x'); DROP TABLE produk; -- | Tersimpan sebagai teks; tabel produk utuh |  |

## Kategori

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| KT-01 | Daftar kategori | Buka admin/kategori.php | Login | Nama dan jumlah produk benar; tombol Hapus nonaktif bila masih dipakai |  |
| KT-02 | Tambah kategori | Tambah kategori baru | "   Kategori Uji   " | Tersimpan tanpa spasi tepi |  |
| KT-03 | Nama tidak valid | Kosong, hanya spasi, 101 karakter | Tiga nilai tersebut | Pesan error; tidak ada baris baru |  |
| KT-04 | Nama duplikat | Tambah nama yang sudah ada, termasuk beda huruf besar | "kabel dan konektor" | "Nama kategori sudah ada." |  |
| KT-05 | Ubah nama kategori | Ganti nama kategori yang punya produk | Nama baru | Berhasil; produk tetap terhubung |  |
| KT-06 | Id kategori tidak sah | Buka kategori-edit.php dengan id aneh | 99999, 0, abc | Dialihkan dengan "Kategori tidak ditemukan." |  |
| KT-07 | Hapus kategori terpakai | Hapus kategori yang masih punya produk | Kategori berisi produk | Ditolak dengan jumlah produk; data utuh |  |
| KT-08 | Hapus kategori kosong | Hapus kategori tanpa produk | Kategori uji | Berhasil |  |
| KT-09 | Hapus lewat SQL | Jalankan DELETE FROM kategori untuk kategori terpakai di phpMyAdmin | DELETE langsung | Error #1451 (foreign key menahan) |  |
| KT-10 | Kategori berisi HTML | Tambah kategori dengan tag | <b>x</b> | Tampil sebagai teks di admin dan di filter katalog |  |

## Pencarian dan filter

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| SR-01 | Tanpa filter | Buka api/produk-list.php | Tidak ada | HTTP 200 JSON; semua produk (maksimal 12 per halaman); total dan total_halaman benar |  |
| SR-02 | Kata kunci | Cari kata yang ada di nama | ?q=kabel | Produk dengan kata itu di nama, deskripsi, atau nama kategori; yang namanya cocok lebih dulu |  |
| SR-03 | Huruf besar dan beraksen | Cari dengan huruf besar atau beraksen | ?q=KABEL dan ?q=kapasit%C3%B3r | Hasil sama dengan huruf kecil |  |
| SR-04 | Beberapa kata | Cari dua kata dalam urutan berbeda | ?q=solder+40W dan ?q=40W+solder | Hasil sama; setiap kata harus cocok |  |
| SR-05 | Filter kategori | Satu dan banyak kategori | ?kategori=1 dan ?kategori[]=1&kategori[]=3 | Hanya produk kategori itu |  |
| SR-06 | Filter harga | Batas pas dan rentang | ?harga_min=50000&harga_max=50000 | Produk berharga tepat Rp 50.000 |  |
| SR-07 | Harga minimum lebih besar dari maksimum | Kirim rentang terbalik | ?harga_min=100000&harga_max=50000 | HTTP 400; error pada harga_min |  |
| SR-08 | Harga bukan angka | Kirim nilai salah | abc, -5, 1.5, 1e3, 85.000 | HTTP 400 |  |
| SR-09 | Filter stok | Hanya yang tersedia | ?stok=1 | Tidak ada produk stok 0 |  |
| SR-10 | Stok tidak sah | Nilai selain 1, 0, kosong | ?stok=2 dan ?stok=true | HTTP 400 |  |
| SR-11 | Pengurutan | Setiap urutan yang diizinkan | ?urut=harga_asc, harga_desc, nama_asc, terbaru | Urutan sesuai; harga sama diurutkan menurut id |  |
| SR-12 | Urutan tidak diizinkan | Kirim urutan di luar daftar | ?urut=harga;DROP TABLE produk | HTTP 400; tabel utuh |  |
| SR-13 | Kombinasi filter | Gabungkan teks, kategori, harga, stok, urutan | ?q=dummy&kategori[]=3&kategori[]=4&harga_min=3500&harga_max=60000&stok=1&urut=harga_asc | Hasil memenuhi semua syarat; urutan harga naik |  |
| SR-14 | Tidak ada hasil | Cari kata yang tidak ada | ?q=tidakada | HTTP 200; produk kosong; total 0; total_halaman 0 |  |
| SR-15 | Karakter khusus LIKE | Cari % dan _ | ?q=%25, ?q=_ | Dibaca sebagai karakter biasa; hanya produk yang memuat karakter itu |  |
| SR-16 | Injeksi SQL pada q | Kirim teks injeksi | ?q=' OR '1'='1 dan ?q=x'); DROP TABLE produk; -- | 0 produk atau hasil wajar; tanpa error; tabel utuh |  |
| SR-17 | Teks terlalu panjang atau rusak | Kirim q 101 karakter, larik, dan UTF-8 rusak | ?q=(101 huruf), ?q[]=x, ?q=%FF%FE | HTTP 400 |  |
| SR-18 | Paginasi | Halaman 1, 2, 3 dengan per_halaman=4 | ?per_halaman=4&urut=harga_asc&halaman=1..3 | Tidak ada produk ganda atau hilang antar halaman |  |
| SR-19 | Halaman di luar rentang | Minta halaman 99 | ?per_halaman=4&halaman=99 | Dipaksa ke halaman terakhir |  |
| SR-20 | Parameter paginasi salah | halaman 0, abc, -1; per_halaman 0, 25, abc | Nilai tersebut | HTTP 400 |  |
| SR-21 | Metode HTTP | POST dan DELETE ke API; HEAD ke API | curl -X POST, -X DELETE, -I | POST dan DELETE: HTTP 405 dengan Allow: GET, HEAD; HEAD: HTTP 200 (perbaikan B2) |  |
| SR-22 | Parameter tak dikenal | Tambahkan parameter asing | ?foo=bar | Diabaikan |  |
| SR-23 | Endpoint detail produk | Buka api/produk-detail.php dengan id yang ada | ?id=1 | HTTP 200; data.produk berisi nama, kategori, harga, stok, deskripsi lengkap, gambar_url |  |
| SR-24 | Endpoint detail: id tidak sah | Kirim id salah | ?id=abc, 0, -1, 1 OR 1=1, id[]=1, tanpa id | HTTP 400 "Id produk tidak valid." |  |
| SR-25 | Endpoint detail: id tidak ada | Kirim id yang tidak ada | ?id=99999 | HTTP 404 "Produk tidak ditemukan." |  |
| SR-26 | Endpoint detail: metode | POST ke api/produk-detail.php | curl -X POST | HTTP 405 dengan Allow: GET, HEAD |  |

## Unggah foto

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| UP-01 | Tambah tanpa foto | Tambah produk tanpa memilih berkas | Tidak ada berkas | Berhasil; gambar NULL; tidak ada berkas baru |  |
| UP-02 | JPG, PNG, WebP sungguhan | Unggah masing-masing | Foto asli berukuran kurang dari 2 MB | Berhasil; nama acak 32 heksadesimal; ekstensi sesuai isi; berkas ada di uploads/produk/ |  |
| UP-03 | Berkas PHP bernama .jpg | Ganti nama shell.php menjadi shell.jpg lalu unggah | shell.jpg berisi <?php ... ?> | "Berkas harus berupa gambar JPG, PNG, atau WebP."; tidak ada berkas tersimpan |  |
| UP-04 | Berkas dengan kepala GIF89a palsu | Teks GIF89a diikuti kode PHP, bernama .jpg | gifphp.jpg | Ditolak dengan pesan yang sama |  |
| UP-05 | Berkas teks dan SVG | Unggah teks bernama .jpg dan SVG | teks.jpg, x.svg | Ditolak |  |
| UP-06 | GIF dan BMP | Unggah gambar GIF dan BMP sungguhan | anim.gif, x.bmp | Ditolak (hanya JPG, PNG, WebP) |  |
| UP-07 | Berkas kosong | Unggah berkas 0 byte | kosong.jpg | "Berkas gambar kosong." |  |
| UP-08 | Dimensi terlalu besar | Gambar lebar 7000 piksel | lebar.png | "Dimensi gambar maksimal 6000 x 6000 piksel." |  |
| UP-09 | Ukuran 3 MB | Unggah gambar 3 MB | png3mb.png | Ditolak; pesan batas ukuran (batas bawaan PHP 2 MB, atau batas aplikasi 2 MB) |  |
| UP-10 | Ukuran melebihi post_max_size | Unggah gambar lebih dari 8 MB di server berbatas bawaan | besar.png (sekitar 9,7 MB) | "Ukuran data yang dikirim melebihi batas server..."; bukan pesan sesi tidak valid |  |
| UP-11 | Isian lain salah, foto valid | Kirim form dengan harga salah dan foto benar | Harga abc + foto valid | Pesan error harga; tidak ada berkas tersimpan; foto perlu dipilih ulang |  |
| UP-12 | Tanpa login atau tanpa CSRF | Kirim unggahan tanpa sesi atau tanpa token | curl tanpa cookie, lalu tanpa csrf_token | Dialihkan ke login, atau "Sesi formulir tidak valid"; tidak ada berkas tersimpan |  |
| UP-13 | Nama berkas dari pengguna | Unggah foto bernama ../../x.php.jpg | Nama berkas asli aneh, isi gambar sah | Nama di disk tetap acak; nama asli tidak dipakai |  |
| UP-14 | Ganti foto saat ubah produk | Ubah produk, pilih foto baru | Foto valid baru | gambar berganti; berkas lama terhapus; jumlah berkas tetap |  |
| UP-15 | Ubah dengan foto tidak valid | Ubah harga dan pilih berkas PHP bernama .jpg | Harga baru + shell.jpg | Pesan error; harga, gambar, dan berkas lama tidak berubah |  |
| UP-16 | Hapus foto saja | Centang "Hapus foto saat ini" tanpa foto baru | Centang | gambar NULL; berkas terhapus |  |
| UP-17 | Hapus produk berfoto | Hapus produk yang punya foto | Produk berfoto | Baris dan berkas hilang |  |
| UP-18 | Konsistensi disk dan database | Setelah semua uji unggah, bandingkan isi uploads/produk/ dengan kolom gambar | ls uploads/produk dan SELECT gambar FROM produk | Sama persis; tidak ada berkas yatim |  |
| UP-19 | Foto dilayani sebagai gambar | Buka alamat foto valid | GET /uploads/produk/<nama>.jpg | HTTP 200; Content-Type gambar |  |
| UP-20 | Berkas PHP di folder unggahan | Letakkan evil.php di uploads/produk/ lalu buka | GET /uploads/produk/evil.php | HTTP 403; kode tidak dijalankan |  |
| UP-21 | Folder unggahan tidak dapat ditulis | Buat folder tidak dapat ditulis lalu unggah | chmod atau pengaturan izin | "Gambar gagal disimpan di server..."; tidak ada baris baru; ada catatan di log |  |
| UP-22 | Halaman diagnosis | Buka admin/cek-unggah.php saat login dan tanpa login | GET | Saat login: tabel pengaturan, baris bermasalah berlatar merah. Tanpa login: dialihkan ke login |  |

## Validasi sisi server

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| VL-01 | Parameter berupa larik | Kirim nama[]=a ke produk-tambah.php | POST dengan larik | Pesan "wajib diisi"; tanpa error server |  |
| VL-02 | UTF-8 rusak | Kirim byte tidak sah pada nama | nama=%FF%FE | Ditolak atau dibersihkan; tanpa error server |  |
| VL-03 | Validasi tanpa JavaScript | Matikan JavaScript atau kirim lewat curl dengan data salah | Data salah | Server tetap menolak |  |
| VL-04 | Huruf beraksen dan emoji | Tambah produk dengan nama berisi aksen dan emoji | Café ☕ | Tersimpan dan tampil benar |  |

## Prepared statement dan injeksi SQL

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| SQ-01 | Injeksi pada filter API | Kirim payload injeksi di setiap parameter API | ' OR 1=1 --, UNION SELECT, ;DROP TABLE | HTTP 400 atau hasil kosong; tanpa error SQL; tabel utuh |  |
| SQ-02 | Injeksi pada id | Kirim payload pada id di produk-edit, produk-hapus, stok-update, kategori-edit | 1 OR 1=1, 1;DROP TABLE produk | "tidak ditemukan"; tidak ada data terhapus |  |
| SQ-03 | Injeksi pada login | Lihat AU-05 | Lihat AU-05 | Lihat AU-05 |  |
| SQ-04 | Tinjauan kode | Cari query yang menyambung variabel pengguna ke SQL | Cari ->query( dan ->exec( di includes/ dan admin/ | Hanya tiga query konstan (COUNT, daftar kategori, SET time_zone) tanpa input pengguna |  |

## Pelolosan output (XSS)

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| XS-01 | Nama produk berisi script (admin) | Tambah produk dengan nama <script>alert(1)</script> | Nama tersebut | Daftar admin dan form ubah menampilkan teks; tidak ada dialog |  |
| XS-02 | Atribut HTML | Nama berisi " onmouseover="alert(1) | Nama tersebut | Nilai di form ubah tetap utuh di dalam atribut; tidak ada skrip jalan |  |
| XS-03 | Deskripsi berisi HTML (katalog) | Deskripsi <img src=x onerror=alert(1)> | Deskripsi tersebut | Katalog menampilkan teks; tidak ada dialog |  |
| XS-04 | Kategori berisi HTML | Lihat KT-10 | Lihat KT-10 | Teks biasa di admin dan katalog |  |
| XS-05 | Pesan error memantulkan input | Kirim ?halaman=<script> ke stok-update dan daftar admin | Parameter berisi tag | Diabaikan atau ditampilkan sebagai teks |  |
| XS-06 | Detail kartu di JavaScript | Cari %, lihat kartu produk uji karakter | ?q=% | <b>tebal</b> tampil sebagai teks, bukan huruf tebal |  |

## Perlindungan CSRF

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| CS-01 | POST tanpa token | Kirim setiap form POST admin tanpa csrf_token (login, logout, tambah, ubah, hapus, stok, kategori) | Hapus kolom token lewat alat pengembang | HTTP 403 atau "Sesi formulir tidak valid"; data tidak berubah |  |
| CS-02 | Token dari sesi lain | Pakai token dari sesi A di sesi B | Token sesi lain | Ditolak |  |
| CS-03 | Token dipakai ulang setelah logout | Simpan token, logout, login lagi, kirim token lama | Token lama | Ditolak |  |
| CS-04 | Form dari situs lain | Buat halaman HTML lokal dengan form menuju produk-hapus.php lalu kirim saat login | Form lintas situs | Ditolak (tidak ada token yang sah) |  |

## Penanganan error

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| ER-01 | Error di mode development | Picu error (DB-02) | APP_ENV=development | Pesan error rinci tampil |  |
| ER-02 | Error di mode production | Picu error (DB-03) | APP_ENV=production | Pesan umum; tanpa jalur berkas, nama tabel, atau stack trace |  |
| ER-03 | Error API berformat JSON | Picu error saat memanggil API | DB_PASS salah | HTTP 500 berformat JSON; production tanpa detail |  |
| ER-04 | Peringatan PHP tidak bocor | Buka semua halaman di mode production | APP_ENV=production | Tidak ada Warning atau Notice di layar |  |
| ER-05 | Catatan kesalahan | Lihat log kesalahan server setelah ER-02 | error_log atau log Apache | Rincian teknis tercatat di log, bukan di layar |  |
| ER-06 | Halaman tidak ada | Buka /admin/tidakada.php | GET | Halaman 404 server; tanpa rincian jalur |  |

## Izin berkas dan folder

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| FP-01 | Berkas config.php tidak ikut repositori | Jalankan git status dan git ls-files \| grep config | Di folder proyek | config.php tidak terlacak; hanya config.example.php |  |
| FP-02 | Foto unggahan tidak ikut repositori | git ls-files uploads | Di folder proyek | Hanya .gitkeep dan .htaccess yang terlacak |  |
| FP-03 | Izin folder unggahan di InfinityFree | Lihat izin uploads/produk lewat File Manager | Izin folder | Dapat ditulis oleh PHP (umumnya 755 atau 775); berkas hasil unggahan berizin 644 |  |
| FP-04 | Berkas .htaccess ikut terunggah | Lihat isi htdocs di File Manager | Daftar berkas | Ada .htaccess di akar, includes, database, docs, uploads, uploads/produk, admin/partials |  |
| FP-05 | Berkas sisa pengembangan | Cari berkas cadangan atau uji di server | *.bak, *.sql lama, tests/ | Tidak ada berkas rahasia; tests/ menjawab 404 di production |  |

## Integrasi front-end

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| FE-01 | Katalog termuat | Buka index.html lalu halaman Katalog | Tab Network | Satu permintaan kategori-list dan permintaan produk-list; kartu produk tampil |  |
| FE-02 | Produk unggulan | Lihat bagian produk unggulan di Beranda | Beranda | Menampilkan 5 produk terbaru dari database |  |
| FE-03 | Gambar produk | Lihat kartu produk berfoto dan tanpa foto | Katalog | Foto unggahan termuat; produk tanpa foto memakai gambar pengganti |  |
| FE-04 | Pencarian dengan jeda | Ketik "kabel" cepat-cepat | Keyboard | Satu permintaan, sekitar 400 ms setelah huruf terakhir |  |
| FE-05 | Filter kategori | Centang satu kategori | Checkbox | Hasil berubah langsung; sesuai kategori |  |
| FE-06 | Filter harga dan stok | Isi rentang harga dan centang tersedia | Kolom harga | Hasil sesuai; rentang terbalik memunculkan peringatan dan hasil lama tetap |  |
| FE-07 | Urutan | Pilih termurah, termahal, nama | Menu urutan | Urutan benar |  |
| FE-08 | Tidak ada hasil | Cari kata yang tidak ada | tidakada | Pesan "Tidak ada produk yang cocok"; paginasi hilang |  |
| FE-09 | Server database mati | Hentikan MySQL lalu cari | Matikan MySQL di XAMPP | Kotak merah "Produk gagal dimuat"; halaman tidak rusak |  |
| FE-10 | Reset filter | Klik Reset filter | Tombol reset | Semua kolom kosong; daftar penuh kembali |  |
| FE-11 | Paginasi | Pindah halaman lalu ubah filter | Tombol halaman | Ubah filter mengembalikan ke halaman 1 |  |
| FE-12 | Konsol bersih | Buka konsol browser selama pemakaian | F12, Console | Tidak ada error JavaScript (404 ikon iconWAwhite.png diketahui, bukan error kode) |  |
| FE-13 | Tampilan ponsel | Perkecil lebar ke 400 px | Mode perangkat | Kartu dan filter tetap terbaca; tidak ada geser horizontal pada halaman |  |
| FE-14 | Detail Produk | Klik Lihat Detail pada sebuah kartu | Klik kartu | Halaman detail menampilkan nama, harga, stok, deskripsi, dan satu foto produk yang diklik; bagian Spesifikasi tersembunyi; alamat berubah menjadi #detail-N |  |
| FE-15 | Tautan langsung ke detail | Buka alamat index.html#detail-N dengan N id produk yang ada | Alamat dengan hash | Detail produk yang benar tampil, bukan produk contoh dari data.js |  |
| FE-16 | Id detail tidak ada | Buka index.html#detail-99999 | Alamat dengan hash | Kembali ke katalog tanpa error |  |
| FE-17 | Tombol WhatsApp di detail | Klik Hubungi via WhatsApp | Klik tombol | Membuka wa.me dengan pesan yang memuat nama produk |  |
| FE-18 | Tombol Back dari detail | Buka detail lalu tekan Back di browser | Tombol Back | Kembali ke katalog |  |
| FE-19 | Database tidak dapat dijangkau | Ubah DB_PASS salah sementara lalu muat Beranda dan Katalog | DB_PASS salah | Produk unggulan kosong; katalog menampilkan pesan gagal dimuat; tidak ada kartu produk contoh dari data.js |  |
| FE-20 | Paginasi bergaya desain | Dengan lebih dari 12 produk, lihat bagian bawah katalog | Katalog | Tombol sebelumnya, nomor, dan berikutnya tampil dengan gaya desain Selly; klik berpindah halaman |  |

## Perbaikan Fase 7

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| FX-01 | S1: dokumen diblokir | Lihat AC-05 | Lihat AC-05 | HTTP 403 |  |
| FX-02 | S2: bawaan config.example | Buka includes/config.example.php | Baca nilai APP_ENV | Bernilai 'production'; di komputer sendiri diubah ke 'development' |  |
| FX-03 | S3: SRI Bootstrap | Buka login.php dan dashboard dengan koneksi internet, lihat tampilan dan konsol | Halaman login | Tampilan Bootstrap termuat; tidak ada error integrity di konsol |  |
| FX-04 | S3: SRI gagal | Ubah satu karakter integrity lalu muat ulang | Hash salah (sementara) | Browser menolak CSS dan melapor error; kembalikan hash sesudahnya |  |
| FX-05 | S4: header nosniff | Lihat header respons halaman admin, API, dan error JSON | curl -I | X-Content-Type-Options: nosniff ada |  |
| FX-06 | B1: nama hanya spasi tak putus | Lihat PR-06 | Lihat PR-06 | Ditolak |  |
| FX-07 | B1: karakter kontrol | Lihat PR-07 | Lihat PR-07 | Karakter kontrol dibuang |  |
| FX-08 | B2: HEAD pada API | curl -I ke api/produk-list.php | HEAD | HTTP 200 |  |

## Sebelum penayangan

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| DP-01 | APP_ENV di server | Buka admin/cek-unggah.php setelah login di server | Login | Baris APP_ENV bernilai production dan berstatus OK |  |
| DP-02 | Data dummy dihapus | Jalankan SELECT di phpMyAdmin | SELECT COUNT(*) FROM produk WHERE nama_produk LIKE '[DUMMY]%' | Hasil 0 |  |
| DP-03 | Akun admin | Lihat tabel admin | SELECT username, LEFT(password_hash, 7) FROM admin | Hanya akun yang disepakati; hash berawalan $2y$10$; password bukan password uji |  |
| DP-04 | Berkas pengembangan tidak ikut | Periksa isi htdocs di File Manager atau FTP | Daftar berkas | Tidak ada tests/, docs/, database/, README.md, AI-LOG.md, admin.html, berkas .sql, atau config.example.php yang berisi data asli |  |
| DP-05 | Cadangan basis data pertama | Ekspor database dari phpMyAdmin dan simpan di luar hosting | Ekspor SQL | Berkas .sql tersimpan; dapat dibuka dan berisi tiga tabel |  |

## Deployment di InfinityFree

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| IF-01 | Situs terbuka | Buka alamat situs di browser | https://padielektro.run.place (sesuaikan) | Beranda tampil; di bilah alamat mungkin muncul ?i=1 sesaat (pemeriksaan browser InfinityFree, normal) |  |
| IF-02 | Koneksi database | Buka /api/kategori-list.php di browser | GET | JSON dengan sukses true dan tujuh kategori; bukan halaman error |  |
| IF-03 | Produk dari database | Buka /api/produk-list.php | GET | JSON sukses true; paginasi.total sesuai jumlah produk di database |  |
| IF-04 | Halaman server | Login lalu buka /admin/cek-unggah.php | Login | Baris OK untuk file_uploads, folder dapat ditulis, .htaccess, pdo_mysql, mbstring, ctype, APP_ENV, HTTPS; catat nilai upload_max_filesize dan post_max_size |  |
| IF-05 | Berkas dilindungi | Buka /includes/config.php, /includes/auth.php, /uploads/, /uploads/produk/, /.htaccess, /README.md | GET di browser | HTTP 403 atau 404 untuk semuanya; isi PHP tidak pernah tampil sebagai teks |  |
| IF-06 | Login di server | Login dengan akun admin | Username dan password admin produksi | Masuk ke dashboard; cookie PADISESS berlabel HttpOnly, SameSite=Lax, dan Secure bila diakses lewat HTTPS |  |
| IF-07 | CRUD di server | Tambah, ubah, ubah stok, dan hapus satu produk uji | Produk uji | Semua berhasil; produk uji dihapus sesudahnya |  |
| IF-08 | Unggah foto di server | Tambah produk dengan foto JPG 1 sampai 2 MB, lalu buka katalog | Foto asli | Foto tampil di katalog dan detail; berkas ada di uploads/produk |  |
| IF-09 | Berkas berbahaya di server | Unggah shell.php yang diganti nama menjadi .jpg | shell.jpg | Ditolak dengan pesan berkas harus gambar; tidak ada berkas baru |  |
| IF-10 | Pencarian dan filter di server | Cari, filter kategori, harga, stok, urutan, dan paginasi di Katalog | Interaksi di browser | Hasil sesuai data; tidak ada pesan gagal dimuat |  |
| IF-11 | Detail dan WhatsApp di server | Buka detail produk dan klik tombol WhatsApp | Klik kartu dan tombol | Detail benar; wa.me terbuka dengan nama produk |  |
| IF-12 | HTTPS tersedia | Buka alamat situs dengan https:// | https://... | Halaman tampil tanpa peringatan sertifikat; ikon gembok; tidak ada peringatan konten campuran di konsol |  |
| IF-13 | Pengalihan http ke https | Buka alamat dengan http:// setelah aturan pengalihan dipasang | http://... | Dialihkan satu kali ke https tanpa perulangan |  |
| IF-14 | Cookie Secure | Lihat cookie PADISESS setelah login lewat HTTPS | Alat pengembang, Application | Atribut Secure aktif; baris HTTPS di cek-unggah berstatus OK |  |
| IF-15 | Kegagalan database di produksi | Ubah DB_PASS salah sementara di config.php server lalu buka API | DB_PASS salah | HTTP 500 JSON dengan pesan umum; tanpa nama host, user, atau rincian error; kembalikan password sesudahnya |  |
| IF-16 | Pemulihan | Hapus semua tabel di staging atau database uji, impor ulang berkas cadangan, salin ulang foto | Berkas cadangan DB dan folder foto | Jumlah baris sama dengan sebelum dihapus; foto tampil kembali |  |

## Pembaruan tim 13 Desember

| Test ID | Feature | Test scenario | Input | Expected result | Actual result |
|---|---|---|---|---|---|
| AD-01 | Navbar admin baru | Login lalu buka Produk dan Kategori | Browser desktop dan lebar 390 px | Judul dashboard, logo, tautan Produk dan Kategori (yang aktif bergaris bawah), ikon pengaturan tampil; tidak ada scroll horizontal pada halaman |  |
| AD-02 | Menu pengaturan | Klik ikon pengaturan | Browser | Muncul Masuk sebagai (nama pengguna), Ubah Password, Logout |  |
| AD-03 | Logout dengan konfirmasi | Pilih Logout lalu Keluar | Browser | Modal konfirmasi muncul; setelah Keluar kembali ke halaman login dengan pesan sudah keluar |  |
| AD-04 | Ubah password: akses tanpa login | POST ke /admin/ubah-password.php tanpa sesi | curl | Dialihkan ke login.php |  |
| AD-05 | Ubah password: GET | Buka /admin/ubah-password.php langsung dengan sesi aktif | Browser | Dialihkan ke dashboard |  |
| AD-06 | Ubah password: token CSRF salah | Kirim formulir dengan csrf_token palsu | curl | HTTP 403 |  |
| AD-07 | Ubah password: password lama salah | Isi password lama yang salah | Browser | Pesan merah password lama tidak sesuai, respons tertunda sekitar 1 detik, hash di database tidak berubah |  |
| AD-08 | Ubah password: validasi password baru | Coba kurang dari 8 byte, lebih dari 72 byte, konfirmasi berbeda, dan sama dengan password lama | Browser | Keempatnya ditolak dengan pesan masing-masing; hash tidak berubah |  |
| AD-09 | Ubah password: berhasil | Isi password lama dan baru yang valid | Browser | Pesan hijau password berhasil diubah; tetap login; hash baru berawalan $2y$10$; login memakai password lama gagal, memakai password baru berhasil |  |
| AD-10 | Skrip SRI di halaman admin | Lihat sumber halaman login dan dashboard | view-source | Link CSS dan skrip JS Bootstrap sama-sama punya integrity dan crossorigin; modal dan dropdown tetap berfungsi |  |
| AD-11 | Ikon admin | Buka dashboard setelah folder assets/icons diunggah | Browser | Logo dan ikon pengaturan dan tambah tampil; tidak ada 404 di tab Network |  |
| AD-12 | Tambah produk tanpa spesifikasi | Tambah produk dari formulir | Browser | Formulir tidak memiliki kolom spesifikasi; produk tersimpan seperti biasa |  |
| AD-13 | Tampilan responsif katalog | Buka beranda dan katalog pada lebar 1280, 768, 390 dan 360 px | DevTools | Tidak ada elemen terpotong; kartu 2 kolom pada layar kecil; detail produk satu kolom |  |
| AD-14 | Meta SEO dan favicon | Lihat sumber beranda dan tab browser | view-source | Meta description dan Open Graph ada; favicon logo tampil di tab |  |

Total: 205 skenario.
