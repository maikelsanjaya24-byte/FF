-- Buat database
CREATE DATABASE IF NOT EXISTS spk_laptop;
USE spk_laptop;

-- Tabel users (user & admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user'
);

-- Tabel kriteria
CREATE TABLE IF NOT EXISTS kriteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    bobot FLOAT NOT NULL,
    atribut ENUM('benefit', 'cost') NOT NULL DEFAULT 'benefit'
);

-- Struktur tabel alternatif yang sesuai dengan sistem ELECTRE
CREATE TABLE IF NOT EXISTS `alternatif` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_produk` VARCHAR(100) NOT NULL,
  `jumlah_core` INT(11) NOT NULL,
  `base_clock` FLOAT NOT NULL,
  `max_turbo` FLOAT NOT NULL,
  `tipe_gpu` VARCHAR(20) NOT NULL,
  `memori_gpu` INT(11) NOT NULL,
  `ukuran_ram` INT(11) NOT NULL,
  `tipe_ram` VARCHAR(20) DEFAULT NULL,
  `penyimpanan` VARCHAR(50) NOT NULL,
  `ukuran_layar` FLOAT NOT NULL,
  `resolusi_layar` VARCHAR(20) NOT NULL,
  `jenis_layar` VARCHAR(20) NOT NULL,
  `baterai` INT(11) NOT NULL,
  `harga` BIGINT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabel nilai kriteria untuk setiap alternatif
CREATE TABLE IF NOT EXISTS nilai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_alternatif INT NOT NULL,
    id_kriteria INT NOT NULL,
    nilai FLOAT NOT NULL,
    FOREIGN KEY (id_alternatif) REFERENCES alternatif(id) ON DELETE CASCADE,
    FOREIGN KEY (id_kriteria) REFERENCES kriteria(id) ON DELETE CASCADE,
    UNIQUE KEY unique_alt_kriteria (id_alternatif, id_kriteria)
);

-- Tabel hasil perhitungan ELECTRE
CREATE TABLE IF NOT EXISTS hasil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_alternatif INT NOT NULL,
    skor FLOAT NOT NULL,
    peringkat INT NOT NULL,
    FOREIGN KEY (id_alternatif) REFERENCES alternatif(id) ON DELETE CASCADE
);

-- Insert data kriteria default (C1-C13)
INSERT INTO kriteria (nama, bobot, atribut) VALUES 
('C1 - Harga', 0.15, 'cost'),
('C2 - Core', 0.10, 'benefit'),
('C3 - Base Clock', 0.10, 'benefit'),
('C4 - Turbo', 0.10, 'benefit'),
('C5 - GPU Type', 0.08, 'benefit'),
('C6 - VRAM', 0.08, 'benefit'),
('C7 - RAM', 0.08, 'benefit'),
('C8 - RAM Type', 0.06, 'benefit'),
('C9 - Storage', 0.06, 'benefit'),
('C10 - Screen Size', 0.05, 'benefit'),
('C11 - Screen Resolution', 0.05, 'benefit'),
('C12 - Screen Type', 0.04, 'benefit'),
('C13 - Battery', 0.05, 'benefit');

-- Insert sample alternatif (contoh data)
INSERT INTO alternatif (nama_produk, harga, jumlah_core, base_clock, max_turbo, tipe_gpu, memori_gpu, ukuran_ram, tipe_ram, penyimpanan, ukuran_layar, resolusi_layar, jenis_layar, baterai) VALUES 
('Asus VivoBook S15', 10499000, 4, 2.40, 4.20, 'Intel UHD Graphics', 'Shared', 8, 'DDR4', '512GB SSD', 15.6, '1920x1080', 'IPS', '50Wh'),
('Lenovo IdeaPad 3', 8899000, 6, 2.60, 4.10, 'AMD Radeon Graphics', 'Shared', 8, 'DDR4', '256GB SSD', 14.0, '1920x1080', 'TN', '45Wh'),
('HP Pavilion 15', 7799000, 4, 2.10, 3.90, 'Intel UHD Graphics', 'Shared', 4, 'DDR4', '1TB HDD', 15.6, '1366x768', 'TN', '41Wh'),
('Dell Inspiron 15', 17399000, 8, 2.80, 4.80, 'NVIDIA GTX 1650', '4GB', 16, 'DDR4', '512GB SSD', 15.6, '1920x1080', 'IPS', '68Wh'),
('Acer Aspire 5', 10849000, 6, 2.50, 4.20, 'AMD Radeon Graphics', 'Shared', 8, 'DDR4', '256GB SSD', 15.6, '1920x1080', 'IPS', '48Wh');

-- Insert nilai C1-C13 untuk setiap alternatif (akan diisi otomatis saat transformasi)
-- Nilai akan dihitung otomatis berdasarkan data alternatif saat proses transformasi
