<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/produk-cari.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    jsonResponse(['sukses' => false, 'pesan' => 'Metode tidak diizinkan. Gunakan GET.'], 405);
}

[$filter, $errors] = parseFilterProduk($_GET);

if ($errors !== []) {
    jsonResponse(['sukses' => false, 'pesan' => 'Filter tidak valid.', 'errors' => $errors], 400);
}

$hasil = cariProduk(getConnection(), $filter);

jsonResponse(['sukses' => true, 'data' => $hasil]);
