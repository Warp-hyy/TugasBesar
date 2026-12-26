# Tugas Besar: Modul Admin Produk East West Seed (Simulasi Akademik)

Proyek ini tidak berafiliasi dengan perusahaan mana pun. Seluruh data bersifat simulasi untuk tugas kuliah.

## Teknologi

- PHP native dengan OOP
- PDO MySQL
- HTML semantik dan CSS sederhana
- XAMPP/Apache dan MySQL/MariaDB

## Struktur folder

```text
TugasBesar/
├─ assets/css/style.css
├─ classes/Produk.php
├─ config/Database.php
├─ public/admin/index.php
├─ database.sql
└─ README.md
```

## Menjalankan di localhost

1. Pastikan Apache dan MySQL berjalan dari XAMPP Control Panel.
2. Salin folder proyek ke `C:\xampp\htdocs\TugasBesar`.
3. Buka phpMyAdmin, misalnya `http://localhost/phpmyadmin`, lalu impor `database.sql`.
4. Bila akun MySQL berbeda dari konfigurasi default, ubah property `host`, `database`, `username`, dan `password` pada `config/Database.php`.
5. Buka `http://localhost/TugasBesar/public/admin/index.php`.

## Fungsi file

- `database.sql`: membuat database/tabel, foreign key, dan data simulasi.
- `config/Database.php`: class `Database` membuat koneksi PDO dan mengaktifkan mode error exception.
- `classes/Produk.php`: class produk untuk encapsulated CRUD, pencarian, dan pengambilan kategori.
- `public/admin/index.php`: controller/presentasi halaman admin, validasi server, pesan, CSRF dasar, dan UI.
- `assets/css/style.css`: tampilan responsif sederhana.

## Penjelasan method

- `Database::connect()`: membuat koneksi PDO sekali (lazy) dan mengembalikannya.
- `Produk::__construct()`: menyimpan objek PDO.
- `Produk::setData()`: mengisi property produk dari input form.
- `Produk::create()`: menambahkan produk menggunakan prepared statement.
- `Produk::read()`: membaca semua produk beserta nama kategorinya.
- `Produk::readOne($id)`: membaca satu produk berdasarkan ID.
- `Produk::update($id)`: memperbarui satu produk berdasarkan ID.
- `Produk::delete($id)`: menghapus satu produk berdasarkan ID.
- `Produk::search($keyword)`: mencari pada nama benih, jenis tanaman, varietas, dan deskripsi.
- `Produk::getKategori()`: mengambil opsi kategori untuk form.

Semua operasi data menggunakan placeholder `?` dan `execute()`, sehingga nilai input tidak digabungkan langsung ke SQL. Harga dan stok divalidasi di server; nama benih wajib diisi.
