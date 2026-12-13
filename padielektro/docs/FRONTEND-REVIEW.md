# Tinjauan Front-end terhadap Back-end

Ditinjau dari repositori `erjeth/padi-elektro`, commit `bb3fe43` ("Update Style CSS Beranda"), folder `designUI/PadiElektroUI`. Keadaan saat tinjauan: prototipe statis tanpa pemanggilan ke back-end.

## Sudah diselesaikan tanpa mengubah markup front-end

| No | Temuan | Penyelesaian |
|---|---|---|
| 1 | Kartu produk tidak pernah digambar (komentar di HTML merujuk `data.js`, tetapi tidak ada kodenya) | `pencarian.js` menggambar kartu dari `api/produk-list.php` memakai kelas `.card` yang sudah ada |
| 2 | Filter kategori mengirim nama, API memakai id | Skrip memetakan nama ke id lewat `api/kategori-list.php` |
| 3 | `#urutan` bernilai `termurah`, `termahal`, `nama` | Dipetakan ke `harga_asc`, `harga_desc`, `nama_asc` |
| 4 | Kotak stok bernilai `tersedia` | Dikirim sebagai `stok=1` |
| 5 | Kotak "Semua Kategori" tidak punya logika | Skrip membuatnya saling meniadakan dengan kategori lain |
| 6 | `oninput="cariProduk()"` dan `onclick="cariProduk()"` menyaring kartu di browser, bukan di server | Atribut dilepas oleh skrip; filter dikerjakan server |
| 7 | `halaman('katalog', 'Komponen Elektronika')` dipanggil dengan dua argumen, fungsinya hanya menerima satu | `halaman` dibungkus agar kategori terpilih dan hasil dimuat |
| 8 | Produk unggulan di beranda kosong | Diisi 5 produk terbaru sesuai keputusan desain basis data |
| 9 | Foto produk | `gambar_url` dari API dipakai di `<img>`; produk tanpa foto memakai gambar pengganti |

Satu-satunya perubahan pada front-end adalah dua baris di `index.html` (`docs/frontend-integration.patch`).

## Pembaruan Fase 8 (commit `4585813`)

Front-end berubah sejak tinjauan awal: paginasi bergaya desain di `#pagination`, slider detail, `hubungiWA()`, formulir kontak ke `wa.me`, dan `halaman(id, kategori, tanpaRiwayat)`. Pengujian integrasi ulang menemukan:

| No | Temuan | Penyelesaian |
|---|---|---|
| F1 | Tombol Lihat Detail pada kartu dari database tidak melakukan apa pun, karena `lihatDetail` hanya mencari di `data.js` | `api/produk-detail.php` dan pembungkus `lihatDetail` di `pencarian.js` (K3 diselesaikan dengan batasan satu foto dan tanpa spesifikasi) |
| F2 | Pembungkus `halaman` membuang argumen ketiga sehingga riwayat browser ganda | Argumen diteruskan |
| F3 | `cariProduk` milik `script.js` masih dipanggil oleh `onreset` dan pendengar kategori, sehingga kartu contoh dari `data.js` dapat tampil sesaat | `cariProduk` diganti fungsi kosong; daftar dikosongkan sebelum API menjawab |
| F4 | Paginasi buatan sendiri berbeda gaya dengan desain Selly | Memakai markup dan kelas Selly |

Terselesaikan oleh tim: M1 (`iconWAwhite.png` tidak dirujuk lagi), M3 (tombol WhatsApp memakai `wa.me`). Formulir kontak juga membuka `wa.me`, sehingga tidak perlu penanganan di server.

Masih terbuka: K1 (hanya satu foto per produk), K2 (tidak ada data spesifikasi), K4 (dashboard Bootstrap atau desain Selly), M2 (letak kotak centang), M4 (`data.js` tidak dapat dihapus selama `script.js` membacanya).

## Perlu keputusan

| No | Temuan | Dampak | Pilihan |
|---|---|---|---|
| K1 | Desain detail produk memakai foto utama dan 3 gambar kecil; `data.js` menyimpan `gambar` sebagai larik. Skema yang disetujui hanya satu `gambar` per produk | Detail produk hanya dapat menampilkan satu foto | (a) Tetap satu foto. (b) Tambah tabel `produk_gambar` (perubahan skema, perlu persetujuan) |
| K2 | Desain detail menampilkan tabel Spesifikasi (Resistansi, Toleransi, dan seterusnya). Skema tidak punya data spesifikasi | Bagian Spesifikasi kosong | (a) Hapus bagian itu dari desain. (b) Tabel atau kolom JSON baru (perubahan skema) |
| K3 | Halaman detail belum punya sumber data | Diselesaikan di Fase 8 dengan `api/produk-detail.php`; satu foto, tanpa spesifikasi | Selesai; bila K1 atau K2 dipilih, endpoint ini diperluas |
| K4 | `admin.html` hanya tiruan (tabel statis dan `prompt`). Dashboard asli adalah halaman PHP dengan Bootstrap. Desain dashboard memuat pencarian, filter kategori, urutan, tombol ikon ubah dan hapus, serta paginasi | Tampilan admin berbeda dari desain; admin belum punya pencarian | (a) Tetap Bootstrap. (b) Sesuaikan tampilan admin dengan desain Selly |

## Masalah di sisi front-end

| No | Temuan | Siapa |
|---|---|---|
| M1 | `assets/icon/iconWAwhite.png` dirujuk di halaman detail tetapi berkasnya tidak ada (HTTP 404) | Reza |
| M2 | Pada panel filter, kotak centang tampil di atas label karena `aside label { display: block }`; desain menampilkannya sebaris | Selly atau Reza |
| M3 | Tombol "Hubungi via WhatsApp" memanggil `halaman('kontak')`, bukan tautan `wa.me`. Nomor tokonya ada di footer | Reza |
| M4 | `data.js` dan `localStorage` tidak dipakai lagi oleh katalog; boleh dihapus setelah halaman detail tersambung | Reza |
| M5 | Seluruh situs berupa satu `index.html` dengan bagian yang ditampilkan lewat `halaman()`, berbeda dari struktur proposal (`index.php`, `katalog.php`, `produk.php`, `kontak.php`). Back-end tidak terpengaruh; tidak perlu diubah | Informasi |

## Kategori yang harus ada di database

Label pada filter harus ada sebagai kategori (dibuat lewat `admin/kategori.php`, atau lewat SQL di bawah pada database lokal):

```sql
INSERT INTO kategori (nama_kategori) VALUES
('Komponen Elektronika'), ('Power Supply'), ('Saklar & Konektor'),
('Kabel & Aksesori'), ('PCB & Modul'), ('Peralatan Servis'), ('Lainnya');
```
