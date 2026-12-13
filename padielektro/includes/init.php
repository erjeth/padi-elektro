<?php

$configFile = __DIR__ . '/config.php';

if (!is_file($configFile)) {
    http_response_code(500);
    exit('File includes/config.php belum dibuat. Salin includes/config.example.php menjadi includes/config.php, lalu sesuaikan isinya.');
}

require_once $configFile;
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';

date_default_timezone_set('Asia/Jakarta');

error_reporting(E_ALL);
ini_set('display_errors', APP_ENV === 'development' ? '1' : '0');
ini_set('log_errors', '1');

set_exception_handler(function (Throwable $error) {
    error_log(get_class($error) . ': ' . $error->getMessage());

    http_response_code(500);

    $response = [
        'sukses' => false,
        'pesan'  => 'Terjadi gangguan pada server. Silakan coba beberapa saat lagi.',
    ];

    if (APP_ENV === 'development') {
        $response['detail'] = $error->getMessage();
    }

    if (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/api/') !== false) {
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        echo json_encode($response);
    } else {
        header('Content-Type: text/html; charset=utf-8');
        echo '<p>' . e($response['pesan']) . '</p>';
        if (isset($response['detail'])) {
            echo '<pre>' . e($response['detail']) . '</pre>';
        }
    }

    exit;
});
