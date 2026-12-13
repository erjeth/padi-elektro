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
$kategoriList = getKategoriList($pdo);

$values = [
    'nama_produk' => '',
    'id_kategori' => '',
    'deskripsi' => '',
    'harga_jual' => '',
    'stok' => '0'
];

$errors = [];
$formAction = 'produk-tambah.php';
$submitLabel = 'Simpan Produk';
$totalPages = max(1, (int) ceil($total / ADMIN_PER_PAGE));
$page = min(positiveInt($_GET['halaman'] ?? null) ?? 1, $totalPages);
$produkList = getProdukPage($pdo, ADMIN_PER_PAGE, ($page - 1) * ADMIN_PER_PAGE);

$pageTitle = 'Produk';
$activeNav = 'produk';
require __DIR__ . '/partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Manajemen Produk</h1>
        <p class="text-muted mb-0">Kelola daftar produk Padi Elektro.</p>
    </div>
    <a href="produk-tambah.php" class="btn text-white px-3" style="background-color: #102D54;">
        <img src="../assets/icons/plus.png" alt="Tambah" style="width: 20px; height: 20px; margin-right: 8px;">
        Tambah Produk
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h5 fw-semibold mb-1">Daftar Produk</h2>
                <span class="text-muted small">
                    Menampilkan <?= e($total) ?> produk
                </span>
            </div>
        </div>

        <?php if (empty($produkList)): ?>
            <div class="alert alert-secondary mb-0">
                Belum ada produk.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3">Foto</th>
                            <th>Nama Produk</th>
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
                                <td style="width: 80px">
                                    <?php if ($fotoUrl !== null): ?>
                                        <img src="<?= e($fotoUrl) ?>" alt=""
                                             class="rounded border"
                                             style="width: 55px; height: 55px; object-fit: contain;">
                                    <?php else: ?>
                                        <span class="text-muted small">Tanpa foto</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-medium">
                                    <?= e($produk['nama_produk']) ?>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-normal">
                                        <?= e($produk['nama_kategori']) ?>
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <?= e(rupiah($produk['harga_jual'])) ?>
                                </td>
                                <td>
                                    <form method="post" action="stok-update.php"
                                          class="d-flex gap-1">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id_produk"
                                               value="<?= (int) $produk['id_produk'] ?>">
                                        <input type="hidden" name="halaman"
                                               value="<?= $page ?>">
                                        <input type="number" name="stok"
                                               min="0" max="100000"
                                               value="<?= (int) $produk['stok'] ?>"
                                               class="form-control form-control-sm"
                                               style="width: 85px"
                                               aria-label="Stok" required>
                                        <button type="submit"
                                                class="btn btn-outline-primary btn-sm">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                                <td class="text-nowrap small text-muted">
                                    <?= e(formatWaktu($produk['updated_at'])) ?>
                                </td>
                                <td class="text-nowrap">
                                    <a href="produk-edit.php?id=<?= (int) $produk['id_produk'] ?>"
                                       class="btn btn-outline-secondary btn-sm">
                                        Ubah
                                    </a>
                                    <form method="post" action="produk-hapus.php"
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus produk ini secara permanen?');">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id_produk"
                                               value="<?= (int) $produk['id_produk'] ?>">
                                        <button type="submit"
                                                class="btn btn-outline-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav aria-label="Halaman produk" class="mt-4">
                    <ul class="pagination justify-content-end mb-0">
                        <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
                            <a class="page-link" href="?halaman=<?= $page - 1 ?>">
                                Sebelumnya
                            </a>
                        </li>
                        <li class="page-item disabled">
                            <span class="page-link">
                                <?= $page ?> / <?= $totalPages ?>
                            </span>
                        </li>
                        <li class="page-item<?= $page >= $totalPages ? ' disabled' : '' ?>">
                            <a class="page-link" href="?halaman=<?= $page + 1 ?>">
                                Berikutnya
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
