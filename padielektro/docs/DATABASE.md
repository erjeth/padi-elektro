# Dokumentasi Basis Data

Database `padi_elektro`, mesin InnoDB, charset utf8mb4, collation utf8mb4_unicode_ci. Skrip ada di folder `database/`.

## Tabel

### admin

| Kolom | Tipe | Keterangan |
|---|---|---|
| id_admin | INT UNSIGNED | Primary key, auto increment |
| username | VARCHAR(50) | Wajib, unik |
| password_hash | VARCHAR(255) | Hasil `password_hash()` |
| created_at | DATETIME | Default waktu saat ini |

### kategori

| Kolom | Tipe | Keterangan |
|---|---|---|
| id_kategori | INT UNSIGNED | Primary key, auto increment |
| nama_kategori | VARCHAR(100) | Wajib, unik |

### produk

| Kolom | Tipe | Keterangan |
|---|---|---|
| id_produk | INT UNSIGNED | Primary key, auto increment |
| id_kategori | INT UNSIGNED | Wajib, foreign key ke kategori |
| nama_produk | VARCHAR(150) | Wajib |
| deskripsi | TEXT | Boleh kosong |
| harga_jual | INT UNSIGNED | Rupiah, bilangan bulat |
| stok | INT UNSIGNED | Default 0 |
| gambar | VARCHAR(255) | Nama berkas saja (32 karakter heksadesimal dan ekstensi), boleh kosong. Folder dan alamat dibentuk oleh kode |
| created_at | DATETIME | Default waktu saat ini |
| updated_at | DATETIME | Diperbarui otomatis setiap baris berubah |

## Relasi

Satu kategori memiliki banyak produk. Setiap produk memiliki satu kategori.

Foreign key `fk_produk_kategori`: `ON DELETE RESTRICT` (kategori yang masih memiliki produk tidak dapat dihapus) dan `ON UPDATE CASCADE`.

## Indeks

`idx_produk_kategori` (id_kategori), `idx_produk_harga` (harga_jual), `idx_produk_created` (created_at). Pencarian kata kunci memakai `LIKE` dan tidak memakai indeks. Jumlah produk yang kecil membuat hal ini tidak bermasalah.

## Keputusan desain

- Harga modal tidak disimpan, sesuai permintaan mitra.
- Tidak ada kolom produk unggulan. Produk unggulan di beranda adalah produk terbaru.
- Produk dihapus permanen, disertai penghapusan berkas gambarnya.
- Tidak ada tabel pembatasan percobaan login.
- Tidak ada akun admin di data uji. Akun admin dibuat pada fase autentikasi.
