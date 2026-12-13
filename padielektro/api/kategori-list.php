<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/kategori-data.php';

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD');
    jsonResponse(['sukses' => false, 'pesan' => 'Metode tidak diizinkan. Gunakan GET.'], 405);
}

$kategori = array_map(function (array $baris): array {
    return [
        'id_kategori'   => (int) $baris['id_kategori'],
        'nama_kategori' => $baris['nama_kategori'],
        'jumlah_produk' => (int) $baris['jumlah_produk'],
    ];
}, getKategoriList(getConnection()));

jsonResponse(['sukses' => true, 'data' => ['kategori' => $kategori]]);
