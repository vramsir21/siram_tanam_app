SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

CREATE DATABASE IF NOT EXISTS `siram_tanaman_app`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `siram_tanaman_app`;

DROP TABLE IF EXISTS `tb_sistem_waktu`;
DROP TABLE IF EXISTS `tb_area_tanaman`;
DROP TABLE IF EXISTS `tb_tanaman`;
DROP TABLE IF EXISTS `tb_alat`;
DROP TABLE IF EXISTS `tb_user`;

CREATE TABLE `tb_user` (
  `id_user` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_pengguna` varchar(100) NOT NULL,
  `no_hp` varchar(25) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(10) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uniq_tb_user_email` (`email`),
  KEY `idx_tb_user_deleted` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_alat` (
  `id_alat` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `nama_alat` varchar(100) NOT NULL,
  `kode_alat` varchar(50) NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'nonaktif',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(10) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id_alat`),
  KEY `idx_tb_alat_user_deleted` (`user_id`, `deleted_at`),
  CONSTRAINT `fk_tb_alat_user` FOREIGN KEY (`user_id`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_tanaman` (
  `id_tanaman` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `nama_tanaman` varchar(120) NOT NULL,
  `jenis` varchar(80) NOT NULL,
  `lokasi` varchar(120) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(10) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id_tanaman`),
  KEY `idx_tb_tanaman_user_deleted` (`user_id`, `deleted_at`),
  CONSTRAINT `fk_tb_tanaman_user` FOREIGN KEY (`user_id`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_area_tanaman` (
  `id_area` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `nama_area` varchar(120) NOT NULL,
  `id_tanaman` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(10) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id_area`),
  KEY `idx_tb_area_user_deleted` (`user_id`, `deleted_at`),
  KEY `idx_tb_area_tanaman` (`id_tanaman`),
  CONSTRAINT `fk_tb_area_user` FOREIGN KEY (`user_id`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `fk_tb_area_tanaman` FOREIGN KEY (`id_tanaman`) REFERENCES `tb_tanaman` (`id_tanaman`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_sistem_waktu` (
  `id_jadwal` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `golongan` enum('tanaman','area') NOT NULL,
  `target_id` int(10) UNSIGNED NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `hari` varchar(100) NOT NULL,
  `mode` enum('otomatis','manual') NOT NULL DEFAULT 'otomatis',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(10) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id_jadwal`),
  KEY `idx_tb_sistem_waktu_user_deleted` (`user_id`, `deleted_at`),
  KEY `idx_tb_sistem_waktu_target` (`golongan`, `target_id`),
  CONSTRAINT `fk_tb_sistem_waktu_user` FOREIGN KEY (`user_id`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tb_user` (`id_user`, `nama_pengguna`, `no_hp`, `email`, `password`, `role`, `created_at`, `created_by`) VALUES
(1, 'Demo Smart Siram', '081234567890', 'demo@smartsiram.local', '$2y$10$QSMHVC7RVGyRi3Wwq93B8.vEziG.acKkgD9aGeoE3zhCitbgX6uBG', 'user', NOW(), 1);

INSERT INTO `tb_alat` (`id_alat`, `user_id`, `nama_alat`, `kode_alat`, `status`, `created_at`, `created_by`) VALUES
(1, 1, 'Pompa Taman Depan', 'ESP32-TD01', 'aktif', NOW(), 1),
(2, 1, 'Pompa Greenhouse', 'ESP32-GH02', 'nonaktif', NOW(), 1);

INSERT INTO `tb_tanaman` (`id_tanaman`, `user_id`, `nama_tanaman`, `jenis`, `lokasi`, `created_at`, `created_by`) VALUES
(1, 1, 'Cabai Rawit', 'Sayuran', 'Halaman Depan', NOW(), 1),
(2, 1, 'Tomat Cherry', 'Buah', 'Greenhouse', NOW(), 1),
(3, 1, 'Monstera Deliciosa', 'Tanaman Hias', 'Teras Samping', NOW(), 1);

INSERT INTO `tb_area_tanaman` (`id_area`, `user_id`, `nama_area`, `id_tanaman`, `created_at`, `created_by`) VALUES
(1, 1, 'Bedengan Timur', 1, NOW(), 1),
(2, 1, 'Rak Hidroponik A', 2, NOW(), 1);

INSERT INTO `tb_sistem_waktu` (`id_jadwal`, `user_id`, `golongan`, `target_id`, `jam_mulai`, `jam_selesai`, `hari`, `mode`, `status`, `created_at`, `created_by`) VALUES
(1, 1, 'tanaman', 1, '06:30:00', '06:45:00', 'Setiap Hari', 'otomatis', 'aktif', NOW(), 1),
(2, 1, 'tanaman', 3, '17:00:00', '17:15:00', 'Senin, Rabu, Jumat', 'manual', 'aktif', NOW(), 1),
(3, 1, 'area', 1, '07:00:00', '07:20:00', 'Setiap Hari', 'otomatis', 'aktif', NOW(), 1);

COMMIT;
