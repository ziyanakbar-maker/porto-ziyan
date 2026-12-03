-- =============================================================================
-- Skema Database & Seed Data Portofolio Mahasiswa (MySQL / MariaDB)
-- Mahasiswa : Ziyan Akbar Ramadhan (NIM: 125103088)
-- Domisili  : Tangerang Selatan, Banten
-- Organisasi: SHARKS Universitas Paramadina
-- =============================================================================

CREATE DATABASE IF NOT EXISTS portofolio_ziyan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portofolio_ziyan;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_data_pribadi (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(30) DEFAULT '125103088',
    nama VARCHAR(150) NOT NULL,
    tagline VARCHAR(200) NOT NULL,
    bio_ringkas TEXT NULL,
    bio_lengkap JSON NULL,
    status_kerja TEXT NULL,
    domisili VARCHAR(100) DEFAULT 'Tangerang Selatan, Banten, ID',
    email VARCHAR(100) DEFAULT 'ziyan.akbar@students.paramadina.ac.id',
    github_url TEXT NULL,
    linkedin_url TEXT NULL,
    instagram_url TEXT NULL,
    website_url TEXT NULL,
    nomor_punggung VARCHAR(10) DEFAULT '08',
    posisi_basket VARCHAR(60) DEFAULT 'Guard • SHARKS Paramadina',
    badges JSON NULL,
    avatar VARCHAR(255) DEFAULT 'avatar-ziyan.svg',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_portofolio (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    singkatan VARCHAR(10) DEFAULT 'PRJ',
    kategori VARCHAR(80) NOT NULL,
    meta VARCHAR(100) NULL,
    deskripsi TEXT NULL,
    teknologi JSON NULL,
    peran VARCHAR(80) NULL,
    status VARCHAR(50) DEFAULT 'Aktif',
    link_url TEXT NULL,
    link_text VARCHAR(100) DEFAULT 'Lihat Detail →',
    fitur_kunci JSON NULL,
    tahun VARCHAR(50) NULL,
    is_featured TINYINT(1) DEFAULT 1,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_pendidikan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jurusan VARCHAR(150) NOT NULL,
    instansi VARCHAR(150) NOT NULL,
    periode VARCHAR(100) NOT NULL,
    deskripsi TEXT NULL,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_skill (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(50) NOT NULL,
    judul VARCHAR(100) NOT NULL,
    detail TEXT NOT NULL,
    level INT DEFAULT 85,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_pengalaman (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    posisi VARCHAR(150) NOT NULL,
    instansi VARCHAR(150) NOT NULL,
    periode VARCHAR(100) NOT NULL,
    deskripsi TEXT NULL,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_kontak (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama TEXT NOT NULL,
    email TEXT NOT NULL,
    telepon TEXT NULL,
    kategori VARCHAR(50) DEFAULT 'diskusi',
    layanan VARCHAR(50) DEFAULT 'web',
    pesan TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
