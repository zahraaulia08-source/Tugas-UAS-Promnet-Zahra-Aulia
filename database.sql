-- 1. Membuat database
CREATE DATABASE IF NOT EXISTS php_mini_perpus;
USE php_mini_perpus;

-- 2. Membuat tabel pengguna
CREATE TABLE IF NOT EXISTS pengguna (
    id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    level ENUM('admin', 'petugas') NOT NULL,
    foto VARCHAR(255),
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Membuat tabel kategori
CREATE TABLE IF NOT EXISTS kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
);

-- 4. Membuat tabel penerbit
CREATE TABLE IF NOT EXISTS penerbit (
    id_penerbit INT AUTO_INCREMENT PRIMARY KEY,
    nama_penerbit VARCHAR(100) NOT NULL,
    alamat TEXT
);

-- 5. Membuat tabel buku
CREATE TABLE IF NOT EXISTS buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    id_kategori INT,
    id_penerbit INT,
    penulis VARCHAR(100),
    tahun_terbit YEAR,
    stok INT DEFAULT 0,
    sampul VARCHAR(255),
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE RESTRICT,
    FOREIGN KEY (id_penerbit) REFERENCES penerbit(id_penerbit) ON DELETE RESTRICT
);

-- 6. Membuat tabel peminjaman
CREATE TABLE IF NOT EXISTS peminjaman (
    id_peminjaman INT AUTO_INCREMENT PRIMARY KEY,
    id_buku INT,
    id_pengguna INT,
    nama_peminjam VARCHAR(100) NOT NULL,
    tgl_pinjam DATE NOT NULL,
    tgl_kembali DATE DEFAULT NULL,
    status ENUM('dipinjam', 'dikembalikan') DEFAULT 'dipinjam',
    FOREIGN KEY (id_buku) REFERENCES buku(id_buku) ON DELETE RESTRICT,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE RESTRICT
);