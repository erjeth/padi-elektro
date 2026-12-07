<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/kategori.php');
}

if (!verifyCsrf()) {
    http_response_code(403);
    exit('Permintaan tidak valid.');
}

$pdo = getConnection();
$id = positiveInt($_POST['id_kategori'] ?? null);
$kategori = $id === null ? null : getKategoriById($pdo, $id);

if ($kategori === null) {
    setFlash('danger', 'Kategori tidak ditemukan.');
} elseif ((int) $kategori['jumlah_produk'] > 0) {
    setFlash('danger', 'Kategori masih dipakai oleh ' . (int) $kategori['jumlah_produk'] . ' produk. Pindahkan atau hapus produknya terlebih dahulu.');
} else {
    try {
        deleteKategori($pdo, $id);
        setFlash('success', 'Kategori berhasil dihapus.');
    } catch (PDOException $exception) {
        if (!isForeignKeyError($exception)) {
            throw $exception;
        }
        setFlash('danger', 'Kategori masih dipakai oleh produk.');
    }
}

redirect('/admin/kategori.php');
