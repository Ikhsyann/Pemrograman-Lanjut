-- ============================================
-- WEEK 8: USERS TABLE FOR AUTHENTICATION
-- ============================================

-- Gunakan database yang benar
USE `ayam_geprek_balikpapan`;

DROP TABLE users;

-- Table: users
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','manager','staff') NOT NULL DEFAULT 'staff',
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_role` (`role`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- SEEDER DATA: 3 USERS WITH DIFFERENT ROLES
-- ============================================
-- Password untuk semua user: "1" (simple untuk testing)
-- Bcrypt hash untuk password "1": $2y$10$SCU/1N7iPCO/usRCCoydMuZFn3b7F/oRZHSSX.7JfukiiCr8jfPM6

INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `email`, `role`, `is_active`) VALUES
('admin', '$2y$10$SCU/1N7iPCO/usRCCoydMuZFn3b7F/oRZHSSX.7JfukiiCr8jfPM6', 'Administrator', 'admin@ayamgeprek.com', 'admin', 1),
('manager', '$2y$10$SCU/1N7iPCO/usRCCoydMuZFn3b7F/oRZHSSX.7JfukiiCr8jfPM6', 'Manager Operasional', 'manager@ayamgeprek.com', 'manager', 1),
('staff', '$2y$10$SCU/1N7iPCO/usRCCoydMuZFn3b7F/oRZHSSX.7JfukiiCr8jfPM6', 'Staff Data Entry', 'staff@ayamgeprek.com', 'staff', 1);

-- ============================================
-- TEST CREDENTIALS (SUPER SIMPLE!)
-- ============================================
-- Username: admin    | Password: 1 | Role: admin
-- Username: manager  | Password: 1 | Role: manager
-- Username: staff    | Password: 1 | Role: staff
-- ============================================
