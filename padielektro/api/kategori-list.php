<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/kategori-data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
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
