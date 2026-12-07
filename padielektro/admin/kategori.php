<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';

requireLogin();

$pdo = getConnection();

$nama = '';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $nama = cleanString($_POST['nama_kategori'] ?? '');
        $error = validateNamaKategori($nama);

        if ($error === null) {
            try {
                createKategori($pdo, $nama);
                setFlash('success', 'Kategori berhasil ditambahkan.');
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

$kategoriList = getKategoriList($pdo);

$pageTitle = 'Kategori';
$activeNav = 'kategori';
require __DIR__ . '/partials/header.php';
?>
<h1 class="h4 mb-3">Kategori</h1>

<form method="post" action="kategori.php" class="row g-2 mb-4">
    <?= csrfField() ?>
    <div class="col-12 col-md-6">
        <label for="nama_kategori" class="form-label visually-hidden">Nama kategori</label>
        <input type="text" class="form-control<?= $error !== null ? ' is-invalid' : '' ?>"
               id="nama_kategori" name="nama_kategori" value="<?= e($nama) ?>"
               maxlength="100" placeholder="Nama kategori baru" required>
        <?php if ($error !== null): ?>
            <div class="invalid-feedback"><?= e($error) ?></div>
        <?php endif; ?>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Tambah kategori</button>
    </div>
</form>

<?php if (empty($kategoriList)): ?>
    <div class="alert alert-secondary">Belum ada kategori.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th>Nama kategori</th>
                    <th class="text-end">Jumlah produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kategoriList as $kategori): ?>
                    <tr>
                        <td><?= e($kategori['nama_kategori']) ?></td>
                        <td class="text-end"><?= (int) $kategori['jumlah_produk'] ?></td>
                        <td class="text-nowrap">
                            <a href="kategori-edit.php?id=<?= (int) $kategori['id_kategori'] ?>" class="btn btn-outline-secondary btn-sm">Ubah</a>
                            <form method="post" action="kategori-hapus.php" class="d-inline"
                                  onsubmit="return confirm('Hapus kategori ini?');">
                                <?= csrfField() ?>
                                <input type="hidden" name="id_kategori" value="<?= (int) $kategori['id_kategori'] ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                    <?= (int) $kategori['jumlah_produk'] > 0 ? 'disabled title="Masih dipakai produk"' : '' ?>>Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
