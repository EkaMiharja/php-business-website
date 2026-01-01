-- Database untuk Event/Berita
-- Tambahkan script ini ke database Anda

-- Tabel untuk menyimpan event/berita
CREATE TABLE IF NOT EXISTS `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `posted_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contoh data untuk testing (opsional)
INSERT INTO `events` (`title`, `content`, `image_url`, `posted_date`) VALUES
('Grand Opening Event', 'Kami dengan senang hati mengumumkan pembukaan kantor cabang baru kami di Jakarta Selatan. Event ini akan dihadiri oleh para stakeholder dan mitra bisnis kami.', 'event1.jpg', '2026-01-15 10:00:00'),
('Annual Meeting 2026', 'Rapat tahunan perusahaan akan diadakan pada bulan Maret 2026. Seluruh karyawan dan manajemen diharapkan hadir untuk membahas strategi bisnis tahun ini.', 'event2.jpg', '2026-03-20 09:00:00'),
('Product Launch', 'Peluncuran produk terbaru kami yang inovatif. Event ini akan menampilkan demo produk dan sesi tanya jawab dengan tim pengembang.', 'event3.jpg', '2026-02-10 14:00:00');
