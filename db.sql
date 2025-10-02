CREATE DATABASE IF NOT EXISTS gudang2;
USE gudang;
    
-- Tabel Supplier
CREATE TABLE supplier (
    id_supplier INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat VARCHAR(150),
    telepon VARCHAR(20),
    email VARCHAR(100)
);

-- Tabel Kategori
CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT
);

-- Tabel Barang
CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    id_kategori INT,
    stok INT DEFAULT 0,
    harga DECIMAL(12,2),
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

-- Tabel Transaksi
CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_barang INT,
    tgl_transaksi DATE,
    jenis ENUM('masuk','keluar'),
    jumlah INT,
    keterangan VARCHAR(150),
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang)
);

-- Tabel Pelanggan (untuk CRUD contoh)
CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat VARCHAR(150),
    telepon VARCHAR(20),
    email VARCHAR(100)
);