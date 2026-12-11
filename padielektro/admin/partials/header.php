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
    <nav class="navbar border-bottom py-3" style="background-color: #102D54;">
        <div class="container-fluid px-4 px-lg-5">

            <div class="d-flex align-items-center gap-3">
                <img src="../assets/icons/logopadielektro.png"
                    alt="Logo Padi Elektro"
                    style="width: 64px; height: 64px; object-fit: contain;">

                <span class="text-white fw-bold fs-3">
                    Dashboard Admin Padi Elektro
                </span>
            </div>

            <div class="dropdown">
                <button class="btn"
                        type="button"
                        data-bs-toggle="dropdown">
                    <i class="bi bi-gear"></i>
                    <img src="../assets/icons/settings.png" 
                        alt="Settings" 
                        style="width: 30px; height: 30px;">
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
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

    <!-- Logout -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Logout</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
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

    <!-- Modal Ubah Password -->
    <div class="modal fade" id="ubahPasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Ubah Password</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <form method="post" action="ubah-password.php">
                    <div class="modal-body">

                        <?= csrfField() ?>

                        <div class="mb-3">
                            <label class="form-label">Password Lama</label>
                            <input type="password" name="password_lama"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password_baru"
                                class="form-control" minlength="8"
                                maxlength="72" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="konfirmasi_password"
                                class="form-control" minlength="8"
                                maxlength="72" required>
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
