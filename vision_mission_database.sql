-- Database untuk Visi Misi
-- Tambahkan script ini ke database Anda

-- Tabel untuk menyimpan visi dan misi
CREATE TABLE IF NOT EXISTS `vision_mission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` enum('vision','mission') NOT NULL DEFAULT 'vision',
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `order_by` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contoh data untuk testing (opsional)
INSERT INTO `vision_mission` (`type`, `title`, `description`, `icon`, `order_by`) VALUES
('vision', 'Menjadi Pemimpin Industri', 'Kami berkomitmen untuk menjadi pemimpin dalam industri dengan inovasi berkelanjutan dan layanan terbaik.', 'fas fa-eye', 1),
('vision', 'Kesuksesan Bersama', 'Membawa kesuksesan bagi semua stakeholder melalui kolaborasi yang kuat dan sinergi yang efektif.', 'fas fa-handshake', 2),
('mission', 'Memberikan Solusi Terbaik', 'Menyediakan solusi bisnis yang inovatif dan terpercaya untuk memenuhi kebutuhan klien kami.', 'fas fa-lightbulb', 1),
('mission', 'Meningkatkan Kualitas', 'Terus meningkatkan kualitas produk dan layanan melalui riset dan pengembangan berkelanjutan.', 'fas fa-chart-line', 2),
('mission', 'Kepuasan Pelanggan', 'Memastikan kepuasan dan kepercayaan pelanggan adalah prioritas utama kami.', 'fas fa-smile', 3);
