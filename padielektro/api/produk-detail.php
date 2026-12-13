<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/produk-cari.php';

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD');
    jsonResponse(['sukses' => false, 'pesan' => 'Metode tidak diizinkan. Gunakan GET.'], 405);
}

$id = isset($_GET['id']) && is_string($_GET['id']) ? positiveInt($_GET['id']) : null;

if ($id === null) {
    jsonResponse(['sukses' => false, 'pesan' => 'Id produk tidak valid.'], 400);
}

$produk = detailProduk(getConnection(), $id);

if ($produk === null) {
    jsonResponse(['sukses' => false, 'pesan' => 'Produk tidak ditemukan.'], 404);
}

jsonResponse(['sukses' => true, 'data' => ['produk' => $produk]]);
