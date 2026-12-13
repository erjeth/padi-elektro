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

$passwordLama = isset($_POST['password_lama']) && is_string($_POST['password_lama']) ? $_POST['password_lama'] : '';
$passwordBaru = isset($_POST['password_baru']) && is_string($_POST['password_baru']) ? $_POST['password_baru'] : '';
$konfirmasi = isset($_POST['konfirmasi_password']) && is_string($_POST['konfirmasi_password']) ? $_POST['konfirmasi_password'] : '';

$pdo = getConnection();
$idAdmin = (int) $_SESSION['id_admin'];

$stmt = $pdo->prepare('SELECT password_hash FROM admin WHERE id_admin = ?');
$stmt->execute([$idAdmin]);
$admin = $stmt->fetch();

$error = '';

if ($passwordLama === '' || strlen($passwordLama) > 72 || !$admin || !password_verify($passwordLama, $admin['password_hash'])) {
    sleep(1);
    $error = 'Password lama tidak sesuai.';
} elseif (strlen($passwordBaru) < 8 || strlen($passwordBaru) > 72) {
    $error = 'Password baru harus terdiri dari 8 sampai 72 karakter.';
} elseif ($passwordBaru !== $konfirmasi) {
    $error = 'Konfirmasi password tidak cocok.';
} elseif ($passwordLama === $passwordBaru) {
    $error = 'Password baru harus berbeda dari password lama.';
}

if ($error !== '') {
    setFlash('danger', $error);
    redirect('/admin/index.php');
}

$hash = password_hash($passwordBaru, PASSWORD_BCRYPT, ['cost' => 10]);

$stmt = $pdo->prepare('UPDATE admin SET password_hash = ? WHERE id_admin = ?');
$stmt->execute([$hash, $idAdmin]);

session_regenerate_id(true);

setFlash('success', 'Password berhasil diubah.');
redirect('/admin/index.php');
