CREATE DATABASE IF NOT EXISTS east_west_seed
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE east_west_seed;

CREATE TABLE IF NOT EXISTS kategori (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(100) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produk (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kategori_id INT UNSIGNED NOT NULL,
  nama_benih VARCHAR(150) NOT NULL,
  jenis_tanaman VARCHAR(100) NOT NULL,
  varietas VARCHAR(100) NOT NULL,
  harga DECIMAL(12,2) NOT NULL,
  stok INT UNSIGNED NOT NULL,
  deskripsi TEXT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_produk_kategori
    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO kategori (nama_kategori) VALUES
  ('Sayuran'),
  ('Buah'),
  ('Tanaman Hias');

INSERT INTO produk
  (kategori_id, nama_benih, jenis_tanaman, varietas, harga, stok, deskripsi)
VALUES
  (1, 'Benih Cabai F1', 'Cabai', 'Simulasi Merah 01', 75000, 40,
   'Benih cabai simulasi untuk pembelajaran budidaya.'),
  (1, 'Benih Tomat F1', 'Tomat', 'Simulasi Hijau 02', 68000, 35,
   'Benih tomat simulasi untuk materi praktikum.'),
  (2, 'Benih Semangka', 'Semangka', 'Simulasi Manis 03', 92000, 25,
   'Benih semangka simulasi untuk contoh katalog produk.');
