<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/produk-data.php';
require_once __DIR__ . '/../includes/upload.php';

requireLogin();

$pdo = getConnection();
$kategoriList = getKategoriList($pdo);

$values = ['nama_produk' => '', 'id_kategori' => '', 'deskripsi' => '', 'harga_jual' => '', 'stok' => '0'];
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

        if (empty($errors)) {
            $values['gambar'] = null;

            if ($ekstensi !== null) {
                $values['gambar'] = simpanGambar($file, $ekstensi);
                if ($values['gambar'] === null) {
                    $errors['gambar'] = 'Gambar gagal disimpan di server. Coba lagi atau hubungi pengelola situs.';
                }
            }
        }

        if (empty($errors)) {
            try {
                createProduk($pdo, $values);
            } catch (Throwable $exception) {
                hapusFileGambar($values['gambar']);
                throw $exception;
            }
            setFlash('success', 'Produk berhasil ditambahkan.');
            redirect('/admin/index.php');
        }
    }
}

$pageTitle = 'Tambah Produk';
$activeNav = 'produk';
$formAction = 'produk-tambah.php';
$submitLabel = 'Simpan produk';
require __DIR__ . '/partials/header.php';
?>
<h1 class="h4 mb-3">Tambah Produk</h1>

<?php if (empty($kategoriList)): ?>
    <div class="alert alert-warning">
        Belum ada kategori. <a href="kategori.php">Buat kategori</a> terlebih dahulu.
    </div>
<?php else: ?>
    <?php require __DIR__ . '/partials/form-produk.php'; ?>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
