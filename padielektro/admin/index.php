<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/produk-data.php';
require_once __DIR__ . '/../includes/upload.php';

requireLogin();

const ADMIN_PER_PAGE = 15;

$pdo = getConnection();
$total = countProduk($pdo);
$totalPages = max(1, (int) ceil($total / ADMIN_PER_PAGE));
$page = min(positiveInt($_GET['halaman'] ?? null) ?? 1, $totalPages);
$produkList = getProdukPage($pdo, ADMIN_PER_PAGE, ($page - 1) * ADMIN_PER_PAGE);

$pageTitle = 'Produk';
$activeNav = 'produk';
require __DIR__ . '/partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 mb-0">Produk</h1>
        <span class="text-muted small"><?= e($total) ?> produk</span>
    </div>
    <a href="produk-tambah.php" class="btn btn-primary">Tambah produk</a>
</div>

<?php if (empty($produkList)): ?>
    <div class="alert alert-secondary">Belum ada produk.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th>Stok</th>
                    <th>Diperbarui</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produkList as $produk): ?>
                    <?php $fotoUrl = urlGambar($produk['gambar']); ?>
                    <tr>
                        <td style="width: 76px">
                            <?php if ($fotoUrl !== null): ?>
                                <img src="<?= e($fotoUrl) ?>" alt="" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: contain">
                            <?php else: ?>
                                <span class="text-muted small">Tanpa foto</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($produk['nama_produk']) ?></td>
                        <td><?= e($produk['nama_kategori']) ?></td>
                        <td class="text-end text-nowrap"><?= e(rupiah($produk['harga_jual'])) ?></td>
                        <td>
                            <form method="post" action="stok-update.php" class="d-flex gap-1">
                                <?= csrfField() ?>
                                <input type="hidden" name="id_produk" value="<?= (int) $produk['id_produk'] ?>">
                                <input type="hidden" name="halaman" value="<?= $page ?>">
                                <input type="number" name="stok" min="0" max="100000" value="<?= (int) $produk['stok'] ?>"
                                       class="form-control form-control-sm" style="width: 90px" aria-label="Stok" required>
                                <button type="submit" class="btn btn-outline-primary btn-sm">Simpan</button>
                            </form>
                        </td>
                        <td class="text-nowrap small"><?= e(formatWaktu($produk['updated_at'])) ?></td>
                        <td class="text-nowrap">
                            <a href="produk-edit.php?id=<?= (int) $produk['id_produk'] ?>" class="btn btn-outline-secondary btn-sm">Ubah</a>
                            <form method="post" action="produk-hapus.php" class="d-inline"
                                  onsubmit="return confirm('Hapus produk ini secara permanen?');">
                                <?= csrfField() ?>
                                <input type="hidden" name="id_produk" value="<?= (int) $produk['id_produk'] ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav aria-label="Halaman produk">
            <ul class="pagination">
                <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
                    <a class="page-link" href="?halaman=<?= $page - 1 ?>">Sebelumnya</a>
                </li>
                <li class="page-item disabled">
                    <span class="page-link">Halaman <?= $page ?> dari <?= $totalPages ?></span>
                </li>
                <li class="page-item<?= $page >= $totalPages ? ' disabled' : '' ?>">
                    <a class="page-link" href="?halaman=<?= $page + 1 ?>">Berikutnya</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
