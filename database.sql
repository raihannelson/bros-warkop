-- Database: bros_warkop
CREATE DATABASE IF NOT EXISTS bros_warkop;
USE bros_warkop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    kategori VARCHAR(50),
    gambar VARCHAR(255) DEFAULT 'default.jpg'
);

CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemesan VARCHAR(100) NOT NULL,
    total_harga INT NOT NULL,
    metode_bayar VARCHAR(50),
    status ENUM('pending', 'proses', 'selesai') DEFAULT 'pending',
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT,
    nama_menu VARCHAR(100),
    harga INT,
    jumlah INT,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id) ON DELETE CASCADE
);

-- Default Admin
INSERT INTO users (username, password) VALUES ('rainelhannel', 'Hanifj1mmy');

-- Initial Menu
INSERT INTO menu (nama_menu, harga, kategori, gambar) VALUES 
('Kopi Susu', 10000, 'minuman', 'kopi_susu.jpg'),
('Teh Talua', 12000, 'minuman', 'teh_talua.jpg'),
('Indomie Goreng', 8000, 'makanan', 'indomie.jpg');
