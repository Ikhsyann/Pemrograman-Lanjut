-- Database: ayam_geprek_balikpapan

CREATE DATABASE IF NOT EXISTS ayam_geprek_balikpapan;
USE ayam_geprek_balikpapan;

-- Tabel 1: lokasi (kecamatan di Balikpapan)
CREATE TABLE lokasi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kecamatan VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel 2: level_pedas
CREATE TABLE level_pedas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_level VARCHAR(50) NOT NULL,
    deskripsi VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel 3: tempat_makan (relasi ke lokasi)
CREATE TABLE tempat_makan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_tempat VARCHAR(150) NOT NULL,
    alamat TEXT NOT NULL,
    id_lokasi INT NOT NULL,
    telepon VARCHAR(20),
    jam_buka VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_lokasi) REFERENCES lokasi(id) ON DELETE CASCADE
);

-- Tabel 4: menu (relasi ke tempat_makan dan level_pedas)
CREATE TABLE menu (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_tempat INT NOT NULL,
    nama_menu VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    id_level_pedas INT NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tempat) REFERENCES tempat_makan(id) ON DELETE CASCADE,
    FOREIGN KEY (id_level_pedas) REFERENCES level_pedas(id) ON DELETE CASCADE
);

-- Tabel 5: rating (relasi ke tempat_makan)
CREATE TABLE rating (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_tempat INT NOT NULL,
    nama_pemberi VARCHAR(100) NOT NULL,
    nilai_rating INT NOT NULL CHECK (nilai_rating BETWEEN 1 AND 5),
    komentar TEXT,
    tanggal_rating DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tempat) REFERENCES tempat_makan(id) ON DELETE CASCADE
);

-- Insert data awal lokasi
INSERT INTO lokasi (nama_kecamatan) VALUES 
('Balikpapan Utara'),
('Balikpapan Timur'),
('Balikpapan Selatan'),
('Balikpapan Tengah'),
('Balikpapan Barat'),
('Balikpapan Kota');

-- Insert data awal level_pedas
INSERT INTO level_pedas (nama_level, deskripsi) VALUES 
('Level 1','Tidak Pedas'),
('Level 2', 'Pedas Ringan'),
('Level 3', 'Pedas Sedang'),
('Level 4', 'Pedas Mantap'),
('Level 5', 'Pedas Mampus');

-- Insert data tempat_makan
INSERT INTO tempat_makan (nama_tempat, alamat, id_lokasi, telepon, jam_buka) VALUES 
('Geprek Bensu Balikpapan', 'Jl. Jenderal Sudirman No.45', 1, '0542-123456', '10:00 - 22:00'),
('Ayam Geprek Mas Mono', 'Jl. MT Haryono No.88', 2, '0542-234567', '09:00 - 21:00');

-- Insert data menu
INSERT INTO menu (id_tempat, nama_menu, harga, id_level_pedas, deskripsi) VALUES 
(1, 'Geprek Original', 15000, 3, 'Ayam geprek dengan nasi dan sambal'),
(1, 'Geprek Keju', 20000, 2, 'Ayam geprek dengan keju mozzarella'),
(2, 'Geprek Jumbo', 25000, 4, 'Ayam geprek ukuran besar');

-- Insert data rating
INSERT INTO rating (id_tempat, nama_pemberi, nilai_rating, komentar, tanggal_rating) VALUES 
(1, 'Ikhsyan', 5, 'Enak banget! Pedasnya pas', '2024-10-01'),
(1, 'Austin', 4, 'Recommended, harga terjangkau', '2024-10-05'),
(2, 'Shabrina', 5, 'Ayamnya gede, worth it!', '2024-10-03');