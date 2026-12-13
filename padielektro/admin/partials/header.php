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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">
    <nav class="navbar border-bottom py-3" style="background-color: #102D54;">
        <div class="container-fluid px-4 px-lg-5 flex-wrap gap-2">

            <div class="d-flex align-items-center gap-3">
                <img src="../assets/icons/logopadielektro.png"
                    alt="Logo Padi Elektro"
                    style="width: 64px; height: 64px; object-fit: contain;">

                <span class="text-white fw-bold fs-4">
                    Dashboard Admin Padi Elektro
                </span>
            </div>

            <ul class="navbar-nav flex-row gap-4 ms-auto me-3">
                <li class="nav-item">
                    <a class="nav-link text-white<?= $activeNav === 'produk' ? ' fw-bold border-bottom border-2 border-white' : ' opacity-75' ?>" href="index.php">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white<?= $activeNav === 'kategori' ? ' fw-bold border-bottom border-2 border-white' : ' opacity-75' ?>" href="kategori.php">Kategori</a>
                </li>
            </ul>

            <div class="dropdown">
                <button class="btn"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Menu akun">
                    <img src="../assets/icons/settings.png" 
                        alt="" 
                        style="width: 30px; height: 30px;">
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text text-muted small">Masuk sebagai <?= e($_SESSION['username']) ?></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <button class="dropdown-item" type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#ubahPasswordModal">
                            Ubah Password
                        </button>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <button class="dropdown-item text-danger" type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#logoutModal">
                            Logout
                        </button>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Logout</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    Apakah kamu yakin ingin keluar dari akun admin?
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <form method="post" action="logout.php">
                        <?= csrfField() ?>
                        <button type="submit" class="btn btn-danger">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="ubahPasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Ubah Password</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <form method="post" action="ubah-password.php">
                    <div class="modal-body">

                        <?= csrfField() ?>

                        <div class="mb-3">
                            <label for="password_lama" class="form-label">Password Lama</label>
                            <input type="password" id="password_lama" name="password_lama"
                                class="form-control" maxlength="72"
                                autocomplete="current-password" required>
                        </div>

                        <div class="mb-3">
                            <label for="password_baru" class="form-label">Password Baru</label>
                            <input type="password" id="password_baru" name="password_baru"
                                class="form-control" minlength="8"
                                maxlength="72" autocomplete="new-password" required>
                        </div>

                        <div class="mb-3">
                            <label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" id="konfirmasi_password" name="konfirmasi_password"
                                class="form-control" minlength="8"
                                maxlength="72" autocomplete="new-password" required>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">Batal</button>

                        <button type="submit" class="btn text-white"
                                style="background-color: #102D54;">
                            Simpan Password
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <main class="container py-4">
        <?php if ($flash !== null): ?>
            <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
        <?php endif; ?>
