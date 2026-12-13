<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';

startAdminSession();

if (isLoggedIn()) {
    redirect('/admin/index.php');
}

$errors = [];
$username = '';
$notice = '';

if (isset($_GET['keluar'])) {
    $notice = 'Anda sudah keluar.';
} elseif (isset($_GET['sesi'])) {
    $notice = 'Sesi berakhir karena tidak ada aktivitas. Silakan masuk kembali.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if (!verifyCsrf()) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        if ($username === '') {
            $errors[] = 'Username wajib diisi.';
        }
        if ($password === '') {
            $errors[] = 'Password wajib diisi.';
        }
    }

    if (empty($errors)) {
        $admin = null;

        if (strlen($username) <= 50 && strlen($password) <= 72) {
            $admin = attemptLogin(getConnection(), $username, $password);
        }

        if ($admin !== null) {
            loginAdmin($admin);
            redirect('/admin/index.php');
        }

        sleep(1);
        $errors[] = 'Username atau password salah.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Masuk Admin - Padi Elektro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="bg-light">

    <main class="container min-vh-100 d-flex justify-content-center align-items-center">

        <div class="card shadow-sm border-0 w-100" style="max-width: 420px;">
            <div class="card-body p-4">

                <h1 class="h4 mb-4 text-center">Login Admin Padi Elektro</h1>

                <?php if ($notice !== ''): ?>
                    <div class="alert alert-info">
                        <?= e($notice) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <div><?= e($error) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="login.php">
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input
                            type="text"
                            class="form-control"
                            id="username"
                            name="username"
                            value="<?= e($username) ?>"
                            maxlength="50"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            maxlength="72"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn w-100" style="background-color: #102D54; color: white;">
                        Masuk
                    </button>
                </form>

            </div>
        </div>

    </main>

</body>
</html>
