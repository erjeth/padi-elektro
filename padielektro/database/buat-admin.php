<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function ask(string $label): string
{
    echo $label;

    return rtrim((string) fgets(STDIN), "\r\n");
}

$username = ask('Username (3-50 karakter: huruf, angka, titik, garis bawah, strip): ');

if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
    fwrite(STDERR, "Username tidak valid.\n");
    exit(1);
}

$password = ask('Password (8-72 karakter): ');
$confirmation = ask('Ulangi password: ');

if ($password !== $confirmation) {
    fwrite(STDERR, "Password tidak sama.\n");
    exit(1);
}

if (strlen($password) < 8 || strlen($password) > 72) {
    fwrite(STDERR, "Panjang password harus 8 sampai 72 karakter.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

echo "\nJalankan SQL berikut di tab SQL phpMyAdmin pada database aplikasi:\n\n";
echo "INSERT INTO admin (username, password_hash) VALUES ('" . $username . "', '" . $hash . "');\n";
