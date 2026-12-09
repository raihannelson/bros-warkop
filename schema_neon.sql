-- Schema PostgreSQL untuk Neon (BRO'S WARKOP)
-- Jalankan isi file ini di Neon SQL Editor

CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'kasir'
);

CREATE TABLE IF NOT EXISTS menu (
    id SERIAL PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    harga INT NOT NULL DEFAULT 0,
    harga_panas INT NOT NULL DEFAULT 0,
    harga_dingin INT NOT NULL DEFAULT 0,
    kategori VARCHAR(50) NOT NULL,
    gambar VARCHAR(255) NOT NULL DEFAULT 'default.jpg',
    status VARCHAR(20) NOT NULL DEFAULT 'tersedia'
);

CREATE TABLE IF NOT EXISTS pesanan (
    id SERIAL PRIMARY KEY,
    no_meja VARCHAR(20) DEFAULT '',
    nama_kasir VARCHAR(100) DEFAULT 'Pelanggan',
    nama_pelanggan VARCHAR(100) DEFAULT '',
    nama_pemesan VARCHAR(100) NOT NULL DEFAULT '',
    total_harga INT NOT NULL DEFAULT 0,
    total_bayar INT NOT NULL DEFAULT 0,
    metode_bayar VARCHAR(50) DEFAULT 'tunai',
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    tanggal TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS detail_pesanan (
    id SERIAL PRIMARY KEY,
    id_pesanan INT NOT NULL REFERENCES pesanan(id) ON DELETE CASCADE,
    id_menu INT,
    nama_menu VARCHAR(100) NOT NULL,
    harga INT NOT NULL DEFAULT 0,
    harga_jual INT NOT NULL DEFAULT 0,
    jumlah INT NOT NULL DEFAULT 1,
    subtotal INT NOT NULL DEFAULT 0,
    modal INT NOT NULL DEFAULT 0,
    jenis VARCHAR(30) DEFAULT ''
);

CREATE TABLE IF NOT EXISTS pengeluaran (
    id SERIAL PRIMARY KEY,
    kategori VARCHAR(50) NOT NULL,
    keterangan TEXT,
    jumlah INT NOT NULL DEFAULT 0,
    "user" VARCHAR(50),
    tanggal TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Akun Default (Admin & Kasir)
INSERT INTO users (username, password, role) VALUES
('rainelchannel', 'Hanifj1mmy', 'admin'),
('rainelhannel', 'Hanifj1mmy', 'admin'),
('kasir01', 'kasir123', 'kasir')
ON CONFLICT (username) DO NOTHING;

-- Menu Awal (hanya diisi jika tabel menu masih kosong)
INSERT INTO menu (nama_menu, harga, harga_panas, harga_dingin, kategori, gambar, status)
SELECT * FROM (VALUES
    ('Bros Kopsus', 12000, 10000, 12000, 'minuman', 'Bros Kopsus.jpg', 'tersedia'),
    ('Kopi Hitam', 7000, 6000, 8000, 'minuman', 'Kopi Hitam.jpg', 'tersedia'),
    ('Good Day Cappucino', 10000, 8000, 10000, 'minuman', 'Good day Cappucino.jpg', 'tersedia'),
    ('Teh Manis', 6000, 5000, 6000, 'minuman', 'Teh Manis.jpg', 'tersedia'),
    ('Teh Tarik', 10000, 8000, 10000, 'minuman', 'Teh Tarik.jpg', 'tersedia'),
    ('Chocolatos Coklat', 10000, 8000, 10000, 'minuman', 'Chocolatos Coklat.jpg', 'tersedia'),
    ('Nasi Goreng', 15000, 15000, 15000, 'makanan', 'Nasi Goreng.jpg', 'tersedia'),
    ('Nasi Telur', 12000, 12000, 12000, 'makanan', 'Nasi Telur.jpg', 'tersedia'),
    ('Mie Goreng', 10000, 10000, 10000, 'makanan', 'Mie goreng.jpg', 'tersedia'),
    ('Mie Rebus', 10000, 10000, 10000, 'makanan', 'Mie Rebus.jpg', 'tersedia'),
    ('Bakso', 15000, 15000, 15000, 'makanan', 'Bakso.jpg', 'tersedia'),
    ('Kentang Goreng', 10000, 10000, 10000, 'cemilan', 'Kentang.jpg', 'tersedia'),
    ('Nugget', 10000, 10000, 10000, 'cemilan', 'Nugget.jpg', 'tersedia'),
    ('Sosis', 10000, 10000, 10000, 'cemilan', 'Sosis.jpg', 'tersedia')
) AS v(nama_menu, harga, harga_panas, harga_dingin, kategori, gambar, status)
WHERE NOT EXISTS (SELECT 1 FROM menu LIMIT 1);
