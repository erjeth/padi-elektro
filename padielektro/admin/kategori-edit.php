<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';

requireLogin();

$pdo = getConnection();

$id = positiveInt($_GET['id'] ?? null);
$kategori = $id === null ? null : getKategoriById($pdo, $id);

if ($kategori === null) {
    setFlash('danger', 'Kategori tidak ditemukan.');
    redirect('/admin/kategori.php');
}

$nama = $kategori['nama_kategori'];
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $nama = cleanString($_POST['nama_kategori'] ?? '');
        $error = validateNamaKategori($nama);

        if ($error === null) {
            try {
                updateKategori($pdo, $id, $nama);
                setFlash('success', 'Kategori berhasil diperbarui.');
                redirect('/admin/kategori.php');
            } catch (PDOException $exception) {
                if (!isDuplicateKeyError($exception)) {
                    throw $exception;
                }
                $error = 'Nama kategori sudah ada.';
            }
        }
    }
}

$pageTitle = 'Ubah Kategori';
$activeNav = 'kategori';
require __DIR__ . '/partials/header.php';
?>
<h1 class="h4 mb-3">Ubah Kategori</h1>

<form method="post" action="kategori-edit.php?id=<?= (int) $id ?>">
    <?= csrfField() ?>
    <div class="mb-3">
        <label for="nama_kategori" class="form-label">Nama kategori</label>
        <input type="text" class="form-control<?= $error !== null ? ' is-invalid' : '' ?>"
               id="nama_kategori" name="nama_kategori" value="<?= e($nama) ?>" maxlength="100" required>
        <?php if ($error !== null): ?>
            <div class="invalid-feedback"><?= e($error) ?></div>
        <?php endif; ?>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan perubahan</button>
        <a href="kategori.php" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
<?php require __DIR__ . '/partials/footer.php'; ?>
