-- Modul training HSEO (database: web_training). Jalankan setelah gakeslab.sql.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `tab_training_kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `slug_kategori` varchar(120) NOT NULL,
  `deskripsi_kategori` text,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `uk_slug_kategori` (`slug_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tab_training` (
  `id_training` int(11) NOT NULL AUTO_INCREMENT,
  `id_kategori` int(11) NOT NULL,
  `judul_training` varchar(200) NOT NULL,
  `slug_training` varchar(220) NOT NULL,
  `ringkasan` varchar(300) DEFAULT NULL,
  `deskripsi` text,
  `tujuan` text,
  `materi` text,
  `persyaratan` text,
  `fasilitas` text,
  `durasi` varchar(50) DEFAULT NULL,
  `metode` enum('offline','online','hybrid') NOT NULL DEFAULT 'offline',
  `sertifikasi` varchar(100) NOT NULL DEFAULT 'Kemnaker RI',
  `harga` varchar(100) DEFAULT NULL,
  `gambar` varchar(150) DEFAULT NULL,
  `unggulan` tinyint(1) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_training`),
  UNIQUE KEY `uk_slug_training` (`slug_training`),
  KEY `idx_training_kategori` (`id_kategori`),
  CONSTRAINT `fk_training_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `tab_training_kategori` (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tab_training_jadwal` (
  `id_jadwal` int(11) NOT NULL AUTO_INCREMENT,
  `id_training` int(11) NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date DEFAULT NULL,
  `lokasi` varchar(150) DEFAULT NULL,
  `kuota` int(11) DEFAULT NULL,
  `status` enum('buka','penuh','selesai') NOT NULL DEFAULT 'buka',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jadwal`),
  KEY `idx_jadwal_training` (`id_training`),
  CONSTRAINT `fk_jadwal_training` FOREIGN KEY (`id_training`) REFERENCES `tab_training` (`id_training`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tab_training_faq` (
  `id_faq` int(11) NOT NULL AUTO_INCREMENT,
  `id_training` int(11) NOT NULL,
  `pertanyaan` varchar(255) NOT NULL,
  `jawaban` text NOT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_faq`),
  KEY `idx_faq_training` (`id_training`),
  CONSTRAINT `fk_faq_training` FOREIGN KEY (`id_training`) REFERENCES `tab_training` (`id_training`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Meta halaman (dibaca Setting_model::getMetaData('<nama>') => tab_<nama>_page)
CREATE TABLE IF NOT EXISTS `tab_training_page` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(300) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tab_jadwal_page` LIKE `tab_training_page`;

INSERT INTO `tab_training_page` (`title`, `meta_keyword`, `meta_desc`) VALUES
('HSEO - Daftar Pelatihan K3', 'pelatihan K3, sertifikasi Kemnaker, HSEO', 'Daftar pelatihan K3 bersertifikat Kemnaker RI dari HSEO.');
INSERT INTO `tab_jadwal_page` (`title`, `meta_keyword`, `meta_desc`) VALUES
('HSEO - Jadwal Pelatihan', 'jadwal pelatihan K3, HSEO', 'Jadwal pelatihan K3 terdekat dari HSEO.');

-- Profil perusahaan (dari Company Profile HSEO)
UPDATE `tab_konfig` SET
  `nama_web` = 'HSEO',
  `tag_web` = 'Health, Safety, and Environmental Organizer',
  `deskripsi_web` = 'Mitra Sehat Pekerja Indonesia. PJK3 resmi Kemnaker RI by PT. Cakra Mitra Sentosa.'
WHERE `id_konfig` = 1;

UPDATE `tab_home_page` SET `title` = 'HSEO - Pelatihan K3 Bersertifikat Kemnaker RI',
  `meta_keyword` = 'HSEO, pelatihan K3, PJK3, Kemnaker RI',
  `meta_desc` = 'HSEO (Health, Safety, and Environmental Organizer) - PJK3 resmi Kemnaker RI.' WHERE `id` = 1;
UPDATE `tab_about_page` SET `title` = 'HSEO - Tentang Kami',
  `meta_keyword` = 'HSEO, PT Cakra Mitra Sentosa, PJK3',
  `meta_desc` = 'Tentang HSEO, penyedia jasa K3 (PJK3) resmi Kemnaker RI.',
  `title_sec` = 'Mitra Sehat Pekerja Indonesia',
  `detail_about` = 'HSEO (Health, Safety, and Environmental Organizer) adalah perusahaan yang bergerak di bidang Jasa Keselamatan dan Kesehatan Kerja (PJK3) dengan penunjukan resmi dari Kementerian Ketenagakerjaan RI. Kami fokus menyediakan pelatihan dan pembinaan K3 untuk mendukung lingkungan kerja yang aman dan sehat.',
  `visi` = 'Menjadi penyedia layanan pelatihan dan pembinaan K3 terdepan yang mendukung peningkatan kompetensi tenaga kerja Indonesia.',
  `misi` = 'Menyediakan pelatihan K3 berkualitas dan sesuai regulasi. Meningkatkan kesadaran dan kemampuan pekerja dalam mencegah risiko kerja. Mendukung pencapaian zero accident di tempat kerja.'
WHERE `id` = 1;
UPDATE `tab_kontak_page` SET `title` = 'HSEO - Kontak', `meta_keyword` = 'HSEO, kontak', `meta_desc` = 'Hubungi HSEO untuk informasi pelatihan K3.' WHERE `id` = 1;

-- Kategori
INSERT INTO `tab_training_kategori` (`nama_kategori`, `slug_kategori`, `deskripsi_kategori`, `urutan`) VALUES
('K3 Umum', 'k3-umum', 'Pelatihan K3 umum, SMK3, dan lingkungan kerja.', 1),
('K3 Kimia', 'k3-kimia', 'Pelatihan K3 bahan kimia berbahaya.', 2),
('K3 Listrik', 'k3-listrik', 'Pelatihan K3 instalasi dan pekerjaan listrik.', 3),
('K3 Ruang Terbatas', 'k3-ruang-terbatas', 'Pelatihan pekerjaan di ruang terbatas.', 4),
('Penanggulangan Kebakaran', 'penanggulangan-kebakaran', 'Pelatihan petugas penanggulangan kebakaran.', 5),
('Kesehatan Kerja', 'kesehatan-kerja', 'Pelatihan dan layanan kesehatan kerja.', 6);

-- 18 layanan pelatihan Kemnaker RI (detail menunggu data)
INSERT INTO `tab_training` (`id_kategori`, `judul_training`, `slug_training`, `ringkasan`, `unggulan`, `urutan`)
SELECT k.`id_kategori`, t.`judul`, t.`slug`, CONCAT('Pelatihan ', t.`judul`, ' bersertifikat Kemnaker RI.'), t.`unggulan`, t.`urutan`
FROM (
  SELECT 'k3-umum' AS kat, 'Ahli K3 Umum' AS judul, 'ahli-k3-umum' AS slug, 1 AS unggulan, 1 AS urutan UNION ALL
  SELECT 'k3-umum', 'Auditor SMK3', 'auditor-smk3', 0, 2 UNION ALL
  SELECT 'k3-umum', 'K3 Lingkungan Kerja', 'k3-lingkungan-kerja', 0, 3 UNION ALL
  SELECT 'k3-kimia', 'Ahli K3 Kimia', 'ahli-k3-kimia', 0, 4 UNION ALL
  SELECT 'k3-kimia', 'Petugas K3 Kimia', 'petugas-k3-kimia', 0, 5 UNION ALL
  SELECT 'k3-listrik', 'Ahli K3 Listrik', 'ahli-k3-listrik', 1, 6 UNION ALL
  SELECT 'k3-listrik', 'Teknisi K3 Listrik', 'teknisi-k3-listrik', 0, 7 UNION ALL
  SELECT 'k3-ruang-terbatas', 'Teknisi K3 Ruang Terbatas', 'teknisi-k3-ruang-terbatas', 0, 8 UNION ALL
  SELECT 'k3-ruang-terbatas', 'Petugas K3 Penyelamat Ruang Terbatas', 'petugas-k3-penyelamat-ruang-terbatas', 0, 9 UNION ALL
  SELECT 'k3-ruang-terbatas', 'Teknisi Deteksi Gas Ruang Terbatas', 'teknisi-deteksi-gas-ruang-terbatas', 0, 10 UNION ALL
  SELECT 'penanggulangan-kebakaran', 'Kebakaran Kelas D', 'kebakaran-kelas-d', 1, 11 UNION ALL
  SELECT 'penanggulangan-kebakaran', 'Kebakaran Kelas C', 'kebakaran-kelas-c', 0, 12 UNION ALL
  SELECT 'kesehatan-kerja', 'Petugas P3K', 'petugas-p3k', 1, 13 UNION ALL
  SELECT 'kesehatan-kerja', 'Hiperkes Perawat', 'hiperkes-perawat', 0, 14 UNION ALL
  SELECT 'kesehatan-kerja', 'Hiperkes Dokter', 'hiperkes-dokter', 0, 15 UNION ALL
  SELECT 'kesehatan-kerja', 'K3 Rumah Sakit', 'k3-rumah-sakit', 0, 16 UNION ALL
  SELECT 'kesehatan-kerja', 'Medical Check Up', 'medical-check-up', 0, 17 UNION ALL
  SELECT 'kesehatan-kerja', 'Audio & Spiro', 'audio-spiro', 0, 18
) t
JOIN `tab_training_kategori` k ON k.`slug_kategori` = t.`kat`;
