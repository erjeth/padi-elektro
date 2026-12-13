<?php

function countProduk(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM produk')->fetchColumn();
}

function getProdukPage(PDO $pdo, int $limit, int $offset): array
{
    $stmt = $pdo->prepare(
        'SELECT p.id_produk, p.nama_produk, p.harga_jual, p.stok, p.gambar, p.updated_at, k.nama_kategori
         FROM produk p
         JOIN kategori k ON k.id_kategori = p.id_kategori
         ORDER BY p.created_at DESC, p.id_produk DESC
         LIMIT ? OFFSET ?'
    );
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function getProdukById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id_produk, id_kategori, nama_produk, deskripsi, harga_jual, stok, gambar, created_at, updated_at
         FROM produk
         WHERE id_produk = ?'
    );
    $stmt->execute([$id]);
    $produk = $stmt->fetch();

    return $produk ?: null;
}


function createProduk(PDO $pdo, array $values, array $spesifikasi = []): int
{
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO produk (id_kategori, nama_produk, deskripsi, harga_jual, stok, gambar)
             VALUES (?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            (int) $values['id_kategori'],
            $values['nama_produk'],
            $values['deskripsi'] === '' ? null : $values['deskripsi'],
            (int) $values['harga_jual'],
            (int) $values['stok'],
            $values['gambar'] ?? null,
        ]);

        $idProduk = (int) $pdo->lastInsertId();

        if (!empty($spesifikasi)) {
            $stmtSpesifikasi = $pdo->prepare(
                'INSERT INTO spesifikasi_produk
                 (id_produk, nama_spesifikasi, nilai_spesifikasi)
                 VALUES (?, ?, ?)'
            );

            foreach ($spesifikasi as $item) {
                $stmtSpesifikasi->execute([
                    $idProduk,
                    $item['nama'],
                    $item['nilai'],
                ]);
            }
        }

        $pdo->commit();

        return $idProduk;

    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

function updateProduk(PDO $pdo, int $id, array $values, bool $ubahGambar = false, ?string $gambar = null): void
{
    $parameter = [
        (int) $values['id_kategori'],
        $values['nama_produk'],
        $values['deskripsi'] === '' ? null : $values['deskripsi'],
        (int) $values['harga_jual'],
        (int) $values['stok'],
    ];

    if ($ubahGambar) {
        $stmt = $pdo->prepare(
            'UPDATE produk
             SET id_kategori = ?, nama_produk = ?, deskripsi = ?, harga_jual = ?, stok = ?, gambar = ?
             WHERE id_produk = ?'
        );
        $parameter[] = $gambar;
    } else {
        $stmt = $pdo->prepare(
            'UPDATE produk
             SET id_kategori = ?, nama_produk = ?, deskripsi = ?, harga_jual = ?, stok = ?
             WHERE id_produk = ?'
        );
    }

    $parameter[] = $id;
    $stmt->execute($parameter);
}

function updateStok(PDO $pdo, int $id, int $stok): void
{
    $stmt = $pdo->prepare('UPDATE produk SET stok = ? WHERE id_produk = ?');
    $stmt->execute([$stok, $id]);
}

function deleteProduk(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM produk WHERE id_produk = ?');
    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
}
