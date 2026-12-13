<?php

require_once __DIR__ . '/csrf.php';

const SESSION_IDLE_LIMIT = 1800;
const DUMMY_PASSWORD_HASH = '$2y$10$/VNKb0JkNOefmZsEePA4i.WT28azPCYgacc0IN.pUFkla6P5jPbba';

function isHttpsRequest(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }

    return ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

function startAdminSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_name('PADISESS');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();

    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
}

function isLoggedIn(): bool
{
    if (empty($_SESSION['id_admin'])) {
        return false;
    }

    if (time() - ($_SESSION['last_activity'] ?? 0) > SESSION_IDLE_LIMIT) {
        $_SESSION = [];
        session_regenerate_id(true);
        return false;
    }

    $_SESSION['last_activity'] = time();

    return true;
}

function requireLogin(): void
{
    startAdminSession();

    $hadSession = !empty($_SESSION['id_admin']);

    if (!isLoggedIn()) {
        redirect($hadSession ? '/admin/login.php?sesi=habis' : '/admin/login.php');
    }
}

function attemptLogin(PDO $pdo, string $username, string $password): ?array
{
    $stmt = $pdo->prepare('SELECT id_admin, username, password_hash FROM admin WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    $hash = $admin ? $admin['password_hash'] : DUMMY_PASSWORD_HASH;
    $passwordCorrect = password_verify($password, $hash);

    if ($admin && $passwordCorrect) {
        return $admin;
    }

    return null;
}

function loginAdmin(array $admin): void
{
    session_regenerate_id(true);

    $_SESSION['id_admin'] = (int) $admin['id_admin'];
    $_SESSION['username'] = $admin['username'];
    $_SESSION['last_activity'] = time();

    unset($_SESSION['csrf_token']);
}

function logoutAdmin(): void
{
    $_SESSION = [];

    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 3600,
        'path'     => $cookie['path'],
        'secure'   => $cookie['secure'],
        'httponly' => $cookie['httponly'],
        'samesite' => $cookie['samesite'],
    ]);

    session_destroy();
}
