<?php

require_once __DIR__ . '/upload.php';

// Logika pencarian dan filter produk untuk katalog publik.
// Alur: parseFilterProduk() memeriksa input -> cariProduk() membangun dan menjalankan SQL.

const MAX_PANJANG_KATA_KUNCI = 100;
const MAX_KATA_KUNCI = 5;
const MAX_KATEGORI_FILTER = 20;
const DEFAULT_PER_HALAMAN = 12;
const MAX_PER_HALAMAN = 24;

// Urutan yang diizinkan. Kunci = nilai dari browser, isi = potongan SQL tetap buatan kita.
// Teks dari browser tidak pernah dimasukkan ke SQL; hanya dipakai sebagai kunci pencarian.
const URUTAN_PRODUK = [
    'relevan'   => null, // diatur khusus di buatOrderBy()
    'terbaru'   => 'p.created_at DESC, p.id_produk DESC',
    'harga_asc' => 'p.harga_jual ASC, p.id_produk ASC',
    'harga_desc' => 'p.harga_jual DESC, p.id_produk ASC',
    'nama_asc'  => 'p.nama_produk ASC, p.id_produk ASC',
];

// Angka bulat >= 0 dari teks, atau null bila bentuknya salah. Berbeda dengan positiveInt(), nol diterima.
function nonNegativeInt(string $value): ?int
{
    if ($value === '' || !ctype_digit($value) || strlen($value) > 9) {
        return null;
    }

    return (int) $value;
}

// Teks bersih dari satu parameter, atau null bila bukan teks (misalnya array) atau bukan UTF-8 yang sah.
function teksParameter($nilai): ?string
{
    if (!is_string($nilai) || !mb_check_encoding($nilai, 'UTF-8')) {
        return null;
    }

    return trim($nilai);
}

// Memeriksa seluruh parameter GET. Mengembalikan [filter yang sudah bersih, daftar error per kolom].
function parseFilterProduk(array $input): array
{
    $filter = [
        'q'            => '',
        'kategori'     => [],
        'harga_min'    => null,
        'harga_max'    => null,
        'stok'         => false,
        'urut'         => 'relevan',
        'halaman'      => 1,
        'per_halaman'  => DEFAULT_PER_HALAMAN,
    ];
    $errors = [];

    // q: kata kunci
    if (isset($input['q'])) {
        if (!is_string($input['q']) || !mb_check_encoding($input['q'], 'UTF-8')) {
            $errors['q'] = 'Kata kunci tidak valid.';
        } else {
            $q = trim(preg_replace('/\s+/u', ' ', $input['q']));
            if (mb_strlen($q) > MAX_PANJANG_KATA_KUNCI) {
                $errors['q'] = 'Kata kunci maksimal ' . MAX_PANJANG_KATA_KUNCI . ' karakter.';
            } else {
                $filter['q'] = $q;
            }
        }
    }

    // kategori: boleh satu nilai (kategori=2) atau banyak (kategori[]=2&kategori[]=3)
    if (isset($input['kategori'])) {
        $mentah = is_array($input['kategori']) ? $input['kategori'] : [$input['kategori']];
        $ids = [];
        $kategoriValid = true;

        foreach ($mentah as $item) {
            if (is_string($item) && trim($item) === '') {
                continue; // pilihan kosong ("Semua kategori") dilewati
            }
            $id = positiveInt($item);
            if ($id === null) {
                $kategoriValid = false;
                break;
            }
            $ids[$id] = $id; // memakai id sebagai kunci menghapus duplikat
        }

        if (!$kategoriValid) {
            $errors['kategori'] = 'Kategori tidak valid.';
        } elseif (count($ids) > MAX_KATEGORI_FILTER) {
            $errors['kategori'] = 'Maksimal ' . MAX_KATEGORI_FILTER . ' kategori sekaligus.';
        } else {
            $filter['kategori'] = array_values($ids);
        }
    }

    // harga_min dan harga_max: kosong = tidak dibatasi
    foreach (['harga_min' => 'Harga minimum', 'harga_max' => 'Harga maksimum'] as $nama => $label) {
        if (!isset($input[$nama])) {
            continue;
        }
        $teks = teksParameter($input[$nama]);
        if ($teks === null) {
            $errors[$nama] = $label . ' tidak valid.';
        } elseif ($teks !== '') {
            $angka = nonNegativeInt($teks);
            if ($angka === null) {
                $errors[$nama] = $label . ' harus berupa angka bulat tanpa titik atau koma.';
            } else {
                $filter[$nama] = $angka;
            }
        }
    }

    if (!isset($errors['harga_min']) && !isset($errors['harga_max'])
        && $filter['harga_min'] !== null && $filter['harga_max'] !== null
        && $filter['harga_min'] > $filter['harga_max']) {
        $errors['harga_min'] = 'Harga minimum tidak boleh lebih besar dari harga maksimum.';
    }

    // stok: 1 = hanya yang tersedia; kosong atau 0 = semua
    if (isset($input['stok'])) {
        $teks = teksParameter($input['stok']);
        if ($teks === '' || $teks === '0') {
            $filter['stok'] = false;
        } elseif ($teks === '1') {
            $filter['stok'] = true;
        } else {
            $errors['stok'] = 'Nilai stok harus 1 atau dikosongkan.';
        }
    }

    // urut: harus ada di daftar putih
    if (isset($input['urut'])) {
        $teks = teksParameter($input['urut']);
        if ($teks === null || ($teks !== '' && !array_key_exists($teks, URUTAN_PRODUK))) {
            $errors['urut'] = 'Pilihan urutan tidak dikenal.';
        } elseif ($teks !== '') {
            $filter['urut'] = $teks;
        }
    }

    // halaman dan per_halaman
    if (isset($input['halaman'])) {
        $halaman = positiveInt($input['halaman']);
        if ($halaman === null) {
            $errors['halaman'] = 'Nomor halaman tidak valid.';
        } else {
            $filter['halaman'] = $halaman;
        }
    }

    if (isset($input['per_halaman'])) {
        $jumlah = positiveInt($input['per_halaman']);
        if ($jumlah === null || $jumlah > MAX_PER_HALAMAN) {
            $errors['per_halaman'] = 'Jumlah per halaman harus antara 1 dan ' . MAX_PER_HALAMAN . '.';
        } else {
            $filter['per_halaman'] = $jumlah;
        }
    }

    return [$filter, $errors];
}

// Memberi tanda awalan "!" pada karakter khusus LIKE (% dan _) agar dibaca sebagai huruf biasa.
function escapeLike(string $text): string
{
    return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $text);
}

// Membuat bagian WHERE. Mengembalikan [teks SQL, daftar nilai].
// Teks SQL hanya berisi potongan tetap dan tanda tanya; semua nilai dari pengguna ada di daftar nilai.
function buatWhere(array $filter): array
{
    $kondisi = [];
    $nilai = [];

    // Setiap kata harus cocok di nama, deskripsi, atau nama kategori (AND antar kata).
    if ($filter['q'] !== '') {
        $kata = array_slice(explode(' ', $filter['q']), 0, MAX_KATA_KUNCI);
        foreach ($kata as $satuKata) {
            $pola = '%' . escapeLike($satuKata) . '%';
            $kondisi[] = "(p.nama_produk LIKE ? ESCAPE '!' OR p.deskripsi LIKE ? ESCAPE '!' OR k.nama_kategori LIKE ? ESCAPE '!')";
            array_push($nilai, $pola, $pola, $pola);
        }
    }

    if ($filter['kategori'] !== []) {
        $kondisi[] = 'p.id_kategori IN (' . implode(',', array_fill(0, count($filter['kategori']), '?')) . ')';
        foreach ($filter['kategori'] as $id) {
            $nilai[] = $id;
        }
    }

    if ($filter['harga_min'] !== null) {
        $kondisi[] = 'p.harga_jual >= ?';
        $nilai[] = $filter['harga_min'];
    }

    if ($filter['harga_max'] !== null) {
        $kondisi[] = 'p.harga_jual <= ?';
        $nilai[] = $filter['harga_max'];
    }

    if ($filter['stok']) {
        $kondisi[] = 'p.stok > 0';
    }

    $where = $kondisi === [] ? '' : ' WHERE ' . implode(' AND ', $kondisi);

    return [$where, $nilai];
}

// Membuat ORDER BY. Mengembalikan [teks SQL, daftar nilai tambahan].
function buatOrderBy(array $filter): array
{
    $urut = $filter['urut'];

    // "relevan" dengan kata kunci: produk yang namanya memuat seluruh frasa tampil lebih dulu.
    if ($urut === 'relevan' && $filter['q'] !== '') {
        return [
            " ORDER BY (CASE WHEN p.nama_produk LIKE ? ESCAPE '!' THEN 0 ELSE 1 END), p.created_at DESC, p.id_produk DESC",
            ['%' . escapeLike($filter['q']) . '%'],
        ];
    }

    // "relevan" tanpa kata kunci sama dengan "terbaru".
    $urut = $urut === 'relevan' ? 'terbaru' : $urut;

    return [' ORDER BY ' . URUTAN_PRODUK[$urut], []];
}

// Menjalankan query dengan nilai dikirim terpisah. Angka diikat sebagai INT, sisanya sebagai teks.
function jalankanQuery(PDO $pdo, string $sql, array $nilai): PDOStatement
{
    $stmt = $pdo->prepare($sql);
    foreach ($nilai as $indeks => $isi) {
        $stmt->bindValue($indeks + 1, $isi, is_int($isi) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->execute();

    return $stmt;
}

// Mengubah satu baris database menjadi bentuk JSON yang stabil untuk front-end.
function bentukProduk(array $baris): array
{
    $deskripsi = (string) ($baris['deskripsi'] ?? '');
    $ringkas = mb_strlen($deskripsi) > 120 ? rtrim(mb_substr($deskripsi, 0, 120)) . '...' : $deskripsi;

    return [
        'id_produk'        => (int) $baris['id_produk'],
        'nama_produk'      => $baris['nama_produk'],
        'deskripsi_ringkas' => $ringkas,
        'harga_jual'       => (int) $baris['harga_jual'],
        'harga_format'     => rupiah($baris['harga_jual']),
        'stok'             => (int) $baris['stok'],
        'tersedia'         => (int) $baris['stok'] > 0,
        'id_kategori'      => (int) $baris['id_kategori'],
        'nama_kategori'    => $baris['nama_kategori'],
        'gambar'           => namaGambarValid($baris['gambar']),
        'gambar_url'       => urlGambar($baris['gambar']),
    ];
}

// Fungsi utama: menghitung total, memperbaiki nomor halaman, lalu mengambil satu halaman produk.
function cariProduk(PDO $pdo, array $filter): array
{
    [$where, $nilaiWhere] = buatWhere($filter);
    $dari = ' FROM produk p JOIN kategori k ON k.id_kategori = p.id_kategori';

    $total = (int) jalankanQuery($pdo, 'SELECT COUNT(*)' . $dari . $where, $nilaiWhere)->fetchColumn();

    $perHalaman = $filter['per_halaman'];
    $totalHalaman = $total === 0 ? 0 : (int) ceil($total / $perHalaman);
    $halaman = $totalHalaman === 0 ? 1 : min($filter['halaman'], $totalHalaman);

    $produk = [];
    if ($total > 0) {
        [$orderBy, $nilaiOrder] = buatOrderBy($filter);
        $sql = 'SELECT p.id_produk, p.id_kategori, p.nama_produk, p.deskripsi, p.harga_jual, p.stok, p.gambar, k.nama_kategori'
            . $dari . $where . $orderBy . ' LIMIT ? OFFSET ?';
        $nilai = array_merge($nilaiWhere, $nilaiOrder, [$perHalaman, ($halaman - 1) * $perHalaman]);

        $produk = array_map('bentukProduk', jalankanQuery($pdo, $sql, $nilai)->fetchAll());
    }

    return [
        'produk'   => $produk,
        'paginasi' => [
            'halaman'       => $halaman,
            'per_halaman'   => $perHalaman,
            'total'         => $total,
            'total_halaman' => $totalHalaman,
        ],
        'filter'   => $filter,
    ];
}

function detailProduk(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare(
        'SELECT p.id_produk, p.id_kategori, p.nama_produk, p.deskripsi, p.harga_jual, p.stok, p.gambar, k.nama_kategori
         FROM produk p
         JOIN kategori k ON k.id_kategori = p.id_kategori
         WHERE p.id_produk = ?'
    );
    $stmt->execute([$id]);
    $baris = $stmt->fetch();

    if (!$baris) {
        return null;
    }

    $produk = bentukProduk($baris);
    unset($produk['deskripsi_ringkas']);
    $produk['deskripsi'] = (string) ($baris['deskripsi'] ?? '');

    return $produk;
}
