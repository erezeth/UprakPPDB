-- Database PPDB Online SMK
-- Import lewat phpMyAdmin: tab Import -> pilih file ini -> Go.
-- Nama database memakai nama siswa: Reza Aldiansyah.

CREATE DATABASE IF NOT EXISTS db_ppdb_rezaaldiansyah
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE db_ppdb_rezaaldiansyah;

-- Dihapus dulu supaya file ini bisa diimport ulang tanpa error duplikat.
DROP TABLE IF EXISTS pendaftar;
DROP TABLE IF EXISTS jurusan;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100) NOT NULL,
  nisn VARCHAR(10) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE jurusan (
  id_jurusan INT AUTO_INCREMENT PRIMARY KEY,
  kode_jurusan VARCHAR(10) NOT NULL UNIQUE,
  nama_jurusan VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE pendaftar (
  id_pendaftar INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL UNIQUE,
  id_jurusan INT NOT NULL,
  no_pendaftaran VARCHAR(20) NOT NULL UNIQUE,
  tempat_lahir VARCHAR(50) NULL,
  tanggal_lahir DATE NULL,
  jenis_kelamin ENUM('L','P') NULL,
  alamat TEXT NULL,
  asal_sekolah VARCHAR(100) NULL,
  nilai_rata DECIMAL(5,2) NULL,
  nama_ortu VARCHAR(100) NULL,
  no_hp VARCHAR(15) NULL,
  status ENUM('draft','lengkap','dikunci') NOT NULL DEFAULT 'draft',
  tanggal_daftar DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pendaftar_user FOREIGN KEY (id_user)
    REFERENCES users (id_user) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_pendaftar_jurusan FOREIGN KEY (id_jurusan)
    REFERENCES jurusan (id_jurusan) ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO jurusan (kode_jurusan, nama_jurusan) VALUES
  ('RPL', 'Rekayasa Perangkat Lunak'),
  ('TJKT', 'Teknik Jaringan Komputer dan Telekomunikasi'),
  ('DKV', 'Desain Komunikasi Visual'),
  ('AKL', 'Akuntansi');

-- Akun contoh: email contoh@ppdb.test, password: rahasia123
INSERT INTO users (nama_lengkap, nisn, email, password) VALUES
  ('Siswa Contoh', '1234567890', 'contoh@ppdb.test',
   '$2y$10$RmUl3cBfufI7p.0r1S4OkubJfYPwl9RZng6Ej3rCgV1UBEE6N5Qim');
