-- Inisialisasi Tabel Absensi Sosialisasi Kepegawaian

CREATE TABLE IF NOT EXISTS `tb_absensi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nip` VARCHAR(255) NOT NULL,
  `nama_pegawai` VARCHAR(255) NOT NULL,
  `nomenklatur_jabatan` VARCHAR(255) DEFAULT NULL,
  `nomenklatur_pada` VARCHAR(255) DEFAULT NULL,
  `nama_unor` TEXT DEFAULT NULL,
  `peran` VARCHAR(100) NOT NULL,
  `sudah_download` TINYINT(1) DEFAULT 0,
  `waktu_absen` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
