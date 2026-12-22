CREATE DATABASE IF NOT EXISTS db_catering
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_catering;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    satuan VARCHAR(20) NOT NULL,
    deskripsi TEXT
);

CREATE TABLE IF NOT EXISTS pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) DEFAULT '',
    alamat TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_user INT NOT NULL,
    id_pelanggan INT NOT NULL,
    tanggal_pengantaran DATE NOT NULL,
    jam_pengantaran TIME NOT NULL,
    alamat_pengantaran TEXT NOT NULL,
    catatan TEXT,
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    status_pembayaran VARCHAR(50) NOT NULL DEFAULT 'Perlu Pelunasan',
    FOREIGN KEY (id_user) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    id_menu INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (id_menu) REFERENCES menu(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    id_user INT NOT NULL,
    jenis VARCHAR(20) NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    metode VARCHAR(30) NOT NULL,
    tanggal_bayar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

