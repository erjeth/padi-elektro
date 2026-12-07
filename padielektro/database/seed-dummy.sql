INSERT INTO kategori (id_kategori, nama_kategori) VALUES
  (1, '[DUMMY] Speaker dan Audio'),
  (2, '[DUMMY] Kabel dan Konektor'),
  (3, '[DUMMY] Komponen Elektronik'),
  (4, '[DUMMY] Alat Servis');

INSERT INTO produk (id_kategori, nama_produk, deskripsi, harga_jual, stok, gambar) VALUES
  (1, '[DUMMY] Speaker 4 inci 40W', 'Data dummy untuk pengujian. Bukan data produk asli toko.', 85000, 12, NULL),
  (1, '[DUMMY] Tweeter piezo', 'Data dummy untuk pengujian. Bukan data produk asli toko.', 25000, 30, NULL),
  (2, '[DUMMY] Kabel audio 3.5mm 1,5 meter', 'Data dummy untuk pengujian. Bukan data produk asli toko.', 15000, 50, NULL),
  (2, '[DUMMY] Konektor jack DC 5.5mm', 'Data dummy untuk pengujian. Bukan data produk asli toko.', 4500, 0, NULL),
  (3, '[DUMMY] Kapasitor 1000uF 25V', 'Data dummy untuk pengujian. Bukan data produk asli toko.', 3500, 100, NULL),
  (3, '[DUMMY] Trafo step down 2A', 'Data dummy untuk pengujian. Bukan data produk asli toko.', 100000, 5, NULL),
  (4, '[DUMMY] Solder listrik 40W', 'Data dummy untuk pengujian. Bukan data produk asli toko.', 50000, 8, NULL),
  (4, '[DUMMY] Multimeter digital', 'Data dummy untuk pengujian. Bukan data produk asli toko.', 175000, 3, NULL),
  (4, '[DUMMY] Uji karakter <b>tebal</b> 50%_', 'Data dummy untuk menguji pelolosan karakter khusus: <script>x</script> 100% & "kutip".', 10000, 1, NULL);
