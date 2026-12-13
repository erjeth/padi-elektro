<?php

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/upload.php';

requireLogin();

function keByte(string $nilai): int
{
    $nilai = trim($nilai);
    $angka = (int) $nilai;

    switch (strtolower(substr($nilai, -1))) {
        case 'g':
            return $angka * 1024 * 1024 * 1024;
        case 'm':
            return $angka * 1024 * 1024;
        case 'k':
            return $angka * 1024;
        default:
            return $angka;
    }
}

$folder = realpath(DIR_GAMBAR_PRODUK);
$tmp = ini_get('upload_tmp_dir') !== '' ? ini_get('upload_tmp_dir') : sys_get_temp_dir();
$uploadMax = keByte((string) ini_get('upload_max_filesize'));
$postMax = keByte((string) ini_get('post_max_size'));

$cek = [
    ['file_uploads', ini_get('file_uploads') ? 'aktif' : 'MATI', (bool) ini_get('file_uploads')],
    ['upload_max_filesize', ini_get('upload_max_filesize'), $uploadMax >= MAX_UKURAN_GAMBAR],
    ['post_max_size', ini_get('post_max_size'), $postMax >= MAX_UKURAN_GAMBAR + 102400],
    ['max_file_uploads', ini_get('max_file_uploads'), (int) ini_get('max_file_uploads') >= 1],
    ['Folder sementara', $tmp, is_dir($tmp) && is_writable($tmp)],
    ['Ekstensi fileinfo', extension_loaded('fileinfo') ? 'ada' : 'tidak ada (pemeriksaan memakai getimagesize saja)', true],
    ['Fungsi getimagesize', function_exists('getimagesize') ? 'ada' : 'TIDAK ADA', function_exists('getimagesize')],
    ['Folder uploads/produk', $folder === false ? 'tidak ditemukan' : $folder, $folder !== false && is_dir($folder)],
    ['Folder dapat ditulis', $folder !== false && is_writable($folder) ? 'ya' : 'TIDAK', $folder !== false && is_writable($folder)],
    ['Berkas .htaccess di uploads/produk', is_file(DIR_GAMBAR_PRODUK . '.htaccess') ? 'ada' : 'TIDAK ADA', is_file(DIR_GAMBAR_PRODUK . '.htaccess')],
    ['Versi PHP', PHP_VERSION, version_compare(PHP_VERSION, '7.4.0', '>=')],
    ['Ekstensi pdo_mysql', extension_loaded('pdo_mysql') ? 'ada' : 'TIDAK ADA', extension_loaded('pdo_mysql')],
    ['Ekstensi mbstring', extension_loaded('mbstring') ? 'ada' : 'TIDAK ADA', extension_loaded('mbstring')],
    ['Ekstensi ctype', extension_loaded('ctype') ? 'ada' : 'TIDAK ADA', extension_loaded('ctype')],
    ['APP_ENV', APP_ENV, APP_ENV === 'production'],
    ['Koneksi dikenali sebagai HTTPS', isHttpsRequest() ? 'ya' : 'tidak', isHttpsRequest()],
];

$pageTitle = 'Cek Server';
$activeNav = '';
require __DIR__ . '/partials/header.php';
?>
<h1 class="h4 mb-3">Cek pengaturan server</h1>
<p class="text-muted">Batas aplikasi: <?= e(MAX_UKURAN_GAMBAR / 1048576) ?> MB per gambar, JPG, PNG, atau WebP.</p>
<table class="table table-bordered table-sm bg-white">
    <tbody>
        <?php foreach ($cek as $baris): ?>
            <tr class="<?= $baris[2] ? '' : 'table-danger' ?>">
                <th scope="row"><?= e($baris[0]) ?></th>
                <td><?= e($baris[1]) ?></td>
                <td><?= $baris[2] ? 'OK' : 'Perlu diperbaiki' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/partials/footer.php'; ?>
