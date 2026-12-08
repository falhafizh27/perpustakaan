-- Dump database Ruang Baca.
-- Import this file into MySQL to create the library tables and example records.

CREATE DATABASE IF NOT EXISTS perpustakaan
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE perpustakaan;

CREATE TABLE IF NOT EXISTS categories (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY categories_name_unique (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS books (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_buku VARCHAR(30) NOT NULL,
    judul VARCHAR(200) NOT NULL,
    penulis VARCHAR(150) NOT NULL,
    penerbit VARCHAR(150) NOT NULL,
    tahun_terbit SMALLINT UNSIGNED NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    category_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY books_kode_buku_unique (kode_buku),
    KEY books_category_id_foreign (category_id),
    CONSTRAINT books_category_id_foreign
        FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO categories (id, name, created_at, updated_at) VALUES
    (1, 'Fiksi', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (2, 'Pendidikan', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (3, 'Sejarah', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (4, 'Teknologi', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (5, 'Anak', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT IGNORE INTO books (kode_buku, judul, penulis, penerbit, tahun_terbit, stok, category_id, created_at, updated_at) VALUES
    ('BK-001', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 12, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    ('BK-002', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 1980, 8, 3, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    ('BK-003', 'Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 15, 2, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    ('BK-004', 'Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', 2019, 6, 2, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    ('BK-005', 'Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2017, 9, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    ('BK-006', 'Belajar Pemrograman Web', 'Budi Raharjo', 'Informatika', 2022, 4, 4, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    ('BK-007', 'Si Kancil dan Buaya', 'Tim Cerita Nusantara', 'Elex Media Komputindo', 2020, 18, 5, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
