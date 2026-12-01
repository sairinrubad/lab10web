-- Praktikum 10 - PHP OOP dan Framework Modular
-- Jalankan sekali melalui phpMyAdmin (tab SQL) atau: mysql -u root < database.sql
CREATE DATABASE IF NOT EXISTS latihan_oop
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

-- Tabel users (Latihan 3 dan integrasi Form + Database)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Tabel kategori dan artikel (Tugas Integrasi: module artikel & kategori)
CREATE TABLE IF NOT EXISTS kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  kategori_id INT NULL,
  status ENUM('draft','publish') NOT NULL DEFAULT 'draft',
  tag VARCHAR(100) NOT NULL DEFAULT '',
  isi TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_artikel_kategori FOREIGN KEY (kategori_id)
    REFERENCES kategori (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Data contoh
INSERT INTO kategori (nama) VALUES ('Pemrograman'), ('Basis Data'), ('Jaringan');

INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES
('Pengenalan OOP pada PHP', 1, 'publish', 'PHP,OOP',
 'OOP menyusun program berdasarkan object yang memiliki property dan method.'),
('Membuat Class Library Form dan Database', 1, 'publish', 'PHP,OOP,Web',
 'Class library dapat dipakai ulang di banyak halaman aplikasi.'),
('Prepared Statement untuk Mencegah SQL Injection', 2, 'draft', 'PHP,MySQL',
 'Prepared statement memisahkan perintah SQL dari data input pengguna.');
