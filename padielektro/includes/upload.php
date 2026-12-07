<?php

const DIR_GAMBAR_PRODUK = __DIR__ . '/../uploads/produk/';
const MAX_UKURAN_GAMBAR = 2097152;
const MAX_SISI_GAMBAR = 6000;
const TIPE_GAMBAR = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
const POLA_NAMA_GAMBAR = '/^[a-f0-9]{32}\.(jpg|png|webp)$/';

function adaFileDipilih($file): bool
{
    return is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
}

function unggahanMelebihiBatas(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST'
        && $_POST === []
        && $_FILES === []
        && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;
}

function pesanKesalahanUnggah(int $kode): string
{
    $daftar = [
        UPLOAD_ERR_INI_SIZE   => 'Ukuran gambar melebihi batas server. Gunakan gambar maksimal 2 MB.',
        UPLOAD_ERR_FORM_SIZE  => 'Ukuran gambar melebihi batas formulir. Gunakan gambar maksimal 2 MB.',
        UPLOAD_ERR_PARTIAL    => 'Gambar hanya terunggah sebagian. Coba unggah lagi.',
        UPLOAD_ERR_NO_TMP_DIR => 'Server tidak memiliki folder sementara untuk unggahan. Hubungi pengelola situs.',
        UPLOAD_ERR_CANT_WRITE => 'Server gagal menulis gambar ke disk. Hubungi pengelola situs.',
        UPLOAD_ERR_EXTENSION  => 'Unggahan dihentikan oleh ekstensi PHP di server.',
    ];

    return $daftar[$kode] ?? 'Gambar gagal diunggah.';
}

function periksaGambar($file): array
{
    if (!is_array($file) || !isset($file['error'], $file['tmp_name'])
        || !is_int($file['error']) || !is_string($file['tmp_name'])) {
        return ['Berkas gambar tidak valid.', null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        if (in_array($file['error'], [UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE, UPLOAD_ERR_EXTENSION], true)) {
            error_log('Kesalahan unggah PHP kode ' . $file['error']);
        }

        return [pesanKesalahanUnggah($file['error']), null];
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return ['Berkas gambar tidak valid.', null];
    }

    $ukuran = filesize($file['tmp_name']);

    if ($ukuran === false || $ukuran === 0) {
        return ['Berkas gambar kosong.', null];
    }

    if ($ukuran > MAX_UKURAN_GAMBAR) {
        return ['Ukuran gambar maksimal 2 MB.', null];
    }

    $info = @getimagesize($file['tmp_name']);
    $tipe = $info === false ? null : $info['mime'];

    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        if ($finfo !== false) {
            $tipeIsi = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if ($tipeIsi !== $tipe) {
                $tipe = null;
            }
        }
    }

    if ($tipe === null || !isset(TIPE_GAMBAR[$tipe])) {
        return ['Berkas harus berupa gambar JPG, PNG, atau WebP.', null];
    }

    if ($info[0] < 1 || $info[1] < 1 || $info[0] > MAX_SISI_GAMBAR || $info[1] > MAX_SISI_GAMBAR) {
        return ['Dimensi gambar maksimal ' . MAX_SISI_GAMBAR . ' x ' . MAX_SISI_GAMBAR . ' piksel.', null];
    }

    return [null, TIPE_GAMBAR[$tipe]];
}

function simpanGambar(array $file, string $ekstensi): ?string
{
    $nama = bin2hex(random_bytes(16)) . '.' . $ekstensi;
    $tujuan = DIR_GAMBAR_PRODUK . $nama;

    if (!is_dir(DIR_GAMBAR_PRODUK) || !move_uploaded_file($file['tmp_name'], $tujuan)) {
        error_log('Gagal menyimpan gambar ke ' . DIR_GAMBAR_PRODUK);

        return null;
    }

    @chmod($tujuan, 0644);

    return $nama;
}

function namaGambarValid($nama): ?string
{
    return is_string($nama) && preg_match(POLA_NAMA_GAMBAR, $nama) === 1 ? $nama : null;
}

function hapusFileGambar($nama): void
{
    $nama = namaGambarValid($nama);

    if ($nama === null) {
        return;
    }

    $path = DIR_GAMBAR_PRODUK . $nama;

    if (is_file($path) && !@unlink($path)) {
        error_log('Gagal menghapus berkas gambar ' . $nama);
    }
}

function urlGambar($nama): ?string
{
    $nama = namaGambarValid($nama);

    return $nama === null ? null : BASE_URL . '/uploads/produk/' . $nama;
}
