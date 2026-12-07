<?php

$flash = pullFlash();
$activeNav = $activeNav ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($pageTitle) ?> - Admin Padi Elektro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar bg-white border-bottom">
        <div class="container d-flex flex-wrap gap-2">
            <span class="navbar-brand mb-0">Padi Elektro Admin</span>
            <ul class="navbar-nav flex-row gap-3 me-auto">
                <li class="nav-item">
                    <a class="nav-link<?= $activeNav === 'produk' ? ' active fw-semibold' : '' ?>" href="index.php">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $activeNav === 'kategori' ? ' active fw-semibold' : '' ?>" href="kategori.php">Kategori</a>
                </li>
            </ul>
            <form method="post" action="logout.php" class="d-flex align-items-center gap-2">
                <span class="text-muted small"><?= e($_SESSION['username']) ?></span>
                <?= csrfField() ?>
                <button type="submit" class="btn btn-outline-secondary btn-sm">Keluar</button>
            </form>
        </div>
    </nav>
    <main class="container py-4">
        <?php if ($flash !== null): ?>
            <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
        <?php endif; ?>
