-- ============================================
-- DATABASE: siakad
-- Sistem Informasi Akademik Sederhana
-- ============================================

CREATE DATABASE IF NOT EXISTS siakad CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE siakad;

-- ============================================
-- TABEL DOSEN
-- ============================================
CREATE TABLE dosen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nidn VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    no_hp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABEL MAHASISWA
-- ============================================
CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    angkatan YEAR NOT NULL,
    email VARCHAR(100),
    no_hp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABEL USERS (akun login utk admin, dosen, mahasiswa)
-- role: admin | dosen | mahasiswa
-- ref_id: id referensi ke tabel dosen/mahasiswa (NULL utk admin)
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'dosen', 'mahasiswa') NOT NULL,
    nama VARCHAR(100) NOT NULL,
    ref_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABEL MATA KULIAH
-- Setiap baris = mata kuliah yang dibuka pada semester & tahun ajaran tertentu,
-- diampu oleh satu dosen (disederhanakan agar tidak perlu tabel kelas terpisah)
-- ============================================
CREATE TABLE matakuliah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_mk VARCHAR(20) NOT NULL,
    nama_mk VARCHAR(100) NOT NULL,
    sks INT NOT NULL,
    semester_ke INT NOT NULL COMMENT 'semester keberapa dalam kurikulum (1-8)',
    dosen_id INT NULL,
    tahun_ajaran VARCHAR(10) NOT NULL COMMENT 'contoh: 2025/2026',
    semester_ganjil_genap ENUM('Ganjil', 'Genap') NOT NULL,
    kuota INT NOT NULL DEFAULT 40,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dosen_id) REFERENCES dosen(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- TABEL KRS (Kartu Rencana Studi)
-- Mahasiswa mengambil mata kuliah pada tahun ajaran & semester tertentu
-- ============================================
CREATE TABLE krs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mahasiswa_id INT NOT NULL,
    matakuliah_id INT NOT NULL,
    tahun_ajaran VARCHAR(10) NOT NULL,
    semester_ganjil_genap ENUM('Ganjil', 'Genap') NOT NULL,
    tanggal_input TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_krs (mahasiswa_id, matakuliah_id),
    FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id) ON DELETE CASCADE,
    FOREIGN KEY (matakuliah_id) REFERENCES matakuliah(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- TABEL NILAI
-- Diisi oleh dosen untuk setiap entri KRS mahasiswa
-- ============================================
CREATE TABLE nilai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    krs_id INT NOT NULL UNIQUE,
    nilai_angka DECIMAL(5,2) NOT NULL,
    nilai_huruf VARCHAR(2) NOT NULL,
    bobot DECIMAL(3,2) NOT NULL,
    tanggal_input TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (krs_id) REFERENCES krs(id) ON DELETE CASCADE
) ENGINE=InnoDB;