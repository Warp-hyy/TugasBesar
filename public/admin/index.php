<?php

// Halaman tunggal admin untuk tambah, ubah, hapus, dan cari produk.
session_start();

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../classes/Produk.php';

$database = (new Database())->connect();
$produk = new Produk($database);
$errors = [];
$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0 && $produk->delete($id)) {
                $_SESSION['success'] = 'Produk berhasil dihapus.';
                header('Location: index.php');
                exit;
            }
            $errors[] = 'Produk gagal dihapus.';
        } else {
            $nama = trim($_POST['nama_benih'] ?? '');
            $harga = trim($_POST['harga'] ?? '');
            $stok = trim($_POST['stok'] ?? '');
            $kategoriId = (int) ($_POST['kategori_id'] ?? 0);

            if ($kategoriId <= 0) {
                $errors[] = 'Kategori wajib dipilih.';
            }
            if ($nama === '') {
                $errors[] = 'Nama benih wajib diisi.';
            }
            if (!is_numeric($harga) || (float) $harga <= 0) {
                $errors[] = 'Harga harus berupa angka positif.';
            }
            if (!filter_var($stok, FILTER_VALIDATE_INT) || (int) $stok <= 0) {
                $errors[] = 'Stok harus berupa bilangan bulat positif.';
            }

            if (!$errors) {
                $produk->setData($_POST);
                if ($action === 'create' && $produk->create()) {
                    $_SESSION['success'] = 'Produk berhasil ditambahkan.';
                    header('Location: index.php');
                    exit;
                }
                if ($action === 'update') {
                    $id = (int) ($_POST['id'] ?? 0);
                    if ($id > 0 && $produk->update($id)) {
                        $_SESSION['success'] = 'Produk berhasil diperbarui.';
                        header('Location: index.php');
                        exit;
                    }
                }
                $errors[] = 'Data produk gagal disimpan.';
            }
        }
    }
}

$editId = (int) ($_GET['edit'] ?? 0);
$editProduk = $editId > 0 ? $produk->readOne($editId) : null;
$keyword = trim($_GET['q'] ?? '');
$daftarProduk = $keyword !== '' ? $produk->search($keyword) : $produk->read();
$kategori = $produk->getKategori();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Produk - East West Seed (Simulasi)</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<header class="site-header">
    <h1>Administrasi Produk</h1>
    <p>Proyek akademik simulasi East West Seed</p>
</header>

<main>
    <?php if ($success !== ''): ?>
        <div class="alert success"><?= e($success) ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert error">
            <strong>Periksa input:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <section class="card" aria-labelledby="form-title">
        <h2 id="form-title"><?= $editProduk ? 'Ubah Produk' : 'Tambah Produk' ?></h2>
        <form method="post" class="product-form">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="action" value="<?= $editProduk ? 'update' : 'create' ?>">
            <?php if ($editProduk): ?>
                <input type="hidden" name="id" value="<?= e($editProduk['id']) ?>">
            <?php endif; ?>

            <label for="kategori_id">Kategori</label>
            <select id="kategori_id" name="kategori_id" required>
                <option value="">-- Pilih kategori --</option>
                <?php foreach ($kategori as $item): ?>
                    <option value="<?= e($item['id']) ?>"
                        <?= (string) ($editProduk['kategori_id'] ?? '') === (string) $item['id'] ? 'selected' : '' ?>>
                        <?= e($item['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="nama_benih">Nama Benih *</label>
            <input id="nama_benih" name="nama_benih" required maxlength="150"
                   value="<?= e($editProduk['nama_benih'] ?? '') ?>">

            <label for="jenis_tanaman">Jenis Tanaman</label>
            <input id="jenis_tanaman" name="jenis_tanaman" maxlength="100"
                   value="<?= e($editProduk['jenis_tanaman'] ?? '') ?>">

            <label for="varietas">Varietas</label>
            <input id="varietas" name="varietas" maxlength="100"
                   value="<?= e($editProduk['varietas'] ?? '') ?>">

            <label for="harga">Harga *</label>
            <input id="harga" name="harga" type="number" min="0.01" step="0.01" required
                   value="<?= e($editProduk['harga'] ?? '') ?>">

            <label for="stok">Stok *</label>
            <input id="stok" name="stok" type="number" min="1" step="1" required
                   value="<?= e($editProduk['stok'] ?? '') ?>">

            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4"><?= e($editProduk['deskripsi'] ?? '') ?></textarea>

            <div class="actions">
                <button type="submit"><?= $editProduk ? 'Perbarui' : 'Tambah' ?></button>
                <?php if ($editProduk): ?>
                    <a class="button secondary" href="index.php">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <section class="card" aria-labelledby="list-title">
        <h2 id="list-title">Daftar Produk</h2>
        <form method="get" class="search">
            <label for="q">Cari produk</label>
            <input id="q" name="q" value="<?= e($keyword) ?>" placeholder="Nama, jenis, varietas, atau deskripsi">
            <button type="submit">Cari</button>
            <?php if ($keyword !== ''): ?>
                <a class="button secondary" href="index.php">Reset</a>
            <?php endif; ?>
        </form>

        <?php if (!$daftarProduk): ?>
            <p class="empty">Tidak ada data<?= $keyword !== '' ? ' yang sesuai pencarian' : '' ?>.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Nama</th><th>Kategori</th><th>Jenis</th><th>Varietas</th>
                        <th>Harga</th><th>Stok</th><th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($daftarProduk as $row): ?>
                        <tr>
                            <td><?= e($row['nama_benih']) ?></td>
                            <td><?= e($row['nama_kategori']) ?></td>
                            <td><?= e($row['jenis_tanaman']) ?></td>
                            <td><?= e($row['varietas']) ?></td>
                            <td>Rp<?= number_format((float) $row['harga'], 0, ',', '.') ?></td>
                            <td><?= e($row['stok']) ?></td>
                            <td>
                                <a href="?edit=<?= e($row['id']) ?>">Ubah</a>
                                <form method="post" class="delete-form" onsubmit="return confirm('Hapus produk ini?')">
                                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                                    <button class="danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
