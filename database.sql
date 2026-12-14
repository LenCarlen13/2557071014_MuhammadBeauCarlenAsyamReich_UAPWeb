CREATE DATABASE IF NOT EXISTS db_uap_simevent;
USE db_uap_simevent;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE peserta_event (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_tiket VARCHAR(20) NOT NULL,
    nama_peserta VARCHAR(100) NOT NULL,
    instansi VARCHAR(100) NOT NULL,
    jumlah_tiket INT NOT NULL,
    jenis_peserta VARCHAR(30) NOT NULL,
    fasilitas VARCHAR(150) NOT NULL,
    tanggal_daftar DATE NOT NULL,
    jam_sesi TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO peserta_event (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi) VALUES
('EVT-VIP-01', 'Raka Pratama', 'Universitas Lampung', 1, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop, Makan Siang', '2026-12-10', '08:30:00'),
('EVT-REG-02', 'Dina Permata', 'Umum / Perusahaan', 2, 'Umum', 'Sertifikat Cetak, Makan Siang', '2026-12-11', '13:00:00');
