-- --------------------------------------------------------
-- Host:                         localhost
-- Server version:               5.7.24 - MySQL Community Server (GPL)
-- Server OS:                    Win32
-- HeidiSQL Version:             10.2.0.5599
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;


-- Dumping database structure for db_guest_house
CREATE DATABASE IF NOT EXISTS `db_guest_house` /*!40100 DEFAULT CHARACTER SET utf8mb4 */;
USE `db_guest_house`;

-- Dumping structure for table db_guest_house.kamar
CREATE TABLE IF NOT EXISTS `kamar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipe_kamar_id` int(11) DEFAULT NULL,
  `nama_kamar` varchar(100) NOT NULL,
  `tipe_kamar` varchar(100) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `fasilitas` text,
  `status` varchar(30) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_kamar_tipe` (`tipe_kamar_id`),
  CONSTRAINT `fk_kamar_tipe` FOREIGN KEY (`tipe_kamar_id`) REFERENCES `tipe_kamar` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table db_guest_house.kamar: ~8 rows (approximately)
/*!40000 ALTER TABLE `kamar` DISABLE KEYS */;
INSERT INTO `kamar` (`id`, `tipe_kamar_id`, `nama_kamar`, `tipe_kamar`, `harga`, `fasilitas`, `status`, `foto`) VALUES
	(2, 3, 'Kamar 101', 'Standard Room', 250000.00, 'AC, Wi-Fi, Double Bed, Kamar Mandi Pribadi, Lemari Pakaian', 'Tersedia', 'standard_room.png'),
	(3, 1, 'Kamar 201', 'Deluxe Room', 350000.00, 'AC, Wi-Fi, King Bed, Smart TV, Kamar Mandi Pribadi, Air Panas, Lemari Pakaian, Area Duduk', 'Tersedia', 'deluxe_room.png'),
	(4, 2, 'Kamar 301', 'Family Room', 500000.00, 'AC, Wi-Fi, 1 Double Bed, 2 Single Bed, Smart TV, Kamar Mandi Pribadi, Air Panas, Lemari Pakaian, Area Duduk', 'Tersedia', 'family_room.png'),
	(6, 3, 'Kamar 102', '', 0.00, NULL, 'Tersedia', NULL),
	(7, 3, 'Kamar 103', '', 0.00, NULL, 'Terisi', NULL),
	(8, 1, 'Kamar 202', '', 0.00, NULL, 'Tersedia', NULL),
	(9, 1, 'Kamar 203', '', 0.00, NULL, 'Tersedia', NULL),
	(10, 2, 'Kamar 302', '', 0.00, NULL, 'Tersedia', NULL),
	(11, 2, 'Kamar 303', '', 0.00, NULL, 'Tersedia', NULL);
/*!40000 ALTER TABLE `kamar` ENABLE KEYS */;

-- Dumping structure for table db_guest_house.kamar_foto
CREATE TABLE IF NOT EXISTS `kamar_foto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipe_kamar_id` int(11) DEFAULT NULL,
  `kamar_id` int(11) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `urutan` int(11) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_kamar_id` (`kamar_id`),
  KEY `fk_foto_tipe` (`tipe_kamar_id`),
  CONSTRAINT `fk_foto_tipe` FOREIGN KEY (`tipe_kamar_id`) REFERENCES `tipe_kamar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_kamar_foto` FOREIGN KEY (`kamar_id`) REFERENCES `kamar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table db_guest_house.kamar_foto: ~0 rows (approximately)
/*!40000 ALTER TABLE `kamar_foto` DISABLE KEYS */;
/*!40000 ALTER TABLE `kamar_foto` ENABLE KEYS */;

-- Dumping structure for table db_guest_house.menus
CREATE TABLE IF NOT EXISTS `menus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(50) NOT NULL,
  `url` varchar(50) NOT NULL,
  `icon` varchar(50) NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table db_guest_house.menus: ~9 rows (approximately)
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` (`id`, `title`, `url`, `icon`, `is_active`) VALUES
	(1, 'Dashboard', 'dashboard', 'ni ni-spaceship', 1),
	(2, 'Manajemen Role', 'roles', 'ni ni-lock-circle-open', 1),
	(3, 'Manajemen User', 'users', 'ni ni-single-02', 1),
	(4, 'Unit Kamar', 'kamar', 'ni ni-building', 1),
	(5, 'Data Tamu', 'tamu', 'ni ni-single-02', 1),
	(6, 'Reservasi', 'reservasi', 'ni ni-calendar-grid-58', 1),
	(7, 'Pembayaran', 'pembayaran', 'ni ni-credit-card', 1),
	(8, 'Laporan', 'laporan', 'ni ni-chart-bar-32', 1),
	(9, 'Profil Saya', 'profile', 'ni ni-circle-08', 1),
	(10, 'Tipe Kamar', 'tipe_kamar', 'ni ni-collection', 1);
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;

-- Dumping structure for table db_guest_house.pembayaran
CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reservasi_id` int(11) NOT NULL,
  `tanggal_pembayaran` date DEFAULT NULL,
  `jumlah_pembayaran` decimal(12,2) NOT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status_pembayaran` varchar(30) NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pembayaran_reservasi` (`reservasi_id`),
  CONSTRAINT `fk_pembayaran_reservasi` FOREIGN KEY (`reservasi_id`) REFERENCES `reservasi` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table db_guest_house.pembayaran: ~5 rows (approximately)
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` (`id`, `reservasi_id`, `tanggal_pembayaran`, `jumlah_pembayaran`, `metode_pembayaran`, `status_pembayaran`, `bukti_pembayaran`) VALUES
	(3, 5, '2026-12-26', 1050000.00, 'Transfer Bank', 'Berhasil', NULL),
	(4, 7, '2026-12-26', 250000.00, 'Transfer Bank', 'Berhasil', NULL),
	(6, 10, '2026-12-26', 500000.00, 'Transfer Bank', 'Berhasil', NULL),
	(7, 12, '2026-12-27', 2000000.00, 'Transfer Bank', 'Berhasil', NULL),
	(8, 13, '2026-12-27', 500000.00, 'Transfer Bank', 'Berhasil', NULL),
	(9, 14, '2026-12-27', 350000.00, 'Transfer Bank', 'Menunggu verifikasi', NULL);
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;

-- Dumping structure for table db_guest_house.reservasi
CREATE TABLE IF NOT EXISTS `reservasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_reservasi` varchar(20) DEFAULT NULL,
  `tamu_id` int(11) NOT NULL,
  `kamar_id` int(11) DEFAULT NULL,
  `tipe_kamar_id` int(11) DEFAULT NULL,
  `jumlah_kamar` int(11) NOT NULL DEFAULT '1',
  `tanggal_checkin` date NOT NULL,
  `tanggal_checkout` date NOT NULL,
  `jumlah_tamu` int(11) NOT NULL,
  `status_reservasi` varchar(30) NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_reservasi` (`kode_reservasi`),
  KEY `fk_reservasi_tamu` (`tamu_id`),
  KEY `fk_reservasi_kamar` (`kamar_id`),
  KEY `fk_reservasi_tipe` (`tipe_kamar_id`),
  CONSTRAINT `fk_reservasi_kamar` FOREIGN KEY (`kamar_id`) REFERENCES `kamar` (`id`),
  CONSTRAINT `fk_reservasi_tamu` FOREIGN KEY (`tamu_id`) REFERENCES `tamu` (`id`),
  CONSTRAINT `fk_reservasi_tipe` FOREIGN KEY (`tipe_kamar_id`) REFERENCES `tipe_kamar` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table db_guest_house.reservasi: ~6 rows (approximately)
/*!40000 ALTER TABLE `reservasi` DISABLE KEYS */;
INSERT INTO `reservasi` (`id`, `kode_reservasi`, `tamu_id`, `kamar_id`, `tipe_kamar_id`, `jumlah_kamar`, `tanggal_checkin`, `tanggal_checkout`, `jumlah_tamu`, `status_reservasi`, `total_harga`) VALUES
	(5, NULL, 7, NULL, 1, 1, '2026-12-26', '2026-12-29', 2, 'Ditolak', 1050000.00),
	(7, NULL, 8, NULL, 3, 1, '2026-12-28', '2026-12-29', 1, 'Dibatalkan', 250000.00),
	(10, NULL, 11, NULL, 3, 1, '2026-12-26', '2026-12-28', 2, 'Selesai', 500000.00),
	(12, NULL, 12, NULL, 2, 1, '2026-12-27', '2026-12-31', 3, 'Selesai', 2000000.00),
	(13, 'PKG-202612-000013', 13, NULL, 3, 1, '2026-12-29', '2026-12-31', 1, 'Check-in', 500000.00),
	(14, 'PKG-202612-000014', 15, NULL, 1, 1, '2026-12-27', '2026-12-28', 1, 'Menunggu verifikasi', 350000.00);
/*!40000 ALTER TABLE `reservasi` ENABLE KEYS */;

-- Dumping structure for table db_guest_house.reservasi_kamar
CREATE TABLE IF NOT EXISTS `reservasi_kamar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reservasi_id` int(11) NOT NULL,
  `kamar_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unik_reservasi_kamar` (`reservasi_id`,`kamar_id`),
  KEY `fk_rk_kamar` (`kamar_id`),
  CONSTRAINT `fk_rk_kamar` FOREIGN KEY (`kamar_id`) REFERENCES `kamar` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_rk_reservasi` FOREIGN KEY (`reservasi_id`) REFERENCES `reservasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table db_guest_house.reservasi_kamar: ~3 rows (approximately)
/*!40000 ALTER TABLE `reservasi_kamar` DISABLE KEYS */;
INSERT INTO `reservasi_kamar` (`id`, `reservasi_id`, `kamar_id`) VALUES
	(11, 10, 2),
	(14, 12, 4),
	(15, 13, 7);
/*!40000 ALTER TABLE `reservasi_kamar` ENABLE KEYS */;

-- Dumping structure for table db_guest_house.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table db_guest_house.roles: ~3 rows (approximately)
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` (`id`, `role_name`) VALUES
	(1, 'Administrator'),
	(2, 'Owner'),
	(3, 'Staff');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;

-- Dumping structure for table db_guest_house.role_access_menu
CREATE TABLE IF NOT EXISTS `role_access_menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table db_guest_house.role_access_menu: ~21 rows (approximately)
/*!40000 ALTER TABLE `role_access_menu` DISABLE KEYS */;
INSERT INTO `role_access_menu` (`id`, `role_id`, `menu_id`) VALUES
	(1, 1, 1),
	(2, 1, 2),
	(3, 1, 3),
	(4, 1, 4),
	(5, 1, 5),
	(6, 1, 6),
	(7, 1, 7),
	(8, 1, 8),
	(9, 1, 9),
	(16, 2, 1),
	(17, 2, 4),
	(18, 2, 5),
	(19, 2, 6),
	(20, 2, 7),
	(21, 2, 8),
	(22, 2, 9),
	(23, 3, 1),
	(24, 3, 5),
	(25, 3, 6),
	(26, 3, 7),
	(27, 3, 9),
	(28, 1, 10),
	(29, 2, 10);
/*!40000 ALTER TABLE `role_access_menu` ENABLE KEYS */;

-- Dumping structure for table db_guest_house.tamu
CREATE TABLE IF NOT EXISTS `tamu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_tamu` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `alamat` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table db_guest_house.tamu: ~5 rows (approximately)
/*!40000 ALTER TABLE `tamu` DISABLE KEYS */;
INSERT INTO `tamu` (`id`, `nama_tamu`, `email`, `no_telepon`, `alamat`) VALUES
	(7, 'Tamu Demo 1', 'tamu1@example.com', '080000000001', 'Alamat Demo'),
	(8, 'Tamu Demo 2', 'tamu2@example.com', '080000000002', 'Alamat Demo'),
	(11, 'Tamu Demo 3', 'tamu3@example.com', '080000000003', 'Alamat Demo'),
	(12, 'Tamu Demo 4', 'tamu4@example.com', '080000000004', 'Alamat Demo'),
	(13, 'Tamu Demo 5', 'tamu5@example.com', '080000000005', 'Alamat Demo'),
	(15, 'Tamu Demo 6', 'tamu6@example.com', '080000000006', 'Alamat Demo');
/*!40000 ALTER TABLE `tamu` ENABLE KEYS */;

-- Dumping structure for table db_guest_house.tipe_kamar
CREATE TABLE IF NOT EXISTS `tipe_kamar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_tipe` varchar(100) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `fasilitas` text,
  `deskripsi` text,
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nama_tipe` (`nama_tipe`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table db_guest_house.tipe_kamar: ~3 rows (approximately)
/*!40000 ALTER TABLE `tipe_kamar` DISABLE KEYS */;
INSERT INTO `tipe_kamar` (`id`, `nama_tipe`, `harga`, `fasilitas`, `deskripsi`, `foto`) VALUES
	(1, 'Deluxe Room', 350000.00, 'AC, Wi-Fi, King Bed, Smart TV, Kamar Mandi Pribadi, Air Panas, Lemari Pakaian, Area Duduk', NULL, 'deluxe_room.png'),
	(2, 'Family Room', 500000.00, 'AC, Wi-Fi, 1 Double Bed, 2 Single Bed, Smart TV, Kamar Mandi Pribadi, Air Panas, Lemari Pakaian, Area Duduk', NULL, 'family_room.png'),
	(3, 'Standard Room', 250000.00, 'AC, Wi-Fi, Double Bed, Kamar Mandi Pribadi, Lemari Pakaian', NULL, 'standard_room.png');
/*!40000 ALTER TABLE `tipe_kamar` ENABLE KEYS */;

-- Dumping structure for table db_guest_house.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table db_guest_house.users: ~3 rows (approximately)
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role_id`, `is_active`) VALUES
	(1, 'Administrator Guest House', 'admin@guesthouse.com', '$2y$10$D7FNxv9fo/MsVnqLjlgb/e9XCXQ05JOlFJ9o2WymQyJ6GmgjFfvH2', 1, 1),
	(3, 'Staff Operasional', 'staff@guesthouse.com', '$2y$10$BNLiPD1ze5P983i4vk/7CeczqrEMyHCFZZUM9uDm5/O2ikp8SuHFC', 3, 1),
	(4, 'Owner Guest House', 'owner@guesthouse.com', '$2y$10$R6Qgpgn17RKW6MLqb34JxOx5VO9eFoa29Jzjs1ATSYU1n59y.EJI.', 2, 1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
