<?php

require_once __DIR__ . '/../includes/init.php';

if (APP_ENV !== 'development') {
    http_response_code(404);
    exit;
}

$pdo = getConnection();

$info = $pdo->query(
    'SELECT DATABASE() AS nama_database, VERSION() AS versi_server, NOW() AS waktu_server'
)->fetch();

$jumlah = $pdo->query(
    'SELECT (SELECT COUNT(*) FROM admin) AS admin,
            (SELECT COUNT(*) FROM kategori) AS kategori,
            (SELECT COUNT(*) FROM produk) AS produk'
)->fetch();

$namaDicari = isset($_GET['nama']) && is_string($_GET['nama'])
    ? $_GET['nama']
    : '[DUMMY] Multimeter digital';

$stmt = $pdo->prepare(
    'SELECT id_produk, nama_produk, harga_jual, stok FROM produk WHERE nama_produk = ?'
);
$stmt->execute([$namaDicari]);
$produk = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex">
    <title>Tes Koneksi Database</title>
</head>
<body>
    <h1>Koneksi database berhasil</h1>
    <ul>
        <li>Database: <?= e($info['nama_database']) ?></li>
        <li>Versi server: <?= e($info['versi_server']) ?></li>
        <li>Waktu server (zona Asia/Jakarta): <?= e($info['waktu_server']) ?></li>
        <li>Jumlah baris: admin <?= e($jumlah['admin']) ?>, kategori <?= e($jumlah['kategori']) ?>, produk <?= e($jumlah['produk']) ?></li>
    </ul>

    <h2>Tes prepared statement</h2>
    <p>Nama yang dicari: <code><?= e($namaDicari) ?></code></p>
    <?php if ($produk): ?>
        <p>
            Ditemukan: <?= e($produk['nama_produk']) ?>,
            Rp <?= e(number_format($produk['harga_jual'], 0, ',', '.')) ?>,
            stok <?= e($produk['stok']) ?>
        </p>
    <?php else: ?>
        <p>Tidak ada produk dengan nama tersebut.</p>
    <?php endif; ?>
</body>
</html>
