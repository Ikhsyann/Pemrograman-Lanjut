-- Active: 1758692758170@@127.0.0.1@3306@ayam_geprek_balikpapan
-- WEEK 9: Enhanced Recycle Bin dengan Approval System
-- Tambah kolom untuk tracking approval workflow

USE ayam_geprek_balikpapan;

-- Tambah kolom baru ke tabel tempat_makan
ALTER TABLE tempat_makan 
ADD COLUMN deleted_by INT NULL AFTER deleted_at,
ADD COLUMN delete_reason TEXT NULL AFTER deleted_by,
ADD COLUMN reviewed_by INT NULL AFTER delete_reason,
ADD COLUMN review_status ENUM('pending', 'approved', 'rejected') NULL DEFAULT 'pending' AFTER reviewed_by,
ADD COLUMN reviewed_at TIMESTAMP NULL AFTER review_status;

-- Tambah foreign key untuk tracking user
ALTER TABLE tempat_makan
ADD CONSTRAINT fk_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(id_user) ON DELETE SET NULL,
ADD CONSTRAINT fk_reviewed_by FOREIGN KEY (reviewed_by) REFERENCES users(id_user) ON DELETE SET NULL;

-- Verify changes
DESCRIBE tempat_makan;
