-- setup.sql
-- Jalankan file ini terlebih dahulu di phpMyAdmin atau MySQL CLI

CREATE DATABASE IF NOT EXISTS kampus;

USE kampus;

CREATE TABLE IF NOT EXISTS mahasiswa (
    nim  VARCHAR(10)  NOT NULL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);

-- Data contoh (opsional)
INSERT INTO mahasiswa (nim, nama) VALUES
('2301001', 'Budi Santoso'),
('2301002', 'Siti Rahayu'),
('2301003', 'Ahmad Fauzi');
