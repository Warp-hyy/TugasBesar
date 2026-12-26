<?php

// Menangani CRUD dan pencarian produk dengan prepared statement.
class Produk
{
    private PDO $pdo;
    private int $id;
    private int $kategoriId;
    private string $namaBenih;
    private string $jenisTanaman;
    private string $varietas;
    private string|float $harga;
    private int $stok;
    private ?string $deskripsi;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function setData(array $data): void
    {
        $this->kategoriId = (int) ($data['kategori_id'] ?? 0);
        $this->namaBenih = (string) ($data['nama_benih'] ?? '');
        $this->jenisTanaman = (string) ($data['jenis_tanaman'] ?? '');
        $this->varietas = (string) ($data['varietas'] ?? '');
        $this->harga = (string) ($data['harga'] ?? '');
        $this->stok = (int) ($data['stok'] ?? 0);
        $this->deskripsi = isset($data['deskripsi']) && $data['deskripsi'] !== ''
            ? (string) $data['deskripsi'] : null;
    }

    public function create(): bool
    {
        $sql = "INSERT INTO produk
                (kategori_id, nama_benih, jenis_tanaman, varietas, harga, stok, deskripsi)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $statement = $this->pdo->prepare($sql);
        return $statement->execute([
            $this->kategoriId,
            $this->namaBenih,
            $this->jenisTanaman,
            $this->varietas,
            $this->harga,
            $this->stok,
            $this->deskripsi,
        ]);
    }

    public function read(): array
    {
        $sql = "SELECT p.*, k.nama_kategori
                FROM produk p
                JOIN kategori k ON k.id = p.kategori_id
                ORDER BY p.id DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function readOne(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            "SELECT * FROM produk WHERE id = ?"
        );
        $statement->execute([$id]);
        $result = $statement->fetch();
        return $result ?: null;
    }

    public function update(int $id): bool
    {
        $sql = "UPDATE produk SET
                    kategori_id = ?, nama_benih = ?, jenis_tanaman = ?, varietas = ?,
                    harga = ?, stok = ?, deskripsi = ?
                WHERE id = ?";
        $statement = $this->pdo->prepare($sql);
        return $statement->execute([
            $this->kategoriId,
            $this->namaBenih,
            $this->jenisTanaman,
            $this->varietas,
            $this->harga,
            $this->stok,
            $this->deskripsi,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare("DELETE FROM produk WHERE id = ?");
        return $statement->execute([$id]);
    }

    public function search(string $keyword): array
    {
        $pattern = '%' . $keyword . '%';
        $sql = "SELECT p.*, k.nama_kategori
                FROM produk p
                JOIN kategori k ON k.id = p.kategori_id
                WHERE p.nama_benih LIKE ? OR p.jenis_tanaman LIKE ?
                   OR p.varietas LIKE ? OR p.deskripsi LIKE ?
                ORDER BY p.id DESC";
        $statement = $this->pdo->prepare($sql);
        $statement->execute([$pattern, $pattern, $pattern, $pattern]);
        return $statement->fetchAll();
    }

    public function getKategori(): array
    {
        return $this->pdo->query(
            "SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori"
        )->fetchAll();
    }
}
