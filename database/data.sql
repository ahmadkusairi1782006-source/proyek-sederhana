CREATE DATABASE IF NOT EXISTS db_proyek_saya;
USE db_proyek_saya;
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    npm VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('dosen', 'mahasiswa') NOT NULL
);
CREATE TABLE modul (
    id_modul INT AUTO_INCREMENT PRIMARY KEY,
    judul_modul VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    tenggat_waktu DATETIME NOT NULL
);
CREATE TABLE pengumpulan(
    id_pengumpulan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_modul INT NOT NULL,
    link_tugas VARCHAR(255) NOT NULL,
    waktu_kumpul TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    nilai INT DEFAULT NULL,
    catatan_asdos TEXT DEFAULT NULL,
    CONSTRAINT fk_user FOREIGN KEY (id_user) 
        REFERENCES users(id_user) ON DELETE CASCADE,
    CONSTRAINT fk_modul FOREIGN KEY (id_modul) 
        REFERENCES modul(id_modul) ON DELETE CASCADE
);

