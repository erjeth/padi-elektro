<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/produk-data.php';
require_once __DIR__ . '/../includes/upload.php';

requireLogin();

$pdo = getConnection();

$id = positiveInt($_GET['id'] ?? null);
$produk = $id === null ? null : getProdukById($pdo, $id);

if ($produk === null) {
    setFlash('danger', 'Produk tidak ditemukan.');
    redirect('/admin/index.php');
}

$kategoriList = getKategoriList($pdo);

$values = [
    'nama_produk' => $produk['nama_produk'],
    'id_kategori' => (string) $produk['id_kategori'],
    'deskripsi'   => (string) $produk['deskripsi'],
    'harga_jual'  => (string) $produk['harga_jual'],
    'stok'        => (string) $produk['stok'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (unggahanMelebihiBatas()) {
        $errors['form'] = 'Ukuran data yang dikirim melebihi batas server. Gunakan gambar yang lebih kecil.';
    } elseif (!verifyCsrf()) {
        $errors['form'] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $result = validateProdukInput($pdo, $_POST);
        $values = $result['values'];
        $errors = $result['errors'];

        $file = $_FILES['gambar'] ?? null;
        $ekstensi = null;

        if (adaFileDipilih($file)) {
            [$errorGambar, $ekstensi] = periksaGambar($file);
            if ($errorGambar !== null) {
                $errors['gambar'] = $errorGambar;
            }
        }

        $hapusGambar = ($_POST['hapus_gambar'] ?? '') === '1';
        $gambarLama = $produk['gambar'];
        $ubahGambar = false;
        $gambarBaru = null;

        if (empty($errors) && $ekstensi !== null) {
            $gambarBaru = simpanGambar($file, $ekstensi);
            if ($gambarBaru === null) {
                $errors['gambar'] = 'Gambar gagal disimpan di server. Coba lagi atau hubungi pengelola situs.';
            }
            $ubahGambar = true;
        } elseif (empty($errors) && $hapusGambar && $gambarLama !== null) {
            $ubahGambar = true;
        }

        if (empty($errors)) {
            try {
                updateProduk($pdo, $id, $values, $ubahGambar, $gambarBaru);
            } catch (Throwable $exception) {
                hapusFileGambar($gambarBaru);
                throw $exception;
            }

            if ($ubahGambar) {
                hapusFileGambar($gambarLama);
            }

            setFlash('success', 'Produk berhasil diperbarui.');
            redirect('/admin/index.php');
        }
    }
}

$gambarSaatIni = urlGambar($produk['gambar']);

$pageTitle = 'Ubah Produk';
$activeNav = 'produk';
$formAction = 'produk-edit.php?id=' . $id;
$submitLabel = 'Simpan perubahan';
require __DIR__ . '/partials/header.php';
?>
<h1 class="h4 mb-3">Ubah Produk</h1>
<?php require __DIR__ . '/partials/form-produk.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
