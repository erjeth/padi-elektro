<?php

require_once __DIR__ . '/kategori-data.php';

const MAX_NAMA_PRODUK = 150;
const MAX_DESKRIPSI = 5000;
const MAX_NAMA_KATEGORI = 100;
const MAX_HARGA = 100000000;
const MAX_STOK = 100000;

function cleanString($value): string
{
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) {
        return '';
    }

    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value);
    $value = preg_replace('/^[\s\p{Z}\x{200B}-\x{200D}\x{FEFF}]+|[\s\p{Z}\x{200B}-\x{200D}\x{FEFF}]+$/u', '', $value);

    return $value ?? '';
}

function positiveInt($value): ?int
{
    $value = cleanString(is_int($value) ? (string) $value : $value);

    if ($value === '' || !ctype_digit($value) || strlen($value) > 9) {
        return null;
    }

    $number = (int) $value;

    return $number >= 1 ? $number : null;
}

function validateHarga(string $value): ?string
{
    if ($value === '') {
        return 'Harga wajib diisi.';
    }

    if (!ctype_digit($value) || strlen($value) > 9 || (int) $value < 1 || (int) $value > MAX_HARGA) {
        return 'Harga harus berupa angka bulat tanpa titik atau koma, minimal 1 dan maksimal 100.000.000.';
    }

    return null;
}

function validateStok(string $value): ?string
{
    if ($value === '') {
        return 'Stok wajib diisi.';
    }

    if (!ctype_digit($value) || strlen($value) > 9 || (int) $value > MAX_STOK) {
        return 'Stok harus berupa angka bulat antara 0 dan 100.000.';
    }

    return null;
}

function validateNamaKategori(string $value): ?string
{
    if ($value === '') {
        return 'Nama kategori wajib diisi.';
    }

    if (mb_strlen($value) > MAX_NAMA_KATEGORI) {
        return 'Nama kategori maksimal 100 karakter.';
    }

    return null;
}

function validateProdukInput(PDO $pdo, array $input): array
{
    $values = [
        'nama_produk' => cleanString($input['nama_produk'] ?? ''),
        'id_kategori' => cleanString($input['id_kategori'] ?? ''),
        'deskripsi'   => cleanString($input['deskripsi'] ?? ''),
        'harga_jual'  => cleanString($input['harga_jual'] ?? ''),
        'stok'        => cleanString($input['stok'] ?? ''),
    ];
    $errors = [];

    if ($values['nama_produk'] === '') {
        $errors['nama_produk'] = 'Nama produk wajib diisi.';
    } elseif (mb_strlen($values['nama_produk']) > MAX_NAMA_PRODUK) {
        $errors['nama_produk'] = 'Nama produk maksimal 150 karakter.';
    }

    $idKategori = positiveInt($values['id_kategori']);
    if ($idKategori === null) {
        $errors['id_kategori'] = 'Pilih kategori.';
    } elseif (getKategoriById($pdo, $idKategori) === null) {
        $errors['id_kategori'] = 'Kategori tidak ditemukan.';
    }

    if (mb_strlen($values['deskripsi']) > MAX_DESKRIPSI) {
        $errors['deskripsi'] = 'Deskripsi maksimal 5000 karakter.';
    }

    $hargaError = validateHarga($values['harga_jual']);
    if ($hargaError !== null) {
        $errors['harga_jual'] = $hargaError;
    }

    $stokError = validateStok($values['stok']);
    if ($stokError !== null) {
        $errors['stok'] = $stokError;
    }

    return ['values' => $values, 'errors' => $errors];
}
