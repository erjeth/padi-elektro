<?php

function getKategoriList(PDO $pdo): array
{
    $stmt = $pdo->query(
        'SELECT k.id_kategori, k.nama_kategori, COUNT(p.id_produk) AS jumlah_produk
         FROM kategori k
         LEFT JOIN produk p ON p.id_kategori = k.id_kategori
         GROUP BY k.id_kategori, k.nama_kategori
         ORDER BY k.nama_kategori'
    );

    return $stmt->fetchAll();
}

function getKategoriById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare(
        'SELECT k.id_kategori, k.nama_kategori, COUNT(p.id_produk) AS jumlah_produk
         FROM kategori k
         LEFT JOIN produk p ON p.id_kategori = k.id_kategori
         WHERE k.id_kategori = ?
         GROUP BY k.id_kategori, k.nama_kategori'
    );
    $stmt->execute([$id]);
    $kategori = $stmt->fetch();

    return $kategori ?: null;
}

function createKategori(PDO $pdo, string $nama): int
{
    $stmt = $pdo->prepare('INSERT INTO kategori (nama_kategori) VALUES (?)');
    $stmt->execute([$nama]);

    return (int) $pdo->lastInsertId();
}

function updateKategori(PDO $pdo, int $id, string $nama): void
{
    $stmt = $pdo->prepare('UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?');
    $stmt->execute([$nama, $id]);
}

function deleteKategori(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM kategori WHERE id_kategori = ?');
    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
}

function isDuplicateKeyError(PDOException $error): bool
{
    return ($error->errorInfo[1] ?? 0) === 1062;
}

function isForeignKeyError(PDOException $error): bool
{
    return in_array($error->errorInfo[1] ?? 0, [1451, 1452], true);
}
