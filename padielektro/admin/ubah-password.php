
<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/index.php');
}

if (!verifyCsrf()) {
    http_response_code(403);
    exit('Permintaan tidak valid.');
}

$passwordLama = $_POST['password_lama'] ?? '';
$passwordBaru = $_POST['password_baru'] ?? '';
$konfirmasi = $_POST['konfirmasi_password'] ?? '';

$pdo = getConnection();

$stmt = $pdo->prepare(
    'SELECT password_hash FROM admin WHERE id_admin = ?'
);
$stmt->execute([$_SESSION['id_admin']]);
$admin = $stmt->fetch();

$error = '';

if (!$admin || !password_verify($passwordLama, $admin['password_hash'])) {
    $error = 'Password lama tidak sesuai.';
} elseif (strlen($passwordBaru) < 8 || strlen($passwordBaru) > 72) {
    $error = 'Password baru harus terdiri dari 8–72 karakter.';
} elseif ($passwordBaru !== $konfirmasi) {
    $error = 'Konfirmasi password tidak cocok.';
} elseif ($passwordLama === $passwordBaru) {
    $error = 'Password baru harus berbeda dari password lama.';
}

if ($error === '') {
    $hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        'UPDATE admin SET password_hash = ? WHERE id_admin = ?'
    );

    $stmt->execute([$hash, $_SESSION['id_admin']]);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ubah Password - Padi Elektro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow-sm border-0 w-100" style="max-width: 420px;">
            <div class="card-body p-4 text-center">

                <?php if ($error !== ''): ?>
                    <h5 class="text-danger">Gagal Mengubah Password</h5>
                    <p><?= e($error) ?></p>
                <?php else: ?>
                    <h5 class="text-success">Password Berhasil Diubah!</h5>
                    <p>Password akun admin sudah diperbarui.</p>
                <?php endif; ?>

                <a href="index.php" class="btn btn-primary w-100">
                    Kembali ke Dashboard
                </a>

            </div>
        </div>
    </div>

</body>
</html>
