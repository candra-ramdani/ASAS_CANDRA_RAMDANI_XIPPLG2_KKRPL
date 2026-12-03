-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db__jurusan
CREATE DATABASE IF NOT EXISTS `db__jurusan` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db__jurusan`;

-- Dumping structure for table db__jurusan.tbl_guru
CREATE TABLE IF NOT EXISTS `tbl_guru` (
  `id_guru` int NOT NULL AUTO_INCREMENT,
  `nip` varchar(30) NOT NULL,
  `foto` varchar(30) DEFAULT NULL,
  `nama_guru` varchar(100) NOT NULL,
  `id_mapel` int NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` text,
  PRIMARY KEY (`id_guru`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db__jurusan.tbl_guru: ~5 rows (approximately)
INSERT INTO `tbl_guru` (`id_guru`, `nip`, `foto`, `nama_guru`, `id_mapel`, `jenis_kelamin`, `alamat`) VALUES
	(1, '197805122005011001', 'agus.jpg', 'Agus Setiawan', 1, 'L', 'Kota Tasikmalaya'),
	(2, '198203152008012002', 'rina.jpg', 'Rina Marlina', 2, 'P', 'Kota Ciamis'),
	(3, '197912202006011003', 'dedi.jpg', 'Dedi Kurniawan', 3, 'L', 'Kota Garut'),
	(4, '198506102010012004', 'fitri.jpg', 'Fitri Handayani', 4, 'P', 'Kota Bandung'),
	(5, '198110252007011005', 'yudi.jpg', 'Yudi Firmansyah', 5, 'L', 'Kota Tasikmalaya');

-- Dumping structure for table db__jurusan.tbl_mapel
CREATE TABLE IF NOT EXISTS `tbl_mapel` (
  `id_mapel` int NOT NULL AUTO_INCREMENT,
  `nama_mapel` varchar(100) NOT NULL,
  `keterangan` text,
  PRIMARY KEY (`id_mapel`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db__jurusan.tbl_mapel: ~5 rows (approximately)
INSERT INTO `tbl_mapel` (`id_mapel`, `nama_mapel`, `keterangan`) VALUES
	(1, 'Pemrograman Dasar', 'Dasar pemrograman'),
	(2, 'Pemrograman Web', 'Pembuatan website'),
	(3, 'Sistem Komputer', 'Mempelajari sistem komputer'),
	(4, 'Basis Data', 'Pengelolaan database'),
	(5, 'Desain Grafis', 'Desain visual digital');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
