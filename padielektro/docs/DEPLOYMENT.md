# Panduan Deployment ke InfinityFree (Fase 8)

Status dokumen ini: panduan yang disusun dari dokumentasi dan forum resmi InfinityFree serta simulasi lokal. Belum ada langkah di bawah yang dijalankan pada akun InfinityFree Anda, jadi keberhasilan deployment baru dapat dinyatakan setelah Anda menjalankan bagian 9 dan mengisi `docs/TEST-CASES.md` (kelompok "Deployment di InfinityFree").

Nama menu di panel InfinityFree dapat berubah. Bila nama menu di bawah tidak sama dengan yang tampil, cari menu dengan fungsi yang sama.

## 1. Gambaran proses

| Langkah | Tempat | Hasil |
|---|---|---|
| 1 | Client Area InfinityFree | Akun hosting aktif dan alamat situs (subdomain `padielektro.run.place` bila tersedia) |
| 2 | Control Panel, MySQL Databases | Database kosong beserta nama host, nama database, nama pengguna |
| 3 | phpMyAdmin | Tabel dibuat dari `schema.sql`, kategori dari `seed-kategori.sql`, akun admin dari `INSERT` buatan `buat-admin.php` |
| 4 | Komputer sendiri | `config.php` produksi dibuat (tidak pernah di-commit) |
| 5 | FTP atau File Manager | Isi folder `htdocs` dari paket deploy diunggah ke folder `htdocs` di hosting, lalu `config.php` ditambahkan |
| 6 | Browser | Verifikasi: koneksi database, login, CRUD, pencarian, unggah foto |
| 7 | Browser dan `.htaccess` | HTTPS diperiksa, lalu pengalihan paksa dipasang |
| 8 | phpMyAdmin dan FTP | Cadangan pertama diambil |

## 2. Perbedaan lingkungan lokal dan InfinityFree

| Hal | XAMPP (lokal) | InfinityFree (gratis) | Akibat pada proyek |
|---|---|---|---|
| Host database | `localhost` | `sqlXXX.infinityfree.com` (nomor berbeda per akun). Jangan memakai `localhost` | `DB_HOST` di `config.php` |
| Nama database dan pengguna | `padi_elektro`, `root` | Berawalan akun, misalnya `if0_12345678_padi` dan `if0_12345678` | `DB_NAME`, `DB_USER` |
| Password database | Kosong | Dari Client Area | `DB_PASS` |
| Pembuatan database | `create-database-local.sql` | Dibuat lewat panel; `CREATE DATABASE` tidak dipakai | Hanya `schema.sql` yang diimpor |
| Versi PHP | Versi XAMPP Anda | PHP 8.4 dan tidak dapat diganti pada akun gratis | Kode diuji pada 8.3; telaah kode untuk 8.4 di bagian 11 |
| `php.ini` | Dapat diubah | Tidak dapat diubah | Batas unggah mengikuti server |
| Batas unggahan PHP | 2 MB (bawaan) | 20 MB | Batas aplikasi 2 MB tetap berlaku |
| Batas ukuran berkas | Tidak ada | HTML, PHP, JS maksimal 1 MB; `.htaccess` 10 KB; lainnya 10 MB. Berkas yang melebihi dihapus otomatis | Semua berkas proyek jauh di bawah batas |
| HTTPS | Tidak ada (http) | Sertifikat otomatis untuk subdomain gratis; tidak dipaksa | Bagian 8 |
| Pemeriksaan browser | Tidak ada | Semua permintaan ke situs gratis diperiksa JavaScript dan cookie; `curl`, skrip, dan alat uji otomatis diblokir | Verifikasi dilakukan lewat browser, bukan `curl` |
| Cron atau tugas terjadwal | Ada | Tidak tersedia untuk kebutuhan ini | Backup dilakukan manual |
| Log kesalahan | Log Apache | Lihat menu Error Logs di panel bila tersedia | Bagian 10 |
| `tests/test-koneksi.php` | Dipakai | Tidak diunggah | Verifikasi lewat `api/kategori-list.php` |

## 3. Isi paket deploy

Paket `padielektro-deploy.zip` berisi dua folder.

| Folder | Isi | Tujuan |
|---|---|---|
| `htdocs/` | Front-end terbaru dari repositori (commit `4585813`) dengan dua baris integrasi di `index.html`, dan seluruh back-end | Diunggah ke `htdocs` di hosting |
| `database-untuk-phpmyadmin/` | `schema.sql`, `seed-kategori.sql` | Diimpor lewat phpMyAdmin, tidak diunggah ke hosting |

Yang sengaja tidak ada di paket:

| Berkas | Alasan |
|---|---|
| `tests/` | Halaman uji pengembangan |
| `docs/`, `README.md`, `AI-LOG.md` | Dokumentasi, tidak perlu publik |
| `database/` | Skrip SQL dan `buat-admin.php` dijalankan dari komputer sendiri |
| `database/seed-dummy.sql` | Data bertanda `[DUMMY]` tidak boleh masuk produksi |
| `admin.html`, `admin.js`, `admin.css` | Tiruan dashboard dari desain; dashboard asli adalah `admin/` |
| `includes/config.php` | Berisi password. Dibuat langsung di server |

Struktur folder di hosting:

```
htdocs/
  .htaccess
  index.html
  style.css
  script.js
  data.js
  admin/
    partials/
  api/
  assets/
    css/
    icon/
    icons/
    image/
    js/
  includes/
  uploads/
    .htaccess
    produk/
      .htaccess
```

`index.html` berada langsung di `htdocs`. Alamat dashboard: `/admin/login.php`.

Jika Reza atau Selly memperbarui front-end, salin ulang `index.html`, `style.css`, `script.js`, `data.js`, dan isi `assets/icon` serta `assets/image` ke `htdocs`, lalu pastikan dua baris di `docs/frontend-integration.patch` tetap ada di `index.html`. Folder `assets/css/pencarian.css` dan `assets/js/pencarian.js` jangan tertimpa.

Pembaruan 13 Desember (commit `6a55939`): paket asli di atas dibuat dari commit `4585813`. Pembaruan sesudahnya (meta SEO, CSS responsif, `plus.png`, dashboard admin baru, Ubah Password) dikirim sebagai paket update terpisah. Folder `assets/icons` hanya dipakai dashboard admin (logo, ikon pengaturan, ikon tambah); `assets/icon` (tanpa s) dipakai front-end publik. Dua folder itu berbeda dan dua-duanya harus ada. Fitur spesifikasi produk dari commit tersebut sengaja ditunda karena membutuhkan tabel `spesifikasi_produk` yang belum ada di `schema.sql`.

## 4. Menyiapkan akun, domain, dan database

1. Masuk ke Client Area InfinityFree dan buat akun hosting. Pilih subdomain gratis. Saya tidak dapat memastikan bahwa `run.place` ada dalam daftar subdomain gratis saat Anda mendaftar; pilih domain yang tersedia di daftar dan ganti alamat di dokumen ini.
2. Buka Control Panel akun. Pada menu MySQL Databases, buat database baru dengan nama pendek (misalnya `padi`). InfinityFree menambahkan awalan akun sehingga nama lengkapnya misalnya `if0_12345678_padi`.
3. Catat empat nilai: nama host (`sqlXXX.infinityfree.com`), nama database, nama pengguna, dan password. Password database ada di Client Area.
4. Bila database tidak muncul di daftar atau phpMyAdmin menolak masuk dengan "Access denied", buat ulang database. Thread forum InfinityFree tentang masalah ini menyebut penyebabnya ada di sisi server database, sehingga bila berlanjut Anda perlu melapor di forum.

## 5. Konfigurasi koneksi produksi

Buat `config.php` di komputer sendiri dari `includes/config.example.php`. Isi:

```php
<?php

define('APP_ENV', 'production');

define('DB_HOST', 'sqlXXX.infinityfree.com');
define('DB_NAME', 'if0_12345678_padi');
define('DB_USER', 'if0_12345678');
define('DB_PASS', 'password-dari-client-area');
define('DB_CHARSET', 'utf8mb4');

define('BASE_URL', '');
```

Aturan:

| Nilai | Aturan |
|---|---|
| `APP_ENV` | Harus `'production'`. Mode `development` menampilkan pesan error rinci kepada pengunjung |
| `DB_HOST` | Nilai persis dari panel. Bukan `localhost` |
| `DB_PASS` | Berada di dalam tanda kutip tunggal. Bila password memuat `'` atau `\`, awali karakter itu dengan `\`. Karakter `$`, `#`, `&`, `@`, `!` aman di dalam kutip tunggal |
| `BASE_URL` | Kosong (`''`) karena situs berada di akar domain. Pada XAMPP nilainya `/padielektro` |

Cara mengunggah `config.php`: unggah lewat FTP atau File Manager langsung ke `htdocs/includes/config.php`. Jangan lewat GitHub, email, atau aplikasi pesan.

## 6. Mengimpor database lewat phpMyAdmin

Urutan penting: tabel dulu, kategori kedua, admin terakhir.

1. Buka phpMyAdmin dari Control Panel. Pilih database Anda di kolom kiri. Pastikan nama database tampil di bagian atas sebelum mengimpor; error `#1046 No database selected` berarti belum ada database yang dipilih.
2. Tab Import, pilih `database-untuk-phpmyadmin/schema.sql`, set format SQL, jalankan. Hasilnya tiga tabel: `admin`, `kategori`, `produk`.
3. Tab Import lagi, pilih `seed-kategori.sql`. Hasilnya tujuh kategori. Nama kategori harus sama persis dengan label filter di katalog; tabel `kategori` dapat diubah kemudian lewat `admin/kategori.php`.
4. Buat akun admin di komputer sendiri:

   ```
   php database/buat-admin.php
   ```

   (di Windows XAMPP: `C:\xampp\php\php.exe database\buat-admin.php`). Masukkan username dan password yang kuat. Skrip mencetak satu perintah `INSERT`.
5. Di phpMyAdmin, pilih database, buka tab SQL, tempel perintah `INSERT` itu, jalankan. Hash memakai bcrypt cost 10 (berawalan `$2y$10$`).
6. Periksa tab Structure dan Browse: tiga tabel, 7 baris `kategori`, 1 baris `admin`, 0 baris `produk`.

Catatan teknis: `schema.sql` tidak memakai `CREATE DATABASE`, `USE`, `TRIGGER`, atau `VIEW`, dan menggunakan mesin InnoDB dengan `utf8mb4_unicode_ci`. Pada simulasi, berkas diimpor oleh pengguna yang hanya punya hak atas satu database dan berhasil. Jika impor kedua kali, MySQL menjawab "table already exists". Hapus tabel lebih dulu lewat tab Structure (Check all, With selected: Drop).

## 7. Mengunggah berkas

Cara yang disarankan: FTP dengan FileZilla.

1. Dari Client Area, ambil data FTP: host, username, password, port 21.
2. Di FileZilla, aktifkan Server, Force showing hidden files. Tanpa ini `.htaccess` tidak terlihat dan tidak ikut terunggah.
3. Buka folder `htdocs` di sisi server. Hapus berkas bawaan seperti `index2.html` bila ada.
4. Unggah seluruh isi folder `htdocs/` dari paket ke `htdocs` di server. Pastikan kelima `.htaccess` ikut: `htdocs/.htaccess`, `includes/.htaccess`, `admin/partials/.htaccess`, `uploads/.htaccess`, dan `uploads/produk/.htaccess`.
5. Unggah `config.php` ke `htdocs/includes/`.
6. Folder `uploads/produk` harus dapat ditulis oleh PHP. Biasanya izin 755 sudah cukup di InfinityFree. Pastikan lewat `admin/cek-unggah.php` (baris "Folder dapat ditulis").

File Manager online di panel juga dapat dipakai untuk berkas sedikit. Saya tidak dapat memastikan bahwa File Manager mampu mengekstrak berkas zip; FTP lebih pasti.

## 8. HTTPS

Menurut pengumuman pengelola InfinityFree di forum: subdomain gratis mendapat sertifikat SSL otomatis dari sertifikat wildcard sistem; HTTPS tersedia tetapi tidak dipaksa; alamat `www.` dan sub-subdomain tidak tercakup.

Langkah:

1. Buka `https://alamat-situs-anda/` di browser. Jika halaman tampil dengan gembok, HTTPS bekerja. Jika browser memperingatkan sertifikat, jangan pasang aturan pengalihan; lapor ke forum InfinityFree.
2. Login ke `/admin/login.php` lewat `https://`. Buka `/admin/cek-unggah.php`. Baris "Koneksi dikenali sebagai HTTPS" harus OK. Jika "tidak", cookie sesi tidak berlabel Secure; hentikan dan periksa (bagian 10).
3. Setelah langkah 1 dan 2 berhasil, tambahkan blok ini ke bagian bawah `htdocs/.htaccess` di server:

   ```
   <IfModule mod_rewrite.c>
       RewriteEngine On
       RewriteCond %{HTTP:X-Forwarded-Proto} !https
       RewriteCond %{HTTPS} off
       RewriteCond %{HTTP:CF-Visitor} !{"scheme":"https"}
       RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   </IfModule>
   ```

   Aturan ini mengikuti saran resmi forum InfinityFree. Tiga kondisi mencegah perulangan di balik proxy. Pada simulasi lokal: permintaan http dialihkan sekali ke https dengan query tetap; permintaan dengan `X-Forwarded-Proto: https` atau `CF-Visitor` https tidak dialihkan; cookie sesi memperoleh label Secure; berkas yang diblokir tetap 403.
4. Uji di jendela samaran: `http://alamat-situs-anda/` harus berpindah satu kali ke `https://`. Jika muncul `ERR_TOO_MANY_REDIRECTS`, hapus blok itu segera lewat File Manager.
5. Bila ada gambar atau skrip yang tidak tampil setelah HTTPS aktif, buka konsol browser. Penyebabnya biasanya sumber yang masih dimuat lewat `http://`.

Batasan: pada akun gratis, sertifikat dan pemeriksaan di sisi InfinityFree tidak dapat Anda ubah. Tidak ada biaya tambahan yang diperlukan.

## 9. Verifikasi setelah deployment

Jalankan dengan browser. Alat seperti `curl` diblokir oleh pemeriksaan browser InfinityFree (halaman JavaScript menggantikan respons). Itu bukan kesalahan aplikasi.

Urutan, dengan ID di `docs/TEST-CASES.md` kelompok "Deployment di InfinityFree":

| Urutan | Yang dilakukan | ID | Yang harus terlihat |
|---|---|---|---|
| 1 | Buka `/api/kategori-list.php` | IF-02 | JSON `"sukses":true` dengan tujuh kategori |
| 2 | Buka `/api/produk-list.php` | IF-03 | JSON `"sukses":true`, `total` 0 |
| 3 | Login, buka `/admin/cek-unggah.php` | IF-04 | Semua baris OK. Catat `upload_max_filesize` dan `post_max_size` |
| 4 | Coba buka `/includes/config.php`, `/uploads/`, `/.htaccess`, `/README.md` | IF-05 | 403 atau 404 |
| 5 | Tambah produk uji dengan foto JPG di bawah 2 MB | IF-07, IF-08 | Produk dan foto tampil di dashboard |
| 6 | Unggah `shell.jpg` (berkas PHP yang diganti nama) | IF-09 | Ditolak |
| 7 | Buka `/` lalu Katalog; cari, filter, urutkan; buka Detail; klik WhatsApp | IF-10, IF-11 | Hasil sesuai, tidak ada pesan gagal dimuat |
| 8 | Ubah stok, ubah produk, hapus produk uji | IF-07 | Berhasil, foto ikut terhapus |
| 9 | HTTPS | IF-12 sampai IF-14 | Bagian 8 |
| 10 | Ekspor database | IF-16 dan `docs/BACKUP-RECOVERY.md` | Berkas `.sql` tersimpan |

Hasil pengujian lengkap yang dapat diulang ada di `docs/TEST-CASES.md`. Isi kolom Actual result sesuai aturan di `docs/TESTING-GUIDE.md`.

## 10. Kesalahan umum dan pemecahannya

| Gejala | Kemungkinan penyebab | Pemeriksaan dan tindakan |
|---|---|---|
| Halaman putih atau HTTP 500 pada semua halaman PHP | `config.php` salah, salah ketik, atau tanda kutip hilang | Buka `/api/kategori-list.php`. Bila pesan "File includes/config.php belum dibuat", file tidak ada di `htdocs/includes/`. Bila "Terjadi gangguan pada server", lihat log error di panel |
| `Tidak dapat terhubung ke database` di log | `DB_HOST` masih `localhost`, nama database atau pengguna tidak berawalan akun, password salah | Cocokkan keempat nilai dengan panel MySQL Databases |
| Halaman HTTP 500 sesudah mengubah `.htaccess` | Salah ketik pada aturan | Hapus blok yang ditambahkan lewat File Manager; salin ulang persis |
| `?i=1` muncul di alamat, atau halaman bertuliskan "This site requires Javascript to work" | Pemeriksaan browser InfinityFree | Normal pada browser dengan JavaScript. Tidak dapat dimatikan pada akun gratis |
| `curl` atau skrip mendapat HTML berisi `aes.js` | Pemeriksaan browser memblokir klien non-browser | Uji lewat browser |
| Katalog menampilkan "Produk gagal dimuat" | API mengembalikan error, atau browser menerima halaman pemeriksaan sebagai pengganti JSON | Buka `/api/produk-list.php` langsung di tab baru. Bila JSON tampil, muat ulang katalog; bila error, periksa `config.php` |
| Login berhasil tetapi kembali ke halaman login | Cookie sesi tidak tersimpan | Pastikan cookie diizinkan; periksa `cek-unggah.php` baris HTTPS; hindari membuka situs dengan dua alamat berbeda (http dan https, atau dengan dan tanpa `www.`) |
| "Gambar gagal disimpan di server" | `uploads/produk` tidak dapat ditulis | Atur izin folder lewat FTP (755), periksa `cek-unggah.php` |
| Foto terunggah tetapi tidak tampil (kotak rusak) | `uploads/produk/.htaccess` tidak ikut terunggah, atau berkas fotonya hilang dari disk | Periksa dengan "Force showing hidden files" di FileZilla; bandingkan nama berkas di folder dengan kolom `gambar` |
| Foto dapat dibuka tetapi isi folder `uploads/produk/` tampil sebagai daftar | `.htaccess` tidak terbaca | Periksa keberadaan dan isi berkas |
| Berkas yang diunggah hilang sendiri | Melebihi batas ukuran berkas InfinityFree (HTML, PHP, JS 1 MB; lainnya 10 MB) | Perkecil berkas |
| Impor `schema.sql` gagal `#1046` | Database belum dipilih | Pilih database di kolom kiri sebelum Import |
| Impor gagal `#1050 table already exists` | Tabel sudah ada | Drop tabel lebih dulu |
| phpMyAdmin menolak masuk "Access denied" | Gangguan sisi server atau database belum terbuat | Buat ulang database, tunggu, coba lagi; lapor di forum bila berlanjut |
| Karakter aneh pada nama produk | Impor tanpa utf8mb4 | Impor ulang dengan set karakter utf8mb4 di opsi Import |

Log kesalahan: PHP menulis rincian error lewat `error_log()`. Cari menu Error Logs di panel akun. Bila tidak ada, berkas bernama `error_log` dapat muncul di folder yang bersangkutan; `.htaccess` di akar menolak akses publik ke berkas itu.

## 11. Kompatibilitas PHP 8.4

Akun gratis memakai PHP 8.4, sedangkan pengujian saya memakai PHP 8.3 dan saya tidak dapat memasang 8.4 di lingkungan saya. Yang dilakukan: telaah kode untuk perubahan 8.4. Hasil telaah:

| Perubahan PHP 8.4 | Hasil di kode |
|---|---|
| Tipe parameter implisit nullable (`Type $x = null`) dinyatakan usang | Tidak ada; satu-satunya parameter nullable ditulis `?string` |
| Pengaturan sesi `sid_length` dan `sid_bits_per_character` usang | Tidak dipakai; hanya `use_strict_mode` dan `use_only_cookies` |
| Biaya bawaan `PASSWORD_DEFAULT` naik dari 10 ke 12 | `buat-admin.php` kini menetapkan `PASSWORD_BCRYPT` cost 10, sama dengan hash dummy di `auth.php`, sehingga waktu login tidak membedakan username yang ada |
| Fungsi yang dihapus (`utf8_encode`, `strftime`, dan sebagainya) | Tidak dipakai |

Ini telaah, bukan uji. Verifikasi sebenarnya adalah IF-01 sampai IF-14 di server. Bila peringatan "Deprecated" muncul, ia hanya masuk ke log karena `display_errors` mati di production.

## 12. Mengelola konfigurasi dan kredensial dengan aman

| Aturan | Cara |
|---|---|
| `config.php` tidak pernah masuk GitHub | Sudah di `.gitignore`. Periksa dengan `git ls-files | grep config` (hasil hanya `config.example.php`) |
| Satu sumber kebenaran untuk password | Simpan di pengelola password pribadi. Jangan di berkas catatan di folder proyek, grup chat, atau komentar kode |
| Pisahkan kredensial | Password akun hosting, password FTP, password database, dan password admin aplikasi adalah empat hal berbeda; jangan sama |
| Password admin | Minimal 12 karakter, unik. Ganti saat serah terima kepada pemilik toko |
| Siapa yang tahu | Selly dan Reza tidak perlu password database. Hanya pemegang akun hosting |
| Bila password terlanjur terkirim di chat atau commit | Anggap bocor: ganti password database di panel, perbarui `config.php` di server, dan ganti password admin |
| Cadangan berisi hash password admin | Simpan di tempat pribadi, jangan di repositori |
| Setelah serah terima | Beri pemilik toko akses ke akun hosting atau pindahkan kepemilikan akun; tulis siapa pemegang akun |

Password admin diganti dari dashboard: ikon pengaturan, lalu Ubah Password. Halaman ini memeriksa password lama (dengan jeda 1 detik bila salah), meminta password baru 8 sampai 72 byte, dan menyimpan hash bcrypt cost 10. Password yang dibuat dengan `buat-admin.php` memakai cost yang sama. Jika lupa password, jalankan `buat-admin.php` di komputer sendiri lalu `UPDATE admin SET password_hash = '...' WHERE username = '...'` di phpMyAdmin.

## 13. Batasan InfinityFree yang tidak dapat dihindari

| Batasan | Dampak | Tindakan |
|---|---|---|
| Pemeriksaan browser pada semua permintaan | Alat uji otomatis, monitor uptime, dan pratinjau tautan (WhatsApp, Facebook) tidak dapat membaca situs | Terima. Pratinjau tautan WhatsApp tidak menampilkan gambar |
| PHP 8.4 tetap | Tidak ada pilihan versi | Bagian 11 |
| Tidak ada cron | Backup otomatis tidak ada | `docs/BACKUP-RECOVERY.md` |
| Batas hit harian dan sumber daya akun gratis | Situs dapat melambat atau tertahan saat ramai | Pantau di Client Area. Untuk tugas kuliah dan toko kecil biasanya cukup |
| Pengelola dapat menangguhkan akun yang tidak aktif | Situs dapat hilang bila tidak diakses lama | Buka situs berkala dan simpan cadangan |
| Tidak ada SLA | Waktu henti tidak dijamin | Simpan cadangan di luar hosting |

Tidak ada layanan berbayar yang diperlukan untuk deployment ini. Hosting berbayar akan menghapus pemeriksaan browser dan menambah jaminan, tetapi tidak wajib.

## 14. Daftar periksa deployment

Salin ke catatan Anda dan centang sambil berjalan.

Persiapan
- [ ] Akun hosting aktif; alamat situs tercatat
- [ ] Database dibuat; host, nama, pengguna, password tercatat di pengelola password
- [ ] Paket `padielektro-deploy.zip` diekstrak di komputer
- [ ] `config.php` dibuat dari `config.example.php` dengan `APP_ENV` production dan `BASE_URL` kosong
- [ ] Admin dibuat dengan `buat-admin.php` dan password bukan password uji

Database
- [ ] `schema.sql` diimpor (tiga tabel)
- [ ] `seed-kategori.sql` diimpor (tujuh kategori)
- [ ] Perintah `INSERT` admin dijalankan (satu baris di tabel `admin`)
- [ ] Tidak ada baris `[DUMMY]` di tabel produk

Berkas
- [ ] FileZilla menampilkan berkas tersembunyi
- [ ] Isi `htdocs/` terunggah, termasuk semua `.htaccess`
- [ ] `config.php` ada di `htdocs/includes/`
- [ ] Tidak ada `tests/`, `docs/`, `database/`, README, atau `admin.html` di server
- [ ] Berkas bawaan hosting (misalnya `index2.html`) dihapus

Verifikasi (IF-01 sampai IF-11)
- [ ] `/api/kategori-list.php` mengembalikan JSON tujuh kategori
- [ ] `/admin/cek-unggah.php` semua OK; `upload_max_filesize` dan `post_max_size` tercatat
- [ ] `/includes/config.php`, `/uploads/`, `/.htaccess` tidak dapat dibuka
- [ ] Login, tambah, ubah, ubah stok, hapus produk berhasil
- [ ] Unggah foto berhasil; `shell.jpg` ditolak
- [ ] Katalog: cari, filter, urutkan, paginasi, detail, WhatsApp berfungsi
- [ ] Produk uji dihapus

HTTPS (IF-12 sampai IF-14)
- [ ] `https://` terbuka tanpa peringatan sertifikat
- [ ] Baris HTTPS di `cek-unggah.php` OK dan cookie `PADISESS` berlabel Secure
- [ ] Aturan pengalihan dipasang dan http berpindah satu kali ke https

Penutup
- [ ] Ekspor database pertama tersimpan di luar hosting
- [ ] Salinan folder `uploads/produk` tersimpan
- [ ] `docs/TEST-CASES.md` diisi apa adanya
- [ ] Pemegang akun hosting dan jadwal backup dicatat
- [ ] Produk asli diisi lewat dashboard

## Sumber

- [Browser Security System, features and limitations](https://forum.infinityfree.com/t/browser-security-system-features-and-limitations/49353)
- [Changes to SSL for free subdomains](https://forum.infinityfree.com/t/changes-to-ssl-for-free-subdomains/110169/1)
- [How to force all traffic to HTTPS](https://forum.infinityfree.com/t/how-to-force-all-traffic-to-https/49322)
- [File size and upload limits](https://forum.infinityfree.com/t/file-size-and-upload-limits/49308)
- [Which PHP version does my website use?](https://forum.infinityfree.com/t/which-php-version-does-my-website-use/122048)
- [How to migrate your website to InfinityFree](https://forum.infinityfree.com/t/how-to-migrate-your-website-to-infinityfree/49315)
- [MySQL Access denied and databases not showing in the list](https://forum.infinityfree.com/t/mysql-access-denied-and-databases-not-showing-in-the-list/121684)
