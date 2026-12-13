# Kontrak Integrasi Front-end dan Back-end

Untuk Reza dan Selly. Dokumen ini mengikuti markup `designUI/PadiElektroUI/index.html` apa adanya. Daftar temuan dan keputusan yang masih terbuka ada di `docs/FRONTEND-REVIEW.md`.

## Pemasangan

1. Isi folder `designUI/PadiElektroUI/` disalin ke akar proyek (sejajar dengan `api/`, `admin/`, `includes/`). Folder `assets/` digabung dengan `assets/` milik back-end.
2. Terapkan `docs/frontend-integration.patch` (dari akar repositori: `git apply docs/frontend-integration.patch`, atau tambahkan dua baris secara manual). Isinya dua baris di `index.html`:
   - `<link rel="stylesheet" href="assets/css/pencarian.css">` setelah `style.css`
   - `<script src="assets/js/pencarian.js"></script>` setelah `script.js`
3. Pastikan nama kategori di database sama dengan label di filter (lihat bagian Kategori).

Tidak ada `id`, `name`, atau kelas lain di HTML yang perlu diubah.

## Elemen yang dibaca pencarian.js

| Elemen | Dipakai untuk |
|---|---|
| `#cari` | Kata kunci. Atribut `oninput` dilepas oleh skrip dan diganti debounce 400 ms; Enter memuat langsung |
| `#katalog .filter form` | Form filter. Tombol `type="reset"` mengembalikan semua filter |
| `input[name="kategori"]` dan `#kategori-semua` | Filter kategori. Label berupa nama, dipetakan ke id oleh skrip |
| `#harga-min`, `#harga-max` | `harga_min`, `harga_max`, debounce 400 ms |
| `#stok-tersedia` | Dicentang berarti `stok=1` |
| `#urutan` | `relevan`, `termurah`, `termahal`, `nama` dipetakan ke `relevan`, `harga_asc`, `harga_desc`, `nama_asc` |
| tombol `type="button"` di `.filter-tombol` | "Terapkan": memuat langsung. Atribut `onclick` dilepas |
| `#daftar-produk` | Diisi pesan, ringkasan hasil, kartu produk, dan tombol halaman |
| `#produk-unggulan` | Diisi 5 produk terbaru (keputusan desain basis data: produk unggulan adalah produk terbaru) |

Skrip menambahkan elemen berikut ke dalam `#daftar-produk` (diberi gaya oleh `assets/css/pencarian.css`): `.pesan-status`, `.info-hasil`, `.paginasi`. Kartu memakai struktur `.card` yang sudah ada di `style.css`: `img`, `h3` (nama), `p.harga`, `p.stok`, `button` (Lihat Detail).

Perilaku tambahan:

- Kotak "Semua Kategori" tercentang otomatis bila tidak ada kategori lain yang dipilih, dan melepas kategori lain bila diklik.
- `halaman('katalog', 'Nama Kategori')` (dipanggil dari kartu kategori di beranda) memilih kategori itu lalu memuat hasil.
- Klik "Lihat Detail" memanggil `detail(id)` bila fungsinya ada dan menyiarkan event `padi:lihat-detail` dengan `detail.id` berisi id produk.
- Konfigurasi opsional sebelum skrip dimuat: `window.PADI_CONFIG = { api: 'api/', perHalaman: 12 };`. `api` adalah awalan alamat endpoint (bawaan `api/`, relatif terhadap halaman). `perHalaman` bernilai 1 sampai 24.

## Kategori

Filter mengirim nama, API memakai id. Skrip mengambil `api/kategori-list.php` sekali lalu mencocokkan nama (huruf besar kecil tidak dibedakan, spasi tepi diabaikan). Akibatnya:

- Tujuh label di filter harus ada sebagai kategori di database dengan nama yang sama. Kategori dibuat pemilik toko lewat dashboard admin.
- Label yang belum ada di database dianggap tidak punya produk (hasil kosong, tanpa error).
- Mengganti nama kategori di admin tanpa mengganti label di `index.html` memutus filter untuk kategori itu.

## Endpoint

### GET api/produk-list.php

Tanpa login, hanya GET dan HEAD (metode lain mendapat 405).

| Parameter | Aturan |
|---|---|
| `q` | Maksimal 100 karakter. Dipecah menjadi maksimal 5 kata; setiap kata harus muncul di nama, deskripsi, atau nama kategori |
| `kategori[]` | id kategori, maksimal 20 |
| `harga_min`, `harga_max` | Rupiah bulat, batas termasuk; min tidak boleh melebihi maks |
| `stok` | `1` berarti hanya yang stoknya lebih dari 0 |
| `urut` | `relevan` (bawaan), `terbaru`, `harga_asc`, `harga_desc`, `nama_asc` |
| `halaman`, `per_halaman` | Bawaan 1 dan 12; `per_halaman` 1 sampai 24. Halaman melebihi akhir dipaksa ke halaman terakhir |

Respons sukses (HTTP 200):

```json
{
  "sukses": true,
  "data": {
    "produk": [
      {
        "id_produk": 21,
        "nama_produk": "Resistor 1K Ohm",
        "deskripsi_ringkas": "Maksimal 120 karakter",
        "harga_jual": 500,
        "harga_format": "Rp 500",
        "stok": 150,
        "tersedia": true,
        "id_kategori": 1,
        "nama_kategori": "Komponen Elektronika",
        "gambar": "f1ef2e2a820a77b93407d14ef41dadb4.jpg",
        "gambar_url": "/uploads/produk/f1ef2e2a820a77b93407d14ef41dadb4.jpg"
      }
    ],
    "paginasi": { "halaman": 1, "per_halaman": 12, "total": 1, "total_halaman": 1 },
    "filter": { }
  }
}
```

- `gambar_url` adalah alamat siap pakai untuk `<img src>`, dimulai dari akar situs (sudah memuat `BASE_URL`, jadi sama di XAMPP dan InfinityFree). Bernilai `null` bila produk belum punya foto; front-end menampilkan gambar pengganti.
- `gambar` hanya nama berkas, bernilai `null` bila kosong.
- Tidak ada hasil: HTTP 200, `produk` kosong, `total` 0.
- Salah input: HTTP 400, `{ "sukses": false, "pesan": "Filter tidak valid.", "errors": { "harga_min": "..." } }`.
- Gangguan server: HTTP 500, `{ "sukses": false, "pesan": "..." }`.

### GET api/kategori-list.php

```json
{ "sukses": true, "data": { "kategori": [ { "id_kategori": 1, "nama_kategori": "Komponen Elektronika", "jumlah_produk": 2 } ] } }
```

### GET api/produk-detail.php

Dipakai halaman detail produk. Tanpa login, GET dan HEAD saja.

| Parameter | Aturan |
|---|---|
| `id` | Bilangan bulat positif. Wajib |

- Sukses (HTTP 200): `{ "sukses": true, "data": { "produk": { ... } } }` dengan bidang yang sama seperti `produk-list.php` ditambah `deskripsi` lengkap (tanpa `deskripsi_ringkas`).
- Id salah bentuk atau tidak ada: HTTP 400 `Id produk tidak valid.`
- Id tidak ditemukan: HTTP 404 `Produk tidak ditemukan.`
- Metode lain: HTTP 405 dengan `Allow: GET, HEAD`.

Cara `pencarian.js` menyambungkannya ke `script.js` tanpa mengubah berkas itu:

- `lihatDetail(id)` dibungkus. Pembungkus memanggil endpoint ini, mengisi `dataProduk` dengan satu produk dari database (`gambar` berisi satu alamat, `spesifikasi` kosong), lalu memanggil `lihatDetail` asli. Karena `spesifikasi` kosong, bagian Spesifikasi dan panah slider disembunyikan oleh `script.js` sendiri.
- Tautan langsung `index.html#detail-N` dan tombol Back ikut bekerja karena `script.js` memanggil `lihatDetail` lewat nama global.
- `cariProduk` milik `script.js` (penyaring data contoh) diganti fungsi kosong; seluruh pencarian dilakukan server.
- `halaman(id, kategori, tanpaRiwayat)` dibungkus dengan tiga argumen; argumen ketiga diteruskan agar riwayat browser tidak dobel.
- Paginasi digambar ke `#pagination` dengan kelas `.pagination` dan ikon `previous.png` dan `next.png` milik Selly.

`data.js` tetap harus dimuat karena `script.js` membaca konstanta `produk` darinya. Isinya hanya tampil sekejap sebelum respons API; `pencarian.js` mengosongkan daftar produk dan produk unggulan lebih dulu agar kartu contoh tidak menggantikan data asli bila API gagal.

### Foto

Foto disimpan di `uploads/produk/` dengan nama acak (32 karakter heksadesimal dan ekstensi `jpg`, `png`, atau `webp`) dan dilayani langsung oleh web server. Hanya admin yang dapat mengunggah, lewat form di dashboard. Satu produk memiliki satu foto.

## Aturan teks

Teks produk berasal dari admin dan dapat memuat karakter apa saja. Sisipkan ke halaman dengan `textContent`, bukan `innerHTML`. `pencarian.js` sudah melakukannya.
