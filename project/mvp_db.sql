-- Database: mvp_kandidat_db
CREATE DATABASE IF NOT EXISTS `mvp_kandidat_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mvp_kandidat_db`;

DROP TABLE IF EXISTS `jadwal_interview`;
DROP TABLE IF EXISTS `kandidat`;

CREATE TABLE `kandidat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `domisili` varchar(100) NOT NULL,
  `skorTes` int(11) NOT NULL DEFAULT 0,
  `pengalamanTahun` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kandidat` (`id`, `nama`, `posisi`, `domisili`, `skorTes`, `pengalamanTahun`) VALUES
(1, 'Raka Pratama', 'Backend Developer', 'Bandung', 92, 3),
(2, 'Sinta Maharani', 'UI/UX Designer', 'Jakarta', 88, 2),
(3, 'Dimas Nugroho', 'Data Analyst', 'Yogyakarta', 85, 1),
(4, 'Nadia Kusuma', 'Frontend Developer', 'Surabaya', 90, 2),
(5, 'Bagas Setiawan', 'QA Engineer', 'Bandung', 81, 1);

CREATE TABLE `jadwal_interview` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kandidat_id` int(11) NOT NULL,
  `tahap` varchar(100) NOT NULL,
  `pewawancara` varchar(100) NOT NULL,
  `tanggalInterview` datetime NOT NULL,
  `metode` enum('Online','Offline') NOT NULL DEFAULT 'Online',
  `lokasiAtauLink` varchar(150) NOT NULL,
  `statusHasil` enum('Terjadwal','Lulus','Tidak Lulus') NOT NULL DEFAULT 'Terjadwal',
  PRIMARY KEY (`id`),
  KEY `idx_jadwal_kandidat` (`kandidat_id`),
  CONSTRAINT `fk_jadwal_kandidat` FOREIGN KEY (`kandidat_id`) REFERENCES `kandidat` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `jadwal_interview` (`id`, `kandidat_id`, `tahap`, `pewawancara`, `tanggalInterview`, `metode`, `lokasiAtauLink`, `statusHasil`) VALUES
(1, 1, 'Technical Interview', 'Budi Santoso (Lead Backend)', '2026-12-01 10:00:00', 'Online', 'Google Meet - meet.google.com/abc-defg-hij', 'Lulus'),
(2, 4, 'Technical Interview', 'Rina Wijaya (Senior Frontend)', '2026-12-02 13:30:00', 'Online', 'Zoom Meeting ID: 842-1190-3321', 'Terjadwal'),
(3, 2, 'Portfolio Review', 'Andi Pratama (Head of Design)', '2026-12-03 09:30:00', 'Offline', 'Ruang Rapat Lt. 3 - Kantor Pusat Jakarta', 'Terjadwal'),
(4, 3, 'HR Screening', 'Dewi Lestari (HR Specialist)', '2026-11-25 14:00:00', 'Online', 'Google Meet - meet.google.com/xyz-uvwx-rst', 'Tidak Lulus');
