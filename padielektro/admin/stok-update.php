<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/produk-data.php';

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
$page = positiveInt($_POST['halaman'] ?? null) ?? 1;
$stok = cleanString($_POST['stok'] ?? '');
$stokError = validateStok($stok);

if ($id === null || getProdukById($pdo, $id) === null) {
    setFlash('danger', 'Produk tidak ditemukan.');
} elseif ($stokError !== null) {
    setFlash('danger', $stokError);
} else {
    updateStok($pdo, $id, (int) $stok);
    setFlash('success', 'Stok berhasil diperbarui.');
}

redirect('/admin/index.php?halaman=' . $page);
