-- ========================================
-- Nama file : Kelas_UAS_07TPLE007_Nyoman_Astika.php
-- Nama mahasiswa: NYOMAN ASTIKA
-- Tanggal uas : 19 Desember 2026
-- Kelas : 07TPLE007
-- ========================================

CREATE DATABASE IF NOT EXISTS db_barang_uas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_barang_uas;

DROP TABLE IF EXISTS barang;

CREATE TABLE barang (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang  VARCHAR(20)  NOT NULL UNIQUE,
    nama_barang  VARCHAR(100) NOT NULL,
    harga        DECIMAL(15,2) NOT NULL DEFAULT 0,
    stok         INT          NOT NULL DEFAULT 0,
    status       ENUM('aktif', 'tidak aktif') NOT NULL DEFAULT 'aktif',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO barang (kode_barang, nama_barang, harga, stok, status) VALUES
('BRG001', 'Kertas HVS A4 70gsm', 52000, 120, 'aktif'),
('BRG002', 'Pulpen Gel Hitam', 3500, 340, 'aktif'),
('BRG003', 'Tinta Printer Hitam', 85000, 24, 'aktif'),
('BRG004', 'Map Folder Plastik', 4500, 80, 'tidak aktif'),
('BRG005', 'Stapler Besar', 27500, 18, 'aktif');
