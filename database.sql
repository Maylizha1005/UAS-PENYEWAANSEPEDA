-- Database: sewa_sepeda
CREATE DATABASE IF NOT EXISTS sewa_sepeda;
USE sewa_sepeda;

-- Tabel Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Jenis Sepeda
CREATE TABLE jenis_sepeda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_jenis VARCHAR(50) NOT NULL,
    tarif_per_jam DECIMAL(10,2) NOT NULL,
    deskripsi TEXT
);

-- Tabel Sepeda
CREATE TABLE sepeda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_sepeda VARCHAR(20) UNIQUE NOT NULL,
    jenis_id INT NOT NULL,
    merk VARCHAR(50),
    warna VARCHAR(30),
    status ENUM('tersedia', 'disewa', 'perbaikan') DEFAULT 'tersedia',
    stok INT DEFAULT 1,
    FOREIGN KEY (jenis_id) REFERENCES jenis_sepeda(id) ON DELETE CASCADE
);

-- Tabel Penyewaan
CREATE TABLE penyewaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(20) UNIQUE NOT NULL,
    sepeda_id INT NOT NULL,
    user_id INT NOT NULL,
    tanggal_sewa DATE NOT NULL,
    jam_sewa TIME NOT NULL,
    durasi_jam INT NOT NULL,
    tanggal_kembali DATE,
    jam_kembali TIME,
    total_bayar DECIMAL(10,2),
    status ENUM('sewa', 'kembali') DEFAULT 'sewa',
    denda DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sepeda_id) REFERENCES sepeda(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert admin user (password: admin123)
INSERT INTO users (username, password, nama_lengkap, role) 
VALUES ('admin', '$2y$10$YourHashedPasswordHere', 'Administrator', 'admin');

-- Insert contoh jenis sepeda
INSERT INTO jenis_sepeda (nama_jenis, tarif_per_jam, deskripsi) VALUES
('Sepeda Gunung', 5000, 'Sepeda untuk medan berat'),
('Sepeda Kota', 3000, 'Sepeda untuk jalanan kota'),
('Sepeda Listrik', 10000, 'Sepeda dengan tenaga listrik'),
('Sepeda Anak', 2000, 'Sepeda untuk anak-anak');

-- Insert contoh sepeda
INSERT INTO sepeda (kode_sepeda, jenis_id, merk, warna, status, stok) VALUES
('SPD001', 1, 'Polygon', 'Hitam', 'tersedia', 5),
('SPD002', 1, 'United', 'Merah', 'tersedia', 3),
('SPD003', 2, 'Phoenix', 'Biru', 'tersedia', 8),
('SPD004', 3, 'Gesits', 'Putih', 'tersedia', 2),
('SPD005', 4, 'Wimcycle', 'Kuning', 'tersedia', 4);
