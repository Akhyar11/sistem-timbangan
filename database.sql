-- SQL Dump untuk Sistem Timbangan
-- Database: `teknonu1_sistem-timbangan`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `penimbang` (
  `penimbang_id` varchar(100) NOT NULL,
  `penimbang_nama` varchar(255) DEFAULT NULL,
  `penimbang_tgl_lahir` date DEFAULT NULL,
  `penimbang_jns_kelamin` varchar(50) DEFAULT NULL,
  `penimbang_tinggi` double DEFAULT NULL,
  `tinggi_is_active` enum('y','n') DEFAULT 'n',
  PRIMARY KEY (`penimbang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `user_login` (
  `login_id` varchar(100) NOT NULL,
  `login_nama` varchar(255) DEFAULT NULL,
  `login_password` varchar(255) DEFAULT NULL,
  `login_role` varchar(50) DEFAULT NULL,
  `id_penimbang` varchar(100) DEFAULT NULL,
  `nama_pengguna` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `timbangan` (
  `timbangan_id` varchar(100) NOT NULL,
  `timbangan_berat` double DEFAULT NULL,
  `timbangan_tinggi` double DEFAULT NULL,
  `timbangan_berat_ideal_bawah` double DEFAULT NULL,
  `timbangan_berat_ideal_atas` double DEFAULT NULL,
  `timbangan_imt` double DEFAULT NULL,
  `timbangan_keterangan` varchar(255) DEFAULT NULL,
  `timbangan_when_create` datetime DEFAULT NULL,
  `id_penimbang` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`timbangan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `timbangan_dup` (
  `timbangan_id` varchar(100) NOT NULL,
  `timbangan_berat` double DEFAULT NULL,
  `timbangan_tinggi` double DEFAULT NULL,
  `timbangan_berat_ideal_bawah` double DEFAULT NULL,
  `timbangan_berat_ideal_atas` double DEFAULT NULL,
  `timbangan_imt` double DEFAULT NULL,
  `timbangan_keterangan` varchar(255) DEFAULT NULL,
  `timbangan_when_create` datetime DEFAULT NULL,
  `id_penimbang` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`timbangan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `timbangan_dub` (
  `timbangan_id` varchar(100) NOT NULL,
  `timbangan_berat` double DEFAULT NULL,
  `timbangan_tinggi` double DEFAULT NULL,
  `timbangan_berat_ideal_bawah` double DEFAULT NULL,
  `timbangan_berat_ideal_atas` double DEFAULT NULL,
  `timbangan_imt` double DEFAULT NULL,
  `timbangan_keterangan` varchar(255) DEFAULT NULL,
  `timbangan_when_create` datetime DEFAULT NULL,
  `id_penimbang` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`timbangan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `bmi` (
  `bmi_id` varchar(100) NOT NULL,
  `bmi_nama` varchar(255) DEFAULT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `bmi_batas_bawah` double DEFAULT NULL,
  `bmi_batas_atas` double DEFAULT NULL,
  `timbangan_kondisi` varchar(255) DEFAULT NULL,
  `risiko` text DEFAULT NULL,
  `saran` text DEFAULT NULL,
  `kode` varchar(10) DEFAULT NULL,
  `urut` int(11) DEFAULT NULL,
  PRIMARY KEY (`bmi_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `conversation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `penimbang_id` varchar(100) DEFAULT NULL,
  `penimbang_message` text DEFAULT NULL,
  `ai_response` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tabel_approve` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `no_wa` varchar(255) DEFAULT NULL,
  `kode_pendaftaran` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
