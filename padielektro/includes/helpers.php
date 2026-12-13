<?php

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path)
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function rupiah($amount): string
{
    return 'Rp ' . number_format((int) $amount, 0, ',', '.');
}

function formatWaktu(string $datetime): string
{
    $timestamp = strtotime($datetime);

    return $timestamp === false ? '' : date('d/m/Y H:i', $timestamp);
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function pullFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

function jsonResponse(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
