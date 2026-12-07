<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/produk-data.php';
require_once __DIR__ . '/../includes/upload.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/index.php');
}

if (!verifyCsrf()) {
    http_response_code(403);
    exit('Permintaan tidak valid.');
}

$pdo = getConnection();
$id = positiveInt($_POST['id_produk'] ?? null);
$produk = $id === null ? null : getProdukById($pdo, $id);

if ($produk !== null && deleteProduk($pdo, $id)) {
    hapusFileGambar($produk['gambar']);
    setFlash('success', 'Produk berhasil dihapus.');
} else {
    setFlash('danger', 'Produk tidak ditemukan.');
}

redirect('/admin/index.php');
