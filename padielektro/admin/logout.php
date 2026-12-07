<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';

startAdminSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/index.php');
}

if (!verifyCsrf()) {
    http_response_code(403);
    exit('Permintaan tidak valid.');
}

logoutAdmin();
redirect('/admin/login.php?keluar=1');
