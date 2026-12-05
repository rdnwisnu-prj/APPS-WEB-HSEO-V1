-- MySQL dump 10.13  Distrib 8.0.36, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: web_training
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.24.04.5

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `tab_about_page`
--

DROP TABLE IF EXISTS `tab_about_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_about_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  `title_sec` varchar(255) NOT NULL,
  `detail_about` text NOT NULL,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_about_page`
--

LOCK TABLES `tab_about_page` WRITE;
/*!40000 ALTER TABLE `tab_about_page` DISABLE KEYS */;
INSERT INTO `tab_about_page` VALUES (1,'Cakra Training Center - Tentang Kami','Cakra Training Center, PT Cakra Mitra Sentosa, PJK3','Tentang Cakra Training Center, penyedia jasa K3 (PJK3) resmi Kemnaker RI.','Mitra Sehat Pekerja Indonesia','Cakra Training Center (Health, Safety, and Environmental Organizer) adalah perusahaan yang bergerak di bidang Jasa Keselamatan dan Kesehatan Kerja (PJK3) dengan penunjukan resmi dari Kementerian Ketenagakerjaan RI. Kami fokus menyediakan pelatihan dan pembinaan K3 untuk mendukung lingkungan kerja yang aman dan sehat.','Menjadi penyedia layanan pelatihan dan pembinaan K3 terdepan yang mendukung peningkatan kompetensi tenaga kerja Indonesia.','Menyediakan pelatihan K3 berkualitas dan sesuai regulasi. Meningkatkan kesadaran dan kemampuan pekerja dalam mencegah risiko kerja. Mendukung pencapaian zero accident di tempat kerja.');
/*!40000 ALTER TABLE `tab_about_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_access`
--

DROP TABLE IF EXISTS `tab_access`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_access` (
  `id_access` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `menu_access` int NOT NULL,
  `submenu_access` int NOT NULL,
  `access` int NOT NULL,
  PRIMARY KEY (`id_access`)
) ENGINE=InnoDB AUTO_INCREMENT=1082 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_access`
--

LOCK TABLES `tab_access` WRITE;
/*!40000 ALTER TABLE `tab_access` DISABLE KEYS */;
INSERT INTO `tab_access` VALUES (1065,1,42,0,1),(1066,1,43,0,1),(1067,1,44,0,1),(1068,1,45,0,1),(1069,1,46,0,1),(1070,1,47,0,1),(1071,1,48,0,1),(1072,1,49,0,1),(1074,1,51,0,1),(1075,1,52,0,1),(1076,1,53,0,1),(1077,1,54,0,1),(1079,1,56,0,1),(1080,1,57,0,1),(1081,1,58,0,1);
/*!40000 ALTER TABLE `tab_access` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_agenda_detail`
--

DROP TABLE IF EXISTS `tab_agenda_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_agenda_detail` (
  `id_agenda` int NOT NULL AUTO_INCREMENT,
  `nama_agenda` varchar(255) NOT NULL,
  `tgl_agenda` date NOT NULL,
  `waktu_agenda` date NOT NULL,
  `lokasi_agenda` varchar(255) NOT NULL,
  `kontak_agenda` varchar(20) NOT NULL,
  `banner_agenda` varchar(255) NOT NULL,
  `desc_agenda` text NOT NULL,
  `is_active` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id_agenda`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_agenda_detail`
--

LOCK TABLES `tab_agenda_detail` WRITE;
/*!40000 ALTER TABLE `tab_agenda_detail` DISABLE KEYS */;
INSERT INTO `tab_agenda_detail` VALUES (1,'Business Matching Produsen-Peneliti & Komponen serta Produsen-Distributor','2024-08-09','2024-11-19','Hotel Marriot Yogyakarta','081389541567','1730646874_agenda1.jpeg','Business Matching \"Produsen – Peneliti & Komponen dan Produsen – Distributor\" yang akan dilakukan bersamaan dengan MUNAS VIII GAKESLAB Indonesia yang dilaksanakan pada: Tanggal : Rabu, 9 Agustus 2023 Tempat : Yogyakarta Marriot Hotel Pada Business Matching kali ini Produk yang di Matching-kan tidak ada pembatasan mengenai Jenis Produk yang dimiliki baik AKD, AKL, maupun Non Alkes (PKRT dan Suket) Kepada Bapak/Ibu Produsen bisa langsung mendaftarkan segera karena Kuota Terbatas untuk Acara Business Matching ini. Mari pastikan perusahaan Bapak/Ibu melakukan pendaftaran segera dengan cara scan QR Code yang terdapat pada Flyer diatas atau klik link pendaftaran berikut : bit.ly/PendaftaranMUNASVIIIGAKESLAB Jika Bapak/Ibu mengalami kendala silahkan menghubungi tim sekretariat GAKESLAB Indonesia, segera daftarkan perusahaan Bapak/Ibu karena kuota terbatas Kontak Person : 0813-8954-1567',0,'Gakeslab Jabar - Business Matching Produsen-Peneliti & Komponen serta Produsen-Distributor','Business Matching Produsen-Peneliti & Komponen serta Produsen-Distributor','Business Matching Produsen-Peneliti & Komponen serta Produsen-Distributor'),(2,'Pelatihan PJT CDAKB GAKESLAB Indonesia Prov Sulawesi Utara','2024-08-24','2024-08-24','SWISSBELL Hotel Manado Sulawesi Utara','081318618531','1730650594_WhatsApp-Image-2023-08-14-at-1_39_30-PM.jpeg','Pelatihan kompetensi PJT CDAKB yang akan di selenggarakan pada 24-25 Agustus 2023 secara luring/tatap muka di Swiss bell Hotel Manado. Program pelatihan ini diluncurkan oleh Kementerian Kesehatan Indonesia untuk menjamin serta menstandarisasi kompetensi PJT yang ada di perusahaan pemilik SDAK/IDAK. Pelatihan dibawakan langsung oleh Kementerian Kesehatan dan para narasumber kompeten lainnya. Mari pastikan perusahaan Bapak/Ibu melakukan pendaftaran segera dengan cara scan QR Code yang terdapat pada Flyer diatas atau klik link pendaftaran berikut : bit.ly/PendaftaranPJTCDAKBManadoAgustus Jika Bapak/Ibu mengalami kendala silahkan menghubungi tim sekretariat GAKESLAB Indonesia Provinsi Sulawesi Utara, segera daftarkan perusahaan Bapak/Ibu karena kuota terbatas hanya 30 Peserta. Kontak Person : Wakini - 081318618531',0,'Gakeslab Jabar - Pelatihan PJT CDAKB GAKESLAB Indonesia Prov Sulawesi Utara','Pelatihan PJT CDAKB GAKESLAB Indonesia Prov Sulawesi Utara','Pelatihan PJT CDAKB GAKESLAB Indonesia Prov Sulawesi Utara'),(3,'Munas VIII GAKESLAB Indonesia “GAKESLAB lndonesia Menyukseskan Transformasi Layanan Kesehatan Melalui Ketahanan dan Kemandirian Alkeslab Menuju lndonesia Emas 2045”','2023-08-09','2023-08-09','Yogyakarta Marriott Hotel','081315412920','1730651311_WhatsApp-Image-2023-07-22-at-00_15_44.jpeg','GAKESLAB Indonesia akan melaksanakan Musyawarah Nasional (MUNAS) VIII GAKESLAB Indonesia Tahun 2023 dengan tema “GAKESLAB lndonesia Menyukseskan Transformasi Layanan Kesehatan Melalui Ketahanan dan Kemandirian Alkeslab Menuju lndonesia Emas 2045” Musyawarah Nasional ini diikuti oleh beberapa rangkaian acara yang dapat diikuti oleh Seluruh Anggota GAKESLAB, seperti : - Diskusi panel - Sidang MUNAS VIII* Serta Rangkaian kegiatan lainnya yang dapat diikuti oleh Anggota GAKESLAB dan Non Anggota GAKESLAB, seperti: - Pelatihan CDAKB untuk PJT - Awareness Training CPAKB - Seminar Halal Alkeslab dan Sosialiasi Kamus Farmasi Alkes (KFA) - Business Matching Produsen-Distributor dan Produsen-Peneliti Munas VIII GAKESLAB Indonesia akan diselenggarakan pada : Hari / Tanggal : Rabu-Kamis / 9-10 Agustus 2023 Tempat : Yogyakarta Marriott Hotel Link Pendaftaran Munas VIII GAKESLAB Indonesia dan rangkaian acara dalam Munas dapat diakses melalui link di bawah ini bit.ly/PendaftaranMUNASVIIIGAKESLAB Info Sekretariat : +62 813-8954-1567',0,'Gakeslab Jabar - Munas VIII GAKESLAB Indonesia “GAKESLAB lndonesia Menyukseskan Transformasi Layanan Kesehatan Melalui Ketahanan dan Kemandirian Alkeslab Menuju lndonesia Emas 2045”','Munas VIII GAKESLAB Indonesia “GAKESLAB lndonesia Menyukseskan Transformasi Layanan Kesehatan Melalui Ketahanan dan Kemandirian Alkeslab Menuju lndonesia Emas 2045”','Munas VIII GAKESLAB Indonesia “GAKESLAB lndonesia Menyukseskan Transformasi Layanan Kesehatan Melalui Ketahanan dan Kemandirian Alkeslab Menuju lndonesia Emas 2045”'),(5,'OPEN DONASI PEDULI SUKABUMI DAN CIANJUR','2024-12-08','2024-12-13','Hybride','08156007518','1733717922_WhatsApp_Image_2024-12-09_at_08_22_04.jpeg','Assalamualaikum warahmatullahi wabarakatuh,\r\nSalam sejahtera bagi kita semua,\r\n\r\nBapak/Ibu anggota GAKESLAB yang kami hormati,\r\n\r\nSehubungan dengan musibah banjir dan tanah longsor di Sukabumi dan Cianjur yang telah menyebabkan kerugian besar dan penderitaan bagi masyarakat terdampak, GAKESLAB Jawa Barat membuka kesempatan bagi perusahaan anggota untuk berpartisipasi dalam kegiatan donasi.\r\n\r\nDonasi yang terkumpul akan digunakan untuk:\r\n1. Pembelian kebutuhan pokok dan obat-obatan\r\n2. Bantuan logistik untuk pengungsian.\r\n3. Penyediaan alat kesehatan dan kebutuhan darurat lainnya.\r\n\r\nKami mengajak Bapak/Ibu untuk bersama-sama meringankan beban saudara-saudara kita yang membutuhkan. Bagi yang berkenan memberikan bantuan, baik berupa dana maupun barang, dapat menghubungi tim kami di:\r\n???? 08156007518 - sekretariat\r\n???? secretariat.gakeslabjabar@gmail.com\r\n\r\nMari kita perkuat solidaritas dan kepedulian untuk sesama. Semoga segala bantuan yang diberikan menjadi amal kebaikan dan mendapat balasan yang berlipat ganda.\r\n\r\nTerima kasih atas perhatian dan partisipasinya.\r\nWassalamualaikum warahmatullahi wabarakatuh.\r\n\r\nHormat kami,\r\nTim GAKESLAB Jawa Barat',0,'Open DOnasi','Banjir dan Longsor di Sukabumi dan CIanjur',''),(6,'Pelatihan CDAKB untuk PJT','2024-01-11','2024-01-11','Hotel Amaroossa Bekasi','08156007518','1733794989_WhatsApp_Image_2024-12-09_at_17_40_08.jpeg','[ TIME TO UPGRADE SKILL & COMPETENCY by GAKESLAB JAWA BARAT ]\r\n\r\nPELATIHAN CDAKB UNTUK PJT \r\n\r\nProgram pelatihan standarisasi kompetensi PJT sesuai peraturan PMK No. 14 Tahun 2021 yang akan dipaparkan langsung oleh Kementerian Kesehatan dan Narasumber Kompeten Lainnya.\r\n\r\nProgram pelatihan ini akan diselenggarakan pada :\r\n????? 11-12 Januari 20224\r\n???? Hotel Amaroossa, Bekasi.\r\n\r\nPastikan perusahaan Bapak/Ibu bergabung dan terdaftar dalam pelatihan karena kuota terbatas.\r\n\r\nCP : \r\n0813 8728 0722  HERU\r\n0838 1714 1734  ALEN\r\n\r\n#gakeslabindonesia #gakeslabjawabarat',0,'Pelatihan CDAKB PJT','Jadwal Pelatihan CDAKB',''),(7,'Pelatihan CPAKB untuk PJT','2024-03-06','2024-03-06','Hotel Merapi Merbabu Bekasi','08156007518','1733795212_WhatsApp_Image_2024-12-10_at_08_43_55.jpeg','[ Pelatihan CPAKB Untuk PJT ]\r\n\r\nProgram pelatihan standarisasi kompetensi PJT sesuai Permenkes No. 14 Tahun 2021 yang akan dipaparkan langsung oleh Kementerian Kesehatan RI dan Narasumber Kompeten Lainnya.\r\n\r\nProgram pelatihan ini akan diselenggarakan pada :\r\n????? 06-07 Maret 2024\r\n????Hotel Merapi Merbabu Bekasi\r\n\r\nPastikan perusahaan Bapak/Ibu bergabung dan terdaftar dalam pelatihan karena kuota terbatas.\r\n\r\nCP : \r\n0815 6007 518 (Sekretariat GAKESLAB Jawa Barat)\r\n0821 4615 8070 (Timotius)\r\n\r\n#GakeslabJabar #GakeslabIndonesia #JabarGuyub',0,'Pelatihan CPAKB','Jadwal Pelatihan CPAKB',''),(8,'Pelatihan CDAKB untuk PJT','2024-08-08','2024-08-08','Hotel Grandia Bandung','08156007518','1733795351_WhatsApp_Image_2024-12-09_at_17_34_33.jpeg','? [ TIME TO UPGRADE SKILL & COMPETENCY by GAKESLAB JAWA BARAT ] ?\r\n\r\nPELATIHAN CDAKB UNTUK PJT \r\n\r\nProgram pelatihan standarisasi kompetensi PJT sesuai peraturan PMK No. 14 Tahun 2021 yang akan dipaparkan langsung oleh Kementerian Kesehatan dan Narasumber Kompeten Lainnya.\r\n\r\nProgram pelatihan ini akan diselenggarakan pada :\r\n????? 08 - 09 Agustus 2024\r\n???? Hotel Grandia, Bandung.\r\n\r\nLink Pendaftaran:\r\nbit.ly/PelatihanCDAKBJabar0824 \r\n\r\nPastikan perusahaan Bapak/Ibu bergabung dan terdaftar dalam pelatihan karena kuota terbatas.\r\n\r\nCP : \r\n0822 1000 0237 ALIFIA\r\n0815 6007 518 SEKRETARIAT\r\n\r\n#gakeslabindonesia #gakeslabjawabarat #pelatihanCDAKBPJT',0,'Pelatihan CDAKB PJT','Jadwal Pelatihan CDAKB',''),(9,'Pelatihan CDAKB untuk PJT','2024-11-28','2024-11-28','Favehotel Padjadjaran Bogor','08156007518','1733795578_WhatsApp_Image_2024-12-10_at_08_51_52.jpeg','? [ TIME TO UPGRADE SKILL & COMPETENCY by GAKESLAB JAWA BARAT ] ?\r\n\r\nPELATIHAN CDAKB UNTUK PJT \r\n\r\nProgram pelatihan standarisasi kompetensi PJT sesuai peraturan PMK No. 14 Tahun 2021 yang akan dipaparkan langsung oleh Kementerian Kesehatan dan Narasumber Kompeten Lainnya.\r\n\r\nProgram pelatihan ini akan diselenggarakan pada :\r\n????? 28 - 29 November 2024\r\n???? FaveHotel Padjadjaran Bogor\r\n\r\nPeriode Pendaftaran:\r\n- Anggota GAKESLAB : 15 Oktober 2024 s/d kuota terpenuhi\r\n- Non-Anggota GAKESLAB : 30 Oktober 2024 s/d. Kuota terpenuhi\r\n\r\nLink Pendaftaran:\r\nbit.ly/PelatihanCDAKBPJT1124\r\n\r\nPastikan perusahaan Bapak/Ibu bergabung dan terdaftar dalam pelatihan karena kuota terbatas.\r\n\r\nCP : \r\n0815 6007 518 Sekretariat\r\n\r\n#gakeslabindonesia #gakeslabjawabarat #pelatihanCDAKBPJT',0,'Pelatihan CDAKB PJT','Jadwal Pelatihan CDAKB',''),(10,'Awareness Training & Workshop CDAKB','2024-09-25','2024-09-25','Online','08156007518','1733795979_WhatsApp_Image_2024-12-10_at_08_56_54.jpeg','Assalamualaikum Wr. Wb\r\n\r\nKepada Yth Bapak/Ibu\r\nPimpinan Perusahaan\r\nPengusaha Alat Kesehatan\r\n\r\nDengan Hormat\r\n\r\nBersama ini kami bermaksud menyampaikan informasi tentang rencana pelaksanaan Awareness Training & Workshop CDAKB yang akan di selenggarakan pada 25 - 26 September 2024 secara Online. \r\n\r\nAwareness Training & Workshop CDAKB untuk SDAK/IDAK diadakan sebagai bentuk nyata dukungan Gakeslab Indonesia kepada para anggota dan pengusaha alat kesehatan pada umumnya untuk meningkatkan pemahaman dan pengetahuan mengenai CDAKB sesuai PMK No. 4 Tahun 2014. \r\n\r\nPelatihan akan dibawakan langsung oleh para narasumber kompeten yang terdiri atas beberapa agenda:\r\n1. Penjelasan Detail 13 Klausul PERMENKES No. 4 tahun 2014\r\n2. Workshop \"Simulasi Audit Gudang Penyimpanan\"\r\n3. Industry Sharing Session \"Manfaat Penerapan CDAKB Terhadap Bisnis Alat Kesehatan\"\r\n4. Diskusi dan Paparan dari Tim Sertifikasi Distributor Direktorat Pengawasan Kementerian Kesehatan RI\r\n\r\nMari pastikan perusahaan Bapak/Ibu melakukan pendaftaran segera dengan scan QR Code pada flyer, atau melalui link :\r\n https://bit.ly/AwarnessTrainingCDAKB0924?r=qr \r\n\r\natau menghubungi tim sekretariat Gakeslab Jawa Barat karena kuota terbatas!\r\n\r\nMohon disebar luaskan flyer ini kepada rekan rekan lainnya.\r\n\r\nKami tunggu pendaftarannya !\r\n\r\nTerimakasih\r\nSalam Guyub! \r\nGakeslab Jawa Barat',0,'Pelatihan dan Workshop CDAKB','Awareness Training and Workshop CDAKB',''),(11,'Webinar Mengapa Harus CDAKB?','2024-07-26','2024-07-26','Online','08156007518','1733796152_WhatsApp_Image_2024-12-10_at_09_00_53.jpeg','? WEBINAR MENGAPA HARUS CDAKB? ?\r\n\r\nSalah satu Program untuk menuju standarisasi kompetensi PJT sesuai peraturan PMK No. 14 Tahun 2021 yang akan dipaparkan langsung Ketua Bidang Regulasi dan Kelembagaan, Penyusunan Strategi GAKESLAB Jawa Barat\r\n\r\nProgram Webinar ini akan diselenggarakan pada :\r\nHari : Jumat 26 Juli 2024\r\nPukul : 14:00 -16-00\r\n\r\nLink Pendaftaran:\r\nhttps://bit.ly/WebinarKupasTuntasCDAKB0724\r\n\r\nPastikan perusahaan Bapak/Ibu bergabung dan terdaftar untuk mengikuti Webinar ini\r\n\r\nBiaya Registrasi dapat ditransfer melalui rekening Bank BCA 346 555 1717 (An. GAKESLAB INDONESIA).\r\n\r\nCP : \r\n0822 1000 0237 ALIFIA\r\n0815 6007 518 SEKRETARIAT\r\n\r\n#gakeslabindonesia #gakeslabjawabarat',0,'Webinar','Webinar Mengapa harus CDAKB',''),(12,'Soft Launching Website GAKESLAB Jabar','2024-12-12','2024-12-12','Online','08156007518','1733994875_WhatsApp_Image_2024-12-11_at_17_17_15.jpeg','Klik Link di bawah ini:\r\n\r\nhttps://docs.google.com/forms/d/e/1FAIpQLSefdwP3WZDPCG-1L45iSRXtDDTyT90Yl0Q6XK9zvBymmCa0UA/viewform?usp=sf_link ',0,'Fun Quiz','Kuis Berhadiah','Launching Website Gakeslab Jabar'),(13,'LOMBA CIPTA DAN INOVASI ALKES','2025-01-10','2025-04-29','GRAND BALLROOM SUDIRMAN','08156007518','1736914784_WhatsApp_Image_2025-01-14_at_14_08_53_11zon.jpeg','LOMBA CIPTA DAN INOVASI ALKES\r\n\r\nJENIS LOMBA\r\n1. Inovasi dan Reverse Engineering\r\n2. Cipta Aplikasi Kesehatan\r\n\r\nKATEGORI\r\n1. Pelajar/Mahasiswa\r\n2. Professional/Umum\r\n\r\nSYARAT DAN KETENTUAN\r\n- Peserta dapat berupa individu atau tim (max. 5 orang)\r\n- Karya Original/Reverse Engineering, belum pernah dipublikasikan, dan tidak melanggar hak cipta\r\n- Karya harus mempertimbangkan aspek keberlanjutan, kemandirian produksi lokal, dan nilai ekonomi\r\n- Hak cipta karya tetap milik peserta, namun panitia berhat menggunakan karya untuk promosi acara lomba\r\n- Finalis harus mempresentasikan karya di acara final\r\n- Video karya dikirim melalui email secretariat.gakeslabjabar@gmail.com\r\n\r\n*Pendaftaran ditutup pada tanggal 28 Februari 2025 pukul 23.59 WIB\r\n* Video karya dikirim melalui email secretariat.gakeslabjabar@gmail.com maksimal pada tanggal 28 Februari 2025 pukul 23.59 WIB',1,'LOMBA CIPTA DAN INOVASI ALKES','LOMBA CIPTA DAN INOVASI ALKES','LOMBA CIPTA DAN INOVASI ALKES'),(14,'WEBINAR PAJAK','2025-02-21','2025-02-27','ONLINE - ZOOM MEETING','08156007518','1740282426_IMG-20250223-WA0004.jpg','[UNDANGAN WEBINAR PAJAK]\r\n\r\nHalo Rekan-rekan GAKESLAB,\r\n\r\nKami mengundang Anda untuk bergabung dalam webinar eksklusif:\r\n\r\n???? Tema:\r\n“Awas Pemeriksaan Pajak! Strategi Ampuh Lapor Pajak Badan 2025 & Optimalisasi Coretax untuk Pengusaha Alkes”\r\n\r\n???? Tanggal: Kamis, 27 Februari 2025\r\n? Waktu: 10.00 WIB - selesai\r\n???? Platform: Zoom Meeting\r\n???? Pembicara: Erfin Hadiwaluyono (Praktisi Pajak & Founder isipajak.com) \r\n\r\n???? Apa yang akan dibahas?\r\n? Cara menghindari risiko pemeriksaan pajak yang bisa merugikan bisnis\r\n? Panduan lengkap pelaporan pajak badan tahun 2025\r\n? Optimalisasi Coretax untuk efisiensi dan kepatuhan pajak\r\n? Sesi tanya jawab eksklusif dengan pakar perpajakan\r\n\r\n???? Investasi:\r\n???? Anggota GAKESLAB: Rp 99.000 (Claim voucher melalui WA 08156007518) \r\n???? Non-Anggota: Rp 199.000\r\n\r\n???? Benefit untuk Peserta:\r\n? Pemahaman strategi pajak yang tepat bagi pengusaha alat kesehatan\r\n? Tips mengelola pajak agar bisnis tetap aman dan efisien\r\n?? Tips menghadapi SP2DK dan potensi pemeriksaan pajak\r\n? E-sertifikat sebagai bukti partisipasi\r\n\r\n\r\n???? Daftar sekarang!\r\n???? [ https://tinyurl.comlWbgakeslab ]\r\n\r\nJangan sampai terlambat! Pastikan bisnis Anda siap menghadapi tantangan pajak di 2025!\r\n\r\nSalam Guyub, \r\nGAKESLAB Jawa Barat',1,'WEBINAR PAJAK','WEBINAR PAJAK','WEBINAR PAJAK');
/*!40000 ALTER TABLE `tab_agenda_detail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_agenda_list`
--

DROP TABLE IF EXISTS `tab_agenda_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_agenda_list` (
  `id_list` int NOT NULL AUTO_INCREMENT,
  `agenda_id` int NOT NULL,
  `member_id` int NOT NULL,
  PRIMARY KEY (`id_list`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_agenda_list`
--

LOCK TABLES `tab_agenda_list` WRITE;
/*!40000 ALTER TABLE `tab_agenda_list` DISABLE KEYS */;
INSERT INTO `tab_agenda_list` VALUES (1,1,7),(3,2,63),(5,2,7),(6,4,220),(7,5,220),(8,12,63),(9,12,221),(10,12,117),(11,12,194),(12,12,69),(13,13,223);
/*!40000 ALTER TABLE `tab_agenda_list` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_agenda_page`
--

DROP TABLE IF EXISTS `tab_agenda_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_agenda_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_agenda_page`
--

LOCK TABLES `tab_agenda_page` WRITE;
/*!40000 ALTER TABLE `tab_agenda_page` DISABLE KEYS */;
INSERT INTO `tab_agenda_page` VALUES (1,'Gakeslab Jabar - Agenda','Gakeslab Jabar, Gakeslab Jawa Barat','Gakeslab Jabar, Gakeslab Jawa Barat, Gabungan Alat Kesehatan Jawa Barat, Jawa Barat');
/*!40000 ALTER TABLE `tab_agenda_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_artikel_detail`
--

DROP TABLE IF EXISTS `tab_artikel_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_artikel_detail` (
  `id_artikel` int NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `judul_artikel` varchar(255) NOT NULL,
  `konten_artikel` text NOT NULL,
  `tgl_pub_artikel` date NOT NULL,
  `kategori_artikel` int NOT NULL,
  `photo_artikel` varchar(255) NOT NULL,
  `banner_artikel` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  `id_training` int DEFAULT NULL,
  PRIMARY KEY (`id_artikel`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_artikel_detail`
--

LOCK TABLES `tab_artikel_detail` WRITE;
/*!40000 ALTER TABLE `tab_artikel_detail` DISABLE KEYS */;
INSERT INTO `tab_artikel_detail` VALUES (1,1,'UI-Gakeslab Indonesia Kerja Sama Bangun Ketahanan Alat Kesehatan Nasional','<p>Kamis (10/12/2020), Universitas Indonesia (UI) diwakili oleh Prof. Ari Kuncoro, S.E., M.A., Ph.D. (Rektor UI) telah menandatangani Nota Kesepakatan Bersama (NKB) dengan Perkumpulan Organisasi Perusahaan Alat-Alat Kesehatan dan Laboratorium (GAKESLAB) Indonesia – yang diwakili oleh Drs. H. Sugihadi, HW., MM selaku Ketua Umum. Penandatanganan NKB ini dilakukan secara virtual dan disaksikan oleh perwakilan dari Direktorat Jenderal Kefarmasian dan Alat Kesehatan, Kementerian Kesehatan Republik Indonesia.</p><p>NKB ini merupakan awal kerja sama antara Universitas Indonesia – yang mewakili unsur akademisi dan peneliti- dengan GAKESLAB Indonesia – yang mewakili unsur pengusaha – dalam rangka pengembangan alat kesehatan dalam negeri. Dalam pelaksanaannya, kerja sama ini akan dimandatkan kepada Direktorat Inovasi dan Science Techno Park, Universitas Indonesia dengan Badan Kemitraan Ketahanan Alat Kesehatan Nasional, GAKESLAB Indonesia.</p>','2024-11-03',1,'1730639080_a03aceaf-b96b-45e3-bbce-32fd5a1fa44c-768x431-1.jpg','1730639080_a03aceaf-b96b-45e3-bbce-32fd5a1fa44c-768x431-1.jpg','Gakeslab Jabar - UI-Gakeslab Indonesia Kerja Sama Bangun Ketahanan Alat Kesehatan Nasional','UI-Gakeslab Indonesia Kerja Sama Bangun Ketahanan Alat Kesehatan Nasional','UI-Gakeslab Indonesia Kerja Sama Bangun Ketahanan Alat Kesehatan Nasional',NULL),(2,1,'Luncurkan Alkespintar.id, Gakeslab Jaga Praktik Sehat Pengadaan','<p>Gabungan Alat Kesehatan Indonesia (Gakeslab) menyatakan marketplace yang baru saja diluncurkan, Alkespintar.id, selalu menjaga koridor praktik yang sehat sesuai dengan regulasi yang ada. Pasalnya, berdasarkan data Komisi Pemberantasan Korupsi, 70 persen kasus korupsi yang ada di Indonesia berasal dari kegiatan dan transaksi pengadaan barang maupun jasa. Alkespintar.id merupakan marketplace pengadaan alat-alat kesehatan dan laboratorium barang serta jasa yang dibutuhkan rumah sakit, klinik, bidan, dan fasilitas pelayanan kesehatan lain di seluruh Indonesia.</p>','2024-11-03',4,'1730644590_ant-produksi-masker-mtb.jpg','1730644590_ant-produksi-masker-mtb.jpg','Gakeslab Jabar - Luncurkan Alkespintar.id, Gakeslab Jaga Praktik Sehat Pengadaan','Gabungan Alat Kesehatan Indonesia (Gakeslab) menyatakan marketplace yang baru saja diluncurkan, Alkespintar.id, selalu menjaga koridor praktik yang sehat sesuai dengan regulasi yang ada.','Gabungan Alat Kesehatan Indonesia (Gakeslab) menyatakan marketplace yang baru saja diluncurkan, Alkespintar.id, selalu menjaga koridor praktik yang sehat sesuai dengan regulasi yang ada.',NULL),(3,1,'Corona, Gakeslab Siap Sokong Alat Kesehatan ke Rumah Sakit','<p>Jakarta, CNN Indonesia — Perusahaan Alat-alat Kesehatan dan Laboratorium (Gakeslab) siap mendukung pemerintah untuk memberantas corona.</p><p><br></p><p>Ketua Umum Gakeslab Indonesia Sugihadi menuturkan pihaknya berkomitmen untuk berpartisipasi untuk menanggulangi wabah Covid-19.</p><p><br></p><p>“Gakeslab Indonesia terus berkoordinasi dengan Kementerian Kesehatan guna mendukung kebutuhan rumah sakit dalam hal ketersediaan alat kesehatan berkualitas,” kata Sugihadi dalam keterangan tertulis, Kamis (12/3).</p><p><br></p><p>Organisasi itu menuturkan Indonesia memiliki berbagai sumber daya yang dapat dimanfaatkan oleh pemerintah untuk membantu penanganan wabah dan perawatan pasien lainnya, antara lain persediaan alat kesehatan dan laboratorium.</p>','2021-05-17',3,'1731054275_85f84bc3-6a26-454e-ac35-5fe19a54c191_169.jpeg','1731054275_85f84bc3-6a26-454e-ac35-5fe19a54c191_169.jpeg','Gakeslab Jabar - Corona, Gakeslab Siap Sokong Alat Kesehatan ke Rumah Sakit','Corona, Gakeslab Siap Sokong Alat Kesehatan ke Rumah Sakit','Corona, Gakeslab Siap Sokong Alat Kesehatan ke Rumah Sakit',NULL),(4,1,'Ini Alasan Gakeslab Tuntut HPP Alkes Yang Wajar Di e-Catalog','<p><strong>Jakarta, GoHitz.com – </strong>Tingginya minat masyarakat dalam penggunaan pelayanan kesehatan di era Jaminan Kesehatan Nasional (JKN), baik menggunakan BPJS Kesehatan maupun kartu Indonesia Sehat, juga mendorong tingginya kebutuhan akan produk-produk alat kesehatan (alkes), mulai dari produk yang sederhana, seperti kapas, <em>cotton bud</em>, sarung tangan, masker, hingga produk alkes dengan teknologi tinggi. Tak hanya dari segi kuantitas, permintaan produk alkes ini juga menuntut peningkatan dari segi kualitas produk dan pelayanan dari tenaga medis.</p><p><br></p><p>Hal itu diungkapkan dr. Andi Saguni, Direktur Fasilitas Pelayanan Kesehatan Kementerian Kesehatan Republik Indonesia. “Pengawasan dan kampanye tentang pelayanan kesehatan yang baik ini seharusnya ditunjang oleh produk-produk alkes yang bermutu, bermanfaat, dan aman di setiap fasilitas layanan, seperti klinik, rumah sakit, dan Puskesmas. Sehingga, masyarakat mendapatkan pelayanan yang semestinya dan terjamin keselamatannya,” ujarnya di Jakarta, Jumat (4/5).</p><p><br></p><p>Menurut Andi, peningkatan kualitas produk alkes tak hanya mempertimbangkan aspek kualitas unit dari produk alkes tersebut, tapi juga memperhitungkan aspek edukasi dan pelatihan penggunanya. “Unsur edukatif dan pelatihan-pelatihan yang berkelanjutan ini bertujuan untuk meningkatkan daya saing tenaga kesehatan Indonesia di tingkat global. Nah, para pelaku usaha di bidang alkes ini, utamanya para importir alkes, dituntut untuk terbuka dalam penentuan biaya-biaya, guna menentukan harga yang wajar dan sesuai dengan peraturan perundangan yang berlaku,” jelasnya.</p><p><br></p><p>Ia melanjutkan, unsur transparansi ini sering disalah-artikan sebagai penetapan harga jual serendah-rendahnya. “Padahal transparansi yang dimaksudkan adalah ketaatan pengusaha untuk mengikuti peraturan yang berlaku, seperti biaya impor, biaya edukasi, pemeliharaan alat, biaya pelatihan, garansi, biaya distribusi, instalasi alat, dan biaya lain yang terkait sebagai pemilik ijin penyalur alkes,” tegas Andi.</p><p><br></p><p>Sulitnya memenuhi target Kemenkes tentang pemenuhan kebutuhan industri alkes dalam negeri yang menargetkan 25 persen dari kebutuhan nasional di tahun 2030 ini diakui juga oleh Perkumpulan Organisasi Perusahaan Alat-alat Kesehatan Dan Laboratorium (Gakeslab) Indonesia. “Pasalnya, hingga saat ini, pelaku industri alkes dihadapkan pada tekanan harga jual hingga di bawah harga pokok penjualan (HPP), terutama untuk produk alkes impor yang masuk dalam e-Catalog pemerintah yang dikelola LKPP,” ujar Ketua Umum Gakeslab Indonesia, H. Sugihadi.</p><p><br></p><p>Menurutnya, saat ini sejumlah alkes impor yang masuk dalam daftar E-Catalog ditawar secara beragam oleh LKPP, mulai dari 1.3 hingga 1.6 dari harga wajar pabeanan. “Seharusnya, harga wajar pabean Alkes minimal berada di level 1.4 atau 40 persen dari harga pokok saat membeli dari eksportir di luar negeri. Biaya importasi tersebut mencakup asuransi, <em>freight forwarding</em>, pajak bea masuk, PPN Impor, PPNBM, PPh 22, biaya administrasi bank, serta jasa transportasi dan asuransi,” urai Sugihadi.</p><p><br></p><p>Komponen biaya tersebut, lanjut Sugihadi, merupakan biaya yang sudah dikeluarkan importir sejak barang keluar dari gudang eksportir hingga tiba di gudang penyimpanan di Indonesia. “Sehingga, kalau angka dalam e-Catalog kemudian ditawar lagi di bawah harga HPP, tentu bisa mengganggu mutu dan kualitas alkes itu sendiri, yang pada akhirnya akan memperburuk pelayanan di rumah sakit dan kesehatan pasien. Hal inilah yang terus kami negosiasikan dengan LKPP bersama pihak Kemenkes,” tegasnya.</p><p><br></p><p>Padahal komponen pembentuk HPP alkes tersebut tak hanya sekedar biaya importasi saja. Jonker Hamonangan, Ketua Asosiasi Pengusaha Pengurusan Jasa Kepabeanan (Asakindo) menambahkan, pembentuk harga jual Alkes yang wajar juga harus memenuhi aturan-aturan standarisasi demi memastikan mutu, keamanan dan kemanfaatan produk yang memang seharusnya menjadikan prioritas utama dari industri Alkes.</p><p><br></p><p>Ia melanjutkan, pada kenyataannya, HPP yang ditanggung para importir di Indonesia tidak sesuai dengan HPP yang tertera dalam e-Catalog. “Lantas berapa harga wajar yang kita harapkan? Kalau untuk alkes habis pakai kewajarannya di angka 1.95. Sementara alkes yang perlu edukasi, distribusi, dan instralasi khusus, harganya sekitar 2.4. Kalau sudah di angka tersebut, pengusaha alkes baru bisa memenuhi permintaan pemerintah untuk mencapai pertumbuhan yang tinggi, mutu terjaga, dan kesehatan pasien terjamin,” jelas Jonker.</p><p><br></p><p>Penetapan HPP alkes impor tersebut ditegaskan pula oleh Rd. Kartono Dwidjosewojo, Ketua Gakeslab DKI Jakarta. “Tuntutan harga ini wajar karena pelaku industri alkes telah menjalani standar perijinan yang ketat seperti Ijin Penyalur Alat Kesehatan (IPAK), Ijin Edar, Cara Distribusi Alat Kesehatan Yang Baik (CDAKB), dan aturan-aturan standarisasi lainnya. Apalagi, kalau semua barang alkes yang ada di e-Catalog harus impor, kan belum tentu laku semua. Bisa sia-sia modal yang telah kami keluarkan 1-2 tahun sebelumnya untuk pengurusan ijin dan lain-lain,” imbuh Kartono.</p><p><br></p><p>Berdasarkan data Gakeslab, dari 250 ribu ijin produk alkes yang dikeluarkan Kemenkes, baru ada 16.667 nomor ijin produk alkes yang terdaftar di e-Catalog. “Hal ini juga terkait dengan keterbatasan proses pendaftaran alkes ke dalam e-Catalog, ditambah waktu registrasi yang tidak terjadwal secara pasti, dan mekanisme penawaran harga yang tidak wajar. Kami tetap meminta pertimbangan dan bernegosiasi dengan LKPP terkait penentuan HPP yang wajar. Selain itu, kami juga menghimbau anggota Gakeslab untuk menolak tawaran bila produk alkesnya ditawar di bawah HPP,” pungkas Sugihadi.</p>','2018-05-11',5,'1731054894_Acara-gakeslab-media-briefing-1-351x235-1.jpg','1731054894_Acara-gakeslab-media-briefing-1-351x235-1.jpg','Gakeslab Jabar - Ini Alasan Gakeslab Tuntut HPP Alkes Yang Wajar Di e-Catalog','Ini Alasan Gakeslab Tuntut HPP Alkes Yang Wajar Di e-Catalog','Ini Alasan Gakeslab Tuntut HPP Alkes Yang Wajar Di e-Catalog',NULL),(6,1,'10 Tips Menjaga Imunitas Tubuh agar Tetap Sehat Sepanjang Musim','<p>Berikut adalah beberapa tips untuk menjaga imunitas tubuh agar tetap sehat sepanjang musim:</p><p><br></p><ul><li><strong>Konsumsi makanan bergizi</strong>: Pastikan Anda mengonsumsi makanan yang bergizi seimbang dan memenuhi kebutuhan nutrisi. Anda juga bisa mengonsumsi suplemen vitamin C jika perlu. </li><li><strong>Olahraga rutin</strong>: Olahraga secara rutin dapat membantu tubuh tetap aktif dan bugar, serta mencegah berbagai penyakit. </li><li><strong>Tidur cukup</strong>: Tidur yang cukup dapat membantu tubuh memulihkan stamina dan memperbaiki sistem kekebalan tubuh. </li><li><strong>Kelola stres</strong>: Stres yang berlebihan dapat membahayakan sistem imun. Anda bisa mencoba teknik meditasi atau yoga untuk mengurangi stres. </li><li><strong>Jaga berat badan ideal</strong>: Kelebihan berat badan dapat membuat fungsi sistem imun menjadi lemah. </li><li><strong>Hindari kontak dengan orang sakit</strong>: Hindari berbagi pakaian, handuk, atau peralatan makan dengan orang yang sakit. </li><li><strong>Cuci tangan secara menyeluruh</strong>: Cuci tangan secara menyeluruh dan teratur menggunakan sabun dan air mengalir. </li><li><strong>Batasi konsumsi alkohol dan gula</strong>: Alkohol dapat merusak respon imun, sedangkan gula sebaiknya dibatasi. </li><li><strong>Vaksinasi rutin</strong>: Vaksinasi rutin juga dapat membantu menjaga kesehatan tubuh. </li><li><strong>Bersikap proaktif</strong>: Pastikan daging yang dikonsumsi dimasak hingga matang.</li></ul><p><br></p>','2022-07-05',1,'1731056010_sedang_1666071624IMG20221018WA0003.jpg','1731056010_sedang_1666071624IMG20221018WA0003.jpg','Gakeslab Jabar - 10 Tips Menjaga Imunitas Tubuh agar Tetap Sehat Sepanjang Musim','10 Tips Menjaga Imunitas Tubuh agar Tetap Sehat Sepanjang Musim','10 Tips Menjaga Imunitas Tubuh agar Tetap Sehat Sepanjang Musim',NULL),(7,1,'Mengenal Manfaat dan Bahaya Penggunaan Obat Herbal untuk Kesehatan','<p>Obat herbal memiliki manfaat dan bahaya, di antaranya:</p><p><br></p><ul><li><strong>Manfaat</strong></li><li>Obat herbal dapat digunakan sebagai pengobatan komplementer untuk meredakan nyeri otot, gangguan pencernaan, mual, dan lainnya. </li><li><strong>Bahaya</strong></li><li>Obat herbal dapat menimbulkan efek samping, seperti reaksi alergi, ruam, asma, sakit kepala, pusing, agitasi, mulut kering, kejang, kelelahan, takikardia, mual, muntah, dan diare. </li><li><strong>Perhatian</strong></li><li>Obat herbal juga dapat berinteraksi dengan obat kimia yang sedang dikonsumsi, sehingga dapat menimbulkan efek yang menguntungkan atau merugikan. </li><li><strong>Konsultasi</strong></li><li>Sebelum menggunakan obat herbal, sebaiknya konsultasi terlebih dahulu dengan dokter yang merawat. </li><li><strong>Kelompok yang berisiko</strong></li><li>Kelompok yang berisiko menggunakan obat herbal adalah bayi, anak-anak, wanita hamil, orang lanjut usia, dan kondisi penyakit tertentu. </li><li><strong>Penggunaan jangka panjang</strong></li><li>Hati-hati menggunakan obat herbal secara jangka panjang. </li></ul><p><br></p>','2023-08-29',2,'1731056119_download_(2).jpeg','1731056119_download_(2).jpeg','Gakeslab Jabar - Mengenal Manfaat dan Bahaya Penggunaan Obat Herbal untuk Kesehatan','Mengenal Manfaat dan Bahaya Penggunaan Obat Herbal untuk Kesehatan','Mengenal Manfaat dan Bahaya Penggunaan Obat Herbal untuk Kesehatan',NULL),(9,1,'Perkembangan Teknologi dalam Alat Kesehatan: Menyongsong Era Medis yang Lebih Canggih','<p>Industri alat kesehatan (alkes) terus berkembang seiring dengan kemajuan teknologi yang semakin pesat. Dari alat sederhana yang digunakan untuk diagnosis hingga perangkat canggih yang digunakan untuk pemantauan kesehatan jarak jauh, teknologi telah membawa perubahan besar dalam dunia medis. Artikel ini akan membahas beberapa perkembangan teknologi terbaru dalam alkes yang berpotensi meningkatkan kualitas pelayanan kesehatan di seluruh dunia.</p><p><br></p><p>1. Alat Kesehatan Berbasis Kecerdasan Buatan (AI)</p><p>Salah satu inovasi yang mulai banyak diterapkan dalam industri alkes adalah penggunaan kecerdasan buatan (AI). AI dapat membantu dalam proses analisis data medis, yang pada gilirannya dapat mendukung dokter dalam membuat keputusan yang lebih tepat. Misalnya, perangkat medis yang menggunakan AI dalam analisis citra medis kini digunakan untuk memeriksa gambar X-ray, CT scan, dan MRI. Teknologi ini dapat membantu dalam mendeteksi kelainan lebih awal dan meningkatkan akurasi diagnosis.</p><p><br></p><p>Selain itu, penggunaan wearable health devices yang dilengkapi dengan AI memungkinkan pemantauan kondisi kesehatan secara real-time. Perangkat ini dapat memberikan informasi tentang detak jantung, tekanan darah, dan parameter vital lainnya, yang kemudian dapat dikirimkan kepada tenaga medis untuk pemeriksaan lebih lanjut.</p><p><br></p><p>2. Robotika dalam Bedah dan Perawatan Pasien</p><p>Penggunaan robot dalam dunia medis, terutama dalam prosedur bedah, semakin berkembang. Sistem bedah robotik memungkinkan dokter untuk melakukan prosedur dengan presisi yang lebih tinggi, mengurangi trauma pada pasien, dan mempercepat waktu pemulihan. Beberapa prosedur bedah yang sebelumnya memerlukan insisi besar kini dapat dilakukan dengan insisi yang lebih kecil, berkat teknologi robotik.</p><p><br></p><p>Selain itu, robot juga digunakan dalam perawatan pasien. Beberapa perangkat robotik dirancang untuk membantu pasien yang membutuhkan perawatan khusus, seperti lansia atau pasien dengan penyakit kronis, memberikan dukungan dalam aktivitas sehari-hari, dan memantau kondisi kesehatan mereka.</p><p><br></p><p>3. Telemedicine dan Pemantauan Kesehatan Jarak Jauh</p><p>Pandemi COVID-19 telah mempercepat adopsi telemedicine, yang memungkinkan pasien untuk berkonsultasi dengan tenaga medis secara online. Ini memberikan kenyamanan bagi pasien yang tidak dapat atau tidak ingin pergi ke fasilitas kesehatan, serta mengurangi risiko penyebaran penyakit. Teknologi ini memungkinkan dokter untuk memberikan diagnosis dan rekomendasi medis dari jarak jauh.</p><p><br></p><p>Selain itu, alat pemantauan kesehatan jarak jauh kini semakin banyak digunakan, terutama bagi pasien yang memiliki kondisi kesehatan kronis. Perangkat ini memungkinkan dokter untuk memantau kondisi pasien secara terus-menerus, mengurangi kebutuhan kunjungan langsung ke rumah sakit, dan memungkinkan penanganan yang lebih cepat jika kondisi pasien berubah.</p><p><br></p><p>4. Wearable Devices untuk Pemantauan Kesehatan Pribadi</p><p>Perkembangan teknologi wearable telah memungkinkan individu untuk memantau kesehatannya dengan cara yang lebih mudah. Alat seperti smartwatches dan fitness trackers tidak hanya membantu untuk melacak aktivitas fisik, tetapi juga dapat mengukur berbagai parameter kesehatan seperti detak jantung, tingkat stres, dan pola tidur. Beberapa perangkat ini juga dilengkapi dengan teknologi yang dapat memberikan informasi terkait kondisi medis, seperti tingkat oksigen dalam darah atau kadar gula darah, yang bermanfaat untuk individu dengan penyakit tertentu.</p><p><br></p><p>5. Alat Kesehatan yang Ramah Lingkungan</p><p>Selain berfokus pada efisiensi dan kemudahan, semakin banyak perhatian juga diberikan pada aspek keberlanjutan dalam produksi alat kesehatan. Produsen kini berusaha mengurangi dampak lingkungan dari produk mereka dengan menggunakan bahan yang dapat didaur ulang atau memperpanjang masa pakai produk. Ini adalah langkah penting dalam mengurangi limbah medis dan dampaknya terhadap lingkungan.</p><p><br></p><p>Kesimpulan</p><p>Kemajuan teknologi dalam alat kesehatan membawa banyak manfaat bagi dunia medis, mulai dari membantu dalam diagnosis yang lebih cepat hingga menyediakan solusi perawatan yang lebih nyaman dan terjangkau. Dengan penerapan teknologi seperti AI, robotika, telemedicine, dan wearable devices, diharapkan industri alkes dapat terus berkembang dan meningkatkan kualitas hidup pasien. Sebagai hasilnya, masyarakat global dapat merasakan manfaat dari perawatan kesehatan yang lebih efisien, efektif, dan ramah lingkungan.</p>','2024-12-01',5,'1733194014_WhatsApp_Image_2024-12-03_at_09_44_15.jpeg','1733194014_WhatsApp_Image_2024-12-03_at_09_44_15.jpeg','Perkembangan Teknologi Alkes','Perkembangan Teknologi Alkes untuk menyongsong Era Medis Yang Lebih Canggih','Perkembangan Teknologi Alkes untuk menyongsong Era Medis Yang Lebih Canggih',NULL),(10,1,'Alat Kesehatan untuk Mendukung Kehidupan Lansia: Meningkatkan Kualitas Hidup dan Kemandirian','<p>Penuaan adalah proses alami yang tidak dapat dihindari, namun dengan bantuan teknologi dan alat kesehatan (alkes) yang tepat, lansia dapat menikmati hidup yang lebih sehat dan mandiri. Alat kesehatan untuk lansia telah berkembang pesat dalam beberapa tahun terakhir, dirancang untuk membantu mereka dalam mengelola kondisi medis, menjaga kemandirian, dan meningkatkan kualitas hidup mereka. Artikel ini akan membahas beberapa jenis alkes yang bermanfaat bagi lansia dan bagaimana alat ini dapat membantu mereka menjalani hidup yang lebih baik.</p><p><br></p><p>1. Wearable Health Devices untuk Pemantauan Kesehatan</p><p>Salah satu inovasi paling berguna dalam alkes untuk lansia adalah wearable health devices, seperti jam tangan pintar atau pelacak kesehatan. Alat ini tidak hanya berguna untuk memantau aktivitas fisik, tetapi juga untuk memonitor parameter kesehatan yang sangat penting bagi lansia, seperti detak jantung, tekanan darah, kadar oksigen dalam darah, dan pola tidur.</p><p>Beberapa perangkat bahkan dilengkapi dengan fitur fall detection atau pendeteksi jatuh, yang secara otomatis memberi tahu keluarga atau tenaga medis jika lansia jatuh atau memerlukan bantuan. Ini memberikan rasa aman bagi lansia yang tinggal sendiri, karena mereka dapat segera mendapatkan bantuan jika terjadi kecelakaan atau kondisi darurat.</p><p><br></p><p>2. Alat Pemantauan Tekanan Darah dan Glukosa</p><p>Lansia sering kali menghadapi masalah kesehatan seperti hipertensi (tekanan darah tinggi) dan diabetes, yang memerlukan pemantauan rutin. Alat pemantau tekanan darah otomatis dan glukometer (alat pemantau kadar gula darah) kini tersedia dalam versi portabel dan mudah digunakan di rumah.</p><p>Perangkat ini memungkinkan lansia untuk memeriksa kondisi kesehatannya secara mandiri, tanpa perlu mengunjungi dokter atau rumah sakit secara teratur. Beberapa alat ini bahkan dapat terhubung dengan aplikasi di smartphone, yang memungkinkan hasil pengukuran dikirimkan ke dokter atau tenaga medis untuk pemantauan lebih lanjut.</p><p><br></p><p>3. Alat Bantuan Mobilitas: Kursi Roda dan Alat Bantu Jalan</p><p>Penuaan seringkali diikuti dengan penurunan kekuatan fisik dan keseimbangan, yang dapat memengaruhi mobilitas lansia. Untuk membantu mereka tetap bergerak dengan aman, alat bantuan mobilitas seperti kursi roda, walker, dan tongkat sangat penting.</p><p>Beberapa kursi roda modern dilengkapi dengan fitur tambahan, seperti penggerak otomatis atau kursi roda elektrik, yang memudahkan lansia untuk bergerak tanpa terlalu bergantung pada orang lain. Alat bantu jalan seperti walker juga dirancang untuk memberikan stabilitas tambahan, membantu lansia berjalan dengan lebih aman dan mengurangi risiko jatuh.</p><p><br></p><p>4. Alat Pendeteksi Kesehatan Darurat (Panic Button)</p><p>Lansia yang hidup mandiri atau tinggal jauh dari keluarga dapat menghadapi risiko kesehatan yang tak terduga. Untuk memberikan rasa aman, alat pendeteksi kesehatan darurat seperti tombol panik atau perangkat pemantauan kesehatan 24/7 dapat sangat bermanfaat.</p><p>Tombol panik ini memungkinkan lansia untuk segera menghubungi layanan darurat atau keluarga jika mereka merasa sakit, terjatuh, atau membutuhkan bantuan segera. Beberapa alat ini bahkan dilengkapi dengan fitur pelacakan lokasi, sehingga tim medis dapat segera mengetahui lokasi lansia dalam keadaan darurat.</p><p><br></p><p>5. Alat Pemantauan Kesehatan Mental</p><p>Selain masalah fisik, kesehatan mental lansia juga merupakan perhatian penting. Alat kesehatan yang membantu memantau kondisi mental mereka, seperti aplikasi untuk mengelola stres atau perangkat untuk melatih otak, dapat mendukung kualitas hidup lansia.</p><p>Beberapa alat dan aplikasi menawarkan latihan kognitif untuk membantu menjaga ketajaman mental lansia, sementara alat lain dapat digunakan untuk melatih relaksasi dan mengurangi kecemasan atau depresi. Memastikan kesejahteraan mental lansia sama pentingnya dengan menjaga kesehatan fisik mereka.</p><p><br></p><p>6. Alat Bantu Pendengaran dan Penglihatan</p><p>Penurunan kemampuan pendengaran dan penglihatan adalah masalah umum yang dihadapi lansia. Untuk membantu mereka menjalani kehidupan sehari-hari dengan lebih mudah, alat bantu dengar dan kacamata dengan penglihatan yang lebih tajam sangat diperlukan.</p><p>Alat bantu dengar modern kini lebih nyaman dan efisien, dengan kemampuan untuk menyesuaikan volume otomatis sesuai dengan lingkungan suara sekitar. Sementara itu, alat bantu penglihatan, seperti kaca pembesar digital atau kacamata dengan lensa khusus, membantu lansia melihat dengan lebih jelas dan nyaman.</p><p><br></p><p>Kesimpulan</p><p>Alat kesehatan untuk lansia memiliki peran yang sangat penting dalam meningkatkan kualitas hidup mereka. Dari pemantauan kesehatan yang mudah dan nyaman hingga alat bantu mobilitas dan perawatan kesehatan mental, teknologi kesehatan memberikan berbagai solusi untuk membantu lansia tetap mandiri dan hidup dengan nyaman. Dengan alat yang tepat, lansia dapat menjaga kesehatannya dengan lebih baik dan tetap aktif, meskipun menghadapi tantangan yang datang dengan penuaan.</p><p>Melalui penggunaan alkes yang tepat, kita dapat membantu lansia menikmati kehidupan yang lebih berkualitas dan meminimalkan keterbatasan fisik atau mental yang mungkin mereka alami.</p><p><br></p>','2024-12-01',4,'1733194474_nilai-tekanan-darah-normal-pada-lansia-dan-cara-menjaganya-agar-stabil.jpg','1733194474_nilai-tekanan-darah-normal-pada-lansia-dan-cara-menjaganya-agar-stabil.jpg','Alat Kesehatan Untuk Mendukung Kehidupan Lansia','Alat Kesehatan Untuk Mendukung Kehidupan Lansia','Alat Kesehatan Untuk Mendukung Kehidupan Lansia',NULL),(11,1,'Penyalahgunaan Alat Kesehatan: Menjaga Keamanan dan Integritas Penggunaan','<p>Alat kesehatan (alkes) memiliki peran yang sangat penting dalam mendukung diagnosis, pengobatan, dan perawatan pasien. Namun, seperti halnya teknologi lainnya, penggunaan alkes juga rentan terhadap penyalahgunaan yang dapat merugikan pasien, masyarakat, dan sistem pelayanan kesehatan secara keseluruhan. Penyalahgunaan alkes dapat terjadi dalam berbagai bentuk, mulai dari penggunaan yang tidak tepat hingga distribusi produk yang tidak sah. Artikel ini akan membahas berbagai bentuk penyalahgunaan alkes dan pentingnya pengawasan untuk mencegah dampak negatifnya.</p><p><br></p><p>1. Penggunaan Alkes yang Tidak Sesuai dengan Indikasi Medis</p><p>Penyalahgunaan alat kesehatan yang paling umum adalah penggunaannya yang tidak sesuai dengan indikasi medis. Alkes dirancang untuk tujuan tertentu, seperti diagnosis, pengobatan, atau pemantauan kondisi kesehatan. Namun, dalam beberapa kasus, alat ini bisa digunakan di luar ketentuan yang ditetapkan. Misalnya, penggunaan alat medis untuk prosedur non-medis atau penggunaan produk yang seharusnya hanya digunakan oleh profesional medis, tetapi digunakan oleh individu tanpa pelatihan yang tepat.</p><p>Penggunaan yang tidak sesuai dapat berisiko menyebabkan cedera atau komplikasi kesehatan, karena alat kesehatan sering kali membutuhkan keterampilan khusus untuk mengoperasikannya dengan benar. Oleh karena itu, sangat penting untuk selalu mengikuti petunjuk penggunaan dan hanya menggunakan alkes sesuai dengan rekomendasi medis.</p><p><br></p><p>2. Penyalahgunaan Alat Kesehatan oleh Profesional Medis</p><p>Penyalahgunaan alat kesehatan juga bisa terjadi di lingkungan medis, seperti di rumah sakit atau klinik, ketika profesional medis menggunakannya secara tidak tepat. Misalnya, penggunaan alat medis untuk prosedur yang tidak sah, atau penerapan alat kesehatan tanpa memperhatikan standar keselamatan dan kebersihan yang berlaku. Hal ini bisa menyebabkan infeksi, cedera pada pasien, atau bahkan kesalahan medis yang fatal.</p><p>Penyalahgunaan alat oleh tenaga medis dapat juga terjadi dalam bentuk penipuan atau praktek yang tidak etis, seperti mengarahkan pasien untuk membeli atau menggunakan alat yang tidak terbukti efektif, hanya untuk keuntungan pribadi. Oleh karena itu, profesional medis harus menjalani pelatihan yang terus-menerus dan mematuhi kode etik serta regulasi yang ada.</p><p><br></p><p>3. Pemasaran dan Distribusi Alat Kesehatan Ilegal atau Tidak Terdaftar</p><p>Penyalahgunaan alat kesehatan juga dapat terjadi melalui pemasaran dan distribusi produk ilegal atau tidak terdaftar. Alat kesehatan yang tidak terdaftar atau yang tidak memenuhi standar keselamatan dan kualitas dapat beredar di pasar, menempatkan pasien pada risiko serius. Alat kesehatan ilegal ini sering kali tidak melalui uji kelayakan yang ketat, sehingga kemungkinan besar tidak aman atau tidak efektif.</p><p>Alat kesehatan ilegal bisa beredar melalui jalur distribusi yang tidak sah, baik secara langsung ke konsumen maupun melalui penyedia layanan kesehatan yang tidak bertanggung jawab. Penyebaran produk-produk ini dapat menyebabkan kerugian besar bagi pasien yang menggunakannya tanpa mengetahui bahwa alat tersebut tidak terdaftar atau tidak memenuhi standar yang ditetapkan oleh pemerintah.</p><p><br></p><p>4. Penggunaan Alkes untuk Tujuan yang Tidak Etis</p><p>Terkadang, alat kesehatan digunakan untuk tujuan yang tidak etis atau tidak sesuai dengan tujuan medis yang sah. Salah satu contohnya adalah penggunaan alat untuk praktik kecantikan atau perawatan kosmetik yang seharusnya hanya digunakan dalam pengobatan medis. Misalnya, alat bedah yang digunakan untuk prosedur kosmetik yang tidak sah, atau penggunaan alat pemantauan kesehatan yang dimanipulasi untuk keperluan lain, seperti untuk mengecoh klaim kesehatan.</p><p>Penggunaan alkes untuk tujuan yang tidak etis dapat merusak integritas sistem pelayanan kesehatan dan mengancam keselamatan pasien. Oleh karena itu, regulasi yang ketat dan pengawasan yang cermat diperlukan untuk memastikan alat kesehatan hanya digunakan untuk tujuan yang sah dan sesuai dengan standar medis yang berlaku.</p><p><br></p><p>5. Manipulasi dan Pemalsuan Alat Kesehatan</p><p>Manipulasi atau pemalsuan alat kesehatan adalah bentuk penyalahgunaan yang sangat serius. Pemalsuan alat kesehatan, seperti membuat produk tiruan yang tidak memenuhi standar kualitas, dapat menyebabkan kerusakan serius pada pasien. Alat kesehatan palsu sering kali memiliki komponen yang tidak sesuai atau bahan yang tidak aman, yang dapat memperburuk kondisi pasien atau menyebabkan efek samping yang berbahaya.</p><p>Pemalsuan juga dapat mencakup perubahan pada label atau sertifikasi alkes, yang memberi kesan bahwa produk tersebut telah disetujui oleh otoritas yang berwenang padahal sebenarnya tidak. Ini menambah kerugian bagi pasien yang mengandalkan alat tersebut untuk perawatan mereka.</p><p><br></p><p>6. Dampak Penyalahgunaan Alkes terhadap Keamanan Pasien</p><p>Penyalahgunaan alat kesehatan dapat mengakibatkan kerusakan kesehatan yang serius, baik jangka pendek maupun jangka panjang. Pasien yang menggunakan alkes yang tidak sesuai dengan petunjuk atau yang telah dipalsukan berisiko mengalami komplikasi medis yang membahayakan keselamatan mereka. Penyalahgunaan juga dapat mengarah pada kesalahan diagnosis atau pengobatan yang tidak efektif, yang memperburuk kondisi pasien dan menyebabkan ketidakpercayaan terhadap sistem kesehatan.</p><p><br></p><p>7. Pentingnya Pengawasan dan Regulasi Ketat</p><p>Untuk mencegah penyalahgunaan alkes, penting bagi pemerintah dan lembaga pengawas kesehatan untuk memberlakukan regulasi yang ketat dan melakukan pengawasan yang berkelanjutan terhadap peredaran alat kesehatan. Ini termasuk proses pendaftaran dan sertifikasi alat kesehatan, pengujian kualitas, serta pelatihan yang memadai untuk profesional medis. Pengawasan yang ketat akan membantu mengidentifikasi dan menghentikan distribusi produk yang tidak sah atau berbahaya, serta memastikan bahwa alkes digunakan dengan benar untuk tujuan yang tepat.</p><p><br></p><p>Kesimpulan</p><p>Penyalahgunaan alat kesehatan merupakan ancaman serius terhadap keselamatan pasien dan integritas sistem kesehatan. Oleh karena itu, penting bagi semua pihak, mulai dari produsen hingga profesional medis dan konsumen, untuk memastikan bahwa alat kesehatan digunakan dengan benar dan sesuai dengan regulasi yang ada. Pengawasan yang lebih ketat dan edukasi yang berkelanjutan bagi masyarakat dan tenaga medis akan membantu mencegah penyalahgunaan alkes dan memastikan alat kesehatan tetap memberikan manfaat yang maksimal bagi kesehatan dan keselamatan pasien.</p>','2024-12-01',4,'1733194748_018626900_1520326569-iStock-670803772.jpg','1733194748_018626900_1520326569-iStock-670803772.jpg','Penyalahgunaan Alkes','Penyalahgunaan Alkes','Penyalahgunaan Alkes',NULL),(12,1,'Mengenal Alat Kesehatan yang Ramah Lingkungan: Mendorong Praktik Kesehatan Berkelanjutan','<p>Di tengah perhatian global terhadap perubahan iklim dan keberlanjutan, sektor kesehatan juga turut berperan dalam menjaga kelestarian lingkungan. Alat kesehatan (alkes), yang memainkan peran penting dalam diagnosis, perawatan, dan pemantauan kesehatan, kini semakin banyak yang dirancang dengan memperhatikan dampak lingkungan. Artikel ini akan membahas konsep alat kesehatan yang ramah lingkungan dan bagaimana industri kesehatan dapat berkontribusi terhadap keberlanjutan dengan menggunakan teknologi yang lebih hijau.</p><p><br></p><p>1. Apa Itu Alkes Ramah Lingkungan?</p><p>Alkes ramah lingkungan adalah alat kesehatan yang diproduksi, digunakan, dan dibuang dengan memperhatikan prinsip keberlanjutan. Alkes ini dirancang untuk mengurangi dampak negatif terhadap lingkungan, seperti pengurangan sampah medis, penggunaan bahan yang dapat didaur ulang, serta mengurangi emisi karbon yang dihasilkan selama proses produksi dan distribusi.</p><p>Penggunaan alkes yang ramah lingkungan juga mencakup pemilihan bahan baku yang lebih aman, efisien, dan lebih sedikit menghasilkan polusi. Alat-alat ini tidak hanya memperhatikan kebutuhan kesehatan manusia, tetapi juga menjaga kesehatan planet kita.</p><p><br></p><p>2. Pengurangan Sampah Medis dengan Desain yang Berkelanjutan</p><p>Sampah medis adalah salah satu tantangan terbesar dalam industri kesehatan. Alat kesehatan sekali pakai seperti jarum suntik, masker bedah, dan kantong darah sering kali berakhir di tempat pembuangan sampah atau tempat pembuangan limbah berbahaya. Namun, seiring dengan meningkatnya kesadaran akan pentingnya keberlanjutan, beberapa produsen alat kesehatan mulai merancang produk yang lebih ramah lingkungan, seperti alat medis yang dapat digunakan kembali dan kemasan yang dapat didaur ulang.</p><p>Alkes yang dapat digunakan kembali, seperti alat bedah atau alat pemantauan kesehatan, memungkinkan pengurangan sampah medis yang dihasilkan dari penggunaan sekali pakai. Desain produk yang lebih tahan lama dan dapat didaur ulang juga mengurangi volume sampah yang harus dibuang.</p><p><br></p><p>3. Bahan yang Dapat Didaur Ulang dan Tidak Beracun</p><p>Salah satu langkah penting dalam pengembangan alkes ramah lingkungan adalah penggunaan bahan yang dapat didaur ulang atau yang tidak berbahaya bagi lingkungan. Misalnya, beberapa alat kesehatan sekarang menggunakan plastik biodegradable atau bahan yang lebih ramah lingkungan dibandingkan plastik konvensional yang membutuhkan waktu lama untuk terurai di alam.</p><p>Bahan lain yang semakin banyak digunakan adalah logam daur ulang dan kaca, yang dapat diproses kembali setelah digunakan. Selain itu, alkes yang menggunakan bahan kimia non-toksik membantu mengurangi dampak berbahaya terhadap lingkungan dan manusia.</p><p><br></p><p>4. Mengurangi Emisi Karbon dalam Proses Produksi</p><p>Proses produksi alat kesehatan seringkali melibatkan penggunaan energi yang besar, yang berkontribusi terhadap emisi karbon. Untuk itu, produsen alkes ramah lingkungan kini mulai memperhatikan aspek ini dengan memanfaatkan energi terbarukan dalam proses produksi mereka. Beberapa produsen juga berfokus pada pengurangan limbah produksi dengan menggunakan teknologi yang lebih efisien dan mengurangi pemborosan bahan baku.</p><p>Selain itu, pengemasan alkes juga mulai diperhatikan, dengan banyak produsen yang beralih menggunakan kemasan minimalis dan mengurangi penggunaan bahan pengemas yang tidak dapat didaur ulang, seperti styrofoam atau plastik yang sulit terurai.</p><p><br></p><p>5. Inovasi dalam Penggunaan Teknologi Digital</p><p>Alkes ramah lingkungan juga mencakup inovasi dalam teknologi digital yang dapat mengurangi kebutuhan akan produk fisik. Misalnya, alat medis digital seperti monitor tekanan darah digital, alat pemantauan glukosa, atau aplikasi kesehatan berbasis perangkat mobile yang dapat membantu pasien memantau kesehatannya tanpa memerlukan alat sekali pakai.</p><p>Penggunaan teknologi digital dalam sektor kesehatan juga mengurangi kebutuhan akan perangkat medis tradisional yang lebih besar dan lebih sulit didaur ulang. Dengan menggunakan aplikasi atau perangkat wearable yang terhubung dengan smartphone, pasien dan profesional medis dapat memantau kondisi kesehatan tanpa menghasilkan sampah atau limbah medis.</p><p><br></p><p>6. Alat Kesehatan yang Mendukung Keberlanjutan Energi</p><p>Beberapa alat kesehatan kini dirancang untuk mengurangi ketergantungan pada sumber energi fosil dengan menggunakan energi terbarukan atau sumber daya yang lebih efisien. Contohnya adalah alat kesehatan portabel yang menggunakan panel surya untuk pengisian daya, seperti alat bantu pernapasan atau perangkat pemantau kesehatan yang dapat digunakan di daerah terpencil yang belum memiliki akses listrik yang stabil.</p><p>Penggunaan energi terbarukan ini memungkinkan alkes digunakan lebih lama dan lebih efisien, serta mengurangi jejak karbon dalam jangka panjang.</p><p><br></p><p>7. Penyuluhan dan Pendidikan kepada Tenaga Kesehatan</p><p>Penting untuk melibatkan tenaga kesehatan dalam praktik keberlanjutan dengan memberikan penyuluhan tentang penggunaan alkes yang ramah lingkungan. Pendidikan ini bisa mencakup cara-cara mengurangi sampah medis, menggunakan alat yang dapat didaur ulang, serta memilih alat yang lebih ramah lingkungan. Dengan meningkatkan kesadaran tenaga medis dan masyarakat akan pentingnya penggunaan alkes yang lebih hijau, sektor kesehatan dapat berkontribusi lebih besar dalam menjaga keberlanjutan planet ini.</p><p><br></p><p>Kesimpulan</p><p>Alat kesehatan ramah lingkungan merupakan langkah penting menuju keberlanjutan dalam sektor kesehatan. Dengan mengurangi sampah medis, menggunakan bahan yang dapat didaur ulang, mengurangi emisi karbon, serta memanfaatkan teknologi yang lebih efisien dan ramah lingkungan, kita dapat membantu menjaga keseimbangan antara kesehatan manusia dan kelestarian planet ini. Oleh karena itu, penting bagi industri kesehatan untuk terus berinovasi dalam menciptakan alat-alat yang tidak hanya bermanfaat bagi pasien tetapi juga bagi bumi kita.</p><p>Dengan meningkatnya kesadaran tentang pentingnya keberlanjutan, kita berharap bahwa lebih banyak produsen alat kesehatan akan memperhatikan dampak lingkungan dalam setiap aspek produksi dan distribusi produk mereka, sehingga tercipta masa depan yang lebih sehat dan hijau bagi semua.</p>','2024-12-01',4,'1733195068_eco_tech.png','1733195068_eco_tech.png','Artikel Edukasi','Alat Kesehatan yang Ramah Lingkungan','Alat Kesehatan yang Ramah Lingkungan',NULL),(13,1,'Sambutan Ketua GAKESLAB Jawa Barat','<p>Assalamualaikum Warahmatullahi Wabarakatuh, Salam sejahtera bagi kita sekalian, Om Swastyastu , nama budaya ,salam kebajikan, salam sehat, sampurasun !!</p><p><br></p><p>Hanya karena Kasih Karunia dan Rahmat-Nya kita bisa sampai kepada hari ini, Kamis dua belas - dua belas - dua puluh empat (12-12-2024)untuk bersama menyaksikan momen bersejarah, yaitu peluncuran Website resmi Gakeslab Jawa Barat.</p><p>Peluncuran website ini merupakan salah satu langkah penting bagi Gakeslab Jawa Barat dalam menjawab tantangan dan kebutuhan di era digital. Kami menyadari bahwa digitalisasi adalah kunci untuk meningkatkan efisiensi, transparansi, dan konektivitas, baik di internal organisasi maupun dengan para mitra kami.</p><p>Website Gakeslab Jawa Barat ini dirancang untuk menjadi platform yang mendukung anggota kami dalam mempromosikan produk dan jasa mereka, memperluas jaringan komunikasi, serta memperkuat kolaborasi dengan berbagai pihak, khususnya dalam sektor produksi dan distribusi alat kesehatan. Kami yakin bahwa kehadiran website ini akan memberikan manfaat besar, tidak hanya bagi anggota, tetapi juga bagi seluruh pihak yang berhubungan dengan organisasi ini.</p><p>Pada kesempatan ini, saya ingin mengucapkan penghargaan dan terima kasih yang sebesar-besarnya kepada seluruh pihak yang telah berkontribusi dalam pengembangan website ini, mulai dari tim pengembang, desainer, hingga para pengurus dan anggota yang telah mendukung proses ini dengan sepenuh hati.</p><p>Kami juga mengundang seluruh hadirin untuk memberikan masukan atau saran demi pengembangan lebih lanjut, agar website ini benar-benar menjadi sarana yang efektif dan bermanfaat bagi semua pihak.</p><p>Akhir kata, dengan mengucapkan Bismillahirrahmanirrahim, saya secara resmi meluncurkan website Gakeslab Jawa Barat. Semoga website ini menjadi langkah awal dari kemajuan yang lebih besar untuk organisasi kita.</p><p>Terima kasih atas perhatian dan kerja sama semua pihak.</p><p>Wassalamualaikum Warahmatullahi Wabarakatuh,</p><p>Salam guyub !!!</p>','2024-12-12',6,'1733984836_WhatsApp_Image_2024-12-12_at_13_22_41.jpeg','1733984836_WhatsApp_Image_2024-12-12_at_13_22_41.jpeg','GAKESLAB Jabar - Sambutan Ketua','Sambutan Ketua GAKESLAB Jabar','Sambutan Ketua GAKESLAB Jabar',NULL);
/*!40000 ALTER TABLE `tab_artikel_detail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_artikel_kategori`
--

DROP TABLE IF EXISTS `tab_artikel_kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_artikel_kategori` (
  `id_kategori` int NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(255) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_artikel_kategori`
--

LOCK TABLES `tab_artikel_kategori` WRITE;
/*!40000 ALTER TABLE `tab_artikel_kategori` DISABLE KEYS */;
INSERT INTO `tab_artikel_kategori` VALUES (1,'Tips'),(2,'Kesehatan'),(3,'Medis'),(4,'Alkes'),(5,'Teknologi'),(6,'Berita');
/*!40000 ALTER TABLE `tab_artikel_kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_artikel_page`
--

DROP TABLE IF EXISTS `tab_artikel_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_artikel_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_artikel_page`
--

LOCK TABLES `tab_artikel_page` WRITE;
/*!40000 ALTER TABLE `tab_artikel_page` DISABLE KEYS */;
INSERT INTO `tab_artikel_page` VALUES (1,'Gakeslab Jabar - Artikel','Gakeslab Jabar, Gakeslab Jawa Barat','Gakeslab Jabar, Gakeslab Jawa Barat, Gabungan Alat Kesehatan Jawa Barat, Jawa Barat');
/*!40000 ALTER TABLE `tab_artikel_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_banner`
--

DROP TABLE IF EXISTS `tab_banner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_banner` (
  `id_banner` int NOT NULL AUTO_INCREMENT,
  `tipe` enum('hero','promo','earlybird') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'promo',
  `judul` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subjudul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_tombol` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mulai` date DEFAULT NULL,
  `selesai` date DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `urutan` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_banner`),
  KEY `idx_banner_tipe` (`tipe`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_banner`
--

LOCK TABLES `tab_banner` WRITE;
/*!40000 ALTER TABLE `tab_banner` DISABLE KEYS */;
INSERT INTO `tab_banner` VALUES (1,'hero','Pelatihan K3 Bersertifikat, Kerja Lebih Aman','PJK3 resmi Kemnaker RI. Instruktur berpengalaman, jadwal fleksibel, sertifikat diakui.','Lihat Jadwal','jadwal',NULL,NULL,NULL,1,1),(2,'earlybird','Early Bird: hemat hingga Rp 500.000','Daftar sebelum kuota batch awal habis dan dapatkan harga spesial.','Daftar Sekarang','daftar',NULL,NULL,NULL,1,1),(3,'promo','Paket Perusahaan','Diskon khusus untuk 5 peserta atau lebih dari satu perusahaan.','Konsultasi','kontak',NULL,NULL,NULL,1,1),(5,'hero','Sertifikasi BNSP & Kemnaker 2027','Jadwal public training sepanjang tahun, kuota terbatas 45 peserta per batch.','Lihat Jadwal','jadwal',NULL,NULL,NULL,1,2);
/*!40000 ALTER TABLE `tab_banner` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_batch_file`
--

DROP TABLE IF EXISTS `tab_batch_file`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_batch_file` (
  `id_file` int NOT NULL AUTO_INCREMENT,
  `id_jadwal` int NOT NULL,
  `tipe` enum('materi','sertifikat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'materi',
  `id_pendaftaran` int DEFAULT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_asli` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_file`),
  KEY `idx_bf_jadwal` (`id_jadwal`),
  KEY `idx_bf_reg` (`id_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_batch_file`
--

LOCK TABLES `tab_batch_file` WRITE;
/*!40000 ALTER TABLE `tab_batch_file` DISABLE KEYS */;
/*!40000 ALTER TABLE `tab_batch_file` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_berita_detail`
--

DROP TABLE IF EXISTS `tab_berita_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_berita_detail` (
  `id_berita` int NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `judul_berita` varchar(255) NOT NULL,
  `konten_berita` text NOT NULL,
  `tgl_pub_berita` datetime NOT NULL,
  `photo_berita` varchar(255) NOT NULL,
  `banner_berita` varchar(255) NOT NULL,
  `tags_id` int NOT NULL,
  `komentar` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id_berita`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_berita_detail`
--

LOCK TABLES `tab_berita_detail` WRITE;
/*!40000 ALTER TABLE `tab_berita_detail` DISABLE KEYS */;
INSERT INTO `tab_berita_detail` VALUES (2,1,'Kejayaan Baru Gakeslab Indonesia: Rd Kartono Dwidjosewojo Terpilih sebagai Ketua Umum 2023-2027','<p>Selamat dan sukses atas terpilihnya Bapak Rd Kartono Dwidjosewojo sebagai KETUM TERPILIH GAKESLAB INDONESIA 2023 – 2027</p><p>Selamat juga kepada Bapak Avissena sebagai Sekjen Gakeslab Indonesia</p><p>Selamat kepada Bapak Hariyono sebagai Ketua Dewan Etik</p><p>Terima kasih kepada Bapak Sugihadi dan Bapak dr Rendy serta Panitia Munas VIII yang sukses menjalankan periode 2023-2027</p><p>Berharap semua hasil MUNAS bisa dilaksanakan dan pengda2 bisa berdayakan demi sukses bersama</p><p>Gakeslab Indonesia</p><p>Jaya Jaya Jaya!</p>','2023-11-21 00:00:00','1733976531_WhatsApp_Image_2024-12-12_at_11_07_02_(1).jpeg','1733976531_WhatsApp_Image_2024-12-12_at_11_07_02_(1).jpeg',4,'Off','Gakeslab Jabar - Kejayaan Baru Gakeslab Indonesia','Kejayaan Baru Gakeslab Indonesia: Rd Kartono Dwidjosewojo Terpilih sebagai Ketua Umum 2023-2027','Kejayaan Baru Gakeslab Indonesia: Rd Kartono Dwidjosewojo Terpilih sebagai Ketua Umum 2023-2027'),(3,1,'Teknologi Renal Denervation untuk Hipertensi oleh Medtronic','<p>Teknologi renal denervation yang dikembangkan oleh Medtronic untuk mengobati hipertensi adalah sistem denervasi ginjal Symplicity Spyral: </p><ul><li>Prosedur ini menggunakan energi frekuensi radio (RF) untuk membakar saraf-saraf di dekat ginjal yang dapat menyebabkan tekanan darah tinggi. </li><li>Prosedur ini dilakukan dengan kateter ablasi yang minimal invasif. </li><li>Prosedur ini bertujuan untuk mengganggu sinyal simpatik yang terlalu aktif antara ginjal dan otak. </li><li>Prosedur ini telah disetujui di lebih dari 60 negara di seluruh dunia. </li></ul><p>Medtronic mengklaim bahwa prosedur ini dapat menurunkan tekanan darah secara berkelanjutan dan tahan lama hingga tiga tahun. Dalam satu uji coba acak, pasien yang menjalani prosedur Symplicity dapat mengonsumsi lebih sedikit obat selama penelitian berlangsung. </p>','2024-01-15 00:00:00','1730916637_RENAL-DENERVATION-min.jpeg','1730916637_RENAL-DENERVATION-min.jpeg',8,'Off','Gakeslab Jabar - Teknologi Renal Denervation untuk Hipertensi oleh Medtronic','Teknologi Renal Denervation untuk Hipertensi oleh Medtronic','Teknologi Renal Denervation untuk Hipertensi oleh Medtronic'),(4,1,'Sistem Robotic Surgery CORI untuk Bedah Ortopedi oleh Smith+Nephew','<p>Sistem Bedah CORI dari Smith+Nephew adalah sistem bedah berbantuan robot yang digunakan untuk operasi lutut total dan unikompartemen. Sistem ini menggunakan teknologi robotika genggam untuk membantu dokter bedah ortopedi merencanakan dan melakukan prosedur bedah. </p><p><br></p><p>Berikut beberapa fitur Sistem Bedah CORI:</p><p><br></p><p><strong>Model digital 3D lutut</strong></p><p>Pada awal operasi, dokter bedah akan membuat model digital 3D lutut pasien yang disesuaikan. </p><p><br></p><p><strong>Alat pahat robotik</strong></p><p>Sistem ini dilengkapi dengan alat pahat robotik canggih yang dapat digunakan untuk mengangkat permukaan tulang yang perlu diangkat. </p><p><br></p><p><strong>Instrumen pemotong genggam</strong></p><p>Instrumen pemotong genggam ini memiliki atribut robotik yang dapat menghentikan putaran duri instrumen saat berada di luar area yang ditandai. </p><p><br></p><p><strong>Pilihan implan lutut</strong></p><p>Sistem ini menawarkan berbagai pilihan implan lutut, termasuk implan yang terbuat dari bahan OXINIUM ? Zirkonium Teroksidasi yang diklaim lebih tahan lama. </p><p><br></p><p><strong>Perencana Virtual CORI</strong></p><p>Perangkat lunak interaktif ini dapat digunakan oleh dokter bedah untuk membiasakan diri membuat rencana bedah. </p><p><br></p><p>Sistem Bedah CORI tidak cocok untuk semua orang. Beberapa kondisi yang menyebabkan pasien tidak bisa menjalani prosedur dengan CORI, yaitu: Anak-anak, Wanita hamil, Pasien yang memiliki gangguan mental atau neuromuskular, Pasien obesitas.</p>','2024-01-17 00:00:00','1730917022_download.jpeg','1730917022_download.jpeg',8,'Off','Gakeslab Jabar - Sistem Robotic Surgery CORI untuk Bedah Ortopedi oleh Smith+Nephew','Sistem Robotic Surgery CORI untuk Bedah Ortopedi oleh Smith+Nephew','Sistem Robotic Surgery CORI untuk Bedah Ortopedi oleh Smith+Nephew'),(7,1,'Supporting Program Eliminasi TB di Jawa Barat Bersama Tauns Lab Shozouka dan Peneliti Tokyo University','<p>Bandung, 23 September 2024 – Dalam rangka mendukung program eliminasi tuberkulosis (TB) di Indonesia, GAKESLAB Jawa Barat memfasilitasi pertemuan dan kolaborasi antara para mitra internasional dengan pihak Dinkes Jabar di Puskesmas Pasir Kaliki, Bandung.</p><p><br></p><p>Provinsi Jawa Barat dipilih karena tingginya jumlah kasus TB, yang menjadikannya salah satu dari empat provinsi dengan target eliminasi TB pada 2030. Kolaborasi ini bertujuan mempercepat diagnosis dan pengobatan TB di Jawa Barat melalui inovasi teknologi diagnostik yang diperkenalkan oleh Tauns Lab Shizuoka dan didukung oleh penelitian dari Universitas Tokyo.</p><p><br></p><p>GAKESLAB Jawa Barat memainkan peran kunci dalam mempertemukan Tauns Lab Shizuoka Japan dan Universitas Tokyo dengan Dinas Kesehatan Jawa Barat, serta memfasilitasi proses kolaborasi ini. </p><p><br></p><p>Dengan adanya kolaborasi ini, diharapkan tercapai percepatan eliminasi TB di Jawa Barat, sebagai bagian dari visi Indonesia bebas TB pada tahun 2050.</p>','2024-09-23 00:00:00','1732264353_IMG-20241122-WA0013.jpg','1732264330_IMG-20241122-WA0013.jpg',5,'On','Supporting Program','Tuberkulosis, Gakeslab Jawa Barat, Gakeslab Indonesia',''),(8,1,'GAKESLAB JABAR SUKSES GELAR PELATIHAN CDAKB UNTUK PJT PADA 28-29 NOVEMBER 2024','<p>GAKESLAB Jabar Sukses Gelar Pelatihan CDAKB untuk PJT pada 28-29 November 2024</p><p><br></p><p>Favehotel Padjadjaran Bogor, 28-29 November 2024 – Dalam upaya meningkatkan kompetensi dan profesionalisme Penanggung Jawab Teknis (PJT) Alat Kesehatan, GAKESLAB Jabar telah menyelenggarakan Pelatihan Cara Distribusi Alat Kesehatan yang Baik (CDAKB). Kegiatan ini berlangsung selama dua hari dan diikuti oleh 59 perusahaan dari berbagai wilayah di Indonesia.</p><p><br></p><p>Pelatihan ini bertujuan untuk memberikan pemahaman mendalam terkait regulasi distribusi alat kesehatan yang berlaku di Indonesia, mulai dari pengelolaan gudang hingga pengawasan mutu. Para peserta juga dibekali dengan keterampilan praktis untuk memastikan alat kesehatan yang didistribusikan tetap aman, berkualitas, dan sesuai standar yang ditetapkan oleh Kementerian Kesehatan.</p><p><br></p><p>Ketua GAKESLAB Jabar menyampaikan bahwa pelatihan ini merupakan bagian dari komitmen organisasi dalam mendukung penguatan sistem kesehatan di Indonesia. “Kami berharap melalui pelatihan ini, para PJT dapat lebih memahami peran strategis mereka dalam menjaga keamanan dan mutu alat kesehatan yang beredar di masyarakat,” ujar beliau.</p><p><br></p><p>Pelatihan ditutup dengan sesi evaluasi, yang menunjukkan tingkat kelulusan 100?ri seluruh peserta. Hal ini mencerminkan dedikasi dan keseriusan para peserta dalam meningkatkan kompetensi mereka di bidang distribusi alat kesehatan.</p><p><br></p><p>Dengan terlaksananya pelatihan ini, GAKESLAB Jabar terus menunjukkan komitmennya dalam mendukung pengembangan profesional di industri alat kesehatan, demi terciptanya pelayanan kesehatan yang lebih baik di Indonesia.</p><p><br></p><p>Selain memberikan materi teoretis, pelatihan ini juga dilengkapi dengan sesi diskusi interaktif dan studi kasus yang relevan dengan tantangan yang sering dihadapi oleh para Penanggung Jawab Teknis (PJT) dalam menjalankan tugasnya. Para peserta mendapatkan wawasan baru tentang praktik distribusi yang efisien, manajemen risiko, dan pentingnya pelaporan yang transparan dalam memastikan alat kesehatan memenuhi standar regulasi yang berlaku.</p><p><br></p><p>Pelatihan ini menjadi salah satu bentuk dukungan nyata GAKESLAB Jabar terhadap terciptanya sistem distribusi alat kesehatan yang baik dan terpercaya. Dengan memperkuat kompetensi para PJT, organisasi ini berkontribusi langsung pada peningkatan kualitas layanan kesehatan masyarakat.</p><p><br></p><p>Kegiatan ini juga mempertegas peran strategis GAKESLAB Jabar sebagai mitra pemerintah dan industri dalam mendukung upaya peningkatan mutu dan keamanan alat kesehatan di Indonesia. Pelatihan CDAKB diharapkan dapat menjadi agenda rutin yang memperkuat sinergi antara pemerintah, industri, dan tenaga profesional di bidang alat kesehatan.</p><p><br></p><p>Keberhasilan pelatihan ini memberikan optimisme bahwa dengan kompetensi yang terus ditingkatkan, PJT mampu menjawab tantangan distribusi alat kesehatan di era yang semakin kompleks, serta mendukung pencapaian visi Indonesia sehat melalui pelayanan kesehatan yang berkualitas.</p>','2024-11-28 00:00:00','1733129468_WhatsApp_Image_2024-11-28_at_17_42_30.jpeg','1733129468_WhatsApp_Image_2024-11-28_at_17_42_30.jpeg',5,'On','BERITA KEGIATAN','Pelatihan CDAKB PJT, GAKESLAB Indonesia, GAKESLAB Jawa Barat',''),(9,1,'GAKESLAB JABAR SUKSES GELAR PELATIHAN CPAKB UNTUK PJT PADA 06-07 MARET 2024','<p>Bekasi, 6-7 Maret 2024 – Guna mendukung peningkatan kompetensi Penanggung Jawab Teknis (PJT) di bidang alat kesehatan, GAKESLAB Jawa Barat telah menyelenggarakan Pelatihan Cara Pembuatan Alat Kesehatan yang Baik (CPAKB). Pelatihan yang diadakan di Hotel Merapi Merbabu Bekasi ini diikuti oleh puluhan peserta dari berbagai perusahaan alat kesehatan.</p><p><br></p><p>Kegiatan ini bertujuan untuk membekali peserta dengan pemahaman terkait standar dan regulasi dalam proses pembuatan alat kesehatan. Melalui pelatihan ini, para PJT diharapkan mampu memastikan setiap produk yang dihasilkan memenuhi standar keamanan, mutu, dan efektivitas yang ditetapkan oleh regulasi nasional.</p><p><br></p><p>Selama dua hari pelatihan, peserta mendapatkan materi mengenai pengendalian mutu, manajemen risiko dalam proses produksi, tata kelola dokumentasi, hingga simulasi audit untuk memastikan kepatuhan terhadap standar CPAKB. Kegiatan ini juga dilengkapi dengan diskusi interaktif dan studi kasus untuk membantu peserta memahami penerapan standar di lapangan.</p><p><br></p><p>Ketua GAKESLAB Jabar dalam sambutannya menyampaikan bahwa pelatihan ini merupakan salah satu langkah strategis untuk meningkatkan daya saing industri alat kesehatan Indonesia. Ia berharap, melalui pelatihan ini, para PJT dapat menjalankan tugasnya dengan lebih profesional dan kompeten.</p><p><br></p><p>Pelatihan CPAKB ini menegaskan komitmen GAKESLAB Jabar dalam mendukung penguatan industri alat kesehatan di Indonesia. Dengan kompetensi PJT yang terus ditingkatkan, diharapkan industri alat kesehatan di Tanah Air mampu bersaing di tingkat global.</p><p><br></p><p>GAKESLAB Jabar juga menekankan bahwa pelatihan ini menjadi bagian dari upaya mendukung implementasi regulasi yang ditetapkan oleh Kementerian Kesehatan. Dengan adanya pelatihan ini, perusahaan alat kesehatan diharapkan tidak hanya mematuhi standar nasional, tetapi juga mampu menyesuaikan dengan perkembangan dan tuntutan pasar global.</p><p><br></p><p>Seluruh peserta yang mengikuti pelatihan berhasil menyelesaikan seluruh rangkaian kegiatan dengan hasil yang memuaskan. Evaluasi akhir menunjukkan bahwa pemahaman mereka mengenai CPAKB meningkat secara signifikan. Hal ini menjadi indikator keberhasilan pelatihan dalam memberikan manfaat nyata bagi peningkatan kompetensi peserta.</p><p><br></p><p>Di akhir acara, panitia pelatihan menyampaikan apresiasi kepada seluruh peserta atas dedikasi dan partisipasi aktif mereka selama kegiatan berlangsung. Peserta juga mengungkapkan rasa puas atas materi dan pengalaman yang diberikan selama pelatihan. Beberapa peserta bahkan menyampaikan bahwa pelatihan ini memberikan wawasan baru yang sangat berguna untuk mendukung tugas dan tanggung jawab mereka di perusahaan masing-masing.</p><p><br></p><p>Dengan suksesnya pelatihan ini, GAKESLAB Jabar berkomitmen untuk terus menyelenggarakan program-program pelatihan yang relevan dan berkualitas. Pelatihan CPAKB ini diharapkan menjadi agenda rutin yang akan terus dikembangkan guna mendukung terciptanya industri alat kesehatan yang lebih profesional, kompetitif, dan terpercaya di masa mendatang.</p>','2024-03-07 00:00:00','1733190280_WhatsApp_Image_2024-12-03_at_08_43_03.jpeg','1733190280_WhatsApp_Image_2024-12-03_at_08_43_03.jpeg',5,'On','Kegiatan Pelatihan PJT','Pelatihan CPAKB, Pelatihan PJT, Gakeslab Indonesia, Gakeslab Jawa Barat','Pelatihan CPAKB, Pelatihan PJT, Gakeslab Indonesia, Gakeslab Jawa Barat'),(10,1,'GAKESLAB Jabar Lakukan Kunjungan Silaturahmi ke Dinas Kesehatan Provinsi Jawa Barat','<p>Bandung, 28 Maret 2024 – GAKESLAB Jawa Barat mengadakan kunjungan silaturahmi ke Dinas Kesehatan Provinsi Jawa Barat pada hari ini. Kunjungan ini bertujuan untuk mempererat hubungan antara kedua lembaga dalam upaya mendukung peningkatan kualitas kesehatan di Jawa Barat.</p><p><br></p><p>Pertemuan ini membahas berbagai hal terkait kolaborasi dalam pengawasan alat kesehatan, serta upaya bersama untuk memperkuat layanan kesehatan di provinsi ini. Selain itu, kedua pihak juga membahas langkah-langkah strategis yang dapat diambil untuk meningkatkan efektivitas program-program kesehatan yang ada.</p><p><br></p><p>Melalui silaturahmi ini, diharapkan tercipta hubungan yang lebih erat antara GAKESLAB Jabar dan Dinas Kesehatan Provinsi Jawa Barat, serta membuka peluang bagi kolaborasi lebih lanjut dalam mewujudkan Jawa Barat yang lebih sehat. Kegiatan ini menjadi momentum penting dalam memperkuat peran kedua lembaga dalam mendukung program kesehatan yang bermanfaat bagi masyarakat luas.</p>','2024-03-28 00:00:00','1733191062_WhatsApp_Image_2024-12-03_at_08_46_08_(1).jpeg','1733191062_WhatsApp_Image_2024-12-03_at_08_46_08_(1).jpeg',5,'On','Kegiatan Kunjungan Silaturahmi','Silaturahmi, Dinas Kesehatan Jawa Barat, Gakeslab Jawa Barat, Gakeslab Indonesia','Silaturahmi, Dinas Kesehatan Jawa Barat, Gakeslab Jawa Barat, Gakeslab Indonesia'),(11,1,'GAKESLAB Jabar Lakukan Kunjungan ke PT Muara Sakti Utama di Citeureup Bogor','<p>Bogor, 22 Juli 2024 – GAKESLAB Jawa Barat melakukan kunjungan ke PT Muara Sakti Utama di CIteureup, Bogor, untuk memperkuat hubungan kerja sama dalam pengembangan industri alat kesehatan di wilayah Jawa Barat. Kunjungan ini bertujuan untuk mempelajari lebih dalam proses produksi dan pengawasan alat kesehatan yang diterapkan oleh PT Muara Sakti Utama serta untuk menjajaki peluang kolaborasi yang dapat mendukung pengawasan alat kesehatan yang lebih efektif di daerah.</p><p><br></p><p>Selama kunjungan, pihak GAKESLAB Jabar berkesempatan untuk meninjau fasilitas produksi PT Muara Sakti Utama, yang dikenal memiliki standar tinggi dalam pembuatan alat kesehatan. Kunjungan ini juga menjadi kesempatan untuk berdiskusi mengenai berbagai tantangan dan peluang yang ada dalam industri alat kesehatan, khususnya terkait dengan penerapan teknologi terbaru dalam produksi dan pengawasan alat kesehatan yang aman dan berkualitas.</p><p><br></p><p>Kegiatan ini diharapkan dapat memperkuat sinergi antara GAKESLAB Jabar dan industri kesehatan, serta mendorong inovasi dalam pengawasan dan distribusi alat kesehatan di Jawa Barat. Diharapkan pula, melalui kunjungan ini, tercipta kerja sama yang saling menguntungkan dalam meningkatkan kualitas produk alat kesehatan yang beredar di pasar.</p>','2024-07-22 00:00:00','1733191606_WhatsApp_Image_2024-12-03_at_09_05_09.jpeg','1733191606_WhatsApp_Image_2024-12-03_at_09_05_09.jpeg',5,'On','Kunjungan Silaturahmi','Kunjungan SIlaturahmi, Gakeslab Jasa Barat','Kunjungan SIlaturahmi, Gakeslab Jasa Barat'),(12,1,'Webinar Cara Distribusi Alat Kesehatan yang Baik (CDAKB) Diselenggarakan oleh GAKESLAB Jabar','<p>Bandung, 27 Juli 2024 – GAKESLAB Jawa Barat menggelar webinar dengan tema “Cara Distribusi Alat Kesehatan yang Baik (CDAKB)” untuk memberikan wawasan yang lebih dalam mengenai prinsip-prinsip distribusi alat kesehatan yang tepat, aman, dan sesuai standar. Kegiatan ini bertujuan untuk meningkatkan pemahaman para pelaku industri, distributor, dan fasilitas kesehatan tentang pentingnya sistem distribusi yang baik dalam menjamin kualitas dan keamanan alat kesehatan yang beredar di pasar.</p><p><br></p><p>Webinar ini menghadirkan para ahli dan praktisi di bidang distribusi alat kesehatan yang membahas berbagai aspek terkait tata kelola distribusi yang efektif, pengawasan yang ketat, serta tantangan yang sering dihadapi dalam proses distribusi alat kesehatan. Salah satu fokus utama adalah pentingnya pemahaman mengenai regulasi dan prosedur yang harus dipatuhi untuk memastikan alat kesehatan sampai ke tangan pengguna dengan kondisi yang aman dan berkualitas.</p><p><br></p><p>GAKESLAB Jabar berharap melalui webinar ini, para peserta dapat lebih memahami pentingnya sistem distribusi yang baik sebagai bagian dari upaya untuk meningkatkan layanan kesehatan yang aman dan terpercaya di Jawa Barat. Selain itu, kegiatan ini juga bertujuan untuk mendorong kesadaran akan perlunya kepatuhan terhadap standar yang telah ditetapkan untuk menjamin distribusi alat kesehatan yang efektif dan efisien.</p>','2024-07-27 00:00:00','1733192039_WhatsApp_Image_2024-12-03_at_09_12_36.jpeg','1733192039_WhatsApp_Image_2024-12-03_at_09_12_36.jpeg',5,'On','Kegiatan Seminar dan Pelatihan','Webinar CDAKB PJT, Gakeslab Jawa Barat','Webinar CDAKB PJT, Gakeslab Jawa Barat'),(13,1,'GAKESLAB JABAR SUKSES GELAR PELATIHAN CDAKB UNTUK PJT PADA 11-12 JANUARI 2024','<p>GAKESLAB Jabar Sukses Gelar Pelatihan CDAKB untuk PJT pada 11-12 Januari 2024</p><p><br></p><p>Bekasi, 11-12 Januari 2024 – Dalam upaya meningkatkan kompetensi dan profesionalisme Penanggung Jawab Teknis (PJT) Alat Kesehatan, GAKESLAB Jabar telah menyelenggarakan Pelatihan Cara Distribusi Alat Kesehatan yang Baik (CDAKB). Kegiatan ini berlangsung selama dua hari dan diikuti oleh 60 perusahaan dari berbagai wilayah di Indonesia.</p><p><br></p><p>Pelatihan ini bertujuan untuk memberikan pemahaman mendalam terkait regulasi distribusi alat kesehatan yang berlaku di Indonesia, mulai dari pengelolaan gudang hingga pengawasan mutu. Para peserta juga dibekali dengan keterampilan praktis untuk memastikan alat kesehatan yang didistribusikan tetap aman, berkualitas, dan sesuai standar yang ditetapkan oleh Kementerian Kesehatan.</p><p><br></p><p>Pelatihan ditutup dengan sesi evaluasi, yang menunjukkan tingkat kelulusan 100% seluruh peserta. Hal ini mencerminkan dedikasi dan keseriusan para peserta dalam meningkatkan kompetensi mereka di bidang distribusi alat kesehatan.</p><p><br></p><p>Dengan terlaksananya pelatihan ini, GAKESLAB Jabar terus menunjukkan komitmennya dalam mendukung pengembangan profesional di industri alat kesehatan, demi terciptanya pelayanan kesehatan yang lebih baik di Indonesia.</p><p><br></p><p>Selain memberikan materi teoretis, pelatihan ini juga dilengkapi dengan sesi diskusi interaktif dan studi kasus yang relevan dengan tantangan yang sering dihadapi oleh para Penanggung Jawab Teknis (PJT) dalam menjalankan tugasnya. Para peserta mendapatkan wawasan baru tentang praktik distribusi yang efisien, manajemen risiko, dan pentingnya pelaporan yang transparan dalam memastikan alat kesehatan memenuhi standar regulasi yang berlaku.</p><p><br></p><p>Pelatihan ini menjadi salah satu bentuk dukungan nyata GAKESLAB Jabar terhadap terciptanya sistem distribusi alat kesehatan yang baik dan terpercaya. Dengan memperkuat kompetensi para PJT, organisasi ini berkontribusi langsung pada peningkatan kualitas layanan kesehatan masyarakat.</p><p><br></p><p>Kegiatan ini juga mempertegas peran strategis GAKESLAB Jabar sebagai mitra pemerintah dan industri dalam mendukung upaya peningkatan mutu dan keamanan alat kesehatan di Indonesia. Pelatihan CDAKB diharapkan dapat menjadi agenda rutin yang memperkuat sinergi antara pemerintah, industri, dan tenaga profesional di bidang alat kesehatan.</p><p><br></p><p>Keberhasilan pelatihan ini memberikan optimisme bahwa dengan kompetensi yang terus ditingkatkan, PJT mampu menjawab tantangan distribusi alat kesehatan di era yang semakin kompleks, serta mendukung pencapaian visi Indonesia sehat melalui pelayanan kesehatan yang berkualitas.</p>','2024-01-12 00:00:00','1733193498_WhatsApp_Image_2024-12-03_at_09_36_55.jpeg','1733193498_WhatsApp_Image_2024-12-03_at_09_36_55.jpeg',5,'On','Pelatihan CDAKB PJT','Pelatihan CDAKB PJT, Gakeslab Jawa Barat','Pelatihan CDAKB PJT, Gakeslab Jawa Barat'),(14,1,'GAKESLAB JABAR SUKSES GELAR PELATIHAN CDAKB UNTUK PJT PADA 08-09 AGUSTUS 2024','<p>GAKESLAB Jabar Sukses Gelar Pelatihan CDAKB untuk PJT pada 08-09 Agustus 2024</p><p><br></p><p>Bekasi, 08-09 Agustus 2024 – Dalam upaya meningkatkan kompetensi dan profesionalisme Penanggung Jawab Teknis (PJT) Alat Kesehatan, GAKESLAB Jabar telah menyelenggarakan Pelatihan Cara Distribusi Alat Kesehatan yang Baik (CDAKB). Kegiatan ini berlangsung selama dua hari dan diikuti oleh 59 perusahaan dari berbagai wilayah di Indonesia.</p><p><br></p><p>Pelatihan ini bertujuan untuk memberikan pemahaman mendalam terkait regulasi distribusi alat kesehatan yang berlaku di Indonesia, mulai dari pengelolaan gudang hingga pengawasan mutu. Para peserta juga dibekali dengan keterampilan praktis untuk memastikan alat kesehatan yang didistribusikan tetap aman, berkualitas, dan sesuai standar yang ditetapkan oleh Kementerian Kesehatan.</p><p><br></p><p>Pelatihan ditutup dengan sesi evaluasi, yang menunjukkan tingkat kelulusan 100% seluruh peserta. Hal ini mencerminkan dedikasi dan keseriusan para peserta dalam meningkatkan kompetensi mereka di bidang distribusi alat kesehatan.</p><p><br></p><p>Dengan terlaksananya pelatihan ini, GAKESLAB Jabar terus menunjukkan komitmennya dalam mendukung pengembangan profesional di industri alat kesehatan, demi terciptanya pelayanan kesehatan yang lebih baik di Indonesia.</p><p><br></p><p>Selain memberikan materi teoretis, pelatihan ini juga dilengkapi dengan sesi diskusi interaktif dan studi kasus yang relevan dengan tantangan yang sering dihadapi oleh para Penanggung Jawab Teknis (PJT) dalam menjalankan tugasnya. Para peserta mendapatkan wawasan baru tentang praktik distribusi yang efisien, manajemen risiko, dan pentingnya pelaporan yang transparan dalam memastikan alat kesehatan memenuhi standar regulasi yang berlaku.</p><p><br></p><p>Pelatihan ini menjadi salah satu bentuk dukungan nyata GAKESLAB Jabar terhadap terciptanya sistem distribusi alat kesehatan yang baik dan terpercaya. Dengan memperkuat kompetensi para PJT, organisasi ini berkontribusi langsung pada peningkatan kualitas layanan kesehatan masyarakat.</p><p><br></p><p>Kegiatan ini juga mempertegas peran strategis GAKESLAB Jabar sebagai mitra pemerintah dan industri dalam mendukung upaya peningkatan mutu dan keamanan alat kesehatan di Indonesia. Pelatihan CDAKB diharapkan dapat menjadi agenda rutin yang memperkuat sinergi antara pemerintah, industri, dan tenaga profesional di bidang alat kesehatan.</p><p><br></p><p>Keberhasilan pelatihan ini memberikan optimisme bahwa dengan kompetensi yang terus ditingkatkan, PJT mampu menjawab tantangan distribusi alat kesehatan di era yang semakin kompleks, serta mendukung pencapaian visi Indonesia sehat melalui pelayanan kesehatan yang berkualitas.</p>','2024-08-09 00:00:00','1733193639_WhatsApp_Image_2024-12-03_at_09_25_36.jpeg','1733193639_WhatsApp_Image_2024-12-03_at_09_25_36.jpeg',5,'On','Pelatihan CDAKB PJT','Pelatihan CDAKB PJT, Gakeslab Jawa Barat','Pelatihan CDAKB PJT, Gakeslab Jawa Barat'),(15,1,'Sambutan Ketua GAKESLAB Jabar','<p>Assalamualaikum Warahmatullahi Wabarakatuh, Salam sejahtera bagi kita sekalian, Om Swastyastu , nama budaya ,salam kebajikan, salam sehat, sampurasun !!</p><p><br></p><p>Hanya karena Kasih Karunia dan Rahmat-Nya kita bisa sampai kepada hari ini, Kamis dua belas - dua belas - dua puluh empat (12-12-2024)untuk bersama menyaksikan momen bersejarah, yaitu peluncuran Website resmi Gakeslab Jawa Barat.</p><p>Peluncuran website ini merupakan salah satu langkah penting bagi Gakeslab Jawa Barat dalam menjawab tantangan dan kebutuhan di era digital. Kami menyadari bahwa digitalisasi adalah kunci untuk meningkatkan efisiensi, transparansi, dan konektivitas, baik di internal organisasi maupun dengan para mitra kami.</p><p>Website Gakeslab Jawa Barat ini dirancang untuk menjadi platform yang mendukung anggota kami dalam mempromosikan produk dan jasa mereka, memperluas jaringan komunikasi, serta memperkuat kolaborasi dengan berbagai pihak, khususnya dalam sektor produksi dan distribusi alat kesehatan. Kami yakin bahwa kehadiran website ini akan memberikan manfaat besar, tidak hanya bagi anggota, tetapi juga bagi seluruh pihak yang berhubungan dengan organisasi ini.</p><p>Pada kesempatan ini, saya ingin mengucapkan penghargaan dan terima kasih yang sebesar-besarnya kepada seluruh pihak yang telah berkontribusi dalam pengembangan website ini, mulai dari tim pengembang, desainer, hingga para pengurus dan anggota yang telah mendukung proses ini dengan sepenuh hati.</p><p>Kami juga mengundang seluruh hadirin untuk memberikan masukan atau saran demi pengembangan lebih lanjut, agar website ini benar-benar menjadi sarana yang efektif dan bermanfaat bagi semua pihak.</p><p>Akhir kata, dengan mengucapkan Bismillahirrahmanirrahim, saya secara resmi meluncurkan website Gakeslab Jawa Barat. Semoga website ini menjadi langkah awal dari kemajuan yang lebih besar untuk organisasi kita.</p><p>Terima kasih atas perhatian dan kerja sama semua pihak.</p><p>Wassalamualaikum Warahmatullahi Wabarakatuh,</p><p>Salam guyub !!!</p>','2024-12-12 00:00:00','1733984870_WhatsApp_Image_2024-12-12_at_13_22_41.jpeg','1733984870_WhatsApp_Image_2024-12-12_at_13_22_41.jpeg',5,'On','Sambutan Ketua GAKESLAB Jabar','Sambutan Ketua GAKESLAB Jabar','Sambutan Ketua GAKESLAB Jabar');
/*!40000 ALTER TABLE `tab_berita_detail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_berita_kategori`
--

DROP TABLE IF EXISTS `tab_berita_kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_berita_kategori` (
  `id_kategori` int NOT NULL AUTO_INCREMENT,
  `kategori` varchar(255) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_berita_kategori`
--

LOCK TABLES `tab_berita_kategori` WRITE;
/*!40000 ALTER TABLE `tab_berita_kategori` DISABLE KEYS */;
INSERT INTO `tab_berita_kategori` VALUES (1,'Berita'),(2,'Artikel'),(3,'Kegiatan');
/*!40000 ALTER TABLE `tab_berita_kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_berita_komentar`
--

DROP TABLE IF EXISTS `tab_berita_komentar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_berita_komentar` (
  `id_komentar` int NOT NULL AUTO_INCREMENT,
  `berita_id` int NOT NULL,
  `member_id` int NOT NULL,
  `berita_komentar` text NOT NULL,
  `tgl_komentar` datetime NOT NULL,
  PRIMARY KEY (`id_komentar`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_berita_komentar`
--

LOCK TABLES `tab_berita_komentar` WRITE;
/*!40000 ALTER TABLE `tab_berita_komentar` DISABLE KEYS */;
INSERT INTO `tab_berita_komentar` VALUES (4,1,7,'Luar biasa','2024-11-15 16:01:05');
/*!40000 ALTER TABLE `tab_berita_komentar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_berita_komentar_replay`
--

DROP TABLE IF EXISTS `tab_berita_komentar_replay`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_berita_komentar_replay` (
  `id_replay` int NOT NULL AUTO_INCREMENT,
  `komentar_id` int NOT NULL,
  `member_id` int DEFAULT NULL,
  `admin_id` int DEFAULT NULL,
  `replay_komentar` text NOT NULL,
  `tgl_replay` datetime NOT NULL,
  PRIMARY KEY (`id_replay`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_berita_komentar_replay`
--

LOCK TABLES `tab_berita_komentar_replay` WRITE;
/*!40000 ALTER TABLE `tab_berita_komentar_replay` DISABLE KEYS */;
INSERT INTO `tab_berita_komentar_replay` VALUES (2,4,NULL,1,'Thanks','2024-11-16 22:20:32'),(3,4,7,NULL,'Good','2024-11-16 22:21:15'),(5,4,7,NULL,'mantap','2024-11-16 22:37:54'),(7,5,10,NULL,'Coba balas komentar','2024-11-18 00:44:45');
/*!40000 ALTER TABLE `tab_berita_komentar_replay` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_berita_page`
--

DROP TABLE IF EXISTS `tab_berita_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_berita_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_berita_page`
--

LOCK TABLES `tab_berita_page` WRITE;
/*!40000 ALTER TABLE `tab_berita_page` DISABLE KEYS */;
INSERT INTO `tab_berita_page` VALUES (1,'Gakeslab Jabar - Berita','Gakeslab Jabar, Gakeslab Jawa Barat','Gakeslab Jabar, Gakeslab Jawa Barat, Gabungan Alat Kesehatan Jawa Barat, Jawa Barat');
/*!40000 ALTER TABLE `tab_berita_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_berita_tags`
--

DROP TABLE IF EXISTS `tab_berita_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_berita_tags` (
  `id_tags` int NOT NULL AUTO_INCREMENT,
  `nama_tags` varchar(255) NOT NULL,
  PRIMARY KEY (`id_tags`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_berita_tags`
--

LOCK TABLES `tab_berita_tags` WRITE;
/*!40000 ALTER TABLE `tab_berita_tags` DISABLE KEYS */;
INSERT INTO `tab_berita_tags` VALUES (1,'Laboratorium'),(2,'Alat Lab'),(3,'Alkes'),(4,'Profile'),(5,'Kegiatan'),(6,'Kesehatan Umum'),(7,'Penyakit'),(8,'Teknologi'),(9,'Perawatan'),(10,'Lingkungan Masyarakat');
/*!40000 ALTER TABLE `tab_berita_tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_cabang`
--

DROP TABLE IF EXISTS `tab_cabang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_cabang` (
  `id_cabang` int NOT NULL AUTO_INCREMENT,
  `nama_cabang` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe_cabang` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id_cabang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_cabang`
--

LOCK TABLES `tab_cabang` WRITE;
/*!40000 ALTER TABLE `tab_cabang` DISABLE KEYS */;
/*!40000 ALTER TABLE `tab_cabang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_daftar_page`
--

DROP TABLE IF EXISTS `tab_daftar_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_daftar_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_keyword` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_desc` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_daftar_page`
--

LOCK TABLES `tab_daftar_page` WRITE;
/*!40000 ALTER TABLE `tab_daftar_page` DISABLE KEYS */;
INSERT INTO `tab_daftar_page` VALUES (1,'Cakra Training Center - Daftar Pelatihan','daftar pelatihan K3, Cakra Training Center','Form pendaftaran pelatihan K3 Cakra Training Center.');
/*!40000 ALTER TABLE `tab_daftar_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_foto_galeri`
--

DROP TABLE IF EXISTS `tab_foto_galeri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_foto_galeri` (
  `id_foto` int NOT NULL AUTO_INCREMENT,
  `galeri_id` int NOT NULL,
  `foto` varchar(255) NOT NULL,
  `tipe` enum('foto','video') NOT NULL DEFAULT 'foto',
  `video_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_foto`)
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_foto_galeri`
--

LOCK TABLES `tab_foto_galeri` WRITE;
/*!40000 ALTER TABLE `tab_foto_galeri` DISABLE KEYS */;
INSERT INTO `tab_foto_galeri` VALUES (1,1,'1730748419_IMG_0697-min.JPG','foto',NULL),(2,1,'1730748461_IMG_0929-min.JPG','foto',NULL),(3,1,'1730771648_IMG_0712-min.JPG','foto',NULL),(4,1,'1730771681_IMG_0732-min.JPG','foto',NULL),(5,1,'1730772640_IMG_0810-min.JPG','foto',NULL),(6,1,'1730772651_IMG_0850-min.JPG','foto',NULL),(7,1,'1730772661_IMG_0647-min.JPG','foto',NULL),(10,2,'1730772788_IMG_5791-min.JPG','foto',NULL),(11,2,'1730772793_IMG_6843-min.JPG','foto',NULL),(12,2,'1730772801_IMG_6947-min.JPG','foto',NULL),(13,2,'1730772821_IMG_6967-min.JPG','foto',NULL),(14,2,'1730772829_Test1.JPG','foto',NULL),(15,3,'1731312108_IMG_20240604_155228_372-min.jpg','foto',NULL),(16,3,'1731312112_IMG_20240604_151259_313-min.jpg','foto',NULL),(17,3,'1731312132_IMG_20240604_150305_359-min.jpg','foto',NULL),(18,3,'1731312136_IMG_20240604_150008_2-min.jpg','foto',NULL),(19,3,'1731312141_IMG_20240604_160624_592-min.jpg','foto',NULL),(20,4,'1731312497_IMG_20240625_154426_665-min.jpg','foto',NULL),(21,4,'1731312501_IMG_20240625_154417_072-min.jpg','foto',NULL),(22,4,'1731312504_IMG_20240625_105244_310-min.jpg','foto',NULL),(23,5,'1731332283_Screenshot_(111).png','foto',NULL),(24,5,'1731332299_Screenshot_(110).png','foto',NULL),(26,6,'1733130112_WhatsApp_Image_2024-11-28_at_17_42_30.jpeg','foto',NULL),(27,6,'1733130122_WhatsApp_Image_2024-12-02_at_15_58_42.jpeg','foto',NULL),(28,6,'1733130135_WhatsApp_Image_2024-12-02_at_15_58_42_(1).jpeg','foto',NULL),(29,6,'1733130142_WhatsApp_Image_2024-12-02_at_15_58_43.jpeg','foto',NULL),(30,6,'1733130150_WhatsApp_Image_2024-12-02_at_15_58_43_(1).jpeg','foto',NULL),(31,6,'1733130159_WhatsApp_Image_2024-12-02_at_15_58_44.jpeg','foto',NULL),(32,6,'1733130166_WhatsApp_Image_2024-12-02_at_15_58_44_(1).jpeg','foto',NULL),(33,6,'1733130173_WhatsApp_Image_2024-12-02_at_15_58_46.jpeg','foto',NULL),(34,6,'1733130183_WhatsApp_Image_2024-12-02_at_15_58_47.jpeg','foto',NULL),(35,6,'1733130193_WhatsApp_Image_2024-12-02_at_15_58_47_(1).jpeg','foto',NULL),(36,6,'1733130200_WhatsApp_Image_2024-12-02_at_15_58_47_(2).jpeg','foto',NULL),(37,6,'1733130208_WhatsApp_Image_2024-12-02_at_15_58_47_(3).jpeg','foto',NULL),(38,6,'1733130214_WhatsApp_Image_2024-12-02_at_15_58_47_(4).jpeg','foto',NULL),(39,6,'1733130224_WhatsApp_Image_2024-12-02_at_15_58_48.jpeg','foto',NULL),(40,6,'1733130237_WhatsApp_Image_2024-12-02_at_15_58_48_(1).jpeg','foto',NULL),(41,6,'1733130247_WhatsApp_Image_2024-12-02_at_15_58_48_(2).jpeg','foto',NULL),(42,6,'1733130254_WhatsApp_Image_2024-12-02_at_15_58_49.jpeg','foto',NULL),(43,6,'1733130261_WhatsApp_Image_2024-12-02_at_15_58_49_(1).jpeg','foto',NULL),(44,6,'1733130267_WhatsApp_Image_2024-12-02_at_15_58_50.jpeg','foto',NULL),(45,6,'1733130274_WhatsApp_Image_2024-12-02_at_15_58_50_(1).jpeg','foto',NULL),(46,6,'1733130284_WhatsApp_Image_2024-12-02_at_15_58_51.jpeg','foto',NULL),(47,3,'1733197030_WhatsApp_Image_2024-12-03_at_10_36_28.jpeg','foto',NULL),(48,3,'1733197037_WhatsApp_Image_2024-12-03_at_10_36_28_(1).jpeg','foto',NULL),(49,3,'1733197045_WhatsApp_Image_2024-12-03_at_10_36_28_(2).jpeg','foto',NULL),(50,4,'1733197196_WhatsApp_Image_2024-12-03_at_10_39_11.jpeg','foto',NULL),(51,4,'1733197208_WhatsApp_Image_2024-12-03_at_10_39_11_(3).jpeg','foto',NULL),(52,4,'1733197215_WhatsApp_Image_2024-12-03_at_10_39_11_(4).jpeg','foto',NULL),(53,7,'1733276405_WhatsApp_Image_2024-12-04_at_08_38_15.jpeg','foto',NULL),(54,7,'1733276414_WhatsApp_Image_2024-12-04_at_08_38_01.jpeg','foto',NULL),(55,7,'1733276422_WhatsApp_Image_2024-12-04_at_08_38_01_(1).jpeg','foto',NULL),(56,7,'1733276433_WhatsApp_Image_2024-12-04_at_08_38_01_(2).jpeg','foto',NULL),(57,7,'1733276441_WhatsApp_Image_2024-12-04_at_08_38_01_(3).jpeg','foto',NULL),(58,7,'1733276451_WhatsApp_Image_2024-12-04_at_08_38_01_(4).jpeg','foto',NULL),(59,7,'1733276458_WhatsApp_Image_2024-12-04_at_08_38_01_(5).jpeg','foto',NULL),(60,7,'1733276464_WhatsApp_Image_2024-12-04_at_08_38_01_(6).jpeg','foto',NULL),(61,7,'1733276472_WhatsApp_Image_2024-12-04_at_08_38_01_(7).jpeg','foto',NULL),(62,8,'1733276768_WhatsApp_Image_2024-12-04_at_08_43_21.jpeg','foto',NULL),(63,8,'1733276773_WhatsApp_Image_2024-12-04_at_08_43_21_(1).jpeg','foto',NULL),(64,8,'1733276780_WhatsApp_Image_2024-12-04_at_08_43_21_(2).jpeg','foto',NULL),(66,8,'1733276793_WhatsApp_Image_2024-12-04_at_08_43_21_(4).jpeg','foto',NULL),(67,8,'1733276800_WhatsApp_Image_2024-12-04_at_08_43_21_(5).jpeg','foto',NULL),(68,8,'1733276808_WhatsApp_Image_2024-12-04_at_08_43_21_(6).jpeg','foto',NULL),(69,8,'1733276814_WhatsApp_Image_2024-12-04_at_08_43_21_(7).jpeg','foto',NULL);
/*!40000 ALTER TABLE `tab_foto_galeri` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_galeri_detail`
--

DROP TABLE IF EXISTS `tab_galeri_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_galeri_detail` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_galeri` varchar(255) NOT NULL,
  `tgl_galeri` date NOT NULL,
  `banner_galeri` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  `id_jadwal` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_galeri_detail`
--

LOCK TABLES `tab_galeri_detail` WRITE;
/*!40000 ALTER TABLE `tab_galeri_detail` DISABLE KEYS */;
INSERT INTO `tab_galeri_detail` VALUES (1,'Pelatihan CDAKB PJT 0124','2024-01-12','1733196804_WhatsApp_Image_2024-12-03_at_09_36_55.jpeg','Gakeslab Jabar - CDAKB 0124','CDAKB 0124','CDAKB 0124 ',NULL),(2,'Pelatihan CPAKB PJT 0324','2024-03-01','1730744739_Test1.JPG','Gakeslab Jabar - CPAKB 0324','CPAKB 0324','CPAKB 0324',NULL),(3,'Pameran Alkes Mason Pine 0624','2024-06-04','1733196926_WhatsApp_Image_2024-12-03_at_10_34_59.jpeg','Gakeslab Jabar - Pameran 0624','Pameran 0624','Pameran 0624',NULL),(4,'Silaturahmi Rapat Kerja','2024-06-25','1731312487_IMG_20240625_154426_665-min.jpg','Gakeslab Jabar - Silaturahmi Rapat Kerja','Silaturahmi Rapat Kerja','Silaturahmi Rapat Kerja',NULL),(5,'WEBINAR CDAKB 0724','2024-07-10','1731332258_Screenshot_(108).png','Gakeslab Jabar - Webinar 0724','Webinar 0724','Webinar 0724',NULL),(6,'Pelatihan CDAKB PJT 1124','2024-12-02','1733129549_WhatsApp_Image_2024-11-28_at_17_42_30.jpeg','GALERI KEGIATAN','Pelatihan CDAKB PJT','Pelatihan CDAKB Bogor',NULL),(7,'Pelatihan CDAKB PJT 0824','2024-08-09','1733276359_WhatsApp_Image_2024-12-04_at_08_38_01_(5).jpeg','Pelatihan CDAKB PJT 0824','Pelatihan CDAKB PJT 0824','',NULL),(8,'AWARENESS CDAKB 0924','2024-09-26','1733276677_WhatsApp_Image_2024-12-04_at_08_43_21_(1).jpeg','AWARENESS CDAKB 0924','AWARENESS CDAKB 0924','',NULL);
/*!40000 ALTER TABLE `tab_galeri_detail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_galeri_page`
--

DROP TABLE IF EXISTS `tab_galeri_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_galeri_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_galeri_page`
--

LOCK TABLES `tab_galeri_page` WRITE;
/*!40000 ALTER TABLE `tab_galeri_page` DISABLE KEYS */;
INSERT INTO `tab_galeri_page` VALUES (1,'Gakeslab Jabar - Galeri','Gakeslab Jabar, Gakeslab Jawa Barat','Gakeslab Jabar, Gakeslab Jawa Barat, Gabungan Alat Kesehatan Jawa Barat, Jawa Barat');
/*!40000 ALTER TABLE `tab_galeri_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_home_page`
--

DROP TABLE IF EXISTS `tab_home_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_home_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_home_page`
--

LOCK TABLES `tab_home_page` WRITE;
/*!40000 ALTER TABLE `tab_home_page` DISABLE KEYS */;
INSERT INTO `tab_home_page` VALUES (1,'Cakra Training Center - Pelatihan K3 Bersertifikat Kemnaker RI','Cakra Training Center, pelatihan K3, PJK3, Kemnaker RI','Cakra Training Center (Health, Safety, and Environmental Organizer) - PJK3 resmi Kemnaker RI.');
/*!40000 ALTER TABLE `tab_home_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_iklan`
--

DROP TABLE IF EXISTS `tab_iklan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_iklan` (
  `id_iklan` int NOT NULL AUTO_INCREMENT,
  `size` varchar(255) NOT NULL,
  `img_ads` varchar(255) NOT NULL,
  `nama_client` varchar(255) NOT NULL,
  `link_ads` text NOT NULL,
  PRIMARY KEY (`id_iklan`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_iklan`
--

LOCK TABLES `tab_iklan` WRITE;
/*!40000 ALTER TABLE `tab_iklan` DISABLE KEYS */;
INSERT INTO `tab_iklan` VALUES (1,'Kecil','1731300485_banner3.png','Test ','#'),(2,'BesarSilver','1732174631_banner5.png','Test 2','#'),(3,'BesarPremium','1731300817_banner13.png','Test 3','#');
/*!40000 ALTER TABLE `tab_iklan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_jadwal_hari`
--

DROP TABLE IF EXISTS `tab_jadwal_hari`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_jadwal_hari` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_jadwal` int NOT NULL,
  `urut` tinyint NOT NULL,
  `tanggal` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_jadwal_urut` (`id_jadwal`,`urut`),
  CONSTRAINT `fk_hari_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `tab_training_jadwal` (`id_jadwal`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_jadwal_hari`
--

LOCK TABLES `tab_jadwal_hari` WRITE;
/*!40000 ALTER TABLE `tab_jadwal_hari` DISABLE KEYS */;
/*!40000 ALTER TABLE `tab_jadwal_hari` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_jadwal_page`
--

DROP TABLE IF EXISTS `tab_jadwal_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_jadwal_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_keyword` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_desc` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_jadwal_page`
--

LOCK TABLES `tab_jadwal_page` WRITE;
/*!40000 ALTER TABLE `tab_jadwal_page` DISABLE KEYS */;
INSERT INTO `tab_jadwal_page` VALUES (1,'Cakra Training Center - Jadwal Pelatihan','jadwal pelatihan K3, Cakra Training Center','Jadwal pelatihan K3 terdekat dari Cakra Training Center.'),(2,'Cakra Training Center - Jadwal Pelatihan','jadwal pelatihan K3, Cakra Training Center','Jadwal pelatihan K3 terdekat dari Cakra Training Center.');
/*!40000 ALTER TABLE `tab_jadwal_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_konfig`
--

DROP TABLE IF EXISTS `tab_konfig`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_konfig` (
  `id_konfig` int NOT NULL AUTO_INCREMENT,
  `logo` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `nama_web` varchar(255) NOT NULL,
  `tag_web` text NOT NULL,
  `deskripsi_web` text NOT NULL,
  `email_web` varchar(255) NOT NULL,
  `phone_web` varchar(20) NOT NULL,
  `alamat_web` text NOT NULL,
  `twitter` varchar(255) NOT NULL,
  `facebook` varchar(255) NOT NULL,
  `instagram` varchar(255) NOT NULL,
  `youtube` varchar(255) NOT NULL,
  PRIMARY KEY (`id_konfig`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_konfig`
--

LOCK TABLES `tab_konfig` WRITE;
/*!40000 ALTER TABLE `tab_konfig` DISABLE KEYS */;
INSERT INTO `tab_konfig` VALUES (1,'c8e2b7f1d9a9f49b8e739316cda9ec3f.png','30496caaff0bddc8669b1f4a6c688fae.png','Cakra Training Center','Health, Safety, and Environmental Organizer','Mitra Sehat Pekerja Indonesia. PJK3 resmi Kemnaker RI by PT. Cakra Mitra Sentosa.','secretariat.gakeslabjabar@gmail.com','0815 6007 518','Jl. Papan Kencana No. 20, Kopo, Bojongloa Kaler, Kota Bandung, 40233','','','https://www.instagram.com/gakeslabjabar/','');
/*!40000 ALTER TABLE `tab_konfig` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_kontak`
--

DROP TABLE IF EXISTS `tab_kontak`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_kontak` (
  `id_kontak` int NOT NULL AUTO_INCREMENT,
  `nama_kontak` varchar(255) NOT NULL,
  `email_kontak` varchar(255) NOT NULL,
  `phone_kontak` varchar(255) NOT NULL,
  `perusahaan_kontak` varchar(255) NOT NULL,
  `pesan_kontak` text NOT NULL,
  PRIMARY KEY (`id_kontak`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_kontak`
--

LOCK TABLES `tab_kontak` WRITE;
/*!40000 ALTER TABLE `tab_kontak` DISABLE KEYS */;
INSERT INTO `tab_kontak` VALUES (1,'Arie','ariebintoro99@gmail.com','081589232211','PT Satria Mitra Bersama ','asdasdas'),(2,'ibrahim candra','ibrahim@gmail.com','0877434249232','PT Citramas','Mencoba testting kontak'),(3,'testing ','testing@testing.com','0811231231','testing','testing pesan'),(4,'testing','testing@testing.com','081212313','testing pesan ','Daucus carota L., nama ilmiah untuk wortel, adalah sayuran umbi-umbian yang umumnya berwarna oranye, meskipun ada juga varietas berwarna kuning, ungu, putih, dan hitam. Wortel adalah tumbuhan biennial yang termasuk dalam famili Apiaceae. Tanaman ini memiliki akar tunggang yang membesar dan menyimpan cadangan makanan. Pada tahun pertama, wortel mengembangkan roset daun dan akar, sedangkan pada tahun kedua, batang bunga tumbuh dan menghasilkan bunga berwarna putih.\r\n\r\nWortel merupakan sumber yang kaya akan beta-karoten, serat makanan, vitamin K1, kalium dan antioksidan. Selain itu, wortel juga relatif rendah kalori. Wortel juga memiliki beberapa manfaat kesehatan yang telah didokumentasikan, termasuk penurunan kadar kolesterol dan peningkatan kesehatan mata. Selain itu, antioksidan karotennya telah dikaitkan dengan penurunan risiko kanker. Warna cerah wortel oranye disebabkan oleh beta-karoten, antioksidan yang diubah tubuh menjadi vitamin A. \r\n\r\nDengan manfaat wortel yang sangat banyak, mengkonsumsi wortel secara rutin tidak hanya memberikan manfaat bagi kesehatan mata, tetapi juga mendukung kesehatan jantung, pencernaan, kulit, dan banyak lagi. Wortel bisa dinikmati dalam berbagai bentuk, baik dimakan mentah sebagai camilan, dimasak dalam sup, atau dijadikan jus segar. \r\n\r\nVitamin dan Mineral\r\n\r\nWortel adalah sumber yang baik untuk sejumlah vitamin dan mineral, terutama biotin, kalium, serta vitamin A (dari beta karoten), K1 (phylloquinone), dan B6.\r\n\r\nVitamin A : Wortel mengandung banyak beta-karoten, yang diubah tubuh menjadi vitamin A. Nutrisi ini penting untuk kesehatan mata, mendukung pertumbuhan dan perkembangan, serta berperan dalam fungsi sistem kekebalan tubuh.  \r\nBiotin : Sebelumnya dikenal sebagai vitamin H, biotin berperan penting dalam metabolisme lemak dan protein.  \r\nVitamin K1 : Dikenal juga sebagai phylloquinone, vitamin ini mendukung proses pembekuan darah dan bisa membantu menjaga kesehatan tulang.  \r\nKalium: Mineral penting ini berperan dalam pengaturan tekanan darah.  \r\n\r\nVitamin B6 : Kelompok vitamin ini membantu dalam mengubah makanan menjadi energi.\r\nKandungan Senyawa pada Wortel \r\n\r\nWortel merupakan sumber yang kaya akan senyawa tanaman, termasuk karotenoid. Ini adalah zat dengan aktivitas antioksidan kuat yang telah dikaitkan dengan peningkatan fungsi kekebalan tubuh dan penurunan risiko berbagai penyakit, termasuk penyakit kardiovaskular, berbagai kondisi degeneratif, dan jenis kanker tertentu.\r\n\r\nBeta-karoten, karotenoid utama yang terdapat dalam wortel, dapat diubah menjadi vitamin A di dalam tubuh. Namun demikian, proses konversi dapat bervariasi antar individu. Konsumsi lemak dengan wortel telah terbukti memfasilitasi penyerapan beta-karoten. Senyawa tanaman utama yang ada dalam wortel adalah sebagai berikut:\r\n\r\nBeta-karoten : Wortel oranye sangat kaya akan beta-karoten. Penyerapan beta-karoten ditingkatkan ketika wortel dimasak.\r\nAlfa-karoten : Ini adalah antioksidan yang, seperti beta-karoten, sebagian diubah menjadi vitamin A di dalam tubuh.\r\nLutein : Lutein adalah salah satu antioksidan yang paling banyak terdapat pada wortel, dengan kandungan yang melimpah pada varietas kuning dan oranye. Lutein memainkan peran penting dalam menjaga kesehatan mata.\r\nLikopen : Ini adalah antioksidan merah terang yang ditemukan dalam sejumlah buah dan sayuran merah, termasuk wortel merah dan ungu. Telah disarankan bahwa likopen mungkin memiliki efek perlindungan terhadap kanker dan penyakit kardiovaskular. Proses memasak wortel memfasilitasi pelepasan likopen dan meningkatkan penyerapannya.\r\nPoliasetilena : Penelitian terbaru telah mengidentifikasi senyawa bioaktif dalam wortel yang dapat memberikan efek perlindungan terhadap leukemia dan bentuk kanker lainnya.\r\nAntosianin : adalah antioksidan kuat yang ditemukan dalam wortel berwarna gelap.\r\nManfaat Sayur Wortel bagi Kesehatan\r\n\r\nBerikut adalah beberapa manfaat sayuran wortel yang perlu Biotizen ketahui!\r\n\r\nMeningkatkan Kesehatan Mata\r\nWortel kaya akan beta-karoten, yang diubah tubuh menjadi vitamin A. Vitamin ini sangat penting untuk menjaga kesehatan mata, membantu mempertahankan penglihatan yang baik, dan mencegah gangguan mata seperti rabun senja dan degenerasi makula.\r\n\r\nMendukung Kesehatan Jantung\r\nSerat dalam wortel dapat membantu menurunkan kadar kolesterol dalam darah, yang pada gilirannya menurunkan risiko penyakit jantung. Antioksidan yang ada di dalamnya juga berfungsi melindungi jantung dari kerusakan akibat radikal bebas.\r\n\r\nMenjaga Kesehatan Pencernaan\r\nWortel kaya akan serat, yang mendukung kesehatan saluran pencernaan dengan melancarkan buang air besar, mencegah sembelit, dan membantu menjaga keseimbangan bakteri baik dalam usus.\r\n\r\nMeningkatkan Sistem Kekebalan Tubuh\r\nKandungan vitamin C dalam wortel berperan dalam memperkuat sistem kekebalan tubuh dengan mendukung produksi sel darah putih, komponen penting dalam melawan infeksi dan penyakit.\r\n\r\nMembantu Menurunkan Berat Badan\r\nRendah kalori dan tinggi serat, wortel adalah pilihan yang baik bagi mereka yang ingin menurunkan berat badan. Seratnya memberikan rasa kenyang lebih lama, sehingga membantu mengontrol keinginan untuk makan berlebihan.\r\n\r\nMencegah Kanker\r\nWortel mengandung antioksidan seperti beta-karoten, yang dikaitkan dengan penurunan risiko beberapa jenis kanker, termasuk kanker paru-paru, payudara, dan usus besar, dengan melindungi sel-sel tubuh dari kerusakan oksidatif.\r\n\r\nMenjaga Kesehatan Kulit\r\nVitamin A dan antioksidan dalam wortel membantu menjaga kesehatan kulit dengan mencegah kekeringan dan mempercepat penyembuhan luka. Beta-karoten juga melindungi kulit dari kerusakan akibat sinar UV, membuat kulit tampak sehat dan bercahaya.\r\n\r\nMenurunkan Risiko Diabetes \r\nDengan indeks glikemik rendah, wortel tidak menyebabkan lonjakan gula darah yang mendadak. Konsumsi wortel secara rutin dapat membantu mengontrol kadar gula darah, sehingga menurunkan risiko diabetes tipe 2.\r\n\r\nMeningkatkan Kesehatan Mulut\r\nMengunyah wortel mentah merangsang produksi air liur, yang membantu membersihkan sisa makanan dan bakteri di mulut, sehingga mengurangi risiko kerusakan gigi dan penyakit gusi.\r\n\r\nMendukung Kesehatan Tulang  \r\nWortel mengandung sedikit kalsium, fosfor, dan vitamin K, yang semuanya berperan dalam menjaga kepadatan tulang dan mencegah osteoporosis, terutama pada wanita yang lebih tua.\r\n\r\nSecara keseluruhan, wortel adalah sayuran yang kaya manfaat bagi kesehatan karena kandungan nutrisi seperti vitamin, mineral, dan antioksidan. Mulai dari menjaga kesehatan mata hingga memperkuat sistem kekebalan tubuh, wortel memberikan berbagai keuntungan untuk mendukung kondisi tubuh secara keseluruhan. \r\n\r\nRutin mengkonsumsinya dalam pola makan seimbang bisa menjadi cara mudah untuk memelihara kesehatan jantung, pencernaan, kulit, serta tulang, sekaligus mencegah sejumlah penyakit. Jadi, jadikan wortel sebagai bagian dari menu harian Anda untuk hidup yang lebih sehat'),(5,'Carter James','carterjames.business@gmail.com','90689912200','Carter James','Hi,\r\n\r\nIt’s not luck. It’s automation.\r\nTop business owners don’t just work harder — they work smarter by automating 80% of their daily grind.\r\n\r\nWe’ve helped 100+ businesses grow revenue, slash costs, and free up time using AI + No-Code tools like Make.com, n8n, and Relevance AI.\r\n\r\n Curious how they do it?\r\n See how smart businesses automate for scale https://hi.switchy.io/XgWW\r\n\r\nEven if you’re not ready to scale, it’s worth seeing how others are earning more without doing more.\r\n\r\nLet automation do the hard work for you.\r\n\r\nBest,\r\nCarter James\r\nAutomation Lead, Rankkking – No-Code AI Experts');
/*!40000 ALTER TABLE `tab_kontak` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_kontak_page`
--

DROP TABLE IF EXISTS `tab_kontak_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_kontak_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_kontak_page`
--

LOCK TABLES `tab_kontak_page` WRITE;
/*!40000 ALTER TABLE `tab_kontak_page` DISABLE KEYS */;
INSERT INTO `tab_kontak_page` VALUES (1,'Cakra Training Center - Kontak','Cakra Training Center, kontak','Hubungi Cakra Training Center untuk informasi pelatihan K3.');
/*!40000 ALTER TABLE `tab_kontak_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_member`
--

DROP TABLE IF EXISTS `tab_member`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_member` (
  `id_member` int NOT NULL AUTO_INCREMENT,
  `id_gakeslab` varchar(255) NOT NULL,
  `nama_perusahaan` varchar(255) NOT NULL,
  `nama_pimpinan` varchar(255) NOT NULL,
  `jabatan_perusahaan` varchar(255) NOT NULL,
  `tlp_perusahaan` varchar(20) NOT NULL,
  `email_perusahaan` varchar(255) NOT NULL,
  `nama_web_perusahaan` varchar(255) NOT NULL,
  `kategori_perusahaan` varchar(50) NOT NULL,
  `logo_perusahaan` varchar(255) NOT NULL,
  `alamat_perusahaan` text NOT NULL,
  `provinsi_perusahaan` int NOT NULL,
  `kota_perusahaan` int NOT NULL,
  `nama_member` varchar(255) NOT NULL,
  `phone_member` varchar(20) NOT NULL,
  `username_member` varchar(255) NOT NULL,
  `password_member` varchar(255) NOT NULL,
  `form_anggota` varchar(255) NOT NULL,
  `npwp_perusahaan` varchar(255) NOT NULL,
  `nib_perusahaan` varchar(255) NOT NULL,
  `ipak_perusahaan` varchar(255) NOT NULL,
  `sertifikat_produksi` varchar(255) NOT NULL,
  `nie_perusahaan` varchar(255) NOT NULL,
  `akta_perusahaan` varchar(255) NOT NULL,
  `tgl_gabung` date NOT NULL,
  `role` varchar(255) NOT NULL,
  `is_active` int NOT NULL,
  `is_member` int NOT NULL,
  PRIMARY KEY (`id_member`)
) ENGINE=InnoDB AUTO_INCREMENT=228 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_member`
--

LOCK TABLES `tab_member` WRITE;
/*!40000 ALTER TABLE `tab_member` DISABLE KEYS */;
INSERT INTO `tab_member` VALUES (7,'071124001','PT BUANA MITRA SUKSES','Budiono','Manager','6281219710047','bms.buanamedikasukses@gmail.com','buanamitrasukses.co.id','NIE','1730969660_bms-logo-2.png','Ruko Niaga Kalimas I Blok B 10-11 Jl. Inspeksi Kalimalang Jatimulya, Tambun Selatan, Bekasi, Indonesia - 17510',32,3216,'Bambang Heru','081219710047','buanamitrasukses','$2y$10$Gk6SNWtONUq2KrKqCZj2KuH0lZJfAAaK9TOHuzJ8rpTK4Z0l8Ps/K','','','','','','','','2024-11-07','member',1,0),(42,'19112024027','PT ALTA DELTA INTERNASIONAL','Immanuel Chandra','Direktur','081298980035','pjt.altadelta@gmail.com','www.altadeltainternasional.co.id','NIE','logo_42.png','Bizpark Commercial Estate Blok B5 No. 35 Jl Raya Kopo No.455, Cirangrang, Babakan Ciparay, Kota Bandung 40277\r\n',32,3273,'Immanuel Chandra','085793880449','ptaltadeltainternasional','$2y$10$SIRdBXko/p4qWDBpm.D.Ku7RvH4IaJd/0yy.Py3N7smjWrZUOPII6','','','uploads/doc/nib/NIB_PERUSAHAAN_PT_ALTA_DELTA_INTERNASIONAL.pdf','uploads/doc/ipak/IPAK_PERUSAHAAN_PT_ALTA_DELTA_INTERNASIONAL.pdf','','','','2024-11-19','member',1,1),(43,'19112024028','PT ANUGERAH JAYA FORDIC','Tomi Santosa','Direktur  ','0225424180','fordic80@gmail.com','-','NIE','1732004002_LOGO_GAKESLAB_GRADASI.png','Jl. Cibaduyut Raya Ruko M-Square E8',32,3273,'Tomi Santosa','08552121217','ptanugerahjayafordic','$2y$10$ihIlMRPKLiTKYNajEmpT5ufdU63FyvFYmXwWPjm00LlYK7JVUNPxG','','','','','','','','2024-11-19','member',1,1),(44,'19112024029','PT BEA INDOCARE GLOBAL','LIE SIE KAY','Direktur','02254438494','beaindocareglobal1@gmail.com','-','Non NIE','1732005911_LOGO_GAKESLAB_GRADASI.png','Jl. Cemara No. 7 RT/RW. 010/018, Kel. Mekarrahayu, Kec. Margaasih, Kab. Bandung 40218',32,3204,'LIE SIE KAY','081394932823','ptbeaindocareglobal','$2y$10$RsbyAZ6dHwIZU240lnNeFOCJmYwWy.vMtt6xduFBTDoW/d7nE4XMS','','','','','','','','2024-11-19','member',1,1),(45,'19112024030','PT BIO FARMA (PERSERO)','M. Rahman Roestan ','Direktur Operasi','0222033755','perizinan@biofarma.co.id','-','Industri','1732006184_LOGO_GAKESLAB_GRADASI.png','Jl. Pasteur No.28 Kel. Pasteur, Kec.Sukajadi, Kota Bandung - Jawa Barat 40161.',32,3273,'M. Rahman Roestan ','087827283344','ptbiofarma','$2y$10$utTpTnLjl24d6zjGH2XHvOS71Tea5./HiNLfeGlgWegRDh0lVoxA2','','','','','','','','2024-11-19','member',1,1),(46,'19112024031','PT CHITOSE INTERNASIONAL TBK','Susanto, ST','Direktur','0226031900','mkt.nsb@chitose-indonesia.com','0226031900','Industri','1732006582_LOGO_GAKESLAB_GRADASI.png','Jl. Industri III No 5, RT 001, RW 005, Kelurahan Utama, Kecamatan Cimahi selatan, Kota Cimahi, Jawa Barat - 40533',32,3277,'Susanto, ST','087827283344','chitoseinternasional','$2y$10$krTUH0bzvrMBMK/8pjQVL.GVjos39YXuO.rWtWTBGqt3B1HHZmJ2q','uploads/doc/form/FORMULIR_PT_CHITOSE_INTERNASIONAL_TBK.pdf','uploads/doc/npwp/NPWP_PERUSAHAAN_PT_CHITOSE_INTERNASIONAL_TBK.pdf','uploads/doc/nib/NIB_PERUSAHAAN_PT_CHITOSE_INTERNASIONAL_TBK.pdf','','','','','2024-11-19','member',1,1),(47,'19112024032','PT CYBER MEDICAL INDONESIA','Maria Sasi Febriyanti','Direktur','02287789467','infocybermedical@gmail.com','www.cybermedicalindonesia.blogspot.com','Non NIE','1732009351_LOGO_GAKESLAB_GRADASI.png','Nasution Square Bolevard Kav. 42. Jl. A.H Nasution No. 103, Kel. Karang Pamulang, Kec. Mandalajati, Bandung',32,3273,'Maria Sasi Febriyanti','08722541192','cybermedicalindonesia','$2y$10$ueskedJ2LVoDBrxuS8SqpeFsOGhiT8ulzdxYGiT9JNrXuWB.dkKCW','','','','','','','','2024-11-19','member',1,1),(48,'19112024033','PT DASA KARSA BERSAMA','Kiki Zaenal Mutaqim','Direktur Pangandaran','02287522914','dkb_bandoeng@yahoo.com','-','Non NIE','1732009564_LOGO_GAKESLAB_GRADASI.png','Jl. Bina Asih Utara No. 26, Cipamokolan, Kota Bandung',32,3273,'Kiki Zaenal Mutaqim','08112270404','dasakarsabersama','$2y$10$VIkT7JQxdo6Gi./Av8UYDOTV828/TxGwvNAL3.7mreLAw5q2L0OEO','','','','','','','','2024-11-19','member',1,1),(49,'19112024034','PT FAJAR ALAM SCIENTIFIC','Sulis Setiawati','DIrektur','0227802203','fas@fajaralamscientific.com','','Non NIE','1732009748_LOGO_GAKESLAB_GRADASI.png','Tritan Point Bandung Jl. A.H. Nasution No.1 Cipadung Kulon, Panyileukan, Bandung Jawa Barat 40614 ',32,3273,'Sulis Setiawati','082127148407','fajaralamscientific','$2y$10$vfhGmITChwNBA37xNNdGjeAXaGVUxUiZDgCJJCRctAm3IEwkDUJLi','','','','','','','','2024-11-19','member',1,1),(50,'19112024035','PT GENBODY INDONESIA SEJAHTERA','Chang Woo Sin',' Direktur Utama ','02220572000','info.gisr@genbody.co.id','-','NIE','1732010160_LOGO_GAKESLAB_GRADASI.png','Bizpark Commercial Estate Blok A6-6, Jl. Raya Kopo No. 455, Kel. Cirangrang, Kec.Babakan Ciparay, Kota Bandung\r\n',32,3273,'Chang Woo Sin','087881590704','genbodyindonesiasejahtera','$2y$10$2ruZsFQAeOFmWEDbxH3tFOIzMaebEfXvBCFSZJsO..5PWpPquI6Bq','','','','','','','','2024-11-19','member',1,1),(52,'20112024002','PT HETZER MEDICAL INDONESIA','dr. Yenny Marlina',' Direktur Utama','0226679409','info@hetzermedicalindonesia.co.id','-','Industri','1732065701_LOGO_GAKESLAB_GRADASI.png','Jl. Mahar Martanegara (Leuwigajah) No. 106 RT/RW. 005/014, Kel. Cigugur Tengah, Kec. Cimahi Tengah, Kota Cimahi',32,3277,'dr. Yenny Marlina','085861529598','hetzermedicalindonesia','$2y$10$MP2IAroXrBRn6ebIu/eOPeh4Pr/6wX43.4unKDgsVYJ8FwuohqFNu','','','','','','','','2024-11-20','member',1,1),(53,'20112024003','PT HOSPI NIAGA UTAMA','dr.  Deni Septiana Elius','Direktur','02220508887','admin@hospiniaga.com','www.hospiniaga.com','Industri','1732065980_LOGO_GAKESLAB_GRADASI.png','Jl. Lengkong Kecil No. 66, Paledang, Kec. Lengkong, Kota Bandung\r\n',32,3273,'dr.  Deni Septiana Elius','082238844304','hospiniagautama','$2y$10$xtIVUqKyuSezBDTWc7Dtrev5Rcb9g8hx6IkFZhzgeHXkiBgZV2Thm','','','','','','','','2024-11-20','member',1,1),(54,'20112024004','PT INSAN AFIAT MANDIRI','Asep Dede Kurniawan','Direktur','0226624768','pt.insanafiatmandiri@yahoo.co.id','-','NIE','1732066186_LOGO_GAKESLAB_GRADASI.png','Komp. Puri Cipageran Indah 2 Blok C-4 No. 37 RT 02 RW 020. Kel. Tanimulya Kec. Ngamprah Kabupaten Bandung Barat 40552',32,3204,'Asep Dede Kurniawan','08112057696','insanafiatmandiri','$2y$10$I.L/q3Rnpx4MR8d/19T58ubypdpjZZdVNfb0.1amCwGmkY7Wsfuta','','','','','','','','2024-11-20','member',1,1),(56,'20112024006','PT LAKSANA ABADI MANDIRI','M. Rayhan Akbar, S.Si','Direktur','0226127023','laksanaabadi3@gmail.com','-','Non NIE','1732066588_LOGO_GAKESLAB_GRADASI.png','Ruko Gunung Batu, Jl. Gunung Batu Kav. No 15, Sukaraja, Cicendo Bandung 40175',32,3273,'M. Rayhan Akbar, S.Si','081222801975','laksanaabadimandiri','$2y$10$6uw4hetboBB8gqrrhlSQQ.3d/fWYSbBeXj.VqxeuQ97xdtS5LbJx6','','','','','','','','2024-11-20','member',1,1),(57,'20112024007','PT MUARA SAKTI','Herawati','Direktur','082119786620','pt.muarasakti@gmail.com','muarasakti.co.id','NIE','logo_574.png','Jl. Batununggal Indah Raya No.11, 11 A dan 15, Kel. Batununggal, Kec. Bandung Kidul, Kota Bandung',32,3273,'Herawati','081908057281','muarasakti','$2y$10$qqQDktcPGmN2kHlZ.L7XD.UKxQrXPxe7vUqGPC3BKYOzdEsHlkkxO','','','','','','','','2024-11-20','member',1,1),(58,'20112024008','PT PAKAR BIOMEDIKA INDONESIA','Prof. DR. dr. Bachti Alisjahbana, SpPD, PhD','Kuasa Direksi','02245725036','pakarbiomedikapt@gmail.com','www.pakarbiomedika.co.id','Industri','1732067170_LOGO_GAKESLAB_GRADASI.png','Jl. BKR No.62, Pasirluyu, Kec. Regol, Kota Bandung, Jawa Barat',32,3273,'Prof. DR. dr. Bachti Alisjahbana, SpPD, PhD','081563252826','pakarbiomedikaindonesia','$2y$10$OdVu9RVnrLyyqJ.cVcfKEuSBRlcV.c5QKxr5u.EbMMSjXKBifZ01K','','','','','','','','2024-11-20','member',1,1),(59,'20112024009','PT PERMATA MITRA SETALA','Ir. Sonny Rizqi','DIrektur','02252391198','pt.permatamitrasetala@gmail.com','-','Non NIE','1732067382_LOGO_GAKESLAB_GRADASI.png','Jl. Raya Gadobangkong No. 208, Ngamprah, Bandung Barat',32,3217,'Soraya Islamarasya','088971050370','permatamitrasetala','$2y$10$PDfnLKpNfH1zw2z8vD4vvud12UnOH3SRrne.B.O8YVeyepiFRP.9y','','','','','','','','2024-11-20','member',1,1),(60,'20112024010','PT PINDAD ENJINIRING INDONESIA','Cucun Kalsum','Direktur Utama','0227308158','setper@pindad-enjiniring.com','www.pindadenjiniring.com','Industri','1732067611_LOGO_GAKESLAB_GRADASI.png','Jl. Gatot Subroto No. 517, Sukapura, Kiara Condong, Kota Bandung, 40285',32,3273,'Cucun Kalsum','081221410463','pindadenjiniringindonesia','$2y$10$eKS7O1D98AyvxK96Uwee9uRShMoRds0lHYK2Y1SAC0jiyzAfuukJG','','','','','','','','2024-11-20','member',1,1),(61,'20112024011','PT RAJAWALI MEDIKA MANDIRI','Bagus Zamani',' Direktur ','0226019613','adminrmm@rajawalimedikamandiri.com','www.rajawalimedikamandiri.com','NIE','logo_61.png','Jl. Rajawali Sakti, Komp. Rajawali Sakti Permai B 22-23, Kel. Dunguscariang, Kec. Andir, Bandung, Jawa Barat 40183   ',32,3273,'Bagus Zamani','081320724598','rajawalimedikamandiri','$2y$10$cEXhBtzs7esLuOx6TdKeJeEWBn3/encOQpJCQwOvedgh3OBJp/XI6','uploads/doc/form/FORMULIR_PT_RAJAWALI_MEDIKA_MANDIRI.pdf','uploads/doc/npwp/NPWP_PERUSAHAAN_PT_RAJAWALI_MEDIKA_MANDIRI.pdf','uploads/doc/nib/NIB_PERUSAHAAN_PT_RAJAWALI_MEDIKA_MANDIRI.pdf','uploads/doc/ipak/IPAK_PERUSAHAAN_PT_RAJAWALI_MEDIKA_MANDIRI.pdf','','uploads/doc/nie/NIE_PERUSAHAAN_PT_RAJAWALI_MEDIKA_MANDIRI.pdf','uploads/doc/akta/AKTA_PERUSAHAAN_PT_RAJAWALI_MEDIKA_MANDIRI.pdf','2024-11-20','member',1,1),(62,'20112024012','PT SABARAYA SAGARA MANDIRI','Rinto Sopian','Direktur','02287311000','pt.sabarayasagaramandiri1@gmail.com','-','Non NIE','1732068294_LOGO_GAKESLAB_GRADASI.png','Riung Arum Square, Jl Riung Arum Raya No. 51E, Cisaranten Kidul, Kec Gede Bage Kota Bandung',32,3273,'Rinto Sopian','081223712705','sabarayasagaramandiri','$2y$10$wi5bnkr7SMrnd0bS2ZK86.NsNlfs/bm31xh8KviXpY2dhCU5JZrVO','','','','','','','','2024-11-20','member',1,1),(63,'20112024013','PT SAM JAYA PERKASA','Samuel Jaya Effendi','Direktur','0226123111','info@sammedical.co.id','www.sammedical.co.id','Non NIE','logo_63.png','Jl. Pajajaran No. 123 A Bandung\r\n',32,3273,'Samuel Jaya Effendie','08122026894','samjayaperkasa','$2y$10$uMipuzxsDrRVAIBqW3NRF.5WBMYDeCYTWMkHzglPF7xQHF4uZWE/2','','uploads/doc/npwp/NPWP_PERUSAHAAN_PT_SAM_JAYA_PERKASA.jpg','uploads/doc/nib/NIB_PERUSAHAAN_PT_SAM_JAYA_PERKASA.pdf','','','','','2024-11-20','member',1,1),(64,'20112024014','PT SANGKALA INTER MEDIKA','Djuarni','Direktur Utama','02225443725','admin@sangkalaintermedika.id','-','NIE','1732072332_LOGO_GAKESLAB_GRADASI.png','Komplek Kopo Mas Regency Blok 8 Kav. Nomor 0, Kel Margasuka Kec.Babakan Ciparay, Kota Bandung Jawa Barat 40225',32,3273,'Djuarni','085211405071','sangkalaintermedika','$2y$10$sxLhbu8idnGUwHnW8XcjzeLj70tPNI0M7vscVbyew4mD92.iDUMka','','','','','','','','2024-11-20','member',1,1),(65,'20112024015','PT SIDOLA','Haudy Mamesah',' Direktur Utama ','0224232747','medical.division@sidola.com','-','Non NIE','1732072501_LOGO_GAKESLAB_GRADASI.png','Jl. Purnawarman No.52, Tamansari, Bandung Wetan, Kota Bandung, 40116',32,3273,'Haudy Mamesah','081394943529','sidola','$2y$10$QN7eVeCuYBDS39K2zUT53eIFzBNWBRHZrAfvcLeRY3EeQbCz3yffe','','','','','','','','2024-11-20','member',1,1),(66,'20112024016','PT SIPATA MODA INDONESIA','Ian Syarif','Direktur','0226866179','hrd@sipatamoda.com','www.sipatamoda.com','Industri','1732072672_LOGO_GAKESLAB_GRADASI.png','Jl. Raya Batujajar KM 3,2, Girasih, Batujajar, Kab. Bandung Barat 40561',32,3217,'Ian Syarif','08112269268','sipatamodaindonesia','$2y$10$Cx5zm3pcvOBLsvWSAMqJJeEa8kTUGWmyCzOn8YX0/0WyOsDJThYFa','','','','','','','','2024-11-20','member',1,1),(67,'20112024017','PT STERIN LABORATORIES','AGUS MULYADHI SUSANTO','Direktur','0222031374','admsterin@gmail.com','www.sterin.co.id','Industri','1732076393_LOGO_GAKESLAB_GRADASI.png','Rukan Paster Regency Kav. 71 RT/RW 005/006, Sukaraja, Cicendo, Kota Bandung\r\n',32,3273,'AGUS MULYADHI SUSANTO','08211556269','sterinlaboratories','$2y$10$EW/hsu3v.8xiNlom2hTuAum06lM9h..UntxJ48hnlxX.RQF85I/9i','','','','','','','','2024-11-20','member',1,1),(68,'20112024018','PT SUMANTA MITRA MULYA','Hadits Tri Ramadhani','Direktur Utama','02220507300','ptsmm@sumantagroup.com','-','NIE','1732076676_LOGO_GAKESLAB_GRADASI.png','Ruko Jl. Holis Regency No. 5 Blok M, Babakan, Kec. Babakan Ciparay, Kota Bandung 40222',32,3273,'Hadits Tri Ramadhani','081314389040','sumantamitramulya','$2y$10$7GNCksn1Wwf1s6PSQ9Jhre98E4T21fAAGjluQ0KI0yzkranIib2y.','','','','','','','','2024-11-20','member',1,1),(69,'20112024019','PT SURYA NACITA GEMILANG','Riko Fernandes','Direktur','(022) 6654711','suryanacitagemilang@gmail.com','www.nacita-alkes.com','Non NIE','logo_691.jpg','Jl. Amir Machmud No.284 Rt.005 Rw.003 Kel. Cimahi, Kec Cimahi Tengah Kota Cimahi - Jawa Barat. ',32,3277,'Riko Fernandes','081281111100','suryanacitagemilang','$2y$10$1.5Z5au/0pMASMfE9cyCsONFk7/r0pFGCtKcs6jqqrnMyiBFBHiJi','','','','','','','','2024-11-20','member',1,1),(72,'20112024022','PT TJANDRA JAYA BERKAT','Hermawan Tjandrawangsa',' Direktur ','0225449107','tjandrajayaberkat99@yahoo.com','-','Non NIE','1732084538_LOGO_GAKESLAB_GRADASI.png','Taman Kopo Indah III Ruko F No. 47 RT/RW. 02/22, Desa Mekarrahayu, Kec. Margaasih, Kab. Bandung',32,3204,'Hermawan Tjandrawangsa','082218539163','tjandrajayaberkat','$2y$10$UVCxxStNqNvvCH0RMlw6q.eNN0RofTteLExo2OE5ikJyGcdjK9KQy','','','','','','','','2024-11-20','member',1,1),(73,'20112024023','PT TRIMITRA GARMEDINDO INTERBUANA','Dr. Gagan Sugandi, MM','Direktur Utama','0222787555','info@trimed.id','','Industri','1732085320_LOGO_GAKESLAB_GRADASI.png','Jl. Cijeruk No.17 Lembang Kab. Bandung Barat',32,3217,'Dr. Gagan Sugandi, MM','081224383200','trimitragarmedindointerbuana','$2y$10$CrSp9L2Jyylam.fbc3SmFetYkh5yrvlAyIpSqIQ9h2VzYK7SDS.9O','','','','','','','','2024-11-20','member',1,1),(74,'20112024024','PT TRUHEALTH SINERGI INDONESIA','Kevin Sutanto. BEC','Direktur','02263192001','truhealthsinergi@gmail.com','-','Industri','1732085530_LOGO_GAKESLAB_GRADASI.png','Jl. Industri II RT/RW 003/003, Laksanamekar, Kec. Padalarang, Kab. Bandung Barat',32,3217,'Kevin Sutanto. BEC','081328040838','truhealthsinergiindonesia','$2y$10$ms9wmH96emwVHNy8d7096.u1LfgqKXBPqBHU29dZoifA3CIaLRPLy','','','','','','','','2024-11-20','member',1,1),(75,'20112024025','PT AGRAPANA RADHIKA ADICANDRA','Budi Prasetyo','Direktur Utama','0214614719','ptagrapanaradhikaadicandra@gmail.com','','Non NIE','1732085777_LOGO_GAKESLAB_GRADASI.png','Jl. Musi Raya Blok A7 No. 16 Komplek SBS, Kel. Harapan Jaya, Kec. Bekasi Utara, Bekasi 17124',32,3275,'Budi Prasetyo','08118684547','agrapanaradhikaadicandra','$2y$10$pZpLiinMHkkl/OD9tqn/MeFNPLUZMI0sblzlkZBSXZPrMZalXKasK','','','','','','','','2024-11-20','member',1,1),(76,'20112024026','PT AIRLANGGA JAYA MANDIRI','MASUKARNO','Direktur','02188886973','ptairlanggajayamandiri@gmail.com','-','Non NIE','1732087422_LOGO_GAKESLAB_GRADASI.png','Ruko Sentra Aneka Niaga Blok C No.7 Pejuang, Medan Satria Kota Bekasi Jawa Barat\r\n',32,3275,'MASUKARNO','085717588533','airlanggajayamandiri','$2y$10$AC8y9jCQ6rjQ9vYOdf6D.OIr8IfNDVyhaAZCZQyXO2r9R7yMDJPGu','','','','','','','','2024-11-20','member',1,1),(77,'20112024027','PT AISIPI GLOBAL DIAGNOSTIK','Naufan Alpha Hariz','Direktur','081269001526','aisipiglobaldiagnostik@gmail.com','www.aisipigd.com','NIE','1732087615_LOGO_GAKESLAB_GRADASI.png','Ruko Vasanta Innopark MM2100 Blok K.71  Jl.Kalimantan Kav.CB2 Desa Gandamekar Cikarang Barat, Kabupaten Bekasi ,Provinsi  Jawa Barat17530\r\n',32,3216,'Naufan Alpha Hariz','081269001526','aisipiglobaldiagnostik','$2y$10$0AMRFjmRGzqiBRln5dmgmeOFRhb25nLKRFia3FbJtavtTJjmswsW6','','','','','','','','2024-11-20','member',1,1),(78,'20112024028','PT ALAM REZEKI RAYA','Heryanto SE','Direktur','02122817494','pt_alamrezekiraya@yahoo.co.id','-','Non NIE','1732087855_LOGO_GAKESLAB_GRADASI.png','Ruko Spring Garden Residence Blok 1 No. 2A RT. 009 RW. 003, Kel. Jatimurni, Kec. Pondok Melati, Kota Bekasi 17431\r\n',32,3275,'Heryanto SE','081212485577','alamrezekiraya','$2y$10$FHi.M0IW5oGL4SUtl30NnOzer69vaRCqzgR2KCyGlvtnmR4WmNa9u','','','','','','','','2024-11-20','member',1,1),(79,'20112024029','PT ANUGERAH MANDIRI CITRAVISITAMA','Lilik Setyo Prabowo','Direktur','02122164500','anugerah.mc@yahoo.com','-','Non NIE','1732088128_LOGO_GAKESLAB_GRADASI.png','Ruko Duta Bumi Blok D10a No.6 Jl. Duta Bumi Raya - Harapan Indah, Bekasi\r\n',32,3275,'Lilik Setyo Prabowo','081289845000','anugerahmandiricitravisitama','$2y$10$YXJcovLs5Ral3KXKp.5n.eaVb4ud2u/tLzzyDjxFdNPC1xYRFQQDe','','','','','','','','2024-11-20','member',1,1),(80,'20112024030','PT ARKAN JAYA NUSANTARA','Hafiz A. Ahmad','Direktur','02139705555','info@ajn-indonesia.co.id','-','NIE','1732088436_LOGO_GAKESLAB_GRADASI.png','Ruby Commercial -  Summarecon Bekasi  Blok TB No. 11 Jl. Boulevard Selatan, Marga Mulya Kota Bekasi, Jawa Barat, 17142\r\n',32,3275,'Hafiz A. Ahmad','081390005614','arkanjayanusantara','$2y$10$pxf9ispggbhJhHp5II/pROPui/U582CpSuzGc6qFqV4wirrTc3bwK','','','','','','','','2024-11-20','member',1,1),(81,'20112024031','PT ARKSTARINDO ARTHA MAKMUR','Ir. Oto Gunasis, S.H','Direktur Utama','02129088190','arkstar@cbn.net','-','NIE','1732088653_LOGO_GAKESLAB_GRADASI.png','\"Pergudangan Marunda Center Blok J No. 16-17\r\nJl. Marunda Makmur, Kawasan Industri Marunda Center, Sagara Makmur, Tarunamajaya, Kab, Bekasi, Jawa Barat\"\r\n',32,3216,'Ir. Oto Gunasis, S.H','081585338065','arkstarindoarthamandiri','$2y$10$Bq7ChScNpUzZM.TBhgTGzeCX/3TGUJGvOU56XaEv4.obdLPAOzxIC','','','','','','','','2024-11-20','member',1,1),(82,'20112024032','PT ARTHA PRESISI DIAGNOSTIK','ADE CHAERANI PURNAMA','Direktur','082211464203','arthapresisi.d@gmail.com','-','NIE','1732088871_LOGO_GAKESLAB_GRADASI.png','Ruko Rodeo Drive Jl Hollywood Boulevard Blok B6/5 Mekarmukti Kec. Cikarang Utara Kab. Bekasi Jawa Barat\r\n',32,3216,'ADE CHAERANI PURNAMA','081212331797','arthapresisidiagnostik','$2y$10$kEFHukCNNOo0Jso91FXAHuI9wKX4oQrpBYawoXBHVyqkfy5n/0aYS','','','','','','','','2024-11-20','member',1,1),(83,'20112024033','PT BERKAT CITRANI MITRA SEJATI','LINDA','Direktur','02185211563','lindatjen.bcms@gmail.com','-','Industri','1732089255_LOGO_GAKESLAB_GRADASI.png','Ruko Cluster Qizanara Pondok Gede Jl. Raya Jati Makmur No.13 Rt.007 Rw.011, Jatimakmur-Pondok Gede, Kota Bekasi, Jawa Barat 17413\r\n',32,3275,'LINDA','082110158812','berkatcitranimitrasejati','$2y$10$rN7fheHzfRpmL4VatpIkzuC8iH70nbYj4LLAwGLf9lNd3u52Q/LfK','','','','','','','','2024-11-20','member',1,1),(84,'20112024034','PT BERKAT MAKSIMAL IHKTIAR','M MAHFUD','DIrektur','0218241350','berkat.mi@gmail.com','-','NIE','1732089427_LOGO_GAKESLAB_GRADASI.png','Jl Nipan No. 5-10 Kp. Jaha Rt 003/011 Kel. Jati Mekar Kec. Jatiasih Kota Bekasi Jawab Barat\r\n',32,3275,'M MAHFUD','081542994603','berkatmaksimalikhitiar','$2y$10$lE6KKFC4lnzP861D9es6U.2l02o3EWW0abTmHUV9xgc7SYQtFp94K','','','','','','','','2024-11-20','member',1,1),(85,'20112024035','PT BIOCARE SEJAHTERA','Roy','Direktur','02122178363','sejahtera@biocare.co.id','www.biocare.co.id','NIE','1732089926_LOGO_GAKESLAB_GRADASI.png','Ruko Kranggan Permai Blok RT 17 No. 30, Jatisampurna, Kota Bekasi, Jawa Barat 17433\r\n',32,3275,'Roy','085800607073','biocaresejahtera','$2y$10$KlIisEyDdl93mqtHgGXBgufG1ZT87mlJlmpBzZCcEyFnyxSnqRhzG','','','','','','','','2024-11-20','member',1,1),(86,'20112024036','PT BUANA MEDIKA UTAMA','Albert','Direktur Operasional','08172333222','reg.buanamedika@gmail.com','-','NIE','1732090085_LOGO_GAKESLAB_GRADASI.png','Cikarang Square Blok E10 Jl.Raya Cikarang Cibarusah Km.40 No.1 Kel. Pasirsari Kec.Cikarang Selatan Kab.Bekasi Provinsi Jawa Barat\r\n',32,3216,'Albert','081251051205','buanamedikautama','$2y$10$OOp3DMbKcDVpG.jm.N9xQO0Cp5UoAopeVkZjTs6CYwol3lRPtgOdC','','','','','','','','2024-11-20','member',1,1),(87,'20112024037','PT BUMI INDAH PUTRA','Mohamad Febby Ardhani',' Direktur','0218600186','bumiindah79@gmail.com','-','Industri','1732090516_LOGO_GAKESLAB_GRADASI.png','Jl. Alex Bangun Cipendawa Baru Rt/Rw. 003/002, Kel. Bantar Gebang Kec. Bantar Gebang, Kota Bekasi  \r\n',32,3275,'Mohamad Febby Ardhani','085219007514','bumiindahputra','$2y$10$I5MdQ71WgBr0wzRYhU7jZ.OBdw8w9oaDKg0zjVqHTPNYhqwUP6uWW','','','','','','','','2024-11-20','member',1,1),(88,'20112024038','PT CENDAWAN MEDICATAMA INDONESIA',' Supri Hatono. SE','Direktur','02188355048','cmi.cendawan14@yahoo.com','-','Industri','1732090704_LOGO_GAKESLAB_GRADASI.png','Jl. Kusuma Raya No 149 Rt/Rw.003/002, Kel. Aren Jaya, Kec. Bekasi Timur, Kota Bekasi 17111.\r\n',32,3275,' Supri Hatono. SE','087877029279','cendawanmedicatamaindonesia','$2y$10$W447C18DrGUVkzdz588/b.rbskfalM2GDxacc5Uo4HlKbcMYy0Nsa','','','','','','','','2024-11-20','member',1,1),(89,'20112024039','PT CITRA VITA BUANA','Yustiar Wibisono','Direktur','0218866722','pt_cvb@indo.net.id','','NIE','1732090890_LOGO_GAKESLAB_GRADASI.png',' Jl. M. Hasibuan Ruko Suncity Square Blok E-18 Rt/Rw.004/002 Margajaya - Bekasi Selatan - Bekasi 17141\r\n',32,3275,'Yustiar Wibisono','085780669775','citravitabuana','$2y$10$jctpEOs9qsAZILxCfUjGIeVXB8eBJ/.LUM23ytiPKe/.l1s4ePxv6','','','','','','','','2024-11-20','member',1,1),(90,'20112024040','PT DWI CAHAYA MULIA','Ardi Alfian, BE','Direktur','0218499194','cso@dwicahayamulia.com','-','NIE','1732093694_LOGO_GAKESLAB_GRADASI.png','Ruko Villa Jatibening Toll Blok A No.02, Rt008/Rw003 Kel. Jatibening Kec. Pondok Gede Kota Bekasi\r\n',32,3275,'Ardi Alfian, BE','085715618317','dwicahayamulia','$2y$10$t26f/KqFtbzxCRwEVdo7Ee6237g6n1cIiLoIdHf2AInazSdDF.vq6','','','','','','','','2024-11-20','member',1,1),(91,'20112024041','PT EMRAZ INDO MEDIKA','Eka Budiman','Direktur','02182771806','emrazindomedika@gmail.com','-','NIE','1732093897_LOGO_GAKESLAB_GRADASI.png','Ruko Rose Garden 3 No. 1 Grand Galaxy City, Bekasi, Jawa Barat. 17147',32,3275,'Eka Budiman','082112662244','emrazindomedika','$2y$10$6/u43S1GCsU8E8jV4uSMfuygDeq.1Yx2sQa6Cd/cYgKUVL0Rctb8y','','','','','','','','2024-11-20','member',1,1),(92,'20112024042','PT FIXA MEDIKA TAMA','Andi Yudhi Hamzar','Direktur','02182738295','fixamet@gmail.com','-','NIE','1732094067_LOGO_GAKESLAB_GRADASI.png','Ruko Rose Garden 5 No.50, Grand Galaxy City, Kel. Jakasetia, Kec. Bekasi Selatan, Kota Bekasi, Jawa Barat 17147\r\n',32,3275,'Andi Yudhi Hamzar','081292458882','fixamedikatama','$2y$10$NvfForQ8FA4QsqTGXfO4HOKfSA9TpqRAXIP1k.V841qaQNVPqAiqm','','','','','','','','2024-11-20','member',1,1),(93,'20112024043','PT GLOBAL SARANA TRADING','Deky Adrianto Raharjo','DIrektur','02184311465','decky0301@gmail.com','','Non NIE','1732094207_LOGO_GAKESLAB_GRADASI.png','Kawasan Niaga Citra Gran Cibubur CBD, Fraser Park FR 02806 Jatirangga, Jatisampurna-Kota Bekasi 17434\r\n',32,3275,'Deky Adrianto Raharjo','08111099118','globalsaranatrading','$2y$10$Bsm5pky1W1GnZ/7jaDruseGAoVYv063GFIUzU3L5yK6PWNnLKyCVG','','','','','','','','2024-11-20','member',1,1),(94,'20112024044','PT HANALAB MEDIKA OPTIMA','SUYOTO','Direktur','02182671241','hanalabmedika@gmail.com','','Non NIE','1732094357_LOGO_GAKESLAB_GRADASI.png','Jl. Mayor Oking Kav. No 2-3 RT.001 RW.002 Kel. Margahayu Kec, Bekasi Timur Kota Bekasi\r\n',32,3275,'SUYOTO','085102999972','hanalabmedikaoptima','$2y$10$OgdgAMBOdKSS9a1/GAFH5uTPsO3V4bRP3xWFE4sFFyza6Ahu3CD/u','','','','','','','','2024-11-20','member',1,1),(95,'20112024045','PT HANJUANG BERKAH SEJAHTERA','Ari Suryadi','Direktur Utama','02186909451','hanjuangberkahsejatera@gmail.com','-','NIE','logo_95.png','Jl. Raya Depkes II, RT 002/ RW 007, Kelurahan Jatibening, Kecamatan pondok gede, Kota Bekasi, Jawa Barat 17412\r\n',32,3275,'Ari Suryadi','08569582182','hanjuangbersamasejahtera','$2y$10$ok.pT/2WaJZYEK/XGIDgReFU/8wylLXA8us/YPgTZ8e8uT0FAxA0m','','uploads/doc/npwp/NPWP_PERUSAHAAN_PT_HANJUANG_BERKAH_SEJAHTERA.pdf','uploads/doc/nib/NIB_PERUSAHAAN_PT_HANJUANG_BERKAH_SEJAHTERA.pdf','uploads/doc/ipak/IPAK_PERUSAHAAN_PT_HANJUANG_BERKAH_SEJAHTERA.pdf','','','','2024-11-20','member',1,1),(96,'20112024046','PT INDOMEDIKA DUTA MANDIRI','APT Susandika Cahyo, ST.S.Si','Direktur','02182652843','indomedikadutamandiri@gmail.com','-','NIE','1732095085_LOGO_GAKESLAB_GRADASI.png','Ruko Taman Juanda Blok B1  No. 6 RT. 008 RW. 004, Kel. Duren Jaya, Kec. Bekasi Timur\r\n',32,3275,'APT Susandika Cahyo, ST.S.Si','085774244284','indomedikadutamandiri','$2y$10$13kMv.EFVptV5H0cmCgvQeT7n8DCOfX38LtBmXu4IhvJImOtPmRqO','','','','','','','','2024-11-20','member',1,1),(97,'20112024047','PT INDONESIA SENTOSA ABADI','Handhi Johanes Krisdianto','Direktur Utama ','02122426064','pt.indonesiasentosaabadi@gmail.com','-','Non NIE','1732095321_LOGO_GAKESLAB_GRADASI.png','Ruko Pasar Modern Blok K 150 - 151 Harapan Indah 2, Ds. Pusaka Rakyat, Kec. Tarumajaya, Kab. Bekasi, Jawa Barat, 17214\r\n',32,3216,'Handhi Johanes Krisdianto','089659124461','indonesiasentosaabadi','$2y$10$B.MHs5dgMxXeNhtxhzlVX.a79V4pHSD/SX5J617x80hKGpwaG/uAG','','','','','','','','2024-11-20','member',1,1),(98,'20112024048','PT INOVASI MEDIK INDONESIA','Faroman Avisena, SE., BBA.','Direktur','02189496868','Imedin@imedin.id','www.imedin.id','Industri','1732095660_LOGO_GAKESLAB_GRADASI.png','BIZPARK 3, Jl. Sultan Agung No.80,RT.003/RW.005,Unit D60A, Kali Baru, Kecamatan Medan Satria, Kota Bekasi, Jawa Barat, 17132\r\n',32,3275,'Faroman Avisena, SE., BBA.','081221881308','invasimedikindonesia','$2y$10$C7MMvYEuK3YU1jDZpT5Ql.icxxh9OFMb9eJ5k42I4jPaQoWA0octO','','','','','','','','2024-11-20','member',1,1),(99,'20112024049','PT INSPIRY INDONESIA KONSULTAN','Hartanto, S.E., M.M','Direktur Utama','02122178061','inspiryindonesiakonsultan@gmail.com','www.inspiryconsultant.com','Lain-Lain','1732095930_LOGO_GAKESLAB_GRADASI.png','Blk. FR 02 No. 05, RT. 002/RW.003 Jatisampurna\r\n',32,3275,'Hartanto, S.E., M.M','081379684411','inspiryindonesiakonsultan','$2y$10$aSHFaozJG8F71rT0NNotT.idS09EMHlC5Bt75db8MBolkfmqsfEWq','','','','','','','','2024-11-20','member',1,1),(100,'20112024050','PT KARSA MANDIRI ALKESINDO','Lasino','Direktur Utama','02188878287','karsa@mandirialkesindo.com','-','NIE','1732096116_LOGO_GAKESLAB_GRADASI.png','Kompel Ruko Pejuang Estate Blok P I No. 15A, 16, 16A, Pejuang Medan Satria - Kota Bekasi 17131\r\n',32,3275,'Lasino','081293829918','karsamandirialkesindo','$2y$10$h.1Ye3W0c0B7v3F05KKtv.pQPjgX87GMKvWUjRzEfPTtyM1ydd.yO','','','','','','','','2024-11-20','member',1,1),(101,'20112024051','PT KARUNIA INDAMED MANDIRI','Wobi Balinesia Saputro','Direktur Utama','02182440096','kim.indamed@gmail.com','-','Industri','1732096261_LOGO_GAKESLAB_GRADASI.png','Jl. Melati No. 6 A, Ds. Wanaherang, Kec. Gunung Putri, Kab. Bogor, Jawa Barat, 16965\r\n',32,3201,'Wobi Balinesia Saputro','081283715886','karuniaindamedmandiri','$2y$10$vsImcGWHgncyYOsmoKpG8eSwXJ.1kzxOpMP5SE/6ARwQGxsRBGJz6','','','','','','','','2024-11-20','member',1,1),(102,'21112024001','PT KASTARA TEKNOLOGI INTERNASIONAL','Agus Suryawan','Direktur','02189444266','Kastarateknologi19@gmail.com','-','NIE','1732151744_LOGO_GAKESLAB_GRADASI.png','Ruko Ifolia Blok HY.47 No.43, Harapan Indah, Kel. Pusaka Rakyat, Kec. Tarumajaya, Kab. Bekasi 17214\r\n',32,3216,'Agus Suryawan','081295931600','kastarateknologiinternasional','$2y$10$ZzayoMqFRZuidxD6fQdrvOSbJHiJF9F/Bp0meGXT8998MfJmbwAdS','','','','','','','','2024-11-21','member',1,1),(103,'21112024002','PT LAMI INDO MEDIKA','Dra. Hj. Laminem',' Direktur Utama ','02182412029','adm@lamiindomedika.com','-','NIE','1732151982_LOGO_GAKESLAB_GRADASI.png','Ruko Puri Kencana Blok II No. 8 Jl Raya. Mustikasari Kota Bekasi 171115\r\n',32,3275,'Dra. Hj. Laminem','087775833573','lamiindomedika','$2y$10$gYx3aOrmu2XNpvTS54HwQuWn6hlewiOOjjoAmlmnRWUi8eOxnOPgu','','','','','','','','2024-11-21','member',1,1),(104,'21112024003','PT LEORA LANY INABUA MEDIKAL','Dian Natalia Salindeho','Direktur Utama','02182745580','ptleoralany@gmail.com','-','NIE','1732152340_LOGO_GAKESLAB_GRADASI.png','Jl. Kemang Golf Raya Blok DB No.04 RT.004 RW.024, Kel. Bojong Rawalumbu, Kec Rawalumbu, Kota Bekasi\r\n',32,3275,'Dian Natalia Salindeho','082260984248','leoralanyinabuamedikal','$2y$10$2oDgFll3/Fq98xz6TBKdZeYYdKrEokUQOR2tLXEBL23WLPNwXGy76','','','','','','','','2024-11-21','member',1,1),(105,'21112024004','PT LIMA DISPO SELARAS','Maya Kania R','Direktur Utama','02129571196','okta@limadisposelaras.co.id','www.limadisposelaras.co.id','NIE','1732152571_LOGO_GAKESLAB_GRADASI.png','Jl. Pulo Ribung Raya Blok AR1 No. 61, Desa/Kelurahan Jakasetia, Kec. Bekasi Selatan, Kota Bekasi, Provinsi Jawa Barat\r\n',32,3275,'Maya Kania R','081383129829','limadisposelaras','$2y$10$zSGnBk.s4X08/3tqSFdVc.Vckj2wkyUeFQARqpAof9fiTLFegAqeW','','','','','','','','2024-11-21','member',1,1),(106,'21112024005','PT LYNAS MEDIKAL','Dawam Arif Setyawan',' Direktur ','02184310622','cs@lynasmedikal.id','-','NIE','1732152800_LOGO_GAKESLAB_GRADASI.png','Ruko Cibubur Villa 5 Jl. Raya Kranggan Km.1 No.3 RT001/RW.001  Kel. Jatisampurna, Kec. Jatisampurna Kota Bekasi 17433. \r\n',32,3275,'Dawam Arif Setyawan','08988951307','lynasmedikal','$2y$10$V9RpOrAfUZdc4YaYKgwBPOFeJ0GWFEKXmqUlcSkJ/XE9hdOZRGwSO','','','','','','','','2024-11-21','member',1,1),(107,'21112024006','PT MAHKOTA DIRFAN BERKAH','H. AHMAD SUAIB','Direktur','02188356330','mahkotadirfan@yahoo.co.id','-','NIE','1732152963_LOGO_GAKESLAB_GRADASI.png','Ruko Taman Kota Blok J1 No.7 Bekasi Jaya, Bekasi Kota 17112\r\n',32,3275,'H. AHMAD SUAIB','081295822656','mahkotadirfanberkah','$2y$10$/dowLVOyBt5RDdGGO8ZE9.xQTjSSXsDEtCau1dFuWMl5SPzloXwLK','','','','','','','','2024-11-21','member',1,1),(108,'21112024007','PT MEGAH DINAR CALAKAN','Ahmad Maulana','Direktur','02182658797','info@medica-id.com','medica-id.com','NIE','1732153125_LOGO_GAKESLAB_GRADASI.png','Jl. Danita 2, RT. 015 RW. 013, Bekasi Jaya Indah, Bekasi Timur, Kota Bekasi 17112\r\n',32,3275,'Ahmad Maulana','082114418592','megahdinarcalakan','$2y$10$i7NiALquO21/lVa.ifsqCeN/gCSFAmwnqH.cKe1QTGcfEPZM417fu','','','','','','','','2024-11-21','member',1,1),(109,'21112024008','PT MEKAR ABADI PRATAMA','Drs. Bakir Nurhadi','Direktur Utama','02188374698','mekarabadipratama@gmail.com','','NIE','1732153298_LOGO_GAKESLAB_GRADASI.png','Ruko Niaga Kalimas.2 Blok C No.2  Jl. K.H Noer Ali Inspeksi Kalimalang, Setia Dharma, Kec. Tambun Selatan, Kab. Bekasi 17510. \r\n',32,3216,'Drs. Bakir Nurhadi','082137849704','mekarabadipratama','$2y$10$fCu5ZplHN2cR.ru87FzNie7NKbYLaLBP7l8qGxNfXbL.Tre4TRIWO','','','','','','','','2024-11-21','member',1,1),(110,'21112024009','PT MILIA MEGAH MEDIKA','Awalia Cholifah, S.Sos','Direktur','02182735924','miliamedika@gmail.com','www.miliamegahmedika.co.id','Non NIE','1732153529_LOGO_GAKESLAB_GRADASI.png','Taman Galaxy. Jl. Taman Cendana No. 16A Kel. Jakasetia Kec. Bekasi Selatan Kota Bekasi\r\n',32,3275,'Awalia Cholifah, S.Sos','081280010506','miliamegahmedika','$2y$10$wvGfARM1cmlCqmeyHrJ0eetYpnS3rSCvacPiVsdKk2mzsLzN/.cyy','uploads/doc/form/FORMULIR_PT_MILIA_MEGAH_MEDIKA.pdf','uploads/doc/npwp/NPWP_PERUSAHAAN_PT_MILIA_MEGAH_MEDIKA1.pdf','uploads/doc/nib/NIB_PERUSAHAAN_PT_MILIA_MEGAH_MEDIKA1.pdf','uploads/doc/ipak/IPAK_PERUSAHAAN_PT_MILIA_MEGAH_MEDIKA1.pdf','uploads/doc/serti/SERTIFIKAT_PRODUKSI_PT_MILIA_MEGAH_MEDIKA1.pdf','uploads/doc/nie/NIE_PERUSAHAAN_PT_MILIA_MEGAH_MEDIKA.pdf','uploads/doc/akta/AKTA_PERUSAHAAN_PT_MILIA_MEGAH_MEDIKA1.pdf','2024-11-21','member',1,1),(111,'21112024010','PT MIRICO ASIA MEDIKA','KIAN BIN','Direktur','02189117609','admescoasia@gmail.com','-','NIE','1732153713_LOGO_GAKESLAB_GRADASI.png','Jl. MH Thamrin, Ruko roxy Blok C No.57, Lippo Cikarang, Kel. Cibatu, Kec. Cikarang Selatan, Kab. Bekasi, Jawa Barat 17520\r\n',32,3216,'KIAN BIN','081277666092','miricoasiamedika','$2y$10$sDOgrh2HoDAO2kUogjkR/.uKQNDiDUpVc8lAraGt0IwtfklY0bsNq','','','','','','','','2024-11-21','member',1,1),(112,'21112024011','PT JENCO MULIA TEKNOLOGI','Sigit Pramono','-','02187928499','info@jenco.co.id','jenco.co.id','Industri','1732153846_logo.png','Jl. TPU III/TMP Depok No. 64 RT/RW. 001/001, Kel. Kalimulya Kec. Cidolog, Kota Depok 16413\r\n',32,3276,'Sigit Pramono','089638009524','jencomuliateknologi','$2y$10$JAn6sCS6Ob6I2mM1yrci7ucpy3GKnE0iuHscP.eEwPiHEum1LJke2','','','','','','','','2024-11-21','member',1,1),(113,'21112024012','PT MITRA MULTI TEKNOMEDIKA','IMAM SUBAGYO','Direktur','02182599862','MMT@PTMMT.ID','-','Industri','1732153851_LOGO_GAKESLAB_GRADASI.png','Jl. Raya Burangkeng No. 11, Kp. Cinyosog, RT.003 / RW.004 Ds. Burangkeng, Kec. Setu, Kab. Bekasi - Jawa Barat (17320)\r\n',32,3216,'IMAM SUBAGYO','081210953593','mitramultiteknomedika','$2y$10$BmS1AQVVKZHMz.DLlqhMSevbV9vVav5pbta.5sipQtBEaj6if51xG','','','','','','','','2024-11-21','member',1,1),(114,'21112024013','PT MURSMEDIC JAYA MANDIRI','dr. Randy Hendrarto Teguh.MM','Chief Executive Officer','02129078970','mjmregistration@mursmedic.com','-','Industri','1732153987_LOGO_GAKESLAB_GRADASI.png','Jl. Industri Selatan 5, Blok FF1/J, Jababeka Phase 2, Pasirsari, Cikarang Selatan, Kabupaten Bekasi. \r\n',32,3216,'dr. Randy Hendrarto Teguh.MM','08118828466','mursmedicjayamandiri','$2y$10$RX2914pxQQVhxV5aNObB9uWhhloWhoeg7ahUQ7zojL1MvKOEm5LbG','','','','','','','','2024-11-21','member',1,1),(115,'21112024014','PT PARAMOUNT BED INDONESIA','Shigeru Yamaguchi','Presiden Direktur','0218980715','legal@paramount.co.id','','Industri','1732154760_LOGO_GAKESLAB_GRADASI.png','MM2100 Industrial Town, Blok K 1-1, Jl. Jawa, Gandamekar, Kec. Cikarang Barat, Kab. Bekasi, Bekasi 17530\r\n',32,3216,'Shigeru Yamaguchi','08111978549','paramountbedindonesia','$2y$10$uuUal09rRU5Q9BeYzFlmzebaLO3MO6dU2KWykmVYLMwopxyZGvqAi','','','','','','','','2024-11-21','member',1,1),(116,'21112024015','PT PHC INDONESIA','FAQIH RUSDIANA','Direktur','0218980005','chasri.idham@phchd.com','-','Industri','1732155133_LOGO_GAKESLAB_GRADASI.png','Kawasan Industri MM2100 Blok O-1, Cikarang Barat, Bekasi 17520\r\n',32,3216,'FAQIH RUSDIANA','087741738515','phcindonesia','$2y$10$eKqnN6dDEAAUGf8UOVlVmOCNghE2vSiandQGs8ActUu0aH.ayHVii','','','','','','','','2024-11-21','member',1,1),(117,'21112024016','PT PRIMA CITRA INOVINDO','Toton Sutandi','Direktur','02150207596','primacitrainovindo@gmail.com','www.pci-tech.co.id','NIE','1732155390_LOGO_GAKESLAB_GRADASI.png','Cibubur Timesquare Blok B1 No.17, Jl Alternatif Cibubur KM3, Kel. Jatikarya, Kec. Jatisempurna, Kota Bekasi, Jawa Barat\r\n',32,3275,'Toton Sutandi','081298257388','primacitrainovindo','$2y$10$UDPx/JF9UzybQn5YksqoZuZtMtEsorrujQl2downl/N2AScOrpcM.','','','','','','','','2024-11-21','member',1,1),(118,'21112024017','PT PROVITAL PERDANA','Johnny Sutanto',' Direktur ','02150116422','registration@provitalperdana.com','www.provitalperdana.com','Industri','1732155605_LOGO_GAKESLAB_GRADASI.png','Jl. Kranji Blok F15 No.1C Delta Silicon 2, Lippo Cikarang, Desa Cibatu, Kec. Cikarang Selatan, Kab. Bekasi 17530\r\n',32,3216,'Johnny Sutanto','089510190630','provitalperdana','$2y$10$F3B5JARRBCsRYtdMo1F94ev.7QsW1R.8MSLJwS23GoXlBYnLh1F2K','','','','','','','','2024-11-21','member',1,1),(119,'21112024018','PT PUTRA MANO PERSADA','Adi Sriadi','Direktur','02182671856','putramanopersada@gmail.com','www.pumapersada.co.id','NIE','1732155842_LOGO_GAKESLAB_GRADASI.png','Jl. Prof. Moh. Yamin, Ruko Puri Wedari Residence Blok A-14 Jaya Kec. Bekasi Timur 17111\r\n',32,3275,'Adi Sriadi','083806657394','putramanopersada','$2y$10$AnS9cpN1ZpM2MCmOncFkzuT1Ya98IDnFt5ST338TGytSNpE4Jmoc2','','','','','','','','2024-11-21','member',1,1),(120,'21112024019','PT PUTRA MEDIKALTEK INDONESIA','Gilang Putra Pradana, SE',' Direktur Utama ','02189534300','putramedikaltek@gmail.com','www.putramedikaltek.co.id','Industri','1732156028_LOGO_GAKESLAB_GRADASI.png','Kp Buwek Jaya No.121 Rt.002/Rw002, TridayaSakti, Tambun Selatan, Kab. Bekasi, Jawa Barat\r\n',32,3216,'Gilang Putra Pradana, SE','087839066230','putramedikaltekindonesia','$2y$10$6iRHaiwWYKIksZTaDKos4OxFvxiXBJXWTaE3e.WSw.cMLOWEv1I/2','','','','','','','','2024-11-21','member',1,1),(121,'21112024020','PT ROVISI ARTHA PRIMA','Rudolf CH Silitonga','Direktur','02138720027','rovisiarthaprima@gmail.com','-','Non NIE','1732156168_LOGO_GAKESLAB_GRADASI.png','Ruko Permata Metland, Jl. Raya Sultan Hasanudin Blok A2 No. 54 RT/RW. 02/04, Kel. Cibuntu, Kec. Tambun, Kab. Bekasi, 17510\r\n',32,3216,'Rudolf CH Silitonga','085695671151','rovisiarthaprima','$2y$10$23BY4mys39SVIsk5/F2x7OVtLc4wmHpvPcdPSr6LJUaUyAsDJsqq.','','','','','','','','2024-11-21','member',1,1),(122,'21112024021','PT SARANA BERKAT  KREASINDO','Irwan Sutrisno','Direktur','02189494474','saranaberkatkreasindo@gmail.com','-','Industri','1732156288_LOGO_GAKESLAB_GRADASI.png','Kawasan Pergudangan Bizpark 3 Blok E No. 7, Jl. Sultan Agung KM. 28,5, Kel. Kalibaru, Kec. Medansatria, Kota Bekasi 17133\r\n',32,3275,'Irwan Sutrisno','08112028172','saranaberkatkreasindo','$2y$10$vCoJ8K0ZEvk8MnEd7lQGpetO28VYlnR8..PMbkHvbMR4u32IyHKl.','','','','','','','','2024-11-21','member',1,1),(123,'21112024022','PT SARTOTECH INDONSIA','Josef Andreas Santoso','Direktur','02189117888','info@startotech.com','-','Non NIE','1732156473_LOGO_GAKESLAB_GRADASI.png','Jl. Trembesi Blok F6 No.1C, Delta Technology Centre 2, Cicau, Cikarang Pusat, Kab.Bekasi, Jawa Barat\r\n',32,3216,'Josef Andreas Santoso','087783983721','sartotechindonesia','$2y$10$pb1ZRUYMBLWRhkaj186.ruPg8r54uW/9T/itCO/APmVs174W5Tqom','','','','','','','','2024-11-21','member',1,1),(124,'21112024023','PT SATRIA KENCANA MEDIKA','Erlin Zahiroh','Direktur Operasional','02188357868','satriakencanamedika1109@gmail.com','Satriakencanamedika','Non NIE','1732156592_LOGO_GAKESLAB_GRADASI.png','Ruko Niaga Kalimas.1 Blok D No. 8-9. Jl. Cempaka Inspeksi Kalimalang, Bekasi Timur\r\n',32,3275,'Erlin Zahiroh','082260328099','satriakencanamedika','$2y$10$yvtHk4kIpVzpbLkqlwqK6ugchRIb1Px2GlVwMPxcJzmfBMfhU.JrK','','','','','','','','2024-11-21','member',1,1),(125,'21112024024','PT SEKAR ANUGRAH MANDIRI','Dessy Ratnasari',' Direktur','02182418044','sekar.anugrahmandiri@gmail.com','-','Non NIE','1732156981_LOGO_GAKESLAB_GRADASI.png','Rukan Sentra Bisnis Blok RSA1 No. 76, Jaka Setia, Kec. Bekasi Selatan, Kota Bekasi 17147\r\n',32,3275,'Dessy Ratnasari','081315553510','sekaranugrahmandiri','$2y$10$3HtJfb.YDYbJGPzu9napcuQXcaWyQbCWWKWJ3IokXETBYkd0RLjnm','','','','','','','','2024-11-21','member',1,1),(126,'21112024025','PT SETIA ANUGRAH INDONESIA','Cacang Effendi','Managing Director','02180886117','setiaanugrahindonesia@gmail.com','','Industri','1732157407_LOGO_GAKESLAB_GRADASI.png','Jl. Science Timur 3 Blok B5B No. 15& 16, Kawasan Industri Jababeka Tahap 5, Jayamukti, Cikarang Pusat, Bekasi Jawa Barat 17530\r\n',32,3216,'Cacang Effendi','081575721625','setiaanugrahindonesia','$2y$10$mKjCKTnZYx/L2phwq4lu3etm5e3.uXlZrRe32arCio/7qAch02R7y','','','','','','','','2024-11-21','member',1,1),(127,'21112024026','PT SINAR ACEMO ENGINEERING','Irwan Fanhoten','Direktur','02188965618','sinaracemo.eng@gmail.com','www.parson.id','Non NIE','1732157550_LOGO_GAKESLAB_GRADASI.png','Grand Prima Bintara D5 No.20 Rt.002/016 Kel Bintara Kec. Bekasi Barat Kota Bekasi\r\n',32,3275,'Irwan Fanhoten','081542811763','sinaracemoengineering','$2y$10$8PKlr6mwxja8yDuO3yeeHuEltszqfeyAF2eTHETr/x5Kx7N.xqope','','','','','','','','2024-11-21','member',1,1),(128,'21112024027','PT SINAR ALAM RIZQI','Arief Alamsyah','Direktur Utama','02182659128','sinaralam.rizqi@gmail.com','-','Non NIE','1732158027_LOGO_GAKESLAB_GRADASI.png','Jalan Raya Karang Satria Kavling K3 JU Blok C2 No. 4B, Kel. Karangsatria, Kec. Tambun Utara, Kab. Bekasi, Provinsi Jawa Barat, Kode Pos: 17510\r\n',32,3216,'Arief Alamsyah','08998654059','sinaralamrizqi','$2y$10$a2IwN1Dg/0iaZxSMDxF4O.9atbhGAiSVSz00jjjpxn4gpz775o.M.','','','','','','','','2024-11-21','member',1,1),(129,'21112024028','PT SRI INTAN PERKASA',' Jordi Prima Leasfan',' Direktur','0218873435','Trading.sriintanperkasa@gmail.com','-','NIE','1732158184_LOGO_GAKESLAB_GRADASI.png','Ruko Harapan Indah Sentral Onderdil Blok En 7 & 8 Komplek Harapan Indah Kelurahan Pejuang Kecamatan Medan Satria Kota Bekasi\r\n',32,3216,' Jordi Prima Leasfan','081368135532','sriintanperkasa','$2y$10$/SrXwE.RuhlGx43oskqm1uGKJ838g7bFZtr//hr/f1zvQC2bKDEfO','','','','','','','','2024-11-21','member',1,1),(130,'21112024029','PT SRI TITA MEDIKA','HERU PURNOMO','Direktur','081213229484','srititamedika@gmail.com','-','Industri','1732158386_LOGO_GAKESLAB_GRADASI.png','Paparean Rt 008 Rw 005 Pasirtanjung Kec. Cikarang Pusat Kab. Bekasi Jawa Barat',32,3216,'HERU PURNOMO','081213229484','srititamedika','$2y$10$inePOjv7t0aKYBlYHU471e4BXzYHBbn75I/IyZ/HP3t8OaOVFj6zG','','','','','','','','2024-11-21','member',1,1),(131,'21112024030','PT SURYA TAMA MEDIKA',' Indra Utama Irsyad',' Direktur Utama','081283420237','suryatamamedika@yahoo.co.id','-','NIE','1732158885_LOGO_GAKESLAB_GRADASI.png','Jl. Mayor Hasibuan Ruko Suncity Square Blok E No.27 Rt/Rw.004/002  Kel.Margajaya. \r\n',32,3275,' Indra Utama Irsyad','082231060506','suryatamamedika','$2y$10$1Is5dh0XXStX6WvWdm0.0.7rI9NnoLaV9jzU7Up7DZRHtKbJZQJt.','','','','','','','','2024-11-21','member',1,1),(132,'21112024031','PT TELERADIOLOGI NASIONAL INDONESIA','NUR MOKHAMAD','KOMISARIS UTAMA','02182409599','infotelenasindo@gmail.com','-','NIE','1732160687_LOGO_GAKESLAB_GRADASI.png','Grand Galaxy City Jalan Ruko Cordova 3 RGC 3 No. 29 Kel. Jaka Setia, Kec. Bekasi Selatan, Kota Bekasi, Jawa Barat\r\n',32,3275,'NUR MOKHAMAD','082119999000','teleradiologinasionalindonesia','$2y$10$OE7iqlYcZe09BizQjt0WD.4tsRfeTVyu1wz/rgsOYCohoryD1XCdG','','','','','','','','2024-11-21','member',1,1),(133,'21112024032','PT TITAN ALKESINDO','Rheinhold Gulton','Direktur Utama','02182772156','alkesindotitan@gmail.com','','Non NIE','1732170379_LOGO_GAKESLAB_GRADASI.png','Rukan Cordova blok RGC 3 No. 16, RT. 001/RW.002, Jaka Setia, Bekasi Selatan, Bekasi, Jawa Barat 17147\r\n',32,3275,'Rheinhold Gulton','081386352396','titanalkesindo','$2y$10$xF/0qktDC/o1VkK/WoBEPOPEgIH5PtFPYnjSqKT7ue09RCtAcpKXy','','','','','','','','2024-11-21','member',1,1),(134,'21112024033','PT TRASTI GLOBAL KONVERTA','Saroh','Direktur Utama','02187754488','info.tgk@trastigroup.com','www.trastibiz.com','Industri','1732170735_LOGO_GAKESLAB_GRADASI.png','Ruko Sentra Niaga Kalimas Blok A-15 Jl. Kh. Noer Ali Inspeksi Kalimalang, Setiadarma, Tambun Selatan, Bekasi 17510\r\n',32,3275,'Sarah','08179173556','trastiglobalkonverta','$2y$10$SUXQIL4TJL8iZwVtlKGK0.9lO.5Kpu6weYX3Wqhl9TJF4l76t/W1K','','','','','','','','2024-11-21','member',1,1),(135,'21112024034','PT TRI CIPTA TEKNINDO','Gilbert Giovani Megawe',' Direktur','02189843547','triciptateknindo@ciptateknindo.com','www.ciptateknindo.com','Industri','1732170888_LOGO_GAKESLAB_GRADASI.png','Jl. Jababeka XIV Blok J5R Kawasan Industri Jababeka I Cikarang- Bekasi\r\n',32,3216,'Gilbert Giovani Megawe','089637595354','triciptateknindo','$2y$10$LQG6uVi49VJ4fplETst/t.Ch.597QxMH1Im1HWotBQZDB0t1qpND6','','','','','','','','2024-11-21','member',1,1),(136,'21112024035','PT TRITRA PRIMA INDONESIA','Ali Rofi’i',' Direktur ','02150871696','admin@tritraprima.com','www.tritraprima.com','NIE','1732171096_LOGO_GAKESLAB_GRADASI.png','Central Park Cikarang Blok A1 No.2, Karangraharja, Kec. Cikarang Utara, Kab. Bekasi, Jawa Barat 17530\r\n',32,3216,'Ali Rofi’i','085722042625','tritraprimaindonesia','$2y$10$KSVxh3eWv8y5iGD6RKr.5uJGNzfZek9DmJEK.55smYpFB6vVIrWk6','','','','','','','','2024-11-21','member',1,1),(137,'21112024036','PT WIJAYA MITRA HUSADA','Riris Diah Mailany','Direktur','02182747777','wijayamitrahusada@gmail.com','02182747777','NIE','1732172412_LOGO_GAKESLAB_GRADASI.png','Jl.Lele II No 25 Rt002/Rw005, Kel. Kayuringinjaya, Kec. Bekasi Selatan, Kota Bekasi,\r\n',32,3275,'Riris Diah Mailany','081382346635','wijayamitrahusada','$2y$10$lWnXOBzvy21CfBh7mhKcG.dZqZhcTIII5thErNPaZX5CXGMm8Nr8S','','','','','','','','2024-11-21','member',1,1),(138,'21112024037','PT WIRA KARYA JAYA','Yoga Mardiyanto','Direktur','08121951811','ptwirakarya1@gmail.com','-','Non NIE','1732172554_LOGO_GAKESLAB_GRADASI.png','Bekasi Regency 1 No. 7 Blok i5 No 7, RT. 02 RW. 07, Kel. Wanasari, Kec. Cibitung, Kab. Bekasi 17520\r\n',32,3216,'Yoga Mardiyanto','08121951811','wirakaryajaya','$2y$10$V0VF0EDgClztkWW.41Nh6enhMYbD8SBNy22kmjYTL5Y3N3KiodE56','','','','','','','','2024-11-21','member',1,1),(139,'21112024038','PT WIRA KARYA MEDIKA','Bekti Santa Atmaja','Direktur','02189520449','ptwirakaryamedika@gmail.com','-','Non NIE','1732172754_LOGO_GAKESLAB_GRADASI.png','Bekasi Regensi 1 Blok I 1 No. 1 RT.002 RW.007 Kel. Wanasari Kec. Cibitung Kab. Bekasi - Jawa Barat 17520\r\n',32,3216,'Bekti Santa Atmaja','082111884860','wirakaryamedika','$2y$10$hRu.I7sGhviZ7OJLg4m6TOJIEPyHBmjXvRnqhsbdUA4f4f26sXNKq','','','','','','','','2024-11-21','member',1,1),(140,'21112024039','PT YUTAKA ASIA INDONESIA','Maulana',' Direktur ','02188394132','info@yutakaindonesia.com','-','NIE','1732172958_LOGO_GAKESLAB_GRADASI.png','Villa Mutiara Jaya Blok MB 2, No.16-17 Ds. Wanajaya, Kec. Cibitung Kab. Bekasi Jawa Barat.  \r\n',32,3216,'Maulana','088809643810','yutakaasiaindonesia','$2y$10$QIgDQTisCSY82X8Mv00mV.UJopkz0NQUI40TBuiEPKXGVN9DwRnxa','','','','','','','','2024-11-21','member',1,1),(141,'21112024040','PT. TIMUR LAUTAN SUKSES','DJUNAEDI WIDJAJA','Direktur','02189970435','djunaidi.widjaja@borgigi.com','-','Industri','1732173089_LOGO_GAKESLAB_GRADASI.png','Greenland Industrial Park Blok AC No.9 Sukamahi-Cikarang Pusat, Kab Bekasi 17530\r\n',32,3216,'DJUNAEDI WIDJAJA','0818766866','timurlautansukses','$2y$10$lS6KTdlS2uiBPmUvKSES6.JK7dysMrOjvvtnZFOn9pcC9tNrr.Kgm','','','','','','','','2024-11-21','member',1,1),(142,'21112024041',' PT RINJANI MEDIKA BERSAMA','Tampura','Direktur','02122949473','rinjanimedikabersama@gmail.com','-','NIE','1732173414_LOGO_GAKESLAB_GRADASI.png','Perumahan Citra Indah City, Cluster Bouhenville, Blok AI 01 No. 11 Kel. Sigajaya Kec. Jonggol Kab. Bogor 16830\r\n',32,3201,'Tampura','087789918753','rinjanimedikabersama','$2y$10$Ds64JaLb4d0AJs.9PjEv/e/6g8fd9nJRnTPh44551EhyAxySs.TVi','','','','','','','','2024-11-21','member',1,1),(143,'21112024042','PT ALKESLAB PRIMATAMA','Abdul Barry SE, MARS','Direktur','02129098991','alkeslab.primatama@gmail.com','-','NIE','logo_143.jpg','Jl. Grand Sentul City Blok C4-02 No.10, Cadas Ngampar, Sukaraja, Bogor, Jawa Barat\r\n',32,3201,'Abdul Barry SE, MARS','085718800649','alkeslabprimatama','$2y$10$JqPEQ82kzWH6PxkGs7GifOPw1L5h4x3ULJaHGvarjtyqp6FXA996e','','','','','','','','2024-11-21','member',1,1),(144,'21112024043','PT AMSAR PRIMA MANDIRI','Anafia Widianingrum','Direktur ','02175674728','info@amsarmedical.com','www.amsarmedical.com','NIE','1732174721_LOGO_GAKESLAB_GRADASI.png','Ruko Bukit Dago Blok  Aa6  No.17. Rawakalong, Gunung Sindur Bogor\r\n',32,3201,'Anafia Widianingrum','081907051986','amsarprimamandiri','$2y$10$Hn6sxR8q69SED4h6QExTUewZ0ZkhVXMdpNkZ6eMushcwJjsrrLYUW','','','','','','','','2024-11-21','member',1,1),(145,'21112024044','PT ANUGRAH YADEN UTAMA','Fauzi Aminullah','Direktur','02187975361','general@anugrah-yaden.com','-','Industri','1732174851_LOGO_GAKESLAB_GRADASI.png','Jl. Industri No. 17, Kp. Tonggoh RT. 01/01, Ds. Gunungsari, Kec. Citeureup, Kab. Bogor\r\n',32,3201,'Fauzi Aminullah','08111102207','anugrahyadenutama','$2y$10$Ggg9WtoePAXzKWlKLbySpuhYn823zF4FYUG9UAJfrgpOPii6Q1vlS','','','','','','','','2024-11-21','member',1,1),(146,'21112024045','PT ARKANINDOPLAST UTAMA','TAUFIK HIDAYAT TAMIN','DIrektur','02518654334','hrd@arkan.co.id','-','Industri','1732174984_LOGO_GAKESLAB_GRADASI.png',' Jl Jembatan Hitam, RT. 01 RW. 13 Ds. Cijujung, Kec. Sukaraja, Kab. Bogor, Jawa Barat 16710\r\n',32,3201,'TAUFIK HIDAYAT TAMIN','082199324305','arkanindoplastutama','$2y$10$KNyOeszRcftVutwoCGZYsuDH.AhBsRWrlX0PA6GQmii3K3WlJpo3S','','','','','','','','2024-11-21','member',1,1),(147,'21112024046','PT COMPOTEC INTERNATIONAL','Hilman Azhar','Direktur','0518665663','marketing@compotec.net','https://compotec.net/','Industri','logo_147.jpg','Jl. Neglasari II No.6 Kedung Halang, Kel. Ciparigi, Kec. Bogor Utara, Kota Bogor , Jawa Barat 16710\r\n',32,3271,'Hilman Azhar','085693461002','compotecinternational','$2y$10$.cj5i/BgbPR4vs48ZUYkT.7lkCulAPRQoOaW2PobAjxaLYvLrPyum','','uploads/doc/npwp/NPWP_PERUSAHAAN_PT_COMPOTEC_INTERNATIONAL.pdf','uploads/doc/nib/NIB_PERUSAHAAN_PT_COMPOTEC_INTERNATIONAL.pdf','','','','','2024-11-21','member',1,1),(148,'21112024047','PT GLOBAL ASIA WIJAYA','Eroe Arnow Fardhanazaroe, S.E','Direktur','02156927999','goasiaway@gmail.com','-','NIE','1732175355_LOGO_GAKESLAB_GRADASI.png','Cluster Kintamani B 28, Jl. Curug Induk, Bojong Kulur, Kec. Gunung Putri, Kab. Bogor 16969\r\n',32,3201,'Eroe Arnow Fardhanazaroe, S.E','082210000237','globalasiawijaya','$2y$10$QkNoBuOjoZ5rBG9lPeGAAu4A1M7Y/vNK9gUl2jfcjJ9PaM46QUy/i','','','','','','','','2024-11-21','member',1,1),(149,'21112024048','PT INTI KIRANA MEDITAMA','Syahrir Firmansyah','Direktur','02129099906','medical.ikm@gmail.com','-','Non NIE','1732175617_LOGO_GAKESLAB_GRADASI.png','Ruko Cibubur Country Jl. Food Market Blok FM 2 No. 18, RT 000/RW 000, Cikeas Udik, Gunung Putri, Kab. Bogor, Jawa Barat\r\n',32,3201,'Syahrir Firmansyah','082299545161','intikiranameditama','$2y$10$0h6dG.1Z2skA16BHwaM27.GE94uNjH3BRtaS.jiOQoWpcohGhF4Z2','','','','','','','','2024-11-21','member',1,1),(150,'21112024049','PT JAMBERDETAK DERMA TECH','lius kennardi','Direktur','02518577182','office@jamberdetak.com','-','Non NIE','1732175816_LOGO_GAKESLAB_GRADASI.png','komplek pakuan, villa intan pakuan ll no 2, kelurahan pakuan, kecamtan bogor selatan, kota bogor 16134\r\n',32,3271,'lius kennardi','081224169457','jamberdetakdermatech','$2y$10$G6UdDgOJW8znViI2sWdZHeg58YJUhnXMn6vgSXucK0F6jcixSPiXy','','','','','','','','2024-11-21','member',1,1),(151,'21112024050','PT KALMED MANUFAKTUR','Ary Gunawan','DIrektur','02180471640','cso.ptkmi@gmail.com','www.ptkmi.id','Industri','1732175942_LOGO_GAKESLAB_GRADASI.png','Jl Raya Narogong no. 8, Kembang Kuning RT/RW. 17/005, Kec Klapa Nunggal, Kabupaten Bogor, Jawa Barat 16710\r\n',32,3201,'Ary Gunawan','0877870799','kalmedmanufaktur','$2y$10$JojDRDf68AAoa49PGiwWN.zleEqLuTe8xzlyLb7vP.8xJPx/NX5pm','','','','','','','','2024-11-21','member',1,1),(152,'21112024051','PT MAHKOTA BINTANG RIZKY','Sri Utami Zaelani','Direktur','02180488101','mahkotabintangrizky@gmail.com','-','NIE','1732177498_LOGO_GAKESLAB_GRADASI.png','Grand Cibubur Country Ruko Food Plaza Rfp2 No.10 Cibubur .Cikeas Udik Gunung Putri Bogor. 16962\r\n',32,3201,'Sri Utami Zaelani','085772032777','mahkotabintangrizky','$2y$10$moDOMGi88n4h8Jb8uAq9MuMealnLc.QQSSaggyLGlQYvJJGnz8Wr2','','','','','','','','2024-11-21','member',1,1),(153,'21112024052','PT MAJU BERSAMA PRASARANA','Erik Firmansyah','Direktur','02127846126','ptmajubersamaprasarana@gmail.com','-','Non NIE','1732177711_LOGO_GAKESLAB_GRADASI.png','Griya Adika Narama Blok F2 No. 03, RT. 011 RW. 003, Ds. Jampang, Kec. Gunung Sindur, Kab. Bogor 16340\r\n',32,3201,'Erik Firmansyah','081395103023','majubersamaprasarana','$2y$10$szQK7eEsX7KEwb4/KvDbJullwUmVRzepfDUDiz9sS3ao7ggT.ssvG','','','','','','','','2024-11-21','member',1,1),(154,'21112024053','PT MEGAH BERSAMA INDONESIA','Dedi Nurdiyansyah','Direktur','0218274559','adm.ptmbi@gmail.com','-','NIE','1732180119_LOGO_GAKESLAB_GRADASI.png','Villa Nusa Indah II, Blok FF2 No. 10 B, Bojong Kulur, Gunung Putri, Kab. Bogor\r\n',32,3201,'Dedi Nurdiyansyah','087780844222','megahbersamaindonesia','$2y$10$UGvW4ALShCVH2Syrh2yRIu5.S6Md9R2xF1fk9hOZjGGw4K4.uujOC','','','','','','','','2024-11-21','member',1,1),(155,'21112024054','PT MUARA SAKTI UTAMA','Taufiqurrahman Ridwan',' Direktur','02518292989','infomsutama@gmail.com','www.msutama.co.id','Industri','1732180282_LOGO_GAKESLAB_GRADASI.png','Kawasan Industri Sentul, Jl. Cahaya Raya Kavling H8 No.05, Leuwinutug, Citeureup Kab. Bogor, Jawa Barat.\r\n',32,3201,'Taufiqurrahman Ridwan','089672204818','muarasaktiutama','$2y$10$324YhERI2YIBQn5tdNnRneY.PUtvexorcNAwjn7QlGBF7SdpBbArG','','','','','','','','2024-11-21','member',1,1),(156,'21112024055','PT MULTI INDOJAYA MAKMUR','Dodi Chandra',' Direktur','0218671777','ptmultiindojayamakmur@gmail.com','-','Non NIE','1732180444_LOGO_GAKESLAB_GRADASI.png','Jl. Raya Cikeas Bojongnangka Kp. Tlajung Rt.003 Rw.011 No.40 Cikeas Udik Gunung Putri, Bogor. \r\n',32,3201,'Dodi Chandra','085717058984','multiindojayamakmur','$2y$10$nihRxIG4d3HqOsK0JlRhGOjs12TJCMsafA.bJHgM3P3ZmEDnoBm7O','','','','','','','','2024-11-21','member',1,1),(157,'21112024056','PT MULTI REZEKI GLOBAL','M Luthfi A.K','Direktur','02139720210','info.mrgo@gmail.com','www.multirezekiglobal.co.id','Non NIE','1732180601_LOGO_GAKESLAB_GRADASI.png','Kawasan Industri Sentul, Jl. Cahaya Raya Kavling H8 No.05, Leuwinutug, Citeureup Kab. Bogor, Jawa Barat.\r\n',32,3201,'M Luthfi A.K','081401794276','multirezekiglobal','$2y$10$FqExDJfU1OgqnTUHz.FGYu0FnIbo3/Fie8D1O.X7m0K0q72p6smhS','','','','','','','','2024-11-21','member',1,1),(158,'21112024057','PT NARWASTU INDAH SEJAHTERA','GALUH KURNIAWAN','Direktur','02175681963','info@ptnarwastu.co.id','www.ptnarwastu.co.id','Industri','1732180768_LOGO_GAKESLAB_GRADASI.png','Komplek Pergudangan Sigma Kartika, Jalan Bougenvile Raya Blok O 35 Dan O 37, Desa/Kelurahan Pabuaran, Kec. Gunung Sindur, Kab. Bogor, Provinsi Jawa Barat 16340\r\n',32,3201,'GALUH KURNIAWAN','081112720167','narwastuindahsejahtera','$2y$10$.b8jNyD/iIyi/9.Ef6w9oOar67p604A77mGkeZU5baAczcQdUBfSm','','','','','','','','2024-11-21','member',1,1),(159,'21112024058','PT ONEJECT INDONESIA','DEDE KOSNENDAR','Direktur','02187917422','regulatory.affair@oneject.co.id','www.oneject.co.id','Industri','1732180917_LOGO_GAKESLAB_GRADASI.png','Jl Olympic Raya B-9 Kawasan Industri Sentul, Bogor 16810\r\n',32,3201,'DEDE KOSNENDAR','081315274235','onejectindonesia','$2y$10$FP5Vtvb0Qk5Kz5eBwGTSC.CFjJza8u3w4OVnrvFUYn0bp9Ge4zWuu','','','','','','','','2024-11-21','member',1,1),(160,'21112024059','PT PUTERI HEIGHTS INDUSTRIES','Muhammad Muza Bin Muhayen','Direktur','02122940060','marketing@puteriindustries.co.id','-','Industri','1732181100_LOGO_GAKESLAB_GRADASI.png','Jl. Pancasila V No.66 Rt.001 Rw.012 Kel. Cicadas, Kec. Gunung Putri  Kab. Bogor 16964\r\n',32,3201,'Muhammad Muza Bin Muhayen','085697822438','puteriheightsindustries','$2y$10$/9HOKHKHcxB6uCRn07xsguxWEhxhV8tFkwEnuXm41LV4Hgyw9dWVK','','','','','','','','2024-11-21','member',1,1),(161,'21112024060','PT RAPHA TUNAS MEDIKA','Neng Aristin Natalia','Direktur','085211197978','ptraphatunasmedika@gmail.com','https://raphatunasmedika.co.id','Industri','1732181453_LOGO_GAKESLAB_GRADASI.png','Jl. H. Riman no.167 RT/RW 02/04 Pondok Rajeg, Cibinong, Bogor, Jawa Barat\r\n',32,3201,'Neng Aristin Natalia','082122114279','raphatunasmedika','$2y$10$ajiC8Jk0x.fEPykqFSQGS.xe.hufRMiiHi/ph3.ewhDWaNPECFz52','','','','','','','','2024-11-21','member',1,1),(162,'21112024061','PT RECKITT BENCKISER TRADING INDONESIA','Harmeet Bhalla','Presiden Direktur','02150857100','dlid_ra@rb.com','-','PMA','1732181700_LOGO_GAKESLAB_GRADASI.png','Jl. Raya Narogong Chamber A1 RT.002 RW.006 Desa Pasir Angin Kecamatan Cileungsi Kab.bogor 16820\r\n',32,3201,'Harmeet Bhalla','087883837373','reckittbenckisertradingindonesia','$2y$10$PNxei5Xhf4dO9jaP/eRPnOVeW9t3kSuLlD2ycgY3Mbzqkpsbl62ea','','','','','','','','2024-11-21','member',1,1),(163,'21112024062','PT SETIA INDO MEDIKA','Gusmeny Rismon, S.Si','Direktur','02122940006','setiaindomedika@gmail.com','-','NIE','1732181832_LOGO_GAKESLAB_GRADASI.png','Jl. Oancasila V No. 66 Kel. Cicadas, Kec. Gunung Putri, Kab. Bogor 16964\r\n',32,3201,'Gusmeny Rismon, S.Si','08878889942','setiaindomedika','$2y$10$U.UzFFKA2dPkhdCmML13DeNb4fvjP9SnxffEcuJGSIoGHGFY1VYBG','','','','','','','','2024-11-21','member',1,1),(164,'21112024063','PT SINERGI GLOBAL ALKESINDO','Kanti Prihatin Wijastuti','Direktur Utama','02180488754','kantisinergi@gmail.com','www.sinergiglobalkesindo.co.id','Non NIE','1732182009_LOGO_GAKESLAB_GRADASI.png','Perum Limus Pratama Regency J6 No. 17 RT. 02/0, Ds. Limusnunggal, kec. Cileungsi, Kab. Bogor, Jawa Barat, 16820\r\n',32,3201,'Kanti Prihatin Wijastuti','081288116959','sinergiglobalalkesindo','$2y$10$Zv8F2hN66261a7CWsY3peO7rWsr5i5uObEwRbbLTfubGD4OxF2xG6','','','','','','','','2024-11-21','member',1,1),(165,'21112024064','PT TIARA AGUNG PRATAMA','Agus Rachman','General Manager','02518380298','info@tiaraagung.com','www.tiaraagung.co.id','Non NIE','logo_165.png','Jl. Begonia Raya Blok Q 3 No.5, Rt/Rw 006/001 Kel. Kedung Waringin, Kec. Tanah Sareal, Kota Bogor.\r\n',32,3271,'Joshua Angga Mahendra','08121105028','tiaraagungpratama','$2y$10$8T.02efBQ4eUxnoVX98iH.5rtk2Lkwl/2Dg1ZOqeHyk.eVdpe/LoC','','','','','','','','2024-11-21','member',1,1),(166,'21112024065','PT TOP-POINT MEDICAL','Kim Yoem Tae','Direktur Utama','02182490904','MARKETING@TOPPOINTKIM.COM','-','Industri','1732182277_LOGO_GAKESLAB_GRADASI.png','Ds Pasirangin Rt/Rw 01/03, Pasirangin, Kec. Cilengsi, Kab. Bogor Jawa Barat 16820\r\n',32,3201,'Kim Yoem Tae','08780922486','toppointmedical','$2y$10$uU02w.ntajCCrh49xkLyhem65TH1UOFkFEFEg9b5vC4k6iNLhYedq','','','','','','','','2024-11-21','member',1,1),(167,'21112024066','PT TRAFAS DWI MEDIKA','Leoni Belinda Gunawan','Direktur Utama','02146823934','trafasdwimedika@gmail.com','-','Industri','1732182404_LOGO_GAKESLAB_GRADASI.png','Jl. Tengsaw No. 9C, Tarikolot, Kec. Citeureup, Kab. Bogor\r\n',32,3201,'Leoni Belinda Gunawan','08111122022','tarfasdwimedika','$2y$10$h9vmxqb86/MtCR6ywfCDzepNo7Sm0FmW8i8THyhRMDKGVXFbLMLem','','','','','','','','2024-11-21','member',1,1),(168,'22112024001','PT TRIO MITRA NUSANTARA','Yulham Rizal','Direktur','08121114546','info@trimina.co.id','www.twimina.co.id','NIE','1732237246_LOGO_GAKESLAB_GRADASI.png','Komplek Ruko Braja Mustika, No. B18, Jl. Dr Sumeru Kelurahan Menteng, Kecamatan Bogor Barat, Kota Bogor, Jawa Barat 16111',32,3271,'Yulham Rizal','08121114546','triomitranusantara','$2y$10$q/fVc0nwwniK1Bj/7Yy9tupHt6Lv5PrhsIlnQw07b5Xb998aG6jSq','','','','','','','','2024-11-22','member',1,1),(169,'22112024002','CV NURI TEKNIK','Ir. H. Ahmad Syarifudin','Direktur','0263334444','nuritek_61@yahoo.com','www.nuritek.com','Industri','logo_169.png','Jl Raya Sadamaya No 160-164 Kp. Cisarandi Rt003 Rw009 Kelurahan Peuteuycondong Kecamatan Cibeber Kab. Cianjur Provinsi Jawa Barat 43262\r\n',32,3203,'Ir. H. Ahmad Syarifudin','081321688935','nuriteknik','$2y$10$NH0o7LaClw4BTUWsQMT9lOVXCNj.MiztN1AgIAbn4tatq.3L6VjYq','','','','','','','','2024-11-22','member',1,1),(170,'22112024003','PT BINA EQUIPMENT SEJAHTERA','SUDIBYO WAHYU WIDODO','DIrektur','02632330928','besmedical.cianjur@gmail.com','','Industri','1732237970_LOGO_GAKESLAB_GRADASI.png','Jl Raya Cibeber Km.11 Kp Cibungur Rt.02 Rw.01 Desa Peuteuycondong Kec Cibeber, Kab Cianjur Jawa Barat 43262\r\n',32,3203,'SUDIBYO WAHYU WIDODO','085721100185','binaequipmentsejahtera','$2y$10$ekfA/NsuU7Q/..F4J8ME0e86AFrlMvpzcRrYW1zdUOHU6tfAU3wbK','','','','','','','','2024-11-22','member',1,1),(171,'22112024004','PT CIANJUR MANDIRI BERSAMA','Kaswati','DIrektur','02632291020','pt.cianjurbersamamandiri@gmail.com','-','Non NIE','1732238180_LOGO_GAKESLAB_GRADASI.png','Kawasan Pergudangan. Jl. Raya Bandung Cianjur 6 No. 88, RT/RW. 01/01, Kel. Sukamulya, Kec. Karangtengah, Kab, Cianjur\r\n',32,3203,'Kaswati','081312292859','cianjurmandiribersama','$2y$10$GvVFjnHJQhaOt5pAgZ/MsO/wOAv1ruXI.sf6VmQblOmOdH7tBVuzq','','','','','','','','2024-11-22','member',1,1),(172,'22112024005','PT MEDIRA ASRI RA','Deni Muhendar',' Direktur','02632330022','ptmediraasri@gmail.com','-','Non NIE','1732238439_LOGO_GAKESLAB_GRADASI.png','Jln.Pesantren Gelar No. 1 Ds. Peuteuycondong, Cibeber Cianjur 43262\r\n',32,3203,'Deni Muhendar','085720869370','mediraasrira','$2y$10$YCmwreQR7wa4gZtoWXOtU.I1md4opO5oQ0SEgsMS9bTKkwvnpyT9a','','','','','','','','2024-11-22','member',1,1),(173,'22112024006','PT RIZKY ASRI PRIMA','Ade Yayat Hidayat','Direktur','0263334691','pt.rizkyasriprima@gmail.com','www.rizkyasriprima.com','Industri','1732238686_LOGO_GAKESLAB_GRADASI.png','Jl. Raya Cianjur Km 10.6, Cibeber, Cianjur, 43262\r\n',32,3203,'Ade Yayat Hidayat','08963924451','rizkyasripirma','$2y$10$sd6STqy7CdlqK7SHgyqigeSXbPAm9Op5RIvSqplrlxMT1YgYLv0Qa','','','','','','','','2024-11-22','member',1,1),(174,'22112024007','PT SADAMAYA GRAHA TEKNOLOGI','Dasep Somantri','DIrektur','0263336102','info@sadamaya.co.id','-','Industri','1732239084_LOGO_GAKESLAB_GRADASI.png','Jl. Raya Cibeber Km.10 Kp.Cilaku, Rt.04 /Rw.02 Ds.Sukasari, Kec Cilaku, Kab. Cianjur 43285\r\n',32,3203,'Dasep Somantri','085798732784','sadamayagrahateknologi','$2y$10$TrcPVLoyQ5W/dfFb97ZalersfrGw0bOzHSINEi2BLzYEhW7U5JSsa','','','','','','','','2024-11-22','member',1,1),(175,'22112024008','PT ARNETHA',' Victor Arnoldoes Thitus Peny','Direktur','082117668585','ptarnethacirebon@yahoo.com','-','Non NIE','1732239269_LOGO_GAKESLAB_GRADASI.png',' Jl. Tuparev, Kawasan Ruko Patra Park Blok C No.10 Kel. Sutawinangun Kec. Kedawung Kab. Cirebon\r\n',32,3209,' Victor Arnoldoes Thitus Peny','082117668585','arnetha','$2y$10$tx4IddJ9d1lKeJ/fkEXcJeOoMBfC8G5adRUS3rPnyq6QJu.Jceo.W','','','','','','','','2024-11-22','member',1,1),(176,'22112024009','PT ERSA MEDIKA USAHATAMA','Aprianika Pratama Yudha','Direktur Utama','02315421194','ersamedikausahatama@gmail.com','-','Non NIE','1732239438_LOGO_GAKESLAB_GRADASI.png','Blok Babakan RT/RW. 007/002, Desa Megu Gede, Kec. Weru, Kab. Cirebon, 45154\r\n',32,3209,'Aprianika Pratama Yudha','081902534557','ersamedikausahatama','$2y$10$c.8AgWlScAjkhN0uYBkbNudcfPG3.LGmz6YT3tJVupY6HTMFFEDJC','','','','','','','','2024-11-22','member',1,1),(177,'22112024010','PT GEN SEKAR MEDIKA','Miftakhul Huda','Direktur','0231881002','gensekarmedika@gmail.com','-','Non NIE','1732239571_LOGO_GAKESLAB_GRADASI.png','Jl. Cakrabuana Komplek Perkantoran Taman Sumber Indah Blok B 17, Kab. Cirebon\r\n',32,3209,'Miftakhul Huda','08997370732','gensekarmedika','$2y$10$5yELy1CMcN4USVCK.jJk4uyxHE89ZPhWFWW0UvOP1fse171Dm.rBm','','','','','','','','2024-11-22','member',1,1),(178,'22112024011','PT TRI PUTRA AKESLINDO','Azzi Agus Filla','Direktur','0213188252576','triputraalkesindo@gmail.com','-','Non NIE','1732239742_LOGO_GAKESLAB_GRADASI.png','Jl Swasemba Blok. Meri No. 1, Kel. Karyamulya, Kec. Kesambi, Kota Cirebon Jawa Barat \r\n',32,3209,'Azzi Agus Filla','082299389045','triputraalkesindo','$2y$10$pn3qeTDalSuMkPLzLPM1v.Z2tcu2WwKV.uWxTQllpAMrvE6JIZFvW','','','','','','','','2024-11-22','member',1,1),(179,'22112024012','PT BINA ARTHA SEMESTA','Ansori','Direktur','0217534072','binaarthasemesta@yahoo.co.id','binaarthasemesta.co.id','NIE','1732239863_LOGO_GAKESLAB_GRADASI.png','Ruko Green Area Kavling C Rt.025 Rw.005, Gandul, Cinere Kota Depok, Jawa Barat, 16512\r\n',32,3276,'Ansori','081385180042','binaarthasemesta','$2y$10$dfy9Bzdik8tn3z/9gqyyeOTiicyTrx9H6vnJgP.0Kimm3NsMAcEfK','','','','','','','','2024-11-22','member',1,1),(180,'22112024013','PT BUNDA GLOBAL PHARMA','PUTRA NURDUMANSYAH','Managing Director','02178880909','bgpsupport@bgpbunda.co.id','-','Non NIE','1732240027_LOGO_GAKESLAB_GRADASI.png','Jl Margonda Raya No.28 Kel.Pondok Cina, Kec Beji Kota Depok, 16424\r\n',32,3276,'PUTRA NURDUMANSYAH','081908698787','bundaglobalpharma','$2y$10$Rvz1RIM1OTgaN2zYYGsIU.cSe9GRCVL/Xw7CSRUByLhF2yPM/.nPa','','','','','','','','2024-11-22','member',1,1),(181,'22112024014','PT DWINIKA INTAN MANDIRI','SRI SUNARTI S.H, M.H','DIrektur','02177200706','dwinika_dim@yahoo.com','-','Non NIE','1732240566_LOGO_GAKESLAB_GRADASI.png','Jl. Kalimantan No. 90, Beji, Kota Depok \r\n',32,3276,'SRI SUNARTI S.H, M.H','083898931971','dwinikaintanmandiri','$2y$10$RdDV8EUWJOHIH6RllhSvX.ss/Ytill49Ff/XB98gI9NcOlCzDssCC','','','','','','','','2024-11-22','member',1,1),(182,'22112024015','PT ENERGI MEDISTRON','Dinar Nurbandini,SE','Direktur','02122964222','info@energimedistron.id','www.energimedistron.id','NIE','1732241450_LOGO_GAKESLAB_GRADASI.png','Cinere Terrace Commercial Blok JC No. 5, Jl. Telaga Warna, Pangkalan Jati, Kec. Cinere, Kota Depok, Jawa Barat 16514\r\n',32,3276,'Dinar Nurbandini,SE','082341134113','energimedistron','$2y$10$jRNdDJ.4JrvaPWFGURtch.lqXH0jwBXrcGkEpo6hSpJRtKs/Md/vG','','','','','','','','2024-11-22','member',1,1),(183,'22112024016','PT FANIA ERSA PRATAMA','Asep Adipurna','DIrektur','02177216668','faniaersa@yahoo.com','www.faniaersa.com','Industri','1732241627_LOGO_GAKESLAB_GRADASI.png',' Ruko Graha Depok Mas Blok A No.6  Jl. Arif Rahman Hakim No.3 - Depok\r\n',32,3276,'Asep Adipurna','081586079276','faniaersapratama','$2y$10$lNy1enAiU4z/DRKcV.jx2.qKfB2H8bLkAa1KvsDUxw/yZMzjCEija','','','','','','','','2024-11-22','member',1,1),(184,'22112024017','PT GENTA BUANA ASTADECA','Ivan Herlambang','DIrektur','02129097591','gentabuanastadeca@gmail.com','-','NIE','1732241777_LOGO_GAKESLAB_GRADASI.png','Komplek Perkantoran Kartini Blok C No.35-36 Jl. Citayam Raya- Depok 16431\r\n',32,3276,'Ivan Herlambang','081290870702','gentabuanaastadeca','$2y$10$PWaD1aCG3jM/hKdu98rwBO..GCruChZB6pXOA6yCaGSrqk6Runr6O','','','','','','','','2024-11-22','member',1,1),(185,'22112024018','PT GLOBAL MEDIKA ENJINIRING','Febby Febria','DIrektur Utama','02518413759','ptglobalmedikaenjiniring@gmail.com','www.ptgme.com','NIE','1732242315_LOGO_GAKESLAB_GRADASI.png','Ruko Citralake Blok E1/11 Jl. Cinangka Raya Km.03 Bajongsari Baru, Sawangan Depok.\r\n',32,3276,'Febby Febria','08118857716','globalmedikaenjiniring','$2y$10$9Hnp6GsoZgw19oBw6Ov3OO2U3VPRhKElQvuWn.yjfgWy3/X0HOAGK','','','','','','','','2024-11-22','member',1,1),(186,'22112024019','PT GRAHA TEKNOMEDIKA','Drs. Masrizal A. Syarief','Direktur Utama','0217494512','Info@grahateknomedika.com','www.grahateknomedika.com','NIE','1732242436_LOGO_GAKESLAB_GRADASI.png','Jl. Abdul Wahab No. 59, Cinangka, Sawangan,Depok\r\n',32,3276,'Drs. Masrizal A. Syarief','087885322904','grahateknomedika','$2y$10$LS3QjtNZIoirXu7UK6md0.bUUSdvscvo/QMSHU.h4ilTSROPtXeAu','','','','','','','','2024-11-22','member',1,1),(187,'22112024020','PT MEGAH KALIBRAMED CENTRE','BAMBANG WIJARNAKO','Direktur Utama','02177206632','info@megahkalibramed.com','www.megahkalibramed.com','Non NIE','1732242731_LOGO_GAKESLAB_GRADASI.png','Jl. Ir. H. Juanda No. 15, Kel. Kemiri Muka, Kec. Beji, Depok 16423\r\n',32,3276,'BAMBANG WIJARNAKO','083873403134','megahkalibramedcenter','$2y$10$X1a7iFtdqqeqUbVI5p7qIuDc88Bje1PuZYdwe.4nk5fbLe1qKs6.a','','','','','','','','2024-11-22','member',1,1),(188,'22112024021','PT MEGATARA ERA PERKASA','Dwi Sakti Kartiko','Direktur Utama','0217710638','megatara.eraperkasa@gmail.com','-','Industri','1732242879_LOGO_GAKESLAB_GRADASI.png','Jl. H. Dimun  III No.8 RT/RW 001/006 Kel. Sukamaju Kec. Cilodong Depok\r\n',32,3276,'Dwi Sakti Kartiko','08128655446','megataraeraperkasa','$2y$10$Vrep/ykJTuv9ibr0rUuOAuRJ4odywDawZEUioPmfCwxn1XMbDYvxe','','','','','','','','2024-11-22','member',1,1),(189,'22112024022','PT DAYA AGUNG MANDIRI','AWEN HARSONO','Direktur','02188325816','awenharsono@gmail.com','-','NIE','1732243971_LOGO_GAKESLAB_GRADASI.png','Jl. Sultan Hasanudin No.23 RT 1 RW 1 Tambun Selatan, Bekasi 1750\r\n',32,3216,'AWEN HARSONO','0818913819','dayaagungmandiri','$2y$10$Qoa3BSGlB7ddpsOyFdPyVu.TpYmnQW0Jh6oiTHVuPh8vLoZCBFggi','','','','','','','','2024-11-22','member',1,1),(190,'22112024023','PT MITRA BATAVIA SEMESTA','Budiman Setiawan','Direktur','02183717846','ptmitrabataviasemesta@gmail.com','www.batavialab.com','Industri','1732258801_LOGO_GAKESLAB_GRADASI.png','Kp. Banjaran Pucung No.171 Rt02/05, Kel. Cilangkap, kec. Tapos, Kota Depok 16458\r\n',32,3276,'Budiman Setiawan','081291755859','mitrabataviasemesta','$2y$10$7bBLLjqA8o5bj4z7KKUSNe2dqHGtUN17mtRICKjhRPuu0I4DC0r2S','','','','','','','','2024-11-22','member',1,1),(191,'22112024024','PT MOESTOPO ATHMAR ABADI','Dwi Sakti Kartiko','DIrektur Utama','02127614096','moestopoathmar.abadi@gmail.com','-','NIE','1732259554_LOGO_GAKESLAB_GRADASI.png','Jl. Boulevard Raya GDC, Ruko Anggrek 1 Blok.C1-57, Tirtajaya, Kec Sukmajaya Kota Depok 16412.\r\n',32,3276,'Dwi Sakti Kartiko','085692139399','moestopoathmarabadi','$2y$10$gbuDCbkn2cBFjkyl9AgnZe8lVouysg/OKrYLzxZC8X9d.c1YLx2Yq','','','','','','','','2024-11-22','member',1,1),(192,'22112024025','PT OXY INDOMED','Jusup Roni Pardamean Purba','Direktur Utama ','02177219601','info@oxymed.co.id','www.oxymed.co.id','NIE','1732259679_LOGO_GAKESLAB_GRADASI.png','Jl. Ir. H. Juanda No.7 Kemiri Muka - Beji Kota Depok, Jawa Barat 16423\r\n',32,3276,'Jusup Roni Pardamean Purba','08128943065','oxyindomed','$2y$10$F6RQ/DUCn6Ep04N1eSU.1ueGXoBrr3dq2wrBCYdN0NNgYyRussAjW','','','','','','','','2024-11-22','member',1,1),(193,'22112024026','PT PESONA LINEN NUSANTARA','Linda Fitriana','Direktur Utama','02180454179','personalinen@gmail.com','www.pesonalinen.com','Industri','1732259806_LOGO_GAKESLAB_GRADASI.png','Permata Arcadia Blok B2 NO.34 RT.002/RW.023 Sukatani, Kec, Tapos, Kota Depok, Jawa Barat\r\n',32,3276,'Linda Fitriana','08111624003','pesonalinennusantara','$2y$10$VaWy6YTUyedCsgUOlsm2Xet0hX1TMZ88KcrYglSgMI05dKpm2LMCO','','','','','','','','2024-11-22','member',1,1),(194,'22112024027','PT POLY JAYA MEDIKAL','Budi Setiawan',' Direktur Utama ','02187911526','polymedikal@yahoo.co.id','-','Industri','1732259933_LOGO_GAKESLAB_GRADASI.png','Kp. Kebon Duren. Jl. Ciliwung No.61 Rt/Rw.001/001.Kel. Kalimulya. Kec. Cilodong Kota Depok 16413. \r\n',32,3276,'Budi Setiawan','081806952775','polyjayamedikal','$2y$10$XiZkPrfa5ISxd5JtAX2Tbuol3OizvqEv9wM0SA9txnjgIFVc2/nmW','','','','','','','','2024-11-22','member',1,1),(195,'22112024028','PT TRISNA WIRATAMA','Sutrisno','Direktur','02177218248','wiratama.trisna@gmail.com','-','Non NIE','1732260295_LOGO_GAKESLAB_GRADASI.png','Jl. Raya Citayam , Ruko Kartini Blok A NO.15-16 Depok Pancoran Mas, Kota Depok, Jawa Barat, 16431\r\n',32,3276,'Sutrisno','08998469443','trisnawiratama','$2y$10$ibpiZy2qhDeOjhxc003W8OwmfaBYy0SHDsF01wmeQkDfIsaOB1ZWW','','','','','','','','2024-11-22','member',1,1),(196,'22112024029','PT SILVA DELTA PASIFIK','Ojo Hendarso','Direktur','02678360008','silvadeltap@gmail.com','-','Non NIE','1732260423_LOGO_GAKESLAB_GRADASI.png','Ruko Emerald Gill No. 12 RT. 018 RW. 006, Galuh Mas, Ds. Paseur Jaya, Kec. Teluk Jambe Timur, Kab. Karawang 41361\r\n',32,3215,'Ojo Hendarso','08128326071','silvadeltapasifik','$2y$10$CMH8r4EgSjLMusHw2mlz0uV6Dpd9GdCghA5VEqvpmmit.axkf5PYK','','','','','','','','2024-11-22','member',1,1),(197,'22112024030','PT STANDARD BIOSENSOR HEALTHCARE','June Cho','Factory Direktur','0264839299','sdbiosensorhealthcare@gmail.com','-','Industri','1732260575_LOGO_GAKESLAB_GRADASI.png','Kp. Nagrog RT 004 RW002, Kel. Kertamukti, Kec. Campaka, Kab. Purwakarta Jawa Barat 41181\r\n',32,3214,'June Cho','081384851363','standardbiosensor','$2y$10$kpzn7FBBkwRi3jK1hgciUOBAY0y4I3c9ZLD193RjzpwJRSCKl6olW','','','','','','','','2024-11-22','member',1,1),(198,'22112024031','PT SARANDI KARYA NUGRAHA','Isep Gojali','DIrektur','0266218444','legalitas@sarandi.co.id','-','Industri','1732260783_LOGO_GAKESLAB_GRADASI.png','Komplek Sentra Industri Blok E No.9, Cibatu, Cisaat, Sukabumi 43152\r\n',32,3202,'Isep Gojali','08129471888','sarandikaryanugraha','$2y$10$QDT/e8dACTXQGmxkP.Nx1uH.wRU7P6JXNLsSu.Nn/ow6GfM/Sv/CO','','','','','','','','2024-11-22','member',1,1),(199,'22112024032','PT TOTAL SINERGI NUSANTARA','Vilia Anggraeni',' Direktur Utama','02518386883','walt.sinergi@gmail.com','','Industri','1732260926_LOGO_GAKESLAB_GRADASI.png','Komplek Sentris Blok B No. 6, Desa Cibatu, Kec. Cisaat, Kab. Sukabumi\r\n',32,3202,'Vilia Anggraeni','082246887675','totalsinerginusantara','$2y$10$rYFS/6JF0CaKUhCNQ9kZO.nnU/5UqLkgPabj.t.ujj9tv4hJcvxVW','','','','','','','','2024-11-22','member',1,1),(200,'22112024033','PT HAYATI PUTRA MANDIRI','Dian Octaviana','Direktur Utama','02657522053','hayatiputramandiri@gmail.com','www.hayatiputramandiri.co.id','Non NIE','1732261635_LOGO_GAKESLAB_GRADASI.png','Jl. Babakan Tengah RT/RW 04/03, Karsamenak, Kec. Kawalu, Kab. Tasikmalaya 46182\r\n',32,3278,'Dian Octaviana','087898952028','hayatiputramandiri','$2y$10$i.gUw6uj5OJeH/6ph1t2H.epdy2O/z58EN4DscD0SbFpXv6rO9Yzi','','','','','','','','2024-11-22','member',1,1),(201,'22112024034','PT INDO MARTA PRIMA','Indra Herlambang, S.E','Direktur','022653167932','indomartaprimaadm@gmail.com','-','Non NIE','1732262265_LOGO_GAKESLAB_GRADASI.png','Perum Permata Regency, Jl. Permata raya Blok S No. 24, Kel. Kahuripan, Kec. Tawang, Kota Tasikmalaya 46115\r\n',32,3278,'Indra Herlambang, S.E','085793547757','indomartaprima','$2y$10$w4x2P8fEAOeFRiWS/bocV.myWviuyMI1izC8S65rE6DB73QflA1/W','','','','','','','','2024-11-22','member',1,1),(202,'22112024035','PT KALIBRATE INTI AKURASI','Sutrisno, S.E., M.M','DIrektur','02177804470','kalibrateina@gmail.com','-','Non NIE','1732263147_LOGO_GAKESLAB_GRADASI.png','Jl. Raya Citayam , Ruko Kartini Blok A NO.15 Depok Pancoran Mas, Kota Depok, Jawa Barat, 16431\r\n',32,3276,'Sutrisno, S.E., M.M','081290138487','kalibrateintiakurasi','$2y$10$WRVKdt2OaVYU1IKUSQk3ReW17eWy8kXWNUpwmlRYRWvV1Qd7sGIsy','','','','','','','','2024-11-22','member',1,1),(203,'22112024036','PT RANAH MULTI SEMESTA','Dian Eka Putra','Direktur','081367121640','ptranahmultisemesta@gmail.com','-','Non NIE','1732265372_LOGO_GAKESLAB_GRADASI.png','Kota Wisata Commpark Blok G/56 Limus NUnggal, Cileungsi, Kab. Bogor, Jawa Barat\r\n',32,3201,'Dian Eka Putra','081367121640','ranahmultisemesta','$2y$10$bKy3lQUiPKr4Z6ZdaTiyh.OIfHH4fxub/Bq3FT.L1yAq1QB7Cjt9K','','','','','','','','2024-11-22','member',1,1),(204,'22112024037','PT ADAMAR CITRA MEDIKA','Fakhri Nurzaman','Direktur Utama','02129190431','adamarcitramedika@gmail.com','-','Non NIE','1732265504_LOGO_GAKESLAB_GRADASI.png','Jl. Melati Raya No.44 Blok E7, RT. 008 RW. 007, Kel. Depok Jaya, Kec. Pancoran Mas, Kota Depok 16432\r\n',32,3276,'Fakhri Nurzaman','081286060824','adamaarcitramedika','$2y$10$sDywJzk5X7sn2rPEzkSOEeaqOyVm8.b9Sf3.3MnYi3KM.uCLrIihG','','','','','','','','2024-11-22','member',1,1),(205,'22112024038','PT ANDARA TATA MITRA','Unarto','Direktu','02517508082','andaratatamitra@gail.com','-','Non NIE','1732265866_LOGO_GAKESLAB_GRADASI.png','Pesona Parakan Kembang Indah Blok A/6, Jl. Raya Pemda, Gg. H. Saka, RT. 003 RW. 013, Pasir Jambu, Sukaraja, Kab. Bogor, Jawa Barat\r\n',32,3201,'Unarto','081316448824','andaratatamitra','$2y$10$4dOSPSrR4PVH.MGzjuoiYOlmnYjw6fvazPC/SG3.nJ08uQrnDXXbS','','','','','','','','2024-11-22','member',1,1),(206,'22112024039','PT TRISOLAH PARAHYANGAN INDONESIA','Edi Sobarhadi , S.E','Direktur','0227539247','trisolahparahyangan@gmail.com','www.trisolahparahyangan.com','Non NIE','1732266027_LOGO_GAKESLAB_GRADASI.png','Jl. Ibrahim Adjie No.62, Cijaura, Kec. Buahbatu, Kota Bandung 40287\r\n',32,3273,'Edi Sobarhadi , S.E','087730660654','trisolahparahyanganindonesia','$2y$10$ZBKqqNYMHoPyt.frt7CG7uWpFA/WbUOAccfCB2.5U1ficN9Xg45ie','','','','','','','','2024-11-22','member',1,1),(207,'22112024040','PT EMKA NARATAMA PUTRA','Anto Vemanto','Jl. Batununggal Indah Raya No. 71, Kel. Batununggal, Kec. Bandung Kidul, Kota Bandung 40266','02287304396','emkanaratamaputra@mail.com','','Non NIE','1732266172_LOGO_GAKESLAB_GRADASI.png','Jl. Batununggal Indah Raya No. 71, Kel. Batununggal, Kec. Bandung Kidul, Kota Bandung 40266\r\n',32,3273,'Anto Vemanto','081809803559','emkanaratamaputra','$2y$10$jQ5UELEk3cTzNVVSYjPfHe7NmqY411yqIDuV5v59o0/5c7uoabd/u','','','','','','','','2024-11-22','member',1,1),(208,'22112024041','PT ALFARIZI PAMANAH RASA','Deni Ramdani','DIrektur','023208613561','pamanahrasaalfarizi@gmail.com','-','Non NIE','1732266290_LOGO_GAKESLAB_GRADASI.png','Ruko Sadamantra Blok. A No.56, Kel. Sadamantra, Kec. Jayalaksana, Kab. Kuningan, Jawa Barat\r\n',32,3208,'Deni Ramdani','082319252148','alfarizipamanahrasa','$2y$10$bO3yUhs6qyQa7JykNbRgtesOS2OiDqcoAyY95xLgCDocmvAhJlrn6','','','','','','','','2024-11-22','member',1,1),(209,'22112024042','PT BASARI PRIMA MEDIKA','Ratna Dewi Purwanti','DIrektur','02287311226','basariprimamedika@gmail.com','-','Non NIE','1732266427_LOGO_GAKESLAB_GRADASI.png','Jl. Margacinta No. 99, Mustike Hegar Regency RTG-10, Kel. Margasari, Kec. Buahbatu, Kota Bandung 40286\r\n',32,3273,'Ratna Dewi Purwanti','085282702610','basariprimamedika','$2y$10$tCl8YUnLFy99/vTKy1mFWO/x2ZdM9k2mXosM5lCUgCmxMm7Q2pJG6','','','','','','','','2024-11-22','member',1,1),(210,'22112024043','PT SETARA BIO SCIENCE','Aris Daryoko','Direktur','08710266277','setarabioscience@gmail.com','www.setarabioscience.com','Non NIE','1732266552_LOGO_GAKESLAB_GRADASI.png','Jl. Raya Jatiranggon Kavlinh No. 1 RT. 006 RW. 002, Kel. Jatiranggon, Kec. Jatisampurna, Kota Bekasi 17432\r\n',32,3275,'Aris Daryoko','085606110246','setarabioscience','$2y$10$u9FhbzseEz.TQTNwh901KOUfDdpgvQr1RVErefzCoB23nAyT0d2qK','','','','','','','','2024-11-22','member',1,1),(211,'22112024044','PT FIDEL MEDIKA SEJAHTERA','Oscar Alexander','Direktur Utama','02184909794','info.fidelmedical@gmail.com','-','Non NIE','1732266681_LOGO_GAKESLAB_GRADASI.png','Jl. H. Muhyin No. 10A RT 003/RW 006, Kel. Jaticempaka Kec. Pondok Gede, Kota Bekasi 17411\r\n',32,3275,'Oscar Alexander','081290451861','fidelmedikasejahtera','$2y$10$Jzqqkq1DQmFYGh69JDe9Oupk8NHpNLOovajyPXIh63ewtMXQNfKee','','','','','','','','2024-11-22','member',1,1),(212,'22112024045','PT KHARISMA BRILLIAN NUSANTARA','Tetty Marida','DIrektur','02184981623','pt.kbnusantara@gmail.com','-','NIE','1732266820_LOGO_GAKESLAB_GRADASI.png','Ruko Rosewood Boulevard No. 10 Jl. Raya Jatibening II Pondok Gede – Kota Bekasi\r\n',32,3275,'Tetty Marida','082312654247','kharismabrilliannusantara','$2y$10$WBgK4aqWTPKn.Bh.6bBthOZCiZp8eUHo2agwerk.YUkxdnrW0HlMq','','','','','','','','2024-11-22','member',1,1),(213,'22112024046','PT AISSY SEJAHTERA INDONESIA','Siuryadi','DIrektur','02172741449','aissy.sejahteraindonesia@gmail.com','-','NIE','1732266958_LOGO_GAKESLAB_GRADASI.png','Jl. Moch Kahfi I No. 6 RT. 003 RW. 008, Kel. Tanah Baru, Kec. Beji, Kota Depok\r\n',32,3276,'Siuryadi','081319095264','aissysejahteraindonesia','$2y$10$tX9kxGvhcpfmMC4xoZ5py.77qvjX2MdXesV.gTk4M.1eu8OfV6K8C','','','','','','','','2024-11-22','member',1,1),(214,'22112024047','PT PRIMA TUNAS SURYA MEDIKA','Jordan Prima','DIrektur','02188885311','ptsmmedika@gmail.com','www.ptsmedika.co.id','NIE','logo_214.jpg','Ruko Sentra Onderdil Blok ED no 24, Kota Bekasi\r\n',32,3275,'Jordan Prima','081234567321','primatunassuryamedika','$2y$10$ceccm10H.AKsXEuuBfc6veSZedZnMQF7fopFciqdvH1WiUM2itYrO','','','','','','','','2024-11-22','member',1,1),(215,'22112024048','PT PATSAIC MULTI SAINS','Salma Muqitaputri Gunawan','Direktur','0222015129','info@patsaicmultisains.com','-','Industri','1732267213_LOGO_GAKESLAB_GRADASI.png','Jl. Sukamulya No. 61, Kel. Sukagalih, Kec. Sukajadi, Kota Bandung\r\n',32,3273,'Salma Muqitaputri Gunawan','08212103040','patsaicmultisains','$2y$10$enaIq8RpXfA69J.p9YYxFeMhmfcAYZVOrRsJT2ZX.6Ci1aMw5eaRm','','','','','','','','2024-11-22','member',1,1),(216,'22112024049','PT MULTIGUNA CIPTASNTOSA','Gunawan Santoso','Direktur Utama','02287241400','info@multigunaciptasentosa.com','-','Industri','logo_216.png','Jl. Pahlawan No. 85, Kel. Sukaluyu, Kec. Cibeunying Kaler, Kota Bandung\r\n',32,3273,'Gunawan Santoso','087881110007','multigunaciptasentosa','$2y$10$/A09Gq/.RD9.n5H3iU6x0eJsN8l.oaM3Slvsd9Uyz4O0pQLJ9EDCS','','','','','','','','2024-11-22','member',1,1),(217,'22112024050','PT SYVA MANDIRI SUKSES','Agus Hermanto, A.Md., Farm','DIrektur','02286805307','syvamandirisukses.pt@gmail.com','-','Non NIE','1732267886_LOGO_GAKESLAB_GRADASI.png','Perum Pondok Padalarang Indah 3 Blok I 5 No.2 Rt.005 / Rw.028 Kel. Padalarang, Kec. Padalarang Kab. Bandung Barat.\r\n',32,3217,'Agus Hermanto, A.Md., Farm','082115460123','syvamandirisukses','$2y$10$NzdhPCi8iKD9GyJxRjXtuepUClEo6uenp6fjPH7GiPQBKgZocIeCK','','','','','','','','2024-11-22','member',1,1),(218,'22112024051','PT BUANA MITRA SUKSES','Budiono Karyanto',' Direktur Utama','02188357812','bms.buanamitrasukses@gmail.com','-','NIE','1732268176_LOGO_GAKESLAB_GRADASI.png','Ruko Niaga Kalimas 1 Blok B 10-11. Jl. Inspeksi Kalimalang. Kel. Jatimulya Kec. Tambun Selatan. Kab. Bekasi 17510 \r\n',32,3216,'Budiono Karyanto','081219710047','ptbuanamitrasukses','$2y$10$COC4K4qEgv1P7unALj9vquZNmMz5DNpEyydg75ARamseDPRmp/6ry','','','','','','','','2024-11-22','member',1,1),(219,'03122024001','PT GRACIA PHARMINDO',' Kuncara Suwandi','Direktur ','0224222208','graciapharmindo12@gmail.com','','NIE','1733199644_LOGO_GAKESLAB_GRADASI.png','Jl. Baranangsiang Komplek Itc Kosambi Blok G - 27, Kel. Kebon Pisang, Kec. Sumur Bandung, Kota Bandung, Prov Jawa Barat\r\n',32,3273,' Kuncara Suwandi','0811151208','graciapharmindo','$2y$10$XZqKC861ZUsVvX5KbZ4xx.vqWAClR3b09/JZT6RZYaAtjTkz.MKge','','','','','','','','2024-12-03','member',1,1),(220,'03122024002','PT KARYA BAKTI NUSINDO','Obed Christian Lukardie','Direktur','0226038131','Karyabaktinusindo@gmail.com','-','NIE','1733200354_LOGO_GAKESLAB_GRADASI.png','Jl. Papan Kencana No.20, Kopo, Bojongloa Kaler, Kota Bandung',32,3273,'Obed Christian Lukardie','08111269980','karyabaktinusindo','$2y$10$qNhAiR9lUOKI8x5QLw7UD.t4aLU/hnGG93DakpEp4kxeBumHvw0HG','','','','','','','','2024-12-03','member',1,1),(221,'11122024001','PT. ANARA TRISAKTI MEDIKA BOGOR','SUSI SUSANTI','KEPALA CABANG BOGOR','02512024663','tiaraanggraeni@anara.co.id','https://anara.co.id','Cabang','1733892989_LOGO.jpg','Jln.H.Encep Nawawi Ruko No.6, RT.02/RW.011, Bubulak, Kec. Bogor Bar., Kota Bogor, Jawa Barat 16115',32,3271,'Tiara Anggraeni','081218782406','anarabgr','$2y$10$rUKkIe41ESjiCGFZDgaqSOYD0y8TL09TPwZZayZL3Aap8ik4Ufdni','','','','','','','','2024-12-11','member',1,1),(222,'12022025001','PT. Fokus Sahabat Sehat','Basuki Riyanto','Direktur','089601442052','ptfokussahabatsehat@gmail.com','','Lain-Lain','1739349505_logo_PT_SAHABAT.jpg','Latinos Business District Blok C11 No. 5 Jl. Raya Rawa Buntu, Serpong - Tangerang Selatan, Banten 15310',36,3674,'Basuki Riyanto','089601442052','fokussehat','$2y$10$bHRJ8kD6ruzzoSVuDm7WSOryd5mtsvRKX4S9p/kdPDG6HtqRePvFq','','','','','','','','2025-02-12','member',1,0),(223,'20022025001','PT INTIHASIL HASIL SEMPURNA GLOBAL CABANG BOGOR','Haerul Rijal','Kepala Cabang','02518575117','kacab.bgr@onemed.co.id','kacab.bgr@onemed.co.id','Lain-Lain','1740041556_473410995_1139970524579993_1885411483229660760_n.jpg','Jl. Bogor Baru Blok A/VI No.6, Kel. Tegalega, Bogor Tengah, Kota Bogor, Jawa Barat',32,3271,'Haerul Rijal','08113545657','ihsgbogor','$2y$10$iwO6BezRVJTgjeRF/uZ.XuyF/Zdvu8j94cJ8PzOTroja2.5yMh5Va','','','','','','','','2025-02-20','member',1,0),(224,'07042025001','PT. Indopta Karya Netratama','Muhamad Hilmansyah','Direktur','085975419803','indopta2020@yahoo.com','-','Lain-Lain','1744043177_IMG_4257.jpeg','BUMI ADIPURA JL. TULIP 1 NO.28, RT 002, RW 010, KEL. RANCABOLANG, KEC. GEDEBAGE, KOTA BANDUNG',32,3273,'Nova Novita Liani','081381590822','novaliani','$2y$10$pgjYLYbivQNR.i/ueKkKfuyv5iaarcb9m5I63IH0UukvOBCy3igxq','','','','','','','','2025-04-07','member',1,0),(225,'03062025001','PT RNA DIPA NUSANTARA','TATU MASITOH','DIREKTUR','085817726274','ptrnadipanusantara@gmail.com','DIREKTUR','Lain-Lain','1748945454_Logo_PT__RNA_DIPA_NUSANTARA.png','Jl. Komplek Bogor Raya Permai Blok FA 4 Nomor 16 Bogor - Jawa Barat,\r\nKelurahan Curug, Kec. Bogor Barat, Kota Bogor, Provinsi Jawa\r\nBarat,',32,3271,'yan kurniya','087871884767','rnadn','$2y$10$JBS/Vrn.P.7DarD1eZVRn.HiMnP1U/ymUk8T2gt9EPGMnsBbpMXRS','','','','','','','','2025-06-03','member',1,0),(226,'09062025001','PT. Caritas Misella Serafim','Melkianus Tkela','Direktur Utama','02326000014','caritasmisellaserafim@gmail.com','PT. Caritas Misella Serafim','Lain-Lain','1749438015_2-Logo_BG_Putih.png','Jl. Raya Cilimus ( Tugu Mutiara 3 Blok A2/09 ) Sampora - Kuningan Jawa Barat',32,3208,'Miki','085203223344','miqianter','$2y$10$aso1ulr5/rZyMg5tzOdOMedQ1Mwz4U3q3cGM7M8V0LGfsyxCyiGKW','','','','','','','','2025-06-09','member',1,0),(227,'13062025001','PT. ATHALLA KAWAN MEDIKAL','apt. Fariddon Ricky Wahyudi, S.Farm.,CHt','Direktur','082131919198','athallakawanmedikal@gmail.com','082131919198','Industri','1749779861_logo_Athalla_Kawan_Medikal.png','Pertokoan Multazam, Jalan Raya Pondok Rajeg, Tengah, Cibinong\r\nJAWA BARAT, KEC. CIBINONG, KAB. BOGOR 16914',32,3201,'Vanya','08988297703','athallakawanmedikal12','$2y$10$BUp61TPdgtKYZX7o3BAVh.DwVceT.Safuef2oT7r7O3mOdwfxZjqW','','','','','','','','2025-06-13','member',1,0);
/*!40000 ALTER TABLE `tab_member` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_member_page`
--

DROP TABLE IF EXISTS `tab_member_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_member_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_member_page`
--

LOCK TABLES `tab_member_page` WRITE;
/*!40000 ALTER TABLE `tab_member_page` DISABLE KEYS */;
INSERT INTO `tab_member_page` VALUES (1,'Gakeslab Jabar - Member','Gakeslab Jabar, Gakeslab Jawa Barat','Gakeslab Jabar, Gakeslab Jawa Barat, Gabungan Alat Kesehatan Jawa Barat, Jawa Barat');
/*!40000 ALTER TABLE `tab_member_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_member_produk`
--

DROP TABLE IF EXISTS `tab_member_produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_member_produk` (
  `id_produk` int NOT NULL AUTO_INCREMENT,
  `member_id` int NOT NULL,
  `foto_produk` varchar(255) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `desc_produk` text NOT NULL,
  `kategori_produk` int NOT NULL,
  `tipe_produk` varchar(255) NOT NULL,
  PRIMARY KEY (`id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_member_produk`
--

LOCK TABLES `tab_member_produk` WRITE;
/*!40000 ALTER TABLE `tab_member_produk` DISABLE KEYS */;
INSERT INTO `tab_member_produk` VALUES (1,7,'1731037128_BS2020.jpg','BESTSCOPE BS-2020 BIOLOGICAL MICROSCOPE','Mikroskop seri BS-2020 ekonomis, praktis, dan mudah dioperasikan. Mikroskop ini menggunakan lampu LED, yang menghemat energi, memiliki masa pakai yang lama, dan juga nyaman untuk pengamatan. Mikroskop ini banyak digunakan dalam bidang pendidikan, akademis, pertanian, dan studi. Dengan adaptor mikroskop, kamera digital (atau lensa okuler digital) dapat disambungkan ke tabung trinokuler atau tabung lensa okuler. Baterai isi ulang internal bersifat opsional untuk pengoperasian di luar ruangan atau tempat yang pasokan listriknya tidak stabil.',8,'BS-2020'),(2,7,'1731038657_BS2040.jpg','BESTSCOPE BS-2040 BIOLOGICAL MICROSCOPE','Mikroskop seri BS-2040 adalah mikroskop biologis klasik dengan dudukan yang cerdik, sistem optik tak terbatas definisi tinggi, gambar yang tajam dan pengoperasian yang nyaman, yang membuat pekerjaan Anda lebih menyenangkan.',8,'BS-2040'),(3,7,'1731039057_BS2036.jpg','BESTSCOPE BS-2036 BIOLOGICAL MICROSCOPE','Mikroskop seri BS-2036 adalah mikroskop tingkat menengah yang dirancang khusus untuk pendidikan tinggi, medis, dan studi laboratorium. Mikroskop ini mengadopsi sistem optik berkualitas tinggi, struktur yang indah, dan desain yang ergonomis. Dengan ide desain optik dan struktur yang inovatif, kinerja optik yang sangat baik, dan sistem yang mudah dioperasikan, mikroskop biologis ini membuat pekerjaan Anda menyenangkan.',8,'BS-2036'),(4,7,'1731039094_BS-2052_Biological_Microscope.png','BS-2052 Biological Microscope','Mikroskop seri BS-2052 adalah mikroskop biologis klasik dengan dudukan yang cerdik, sistem optik definisi tinggi, gambar yang tajam dan pengoperasian yang nyaman, yang membuat pekerjaan Anda lebih menyenangkan.',8,'BS-2052'),(5,7,'1731040307_BESTSCOPE_BESTSCOPE_BUC2D-500C_SERIES_USB_GRAPHICS_ACCELERATED_MICROSCOPE_CAMERA.jpg','BUC2D-500C SERIES USB GRAPHICS ACCELERATED MICROSCOPE CAMERA','Dengan teknologi ISP khusus yang inovatif, frame rate kamera BUC2D500C (Dengan Sensor Sony IMX335LQN-C) telah ditingkatkan secara signifikan. Frame rate pencitraan asli yang tidak dikompresi adalah 2MP@30fps, 5MP@22fps, 12MP@15fps. Kamera digital seri ini menyediakan pencitraan mikroskopi yang sederhana dan ekonomis. Kamera ini banyak digunakan dalam bidang akademis dan medis untuk pengambilan dan pemrosesan gambar mikroskop yang presisi dan beresolusi tinggi.',8,'BUC2D-500C'),(8,7,'1731837620_BMSP7000-min.jpg','DIRUI BM-SP7000S Semi Automatic Chemistry Analyzer and Accessories','Alat Untuk Tes Kimia Darah secara manual atau Semi (Photometer)',24,'DIRUI BM-SP7000S'),(9,7,'1731838093_BM240PLUS-min.jpg',' BM DIAGNOSTICS BM-240S PLUS AUTOMATIC CHEMISTRY ANALYZER AND ACCESSORIES','Alat untuk Pemeriksaan Kimia Darah Secara Automatic',24,' BM DIAGNOSTICS BM-240S'),(10,7,'1731838166_BM480S-min.jpg','BM DIAGNOSTICS BM-480S PLUS AUTOMATIC CHEMISTRY ANALYZER AND ACCESSORIES','Alat untuk Pemeriksaan Kimia Darah Secara Automatic',24,'BM DIAGNOSTICS BM-480S'),(11,7,'1731838944_BM3900-min.jpg','BM DIAGNOSTICS BM-H3900S AUTOMATIC HEMATOLOGI ANALYZER AND ACCESSORIES','Alat untuk Pemeriksaan Darah Lengkap',24,'BM-H3900S'),(12,7,'1731839045_BM_Diagnostics_BM-U500S_Urine_Analyzer_and_Accessories.jpg',' BM Diagnostics BM-U500S Urine Analyzer and Accessories','Alat untuk Pemeriksaan Test Urine. Untuk mendapatkan hasil pemeriksaan urine dengan akurat. BM-U500S Urine analyzer adalah alat laboratorium semi-otomatis untuk melakukan pemeriksaan di luar tubuh dengan membaca dan mengevaluasi hasil dari test strip.',24,'BM-U500S'),(13,7,'1731839176_BG_PRO-min.jpg',' BG-Pro Blood Glucose Monitoring System &#40;GM56A&#41;','Alat ini dapat digunakan untuk memantau kadar gula darah penderita diabetes, atau untuk menilai tinggi-rendahnya kadar gula darah dalam darah manusia.',11,'BG-Pro'),(14,7,'1731839594_BG-PRO_Blood_Glucose_Glucose_Test_Strip_(SG06).jpg',' BG-PRO Blood Glucose Test Strip (SG06)','Tes Strip dapat dilakukan untuk memantau kadar gula darah penderita diabetes, atau untuk menilai tinggi-rendahnya kadar gula darah',11,' BG-PRO SG06'),(15,7,'1731839965_ATLAS_CRP_Latex_Kit.jpg','ATLAS CRP Latex Kit','Untuk mengukur jumlah CRP dalam Darah dan untuk mendeteksi peradangan karena kondisi akut atau untuk memantau tingkat keparahan penyakit dalam kondisi kronis',11,'Reagen'),(16,7,'1731840322_ATLAS_ASO_Latex_Kit.png','ATLAS ASO Latex Kit','Digunakan untuk pengukuran kualitatif dan semi-kuantitatif antibodi terhadap Antistreptolysin-O dalam serum manusia.',11,'Reagen'),(17,7,'1731840364_ATLAS_Rheumatoid_Factor_(RF)_Latex_Kit.png',' ATLAS Rheumatoid Factor (RF) Latex Kit','untuk pengukuran Rheumatoid Factor (RF) secara kualitatif dan semi-kuantitatif dalam serum manusia.',11,'Reagen'),(18,7,'1731845296_LABWE_TD4_Portable_Low_Speed_Centrifuge_and_Accessories.jpg','LABWE TD4 Portable Low Speed Centrifuge and Accessories','Peralatan untuk memisahkan Sel darah dengan serum atau plasma.',24,'TD4'),(19,7,'1731845926_LABWE_BT16MR_Benchtop_High_Speed_Refrigerated_Centrifuge.jpg',' LABWE BT16MR BENCHTOP HIGH SPEED REFRIGERATED CENTRIFUGE','Alat yg dipakai untuk memisahkan serum darah untuk sampel. Dilengkapi dengan pendingin. Kecepatan max, 16.000 RPM',24,'BT-16MR'),(20,7,'1731846069_BT6-min.jpg',' LABWE BT6 Benchtop High Capacity Centrifuge and Accessories','Peralatan untuk memisahkan Sel darah dengan serum atau plasma.',24,'BT6'),(21,7,'1731846129_LABWE_TG12_Micro_Hematocrit_and_Micro_tubes_centrifuge.png','LABWE TG12 Micro Hematocrit and Micro tubes centrifuge','Peralatan untuk memisahkan Sel darah dengan serum atau plasma.',24,'TG12'),(26,7,'1731860505_BT20RA_High_Speed_Large_Capacity_Centrifuge.png',' BT20RA High Speed Large Capacity Centrifuge','Alat yg dipakai untuk memisahkan serum darah untuk sampel. Kecepatan max, 20.000 RPM, Rotor 12*1.5/2.2ml fixed rotor',24,'BT-20RA'),(27,7,'assets/img/product-not.png','Qlinipette Variable FIX Volume Micropipette 5 µl ','Alat untuk mentransfer cairan sampel, reagen dan bahan kimia lainnya.',11,'QFA-5'),(28,7,'assets/img/product-not.png','Qlinipette Variable FIX Volume Micropipette 10 µl','Alat untuk mentransfer cairan sampel, reagen dan bahan kimia lainnya. ',11,'QFA-10'),(29,42,'1733913434_Cholesterol_2-removebg-preview.png','ALTADEL CHOLESTEROL','ALTADEL Cholesterol ini merupakan reagen yang digunakan untuk menentukan jumlah  konsentrasi secara kuantitatif dari kadar kolesterol dalam serum.',11,'ALT-101100;ALT-101250'),(30,42,'1733913582_CREATININE_2.png','ALTADEL CREATININE','ALTADEL Creatinine ini merupakan reagen yang digunakan untuk mengukur kadar kreatinin dalam serum yang biasanya berhubungan dengan penyakit ginjal terutama dengan GFR seperti nefritis glomerulus',11,'ALT-102100;ALT-102300'),(31,42,'1733913757_Produk_Jadi_Glucose_-_1.png','ALTADEL GLUCOSE','ALTADEL Glucose ini merupakan reagen yang digunakan untuk mengukur kadar glukosa dalam darah dan mendiagnosis dan mengevaluasi gangguan terkait karbohidrat',11,'ALT-103100;ALT-103250'),(32,57,'1733967010_COVER_BLOOD_LANCET.jpg','MS CARE Blood Lancet','MS CARE Blood Lancet digunakan sebagai penusuk kulit untuk mengambil sampel darah dalam jumlah sedikit untuk keperluan pemeriksaan darah. Dapat pula dipadukan dengan alat bantu berupa pena untuk mempermudah penusukan.',4,'Standard 28G'),(33,57,'1733969874_COVER_INFUSION_SET_PEDIATRIC_LOW-01.jpg','MS CARE Disposable Infusion Set Pediatric','MS CARE Disposable Infusion Set Pediatric merupakan alat bantu untuk memasukkan cairan atau obat langsung melalui pembuluh darah vena dalam jumlah dan waktu tertentu. Alat ini berupa selang (Tubing) dengan pengatur laju aliran dan beberapa connector yang salah satu ujungnya dihubungkan dengan tempat (wadah) cairan dan ujung lainnya dihubungkan dengan IV catheter yang masuk ke dalam tubuh.',17,'Airvent Cap Y Site Luer Lock/ A 103 CL / Pediatric (60 drops/mL)'),(34,57,'1733970045_COVER_INFUSION_SET_ADULT_LOW-01.jpg','MS CARE Disposable Infusion Set Adult','MS CARE Disposable Infusion Set Adult merupakan alat bantu untuk memasukkan cairan atau obat langsung melalui pembuluh darah vena dalam jumlah dan waktu tertentu. Produk MS CARE Disposable Infusion Set Adult ini dilengkapi denganfitur Airvent Cap, sambungan Y, serta connector tanpa latex. MS CARE Disposable Infusion Set Adult ini terdiri dari selang (Tubing) dengan pengatur laju aliran dan beberapa connector yang salah satu ujungnya dihubungkan dengan tempat (wadah) cairan, sambungan Y sebagai tempat menyuntikkan cairan obat tambahan dan ujung lainnya dihubungkan dengan IV catheter yang masuk ke dalam tubuh.',17,'Airvent Cap Y Site Luer Lock/ A 103 CL / Pediatric (20 drops/mL)'),(35,57,'1733970220_COVER_NASAL_OXYGEN_CANNULA_ANAK_LOW-01.jpg','MS CARE Nasal Oxygen Cannula','MS CARE Nasal Oxygen Cannula merupakan alat bantu pernafasan untuk menyalurkan oksigen dengan bentuk selang transparan dan lentur. Berbentuk tabung yang mempunyai 2 cabang kecil yang menonjol untuk dimasukkan kedalam lubang hidung.',3,'Dewasa, Anak, Bayi / 1 pcs / blister'),(36,57,'1733970324_COVER_URINE_BAG_LOW-01.jpg','MS CARE Urine Bag with Hanger','MS CARE Urine Bag with Hanger merupakan kantong urine yang terbuat dari plastik yang digunakan untuk menampung urine pasien yang sedang dirawat dalam kondisi berbaring di ranjang. Penggunaan urine bag dengan cara disambungkan ke foley catheter. Dilengkapi dengan alat penggantung sehingga memudahkan untuk tenaga kesehatan dalam menempatkan urine bag pada alat penggantung',5,'T - Valve with Hanger'),(37,42,'1733971516_URIC_ACID_2.png','ALTADEL URIC ACID','ALTADEL Uric Acid ini merupakan reagen yang digunakan untuk penentuan kadar asam urat dalam darah.',11,'ALT-107100;ALT-107250'),(38,42,'1733971657_TRIGLYCERIDE_2.png','ALTADEL TRIGLYCERIDE','ALTADEL Triglyceride ini merupakan reagen yang digunakan untuk membantu mendiagnosis banyak gangguan metabolisme. Mengetahui tingkat plasma lipid (trigliserida dan kolesterol) dan turunan lipid.',11,'ALT-104100;ALT-104250'),(39,42,'1733971865_SGOT_2.png','ALTADEL SGOT','ALTADEL SGOT merupakan reagen yang digunakan untuk mengukur kadar SGOT / AST dalam darah yang dapat menyebabkan kerusakan jaringan dan organ dalam sel otot jantung, hati, ginjal, otot \r\nrangka dan sel darah merah',11,'ALT-105125;ALT-105250'),(40,42,'1733972414_SGPT.png','ALTADEL SGPT','ALATDEL SGPT merupakan reagen yang digunakan untuk mengetahui secara kuantitatif konsentrasi SGPT /ALT dalam serum/plasma.\r\n',11,'ALT-106125;ALT-106250'),(41,42,'1733974647_HDL_C_2.png','ALTADEL HDL-CHOLESTEROL','ALTADEL HDL-Cholesterol merupakan reagen yang digunakan untuk mengukur kadar HDL-C dalam darah\r\n',11,'ALT-109100;ALT-109250'),(42,42,'1733974882_UREA_1.png','ALTADEL UREA','ALTADEL UREA merupakan reagen yang digunakan untuk penentuan kadar urea dalam darah',11,'ALT-108125;ALT-108250'),(43,42,'1733975128_HDL_C_DIRECT.png','ALTADEL HDL CHOLESTEROL DIRECT','ALTADEL HDL-Cholesterol Direct merupakan reagen yang digunakan untuk pengujian invitro kuantitatif kosentrasi HDL-Choletterol dalam serum/darah manusia. ',11,'ALT-11080;ALT-110160'),(44,42,'1733975232_LDL_-CHOL.png','ALTADEL LDL CHOLESTEROL DIRECT','ALTADEL LDL Cholesterol Direct merupakan reagen yang digunakan untuk pengujian invitro kuantitatif  konsentrasi LDL Cholesterol dalam serum/darah manusia. ',11,'ALT-111080;ALT-111160'),(45,42,'1733975336_Crev_Enzym.png','ALTADEL CREATININE ENZYMATIC','ALTADEL Creatinine Enzymatic merupakan reagen yang digunakan untuk pengujian invitro kuantitatif kosentrasi Creatinine dalam serum/darah \r\nmanusia. ',11,'ALT-112120;ALT-112200'),(46,143,'1734417689_FOTO_V3_COMEN.jpg','COMEN ICU Ventilator','V-A/C, P-A/C, V-SIMV, P-SIMV, CPAP/PSV, HFNC',3,'V3 STANDARD'),(47,147,'1734922790_59.jpg','Pipette Dropper Cover','Digunakan untuk memberikan obat dalam bentuk sirup atau puyer pada bayi\r\n\r\n- Rubber teat red\r\n- Neck cap NS22 white\r\n- Scale 62\r\n- Cover\r\n- Volume : 0.1 ml - 1.0 ml\r\n\r\n',17,'Component Plastic Part'),(48,147,'1734922847_85.jpg','Pipette Dropper Blue','Digunakan untuk memberikan obat dalam bentuk sirup atau puyer pada bayi \r\n- Rubber teat blue \r\n- Neck cap N22 white \r\n- Scale 62 \r\n- Volume : 0.1 ml - 1.0 ml',17,'Component Plastic Part'),(49,147,'1734922968_79.jpg','Pipette Dropper Grey','Digunakan untuk memberikan obat dalam bentu sirup atau puyer pada bayi \r\n\r\n- Rubber teat grey \r\n- Scale 90 \r\n- Volume : 0.1 ml - 1.0 ml',17,'Component Plastic Part'),(50,147,'1734923161_131.jpg','Pot Urine 100 cc','Sebagai tempat urine untuk pemeriksaan di laboratorium rumah sakit dan tempat obat salep\r\n',17,'Component Plastic Part'),(51,147,'1734923191_129.jpg','Pot Urine 50 cc','Sebagai tempat urine untuk pemeriksaan di laboratorium rumah sakit dan tempat obat salep',17,'Component Plastic Part'),(52,147,'1734923326_71.jpg','Sendok Obat','Digunakan untuk mengukur dosis obat dan mengonsumsi obat dalam bentuk sirup \r\n(Sendok obat tipe A)\r\n\r\nVolume : 2.5 ml - 5 ml',17,'Component Plastic Part'),(53,147,'1734923519_73.jpg','Sendok obat','Digunakan untuk mengukur dosis obat dan mengonsumsi obat dalam bentuk sirup (Sendok obat tipe B)\r\n\r\nVolume : 2.5 ml - 5 ml',17,'Component Plastic Part'),(54,147,'1734923996_44_Eyewash_cup_5ml.jpg','Eyewash Cup','Digunakan untuk pemberian cairan eyewash pada mata ',17,'Component Plastic Part'),(55,147,'1734924059_43_Measuring_Cup_.jpg','Gelas Takar','Digunakan untuk mengukur dosis obat dan mengonsumsi obat dalam bentuk sirup (Gelas Takar tipe A) Volume : 15 ml\r\n\r\n',17,'Component Plastic Part'),(56,147,'1734925049_Screenshot_2024-12-23_103711.jpg','Gelas Takar','Digunakan untuk mengukur dosis obat dan mengonsumsi obat dalam bentuk sirup (Gelas takar tipe B) Volume : 15 ml',17,'Component Plastic Part'),(57,147,'1734925100_Screenshot_2024-12-23_103754.jpg','Gelas Takar','Digunakan untuk mengukur dosis obat dan mengonsumsi obat dalam bentuk sirup Volume : 20 ml',17,'Component Plastic Part'),(58,147,'1734925141_45_Measuring_Cup_.jpg','Gelas Takar','Digunakan untuk mengukur dosis obat dan mengonsumsi obat dalam bentuk sirup Volume : 30 ml',17,'Component Plastic Part'),(59,147,'1734925730_70.jpg','Flip Off','Digunakan untuk menutup dan mensegel botol vial setelah ditutup dengan rubber stopper\r\n\r\nUkuran : 13 mm, 20 mm, 32 mm',17,'Component Plastic Part'),(60,147,'1734925813_68.jpg','Rubber Stopper','Digunakan untuk menjaga cairan di dalam botol vial agar tetap dalam botolnya\r\n\r\nUkuran : 13 mm, 20 mm, 32 mm',17,'Component Plastic Part'),(61,147,'1734939108_108.jpg','Extraction Tube','Digunakan untuk mencampurkan reagen dengan sample yang diambil\r\n\r\nVolume : 1 ml',17,'Component Plastic Part'),(62,147,'1734939214_47_.jpg','Cryovial Tube','Digunakan sebagai wadah untuk penyimpanan dan penanganan sample biologis seperti darah, plasma, serum dsb.',17,'Component Plastic Part'),(63,147,'1734939604_105.jpg','POCT Bottle','Digunakan untuk mengisi buffer',17,'Component Plastic Part'),(64,147,'1734940085_104.jpg','Malarian Blood Collection','Umumnya digunakan untuk mengambil sample darah pada Malaria Test Kit',17,'Component Plastic Part'),(65,147,'1734940274_133.jpg','Tube VTM','DIgunakan sebagai media penyimpanan dan pemindahan spesimen virus\r\n \r\nVolume : 5 ml dan 10 ml',17,'Component Plastic Part'),(66,147,'1734941979_92.jpg','Umbilical Cord Clamp','Digunakan untuk menjepit tali pusar bayi',17,'Component Plastic Part');
/*!40000 ALTER TABLE `tab_member_produk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_menu`
--

DROP TABLE IF EXISTS `tab_menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_menu` (
  `id_menu` int NOT NULL AUTO_INCREMENT,
  `header` varchar(50) NOT NULL,
  `nama_menu` varchar(50) NOT NULL,
  `icon_menu` varchar(50) NOT NULL,
  `url_menu` varchar(25) NOT NULL,
  `segment_menu` varchar(10) NOT NULL,
  `order_menu` int NOT NULL,
  `is_dropdown` tinyint(1) NOT NULL,
  PRIMARY KEY (`id_menu`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_menu`
--

LOCK TABLES `tab_menu` WRITE;
/*!40000 ALTER TABLE `tab_menu` DISABLE KEYS */;
INSERT INTO `tab_menu` VALUES (42,'Utama','Dashboard','ti ti-layout-dashboard','Admin/Panel','panel',1,0),(43,'Master Konten','Pelatihan','ti ti-school','Admin/Training','training',10,0),(44,'Master Konten','Kategori Pelatihan','ti ti-category','Admin/TrainingKategori','kategori',11,0),(45,'Master Konten','Jadwal Pelatihan','ti ti-calendar-event','Admin/Jadwal','jadwal',12,0),(46,'Master Konten','Pendaftar','ti ti-users','Admin/Pendaftar','pendaftar',13,0),(47,'Master Konten','Dokumentasi Pelatihan','ti ti-camera','Admin/Dokumentasi','dokumen',14,0),(48,'Master Konten','Artikel Pelatihan','ti ti-article','Admin/Artikel','artikel',15,0),(49,'Master Konten','Testimoni','ti ti-message-star','Admin/Testimonial','testi',16,0),(51,'Pengaturan & Sistem','Setting Menu','ti ti-menu-2','Admin/Menu','menu',30,0),(52,'Pengaturan & Sistem','Setting Role & Akses','ti ti-shield-lock','Admin/Role','role',31,0),(53,'Pengaturan & Sistem','Setting User','ti ti-user-cog','Admin/User','user',32,0),(54,'Pengaturan & Sistem','Setting Website','ti ti-settings','Admin/PengaturanWeb','setweb',33,0),(56,'Pengaturan & Sistem','Laporan ','ti ti-report','Admin/Laporan','laporan',35,0),(57,'Master Konten','Impor Jadwal','ti ti-file-import','Admin/JadwalImport','JadwalImpo',12,0),(58,'Master Konten','Materi & Sertifikat','ti ti-files','Admin/Batch','Batch',13,0);
/*!40000 ALTER TABLE `tab_menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_pendaftaran`
--

DROP TABLE IF EXISTS `tab_pendaftaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_pendaftaran` (
  `id_pendaftaran` int NOT NULL AUTO_INCREMENT,
  `kode_reg` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_training` int NOT NULL,
  `id_jadwal` int DEFAULT NULL,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telp` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `perusahaan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kota` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_peserta` int NOT NULL DEFAULT '1',
  `metode_bayar` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'wa',
  `catatan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('baru','dikonfirmasi','lunas','batal','kedaluwarsa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `catatan_admin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `nik` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat_lahir` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pendidikan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `id_peserta` int DEFAULT NULL,
  `hold_sampai` datetime DEFAULT NULL,
  `lunas_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_pendaftaran`),
  UNIQUE KEY `uk_kode_reg` (`kode_reg`),
  KEY `idx_reg_training` (`id_training`),
  KEY `idx_reg_jadwal` (`id_jadwal`),
  KEY `idx_reg_status` (`status`),
  CONSTRAINT `fk_reg_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `tab_training_jadwal` (`id_jadwal`) ON DELETE SET NULL,
  CONSTRAINT `fk_reg_training` FOREIGN KEY (`id_training`) REFERENCES `tab_training` (`id_training`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_pendaftaran`
--

LOCK TABLES `tab_pendaftaran` WRITE;
/*!40000 ALTER TABLE `tab_pendaftaran` DISABLE KEYS */;
INSERT INTO `tab_pendaftaran` VALUES (2,'REG-261113-E7AF8',1,2,'R Wisnu Murti Triatmojo','radenwisnu07@gmail.com','081315412920','','','Bekasi',1,'transfer','Testing','baru',NULL,'2026-11-13 10:47:52',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(4,'REG-261127-0FCB6',1,2,'Mas Ishaq','radenwisnuu97@gmail.com','081315412920','','','Bekasi',1,'wa','','kedaluwarsa','Kedaluwarsa otomatis: melewati batas pembayaran.','2026-11-27 21:53:37','2026-12-03 16:56:46','3274293840829300','Bekasi','1995-07-13','L','SMA/SMK','Bekasi',NULL,'2026-11-30 21:53:37',NULL),(5,'REG-261127-108F5',17,33,'Tiara Syifa Rinanda','radenwisnuu97@gmail.com','081315412922','','','Bekasi',1,'wa','','kedaluwarsa','Kedaluwarsa otomatis: melewati batas pembayaran.','2026-11-27 22:14:31','2026-12-03 16:56:46','3274293840829311','Bekasi','2000-09-10','P','D3','Bekasi',NULL,'2026-11-30 22:14:31',NULL),(10,'REG-261205-C426F',14,27,'Yunita','yunita@gmail.com','081315412920','','','Bekasi',1,'wa','','lunas','','2026-12-05 06:30:26','2026-12-05 06:31:17','3274293840829300','Bekasi','2003-09-13','P','SMA/SMK','Bekasi',2,NULL,'2026-12-05 06:31:17');
/*!40000 ALTER TABLE `tab_pendaftaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_pengaturan_hseo`
--

DROP TABLE IF EXISTS `tab_pengaturan_hseo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_pengaturan_hseo` (
  `kunci` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_pengaturan_hseo`
--

LOCK TABLES `tab_pengaturan_hseo` WRITE;
/*!40000 ALTER TABLE `tab_pengaturan_hseo` DISABLE KEYS */;
INSERT INTO `tab_pengaturan_hseo` VALUES ('earlybird_default_hari','7'),('email_notifikasi',''),('hold_hari','3'),('kuota_default','45'),('program_ketiga','Pelatihan Kesehatan'),('qris_aktif','1'),('qris_gambar',''),('rekening',''),('teks_pendaftaran',''),('wa_admin',''),('wa_pic1_nama','Tiara'),('wa_pic1_nomor','+62 882-9686-4625'),('wa_pic2_nama','Hafis'),('wa_pic2_nomor','+62 896-5629-7632'),('warna_aksen','#ffc20e'),('warna_gelap','#0b2545'),('warna_utama','#1e9e5a');
/*!40000 ALTER TABLE `tab_pengaturan_hseo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_pengurus_detail`
--

DROP TABLE IF EXISTS `tab_pengurus_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_pengurus_detail` (
  `id_pengurus` int NOT NULL AUTO_INCREMENT,
  `foto_pengurus` varchar(255) NOT NULL,
  `jabatan` int NOT NULL,
  `nama_pengurus` varchar(255) NOT NULL,
  PRIMARY KEY (`id_pengurus`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_pengurus_detail`
--

LOCK TABLES `tab_pengurus_detail` WRITE;
/*!40000 ALTER TABLE `tab_pengurus_detail` DISABLE KEYS */;
INSERT INTO `tab_pengurus_detail` VALUES (11,'1733929664_test.jpg',14,'Ir. H. Ahmad Syarifudin'),(12,'1733920833_PP-WA-Kosong-0.jpg',14,'Herawati'),(13,'1733920854_PP-WA-Kosong-0.jpg',2,'dr. Deni Elius'),(14,'1733920868_WhatsApp_Image_2024-12-11_at_19_32_15_(1).jpeg',13,'Obed Christian Lukardie'),(15,'1733920890_PP-WA-Kosong-0.jpg',4,'Yustiar Wibisono'),(16,'1733920908_WhatsApp_Image_2024-12-11_at_19_32_13_(1).jpeg',5,'Supriya Lelana'),(17,'1733920929_WhatsApp_Image_2024-12-11_at_19_32_15.jpeg',15,'Bambang Heru Wicaksono'),(18,'1733920956_WhatsApp_Image_2024-12-11_at_19_32_11.jpeg',7,'Dewi Laraswati'),(19,'1733920980_PP-WA-Kosong-0.jpg',9,'Sri Utami Zaelany'),(20,'1733921313_PP-WA-Kosong-0.jpg',20,'Mochammad Ichwan Darmawan'),(22,'1733921470_PP-WA-Kosong-0.jpg',10,'Helen Novy'),(23,'1733921489_WhatsApp_Image_2024-12-11_at_19_32_15_(2).jpeg',10,'Alifia Amaliah'),(24,'1733921510_WhatsApp_Image_2024-12-11_at_19_32_13.jpeg',21,'Lukmanul Hakim'),(25,'1733921527_PP-WA-Kosong-0.jpg',11,'Raiguna M Tesar'),(26,'1733921548_WhatsApp_Image_2024-12-11_at_19_32_12.jpeg',11,'Reza ZUlfikar'),(27,'1733921569_WhatsApp_Image_2024-12-11_at_19_32_13_(2).jpeg',22,'Taufiqurrahman Ridwan'),(28,'1733921593_PP-WA-Kosong-0.jpg',19,'Jajang Sukarmawijaya'),(29,'1733921620_WhatsApp_Image_2024-12-11_at_19_32_14_(1).jpeg',23,'Samuel Jaya Effendi'),(30,'1733921645_WhatsApp_Image_2024-12-11_at_19_32_11_(1).jpeg',17,'Dela Ray Garcia'),(31,'1733921664_PP-WA-Kosong-0.jpg',17,'Riko Fernandes'),(32,'1733921732_WhatsApp_Image_2024-12-11_at_19_32_14.jpeg',24,'Indras Ari Pujanti'),(33,'1733921751_WhatsApp_Image_2024-12-11_at_19_32_12_(1).jpeg',11,'Syifa Amirta Sani');
/*!40000 ALTER TABLE `tab_pengurus_detail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_pengurus_jabatan`
--

DROP TABLE IF EXISTS `tab_pengurus_jabatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_pengurus_jabatan` (
  `id_jabatan` int NOT NULL AUTO_INCREMENT,
  `nama_jabatan` varchar(255) NOT NULL,
  PRIMARY KEY (`id_jabatan`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_pengurus_jabatan`
--

LOCK TABLES `tab_pengurus_jabatan` WRITE;
/*!40000 ALTER TABLE `tab_pengurus_jabatan` DISABLE KEYS */;
INSERT INTO `tab_pengurus_jabatan` VALUES (1,'Ketua Dewan Penasihat'),(2,'Dewan Kehormatan'),(3,'Ketua Umum'),(4,'Wakil Ketua I'),(5,'Wakil Ketua II'),(6,'Sekretaris Jendral'),(7,'Bendahara'),(8,'Wakil Sekretaris Jendral'),(9,'Wakil Bendahara'),(10,' Bidang Organisasi dan Umum'),(11,' Bidang  Regulasi, Kelembagaan dan Perumusan Strategi'),(12,'Bidang Humas'),(13,'Ketua'),(14,'Dewan Penasihat'),(15,'Sekretaris'),(16,'Bidang Organisasi dan Umum'),(17,'Bidang Perdagangan, Purna Jual & Jasa Lain'),(18,'Bidang Laboratorium dan Diagnostik'),(19,'Bidang Industri/Produksi'),(20,'Ketua Bidang Organisasi dan Umum'),(21,'Ketua Bidang Regulasi, Kelembagaan & Perumusan Strategi'),(22,'Ketua Bidang Industri/Produksi'),(23,'Ketua Bidang Perdagangan, Purna Jual & Jasa Lain'),(24,'Ketua Bidang Laboratorium dan Diagnostik');
/*!40000 ALTER TABLE `tab_pengurus_jabatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_pengurus_page`
--

DROP TABLE IF EXISTS `tab_pengurus_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_pengurus_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_pengurus_page`
--

LOCK TABLES `tab_pengurus_page` WRITE;
/*!40000 ALTER TABLE `tab_pengurus_page` DISABLE KEYS */;
INSERT INTO `tab_pengurus_page` VALUES (1,'Gakeslab Jabar - Pengurus','Gakeslab Jabar, Gakeslab Jawa Barat','Gakeslab Jabar, Gakeslab Jawa Barat, Gabungan Alat Kesehatan Jawa Barat, Jawa Barat');
/*!40000 ALTER TABLE `tab_pengurus_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_peserta`
--

DROP TABLE IF EXISTS `tab_peserta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_peserta` (
  `id_peserta` int NOT NULL AUTO_INCREMENT,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telp` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `wajib_ganti_pw` tinyint(1) NOT NULL DEFAULT '1',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_peserta`),
  UNIQUE KEY `uk_peserta_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_peserta`
--

LOCK TABLES `tab_peserta` WRITE;
/*!40000 ALTER TABLE `tab_peserta` DISABLE KEYS */;
INSERT INTO `tab_peserta` VALUES (2,'yunita@gmail.com','Yunita','081315412920','$2y$10$/qxk78TETzZFgaUhL.6F1uH4lGRIcYrCZ1UwRYKDowPzg..ggHYPe',1,0,'2026-12-05 08:13:23','2026-12-05 06:31:17');
/*!40000 ALTER TABLE `tab_peserta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_peserta_berkas`
--

DROP TABLE IF EXISTS `tab_peserta_berkas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_peserta_berkas` (
  `id_berkas` int NOT NULL AUTO_INCREMENT,
  `id_peserta` int NOT NULL,
  `id_pendaftaran` int DEFAULT NULL,
  `jenis` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_asli` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ukuran` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_berkas`),
  KEY `idx_berkas_peserta` (`id_peserta`),
  KEY `idx_berkas_reg` (`id_pendaftaran`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_peserta_berkas`
--

LOCK TABLES `tab_peserta_berkas` WRITE;
/*!40000 ALTER TABLE `tab_peserta_berkas` DISABLE KEYS */;
/*!40000 ALTER TABLE `tab_peserta_berkas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_produk_kategori`
--

DROP TABLE IF EXISTS `tab_produk_kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_produk_kategori` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kategori` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_produk_kategori`
--

LOCK TABLES `tab_produk_kategori` WRITE;
/*!40000 ALTER TABLE `tab_produk_kategori` DISABLE KEYS */;
INSERT INTO `tab_produk_kategori` VALUES (1,'Antiseptika dan Desinfektan'),(2,'Pembersih'),(3,'Peralatan Anestesi'),(4,'Peralatan Bedah Umum dan Bedah Plastik'),(5,'Peralatan Gastroenterologi-Urologi'),(6,'Peralatan Gigi'),(7,'Peralatan Hematologi dan Patologi'),(8,'Peralatan Imunologi dan Mikrobiologi'),(9,'Peralatan Kardiologi'),(10,'Peralatan Kesehatan Fisik'),(11,'Peralatan Kimia Klinik dan Toksikologi Klinik'),(12,'Peralatan Mata'),(13,'Peralatan Neurologi'),(14,'Peralatan Obstetrik dan Ginekologi'),(15,'Peralatan Ortopedi'),(16,'Peralatan Radiologi'),(17,'Peralatan Rumah Sakit Umum dan Perorangan'),(18,'Peralatan Telinga, Hidung dan Tenggorokan'),(19,'Pestisida Rumah Tangga'),(20,'Pewangi'),(21,'Produk Perawatan Bayi dan Ibu'),(22,'Sediaan Untuk Mencuci'),(23,'Tissue dan Kapas'),(24,'Alat Laboratorium');
/*!40000 ALTER TABLE `tab_produk_kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_produk_page`
--

DROP TABLE IF EXISTS `tab_produk_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_produk_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_produk_page`
--

LOCK TABLES `tab_produk_page` WRITE;
/*!40000 ALTER TABLE `tab_produk_page` DISABLE KEYS */;
INSERT INTO `tab_produk_page` VALUES (1,'Gakeslab Jabar -  Produk','Gakeslab Jabar, Gakeslab Jawa Barat','Gakeslab Jabar, Gakeslab Jawa Barat, Gabungan Alat Kesehatan Jawa Barat, Jawa Barat');
/*!40000 ALTER TABLE `tab_produk_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_role`
--

DROP TABLE IF EXISTS `tab_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_role` (
  `id_role` int NOT NULL AUTO_INCREMENT,
  `nama_role` varchar(100) NOT NULL,
  PRIMARY KEY (`id_role`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_role`
--

LOCK TABLES `tab_role` WRITE;
/*!40000 ALTER TABLE `tab_role` DISABLE KEYS */;
INSERT INTO `tab_role` VALUES (1,'Superadmin'),(2,'Admin IT'),(3,'User GA'),(4,'Admin HSEGA'),(5,'Admin Aset'),(6,'Admin Setting'),(7,'Acc Kendaraan Operas'),(8,'User GA dan Admin As'),(9,'Management - Medis'),(10,'Management - Lab'),(12,'Tim Medis'),(13,'Tim Lab'),(14,'Housekeeping'),(15,'FO-GA'),(16,'AC-GA'),(18,'Demo'),(19,'Auditor');
/*!40000 ALTER TABLE `tab_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_saran_list`
--

DROP TABLE IF EXISTS `tab_saran_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_saran_list` (
  `id_saran` int NOT NULL AUTO_INCREMENT,
  `member_id` int NOT NULL,
  `pesan_saran` text NOT NULL,
  PRIMARY KEY (`id_saran`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_saran_list`
--

LOCK TABLES `tab_saran_list` WRITE;
/*!40000 ALTER TABLE `tab_saran_list` DISABLE KEYS */;
INSERT INTO `tab_saran_list` VALUES (1,8,'Terima kasih. Ini adalah salah satu contoh saran yang sudah masuk ke dalam database '),(2,7,''),(3,7,'Coba saran'),(4,220,'Test'),(5,220,'Coba saran'),(6,220,'Coba saran'),(7,220,'Coba saran'),(8,220,'Coba input saran'),(9,220,'Coba kasih saran'),(10,220,'aaaaa'),(11,220,'Coba saran '),(12,220,'Coba saran '),(13,220,'Coba Saran'),(14,220,'Coba Saran'),(15,220,'Coba saran '),(16,58,'Selamat dan Sukses untuk Gakeslab Jabar..atas peluncuran website Gakeslab Jabar..semoga semakin memberi manfaat untuk industri alat kesehatan di indonesia,khususnya di Jawa Barat..Salam Guyub selalu'),(17,194,'Alhamdulillah dengan Launching Website Gakeslab Jabar sangat baik sekali dimana kita dapat silahturahmi atau saling mengenal anggota Gakeslab Jabar dan dapat melihat Produk produk dari masing masing perusahaan anggota, juga dapat melihat agenda agenda atau kegiatan apa saja dalam satu tahun contoh seperti kegiatan pelatihan PJT CDAKB, CPAKB, Webinar dan banyak lagi.\r\nSemoga Website Gakeslab Jabar ini bisa membantu Anggota.\r\nTerima kasih Gakeslab Jabar\r\nSalam Guyub\r\n');
/*!40000 ALTER TABLE `tab_saran_list` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_saran_page`
--

DROP TABLE IF EXISTS `tab_saran_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_saran_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_desc` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_saran_page`
--

LOCK TABLES `tab_saran_page` WRITE;
/*!40000 ALTER TABLE `tab_saran_page` DISABLE KEYS */;
INSERT INTO `tab_saran_page` VALUES (1,'Gakeslab Jabar - Saran','Gakeslab Jabar, Gakeslab Jawa Barat','Gakeslab Jabar, Gakeslab Jawa Barat, Gabungan Alat Kesehatan Jawa Barat, Jawa Barat');
/*!40000 ALTER TABLE `tab_saran_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_statistik`
--

DROP TABLE IF EXISTS `tab_statistik`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_statistik` (
  `id_statistik` int NOT NULL AUTO_INCREMENT,
  `label` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` int NOT NULL DEFAULT '0',
  `akhiran` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_statistik`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_statistik`
--

LOCK TABLES `tab_statistik` WRITE;
/*!40000 ALTER TABLE `tab_statistik` DISABLE KEYS */;
INSERT INTO `tab_statistik` VALUES (1,'Alumni Terlatih',12500,'+',1),(2,'Perusahaan Mitra',480,'+',2),(3,'Program Pelatihan',21,'',3),(4,'Tingkat Kepuasan',98,'%',4);
/*!40000 ALTER TABLE `tab_statistik` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_submenu`
--

DROP TABLE IF EXISTS `tab_submenu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_submenu` (
  `id_submenu` int NOT NULL AUTO_INCREMENT,
  `menu_id` int NOT NULL,
  `nama_submenu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `url_submenu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `segment_submenu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `order_submenu` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_submenu`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_submenu`
--

LOCK TABLES `tab_submenu` WRITE;
/*!40000 ALTER TABLE `tab_submenu` DISABLE KEYS */;
/*!40000 ALTER TABLE `tab_submenu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_system_maintenance`
--

DROP TABLE IF EXISTS `tab_system_maintenance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_system_maintenance` (
  `id` tinyint unsigned NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `title` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sistem Sedang Dalam Maintenance',
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `duration_minutes` int unsigned NOT NULL DEFAULT '60',
  `start_at` datetime DEFAULT NULL,
  `end_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_system_maintenance`
--

LOCK TABLES `tab_system_maintenance` WRITE;
/*!40000 ALTER TABLE `tab_system_maintenance` DISABLE KEYS */;
/*!40000 ALTER TABLE `tab_system_maintenance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_testimonial`
--

DROP TABLE IF EXISTS `tab_testimonial`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_testimonial` (
  `id_testimonial` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `perusahaan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint(1) NOT NULL DEFAULT '5',
  `foto` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `urutan` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_testimonial`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_testimonial`
--

LOCK TABLES `tab_testimonial` WRITE;
/*!40000 ALTER TABLE `tab_testimonial` DISABLE KEYS */;
INSERT INTO `tab_testimonial` VALUES (1,'Andi Pratama','HSE Officer','PT Karya Mandiri','Materi runtut, instruktur sangat paham kondisi lapangan. Sertifikat keluar tepat waktu.',5,NULL,1,1),(2,'Siti Rahmawati','Supervisor K3','PT Nusa Energi','Praktiknya banyak dan relevan dengan pekerjaan kami. Proses pendaftaran juga mudah.',5,NULL,1,2),(3,'Budi Santoso','Manager Operasional','CV Sinar Konstruksi','Kami kirim 8 karyawan sekaligus, semua puas. Tim admin responsif.',4,NULL,1,3);
/*!40000 ALTER TABLE `tab_testimonial` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_training`
--

DROP TABLE IF EXISTS `tab_training`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_training` (
  `id_training` int NOT NULL AUTO_INCREMENT,
  `id_kategori` int NOT NULL,
  `judul_training` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug_training` varchar(220) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tujuan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `materi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `persyaratan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fasilitas` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `durasi` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metode` enum('offline','online','hybrid') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'offline',
  `sertifikasi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kemnaker RI',
  `harga` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga_normal` int DEFAULT NULL,
  `harga_earlybird` int DEFAULT NULL,
  `earlybird_sampai` date DEFAULT NULL,
  `gambar` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unggulan` tinyint(1) NOT NULL DEFAULT '0',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `urutan` int NOT NULL DEFAULT '0',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_training`),
  UNIQUE KEY `uk_slug_training` (`slug_training`),
  KEY `idx_training_kategori` (`id_kategori`),
  CONSTRAINT `fk_training_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `tab_training_kategori` (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_training`
--

LOCK TABLES `tab_training` WRITE;
/*!40000 ALTER TABLE `tab_training` DISABLE KEYS */;
INSERT INTO `tab_training` VALUES (1,1,'Ahli K3 Umum','ahli-k3-umum','Pelatihan Ahli K3 Umum bersertifikat Kemnaker RI.','Program Ahli K3 Umum dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,3000000,2500000,'2026-12-28',NULL,1,1,1,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(2,1,'Auditor SMK3','auditor-smk3','Pelatihan Auditor SMK3 bersertifikat Kemnaker RI.','Program Auditor SMK3 dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','BNSP',NULL,3500000,3000000,'2026-12-28',NULL,0,1,2,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(3,1,'K3 Lingkungan Kerja','k3-lingkungan-kerja','Pelatihan K3 Lingkungan Kerja bersertifikat Kemnaker RI.','Program K3 Lingkungan Kerja dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,4000000,3500000,'2026-12-28',NULL,0,1,3,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(4,2,'Ahli K3 Kimia','ahli-k3-kimia','Pelatihan Ahli K3 Kimia bersertifikat Kemnaker RI.','Program Ahli K3 Kimia dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,4500000,4000000,'2026-12-28',NULL,0,1,4,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(5,2,'Petugas K3 Kimia','petugas-k3-kimia','Pelatihan Petugas K3 Kimia bersertifikat Kemnaker RI.','Program Petugas K3 Kimia dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,2500000,2000000,'2026-12-28',NULL,0,1,5,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(6,3,'Ahli K3 Listrik','ahli-k3-listrik','Pelatihan Ahli K3 Listrik bersertifikat Kemnaker RI.','Program Ahli K3 Listrik dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','BNSP',NULL,3000000,2500000,'2026-12-28',NULL,1,1,6,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(7,3,'Teknisi K3 Listrik','teknisi-k3-listrik','Pelatihan Teknisi K3 Listrik bersertifikat Kemnaker RI.','Program Teknisi K3 Listrik dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,3500000,3000000,'2026-12-28',NULL,0,1,7,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(8,4,'Teknisi K3 Ruang Terbatas','teknisi-k3-ruang-terbatas','Pelatihan Teknisi K3 Ruang Terbatas bersertifikat Kemnaker RI.','Program Teknisi K3 Ruang Terbatas dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,4000000,3500000,'2026-12-28',NULL,0,1,8,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(9,4,'Petugas K3 Penyelamat Ruang Terbatas','petugas-k3-penyelamat-ruang-terbatas','Pelatihan Petugas K3 Penyelamat Ruang Terbatas bersertifikat Kemnaker RI.','Program Petugas K3 Penyelamat Ruang Terbatas dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,4500000,4000000,'2026-12-28',NULL,0,1,9,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(10,4,'Teknisi Deteksi Gas Ruang Terbatas','teknisi-deteksi-gas-ruang-terbatas','Pelatihan Teknisi Deteksi Gas Ruang Terbatas bersertifikat Kemnaker RI.','Program Teknisi Deteksi Gas Ruang Terbatas dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,2500000,2000000,'2026-12-28',NULL,0,1,10,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(11,5,'Kebakaran Kelas D','kebakaran-kelas-d','Pelatihan Kebakaran Kelas D bersertifikat Kemnaker RI.','Program Kebakaran Kelas D dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,3000000,2500000,'2026-12-28',NULL,1,1,11,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(12,5,'Kebakaran Kelas C','kebakaran-kelas-c','Pelatihan Kebakaran Kelas C bersertifikat Kemnaker RI.','Program Kebakaran Kelas C dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,3500000,3000000,'2026-12-28',NULL,0,1,12,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(13,6,'Petugas P3K','petugas-p3k','Pelatihan Petugas P3K bersertifikat Kemnaker RI.','Program Petugas P3K dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,4000000,3500000,'2026-12-28',NULL,1,1,13,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(14,6,'Hiperkes Perawat','hiperkes-perawat','Pelatihan Hiperkes Perawat bersertifikat Kemnaker RI.','Program Hiperkes Perawat dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,4500000,4000000,'2026-12-28',NULL,0,1,14,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(15,6,'Hiperkes Dokter','hiperkes-dokter','Pelatihan Hiperkes Dokter bersertifikat Kemnaker RI.','Program Hiperkes Dokter dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,2500000,2000000,'2026-12-28',NULL,0,1,15,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(16,6,'K3 Rumah Sakit','k3-rumah-sakit','Pelatihan K3 Rumah Sakit bersertifikat Kemnaker RI.','Program K3 Rumah Sakit dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,3000000,2500000,'2026-12-28',NULL,0,1,16,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(17,6,'Medical Check Up','medical-check-up','Pelatihan Medical Check Up bersertifikat Kemnaker RI.','Program Medical Check Up dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,3500000,3000000,'2026-12-28',NULL,0,1,17,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(18,6,'Audio & Spiro','audio-spiro','Pelatihan Audio & Spiro bersertifikat Kemnaker RI.','Program Audio & Spiro dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,4000000,3500000,'2026-12-28',NULL,0,1,18,NULL,NULL,'2026-11-13 09:23:02','2026-11-13 10:05:07'),(32,7,'Ahli K3 Konstruksi (AK3 Konstruksi)','ahli-k3-konstruksi','Kompetensi ahli K3 untuk proyek konstruksi sesuai regulasi.','Program Ahli K3 Konstruksi (AK3 Konstruksi) dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','BNSP',NULL,3500000,3000000,'2026-12-28',NULL,1,1,19,NULL,NULL,'2026-11-13 10:05:07','2026-11-13 10:05:07'),(33,7,'Scaffolding Inspector','scaffolding-inspector','Inspeksi dan sertifikasi perancah (scaffolding) di proyek.','Program Scaffolding Inspector dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Kemnaker RI',NULL,4000000,3500000,'2026-12-28',NULL,1,1,20,NULL,NULL,'2026-11-13 10:05:07','2026-11-13 10:05:07'),(34,8,'Basic Offshore Safety Induction','basic-offshore-safety-induction','Induksi keselamatan dasar untuk pekerja lepas pantai.','Program Basic Offshore Safety Induction dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.','Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi','Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi','Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat','Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan','5 hari','offline','Offshore',NULL,4500000,4000000,'2026-12-28',NULL,1,1,21,NULL,NULL,'2026-11-13 10:05:07','2026-11-13 10:05:07');
/*!40000 ALTER TABLE `tab_training` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_training_dokumentasi`
--

DROP TABLE IF EXISTS `tab_training_dokumentasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_training_dokumentasi` (
  `id_dokumentasi` int NOT NULL AUTO_INCREMENT,
  `id_training` int DEFAULT NULL,
  `id_jadwal` int DEFAULT NULL,
  `judul` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_dokumentasi` date DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `urutan` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dokumentasi`),
  KEY `idx_dok_training` (`id_training`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_training_dokumentasi`
--

LOCK TABLES `tab_training_dokumentasi` WRITE;
/*!40000 ALTER TABLE `tab_training_dokumentasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `tab_training_dokumentasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_training_faq`
--

DROP TABLE IF EXISTS `tab_training_faq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_training_faq` (
  `id_faq` int NOT NULL AUTO_INCREMENT,
  `id_training` int NOT NULL,
  `pertanyaan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_faq`),
  KEY `idx_faq_training` (`id_training`),
  CONSTRAINT `fk_faq_training` FOREIGN KEY (`id_training`) REFERENCES `tab_training` (`id_training`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_training_faq`
--

LOCK TABLES `tab_training_faq` WRITE;
/*!40000 ALTER TABLE `tab_training_faq` DISABLE KEYS */;
INSERT INTO `tab_training_faq` VALUES (4,18,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(5,17,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(6,16,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(7,15,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(8,14,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(9,13,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(10,12,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(11,11,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(12,10,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(13,9,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(14,8,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(15,7,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(16,6,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(17,5,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(18,4,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(19,3,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(20,2,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(21,1,'Apakah sertifikat diakui secara resmi?','Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.',1),(25,18,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(26,17,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(27,16,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(28,15,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(29,14,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(30,13,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(31,12,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(32,11,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(33,10,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(34,9,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(35,8,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(36,7,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(37,6,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(38,5,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(39,4,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(40,3,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(41,2,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(42,1,'Apakah bisa mendaftar secara berkelompok?','Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.',2),(46,18,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(47,17,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(48,16,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(49,15,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(50,14,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(51,13,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(52,12,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(53,11,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(54,10,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(55,9,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(56,8,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(57,7,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(58,6,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(59,5,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(60,4,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(61,3,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(62,2,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3),(63,1,'Bagaimana cara pembayaran?','Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.',3);
/*!40000 ALTER TABLE `tab_training_faq` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_training_jadwal`
--

DROP TABLE IF EXISTS `tab_training_jadwal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_training_jadwal` (
  `id_jadwal` int NOT NULL AUTO_INCREMENT,
  `id_training` int NOT NULL,
  `kode_batch` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date DEFAULT NULL,
  `lokasi` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kuota` int DEFAULT NULL,
  `harga_override` int DEFAULT NULL,
  `instruktur` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_grup_wa` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('buka','penuh','selesai') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'buka',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jadwal`),
  UNIQUE KEY `uk_kode_batch` (`kode_batch`),
  KEY `idx_jadwal_training` (`id_training`),
  CONSTRAINT `fk_jadwal_training` FOREIGN KEY (`id_training`) REFERENCES `tab_training` (`id_training`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_training_jadwal`
--

LOCK TABLES `tab_training_jadwal` WRITE;
/*!40000 ALTER TABLE `tab_training_jadwal` DISABLE KEYS */;
INSERT INTO `tab_training_jadwal` VALUES (1,1,'B01-2','2026-12-26','2026-12-30','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(2,1,'B01-1','2026-11-28','2026-12-02','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(3,2,'B02-2','2026-12-27','2026-12-31','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(4,2,'B02-1','2026-11-29','2026-12-03','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(5,3,'B03-2','2026-12-28','2027-01-01','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(6,3,'B03-1','2026-11-30','2026-12-04','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(7,4,'B04-2','2026-12-29','2027-01-02','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(8,4,'B04-1','2026-12-01','2026-12-05','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(9,5,'B05-2','2026-12-30','2027-01-03','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(10,5,'B05-1','2026-12-02','2026-12-06','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(11,6,'B06-2','2026-12-31','2027-01-04','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(12,6,'B06-1','2026-12-03','2026-12-07','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(13,7,'B07-2','2026-12-25','2026-12-29','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(14,7,'B07-1','2026-11-27','2026-12-01','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(15,8,'B08-2','2026-12-26','2026-12-30','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(16,8,'B08-1','2026-11-28','2026-12-02','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(17,9,'B09-2','2026-12-27','2026-12-31','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(18,9,'B09-1','2026-11-29','2026-12-03','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(19,10,'B10-2','2026-12-28','2027-01-01','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(20,10,'B10-1','2026-11-30','2026-12-04','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(21,11,'B11-2','2026-12-29','2027-01-02','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(22,11,'B11-1','2026-12-01','2026-12-05','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(23,12,'B12-2','2026-12-30','2027-01-03','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(24,12,'B12-1','2026-12-02','2026-12-06','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(25,13,'B13-2','2026-12-31','2027-01-04','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(26,13,'B13-1','2026-12-03','2026-12-07','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(27,14,'B14-2','2026-12-25','2026-12-29','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(28,14,'B14-1','2026-11-27','2026-12-01','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(29,15,'B15-2','2026-12-26','2026-12-30','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(30,15,'B15-1','2026-11-28','2026-12-02','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(31,16,'B16-2','2026-12-27','2026-12-31','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(32,16,'B16-1','2026-11-29','2026-12-03','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(33,17,'B17-2','2026-12-28','2027-01-01','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(34,17,'B17-1','2026-11-30','2026-12-04','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(35,18,'B18-2','2026-12-29','2027-01-02','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(36,18,'B18-1','2026-12-01','2026-12-05','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(37,32,'B32-2','2026-12-29','2027-01-02','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(38,32,'B32-1','2026-12-01','2026-12-05','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(39,33,'B33-2','2026-12-30','2027-01-03','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(40,33,'B33-1','2026-12-02','2026-12-06','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(41,34,'B34-2','2026-12-31','2027-01-04','Bandung',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46'),(42,34,'B34-1','2026-12-03','2026-12-07','Jakarta',25,NULL,'Tim Instruktur Cakra Training Center',NULL,NULL,'buka',NULL,NULL,'2026-11-13 10:05:07','2026-12-03 16:56:46');
/*!40000 ALTER TABLE `tab_training_jadwal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_training_kategori`
--

DROP TABLE IF EXISTS `tab_training_kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_training_kategori` (
  `id_kategori` int NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug_kategori` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_kategori` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `urutan` int NOT NULL DEFAULT '0',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `uk_slug_kategori` (`slug_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_training_kategori`
--

LOCK TABLES `tab_training_kategori` WRITE;
/*!40000 ALTER TABLE `tab_training_kategori` DISABLE KEYS */;
INSERT INTO `tab_training_kategori` VALUES (1,'K3 Umum','k3-umum','Pelatihan K3 umum, SMK3, dan lingkungan kerja.',1,1,NULL,NULL,'2026-11-13 09:23:02',NULL),(2,'K3 Kimia','k3-kimia','Pelatihan K3 bahan kimia berbahaya.',2,1,NULL,NULL,'2026-11-13 09:23:02',NULL),(3,'K3 Listrik','k3-listrik','Pelatihan K3 instalasi dan pekerjaan listrik.',3,1,NULL,NULL,'2026-11-13 09:23:02',NULL),(4,'K3 Ruang Terbatas','k3-ruang-terbatas','Pelatihan pekerjaan di ruang terbatas.',4,1,NULL,NULL,'2026-11-13 09:23:02',NULL),(5,'Penanggulangan Kebakaran','penanggulangan-kebakaran','Pelatihan petugas penanggulangan kebakaran.',5,1,NULL,NULL,'2026-11-13 09:23:02',NULL),(6,'Kesehatan Kerja','kesehatan-kerja','Pelatihan dan layanan kesehatan kerja.',6,1,NULL,NULL,'2026-11-13 09:23:02',NULL),(7,'Konstruksi','konstruksi','Pelatihan K3 konstruksi, scaffolding, dan bekerja di ketinggian.',7,1,NULL,NULL,'2026-11-13 10:05:07',NULL),(8,'Offshore','offshore','Pelatihan keselamatan operasi lepas pantai.',8,1,NULL,NULL,'2026-11-13 10:05:07',NULL),(19,'coba','coba','aa',1,1,NULL,NULL,'2026-12-05 06:26:57',NULL);
/*!40000 ALTER TABLE `tab_training_kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_training_page`
--

DROP TABLE IF EXISTS `tab_training_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_training_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_keyword` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_desc` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_training_page`
--

LOCK TABLES `tab_training_page` WRITE;
/*!40000 ALTER TABLE `tab_training_page` DISABLE KEYS */;
INSERT INTO `tab_training_page` VALUES (1,'Cakra Training Center - Daftar Pelatihan K3','pelatihan K3, sertifikasi Kemnaker, Cakra Training Center','Daftar pelatihan K3 bersertifikat Kemnaker RI dari Cakra Training Center.'),(2,'Cakra Training Center - Daftar Pelatihan K3','pelatihan K3, sertifikasi Kemnaker, Cakra Training Center','Daftar pelatihan K3 bersertifikat Kemnaker RI dari Cakra Training Center.');
/*!40000 ALTER TABLE `tab_training_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_user`
--

DROP TABLE IF EXISTS `tab_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nik` varchar(50) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(50) NOT NULL,
  `posisi` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `role_id` int NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_user`
--

LOCK TABLES `tab_user` WRITE;
/*!40000 ALTER TABLE `tab_user` DISABLE KEYS */;
INSERT INTO `tab_user` VALUES (1,'251938-CMS','Superadmin','superadmin','$2y$10$zwwaliPE/ZnR4TFqsQlgd.gQ5HQjDshqapkqMWyPYGdtdgUG0d1nC','default.png','IT','Staff',1);
/*!40000 ALTER TABLE `tab_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_user_dinas`
--

DROP TABLE IF EXISTS `tab_user_dinas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_user_dinas` (
  `id_dinas` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  PRIMARY KEY (`id_dinas`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_user_dinas`
--

LOCK TABLES `tab_user_dinas` WRITE;
/*!40000 ALTER TABLE `tab_user_dinas` DISABLE KEYS */;
INSERT INTO `tab_user_dinas` VALUES (1,'dinas','$2y$10$3.xza8fBDHoSiur5K52JZe3QZwvTmtt2xRrxd1pkDiDkSUDEjeDqe','Dinas Kesehatan','dinas');
/*!40000 ALTER TABLE `tab_user_dinas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_wilayah_kota`
--

DROP TABLE IF EXISTS `tab_wilayah_kota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_wilayah_kota` (
  `id_kota` int NOT NULL AUTO_INCREMENT,
  `provinsi_id` int NOT NULL,
  `nama_kota` varchar(255) NOT NULL,
  PRIMARY KEY (`id_kota`)
) ENGINE=InnoDB AUTO_INCREMENT=9509 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_wilayah_kota`
--

LOCK TABLES `tab_wilayah_kota` WRITE;
/*!40000 ALTER TABLE `tab_wilayah_kota` DISABLE KEYS */;
INSERT INTO `tab_wilayah_kota` VALUES (1101,11,'KAB. ACEH SELATAN'),(1102,11,'KAB. ACEH TENGGARA'),(1103,11,'KAB. ACEH TIMUR'),(1104,11,'KAB. ACEH TENGAH'),(1105,11,'KAB. ACEH BARAT'),(1106,11,'KAB. ACEH BESAR'),(1107,11,'KAB. PIDIE'),(1108,11,'KAB. ACEH UTARA'),(1109,11,'KAB. SIMEULUE'),(1110,11,'KAB. ACEH SINGKIL'),(1111,11,'KAB. BIREUEN'),(1112,11,'KAB. ACEH BARAT DAYA'),(1113,11,'KAB. GAYO LUES'),(1114,11,'KAB. ACEH JAYA'),(1115,11,'KAB. NAGAN RAYA'),(1116,11,'KAB. ACEH TAMIANG'),(1117,11,'KAB. BENER MERIAH'),(1118,11,'KAB. PIDIE JAYA'),(1171,11,'KOTA BANDA ACEH'),(1172,11,'KOTA SABANG'),(1173,11,'KOTA LHOKSEUMAWE'),(1174,11,'KOTA LANGSA'),(1175,11,'KOTA SUBULUSSALAM'),(1201,12,'KAB. TAPANULI TENGAH'),(1202,12,'KAB. TAPANULI UTARA'),(1203,12,'KAB. TAPANULI SELATAN'),(1204,12,'KAB. NIAS'),(1205,12,'KAB. LANGKAT'),(1206,12,'KAB. KARO'),(1207,12,'KAB. DELI SERDANG'),(1208,12,'KAB. SIMALUNGUN'),(1209,12,'KAB. ASAHAN'),(1210,12,'KAB. LABUHANBATU'),(1211,12,'KAB. DAIRI'),(1212,12,'KAB. TOBA'),(1213,12,'KAB. MANDAILING NATAL'),(1214,12,'KAB. NIAS SELATAN'),(1215,12,'KAB. PAKPAK BHARAT'),(1216,12,'KAB. HUMBANG HASUNDUTAN'),(1217,12,'KAB. SAMOSIR'),(1218,12,'KAB. SERDANG BEDAGAI'),(1219,12,'KAB. BATU BARA'),(1220,12,'KAB. PADANG LAWAS UTARA'),(1221,12,'KAB. PADANG LAWAS'),(1222,12,'KAB. LABUHANBATU SELATAN'),(1223,12,'KAB. LABUHANBATU UTARA'),(1224,12,'KAB. NIAS UTARA'),(1225,12,'KAB. NIAS BARAT'),(1271,12,'KOTA MEDAN'),(1272,12,'KOTA PEMATANGSIANTAR'),(1273,12,'KOTA SIBOLGA'),(1274,12,'KOTA TANJUNG BALAI'),(1275,12,'KOTA BINJAI'),(1276,12,'KOTA TEBING TINGGI'),(1277,12,'KOTA PADANGSIDIMPUAN'),(1278,12,'KOTA GUNUNGSITOLI'),(1301,13,'KAB. PESISIR SELATAN'),(1302,13,'KAB. SOLOK'),(1303,13,'KAB. SIJUNJUNG'),(1304,13,'KAB. TANAH DATAR'),(1305,13,'KAB. PADANG PARIAMAN'),(1306,13,'KAB. AGAM'),(1307,13,'KAB. LIMA PULUH KOTA'),(1308,13,'KAB. PASAMAN'),(1309,13,'KAB. KEPULAUAN MENTAWAI'),(1310,13,'KAB. DHARMASRAYA'),(1311,13,'KAB. SOLOK SELATAN'),(1312,13,'KAB. PASAMAN BARAT'),(1371,13,'KOTA PADANG'),(1372,13,'KOTA SOLOK'),(1373,13,'KOTA SAWAHLUNTO'),(1374,13,'KOTA PADANG PANJANG'),(1375,13,'KOTA BUKITTINGGI'),(1376,13,'KOTA PAYAKUMBUH'),(1377,13,'KOTA PARIAMAN'),(1401,14,'KAB. KAMPAR'),(1402,14,'KAB. INDRAGIRI HULU'),(1403,14,'KAB. BENGKALIS'),(1404,14,'KAB. INDRAGIRI HILIR'),(1405,14,'KAB. PELALAWAN'),(1406,14,'KAB. ROKAN HULU'),(1407,14,'KAB. ROKAN HILIR'),(1408,14,'KAB. SIAK'),(1409,14,'KAB. KUANTAN SINGINGI'),(1410,14,'KAB. KEPULAUAN MERANTI'),(1471,14,'KOTA PEKANBARU'),(1472,14,'KOTA DUMAI'),(1501,15,'KAB. KERINCI'),(1502,15,'KAB. MERANGIN'),(1503,15,'KAB. SAROLANGUN'),(1504,15,'KAB. BATANGHARI'),(1505,15,'KAB. MUARO JAMBI'),(1506,15,'KAB. TANJUNG JABUNG BARAT'),(1507,15,'KAB. TANJUNG JABUNG TIMUR'),(1508,15,'KAB. BUNGO'),(1509,15,'KAB. TEBO'),(1571,15,'KOTA JAMBI'),(1572,15,'KOTA SUNGAI PENUH'),(1601,16,'KAB. OGAN KOMERING ULU'),(1602,16,'KAB. OGAN KOMERING ILIR'),(1603,16,'KAB. MUARA ENIM'),(1604,16,'KAB. LAHAT'),(1605,16,'KAB. MUSI RAWAS'),(1606,16,'KAB. MUSI BANYUASIN'),(1607,16,'KAB. BANYUASIN'),(1608,16,'KAB. OGAN KOMERING ULU TIMUR'),(1609,16,'KAB. OGAN KOMERING ULU SELATAN'),(1610,16,'KAB. OGAN ILIR'),(1611,16,'KAB. EMPAT LAWANG'),(1612,16,'KAB. PENUKAL ABAB LEMATANG ILIR'),(1613,16,'KAB. MUSI RAWAS UTARA'),(1671,16,'KOTA PALEMBANG'),(1672,16,'KOTA PAGAR ALAM'),(1673,16,'KOTA LUBUK LINGGAU'),(1674,16,'KOTA PRABUMULIH'),(1701,17,'KAB. BENGKULU SELATAN'),(1702,17,'KAB. REJANG LEBONG'),(1703,17,'KAB. BENGKULU UTARA'),(1704,17,'KAB. KAUR'),(1705,17,'KAB. SELUMA'),(1706,17,'KAB. MUKO MUKO'),(1707,17,'KAB. LEBONG'),(1708,17,'KAB. KEPAHIANG'),(1709,17,'KAB. BENGKULU TENGAH'),(1771,17,'KOTA BENGKULU'),(1801,18,'KAB. LAMPUNG SELATAN'),(1802,18,'KAB. LAMPUNG TENGAH'),(1803,18,'KAB. LAMPUNG UTARA'),(1804,18,'KAB. LAMPUNG BARAT'),(1805,18,'KAB. TULANG BAWANG'),(1806,18,'KAB. TANGGAMUS'),(1807,18,'KAB. LAMPUNG TIMUR'),(1808,18,'KAB. WAY KANAN'),(1809,18,'KAB. PESAWARAN'),(1810,18,'KAB. PRINGSEWU'),(1811,18,'KAB. MESUJI'),(1812,18,'KAB. TULANG BAWANG BARAT'),(1813,18,'KAB. PESISIR BARAT'),(1871,18,'KOTA BANDAR LAMPUNG'),(1872,18,'KOTA METRO'),(1901,19,'KAB. BANGKA'),(1902,19,'KAB. BELITUNG'),(1903,19,'KAB. BANGKA SELATAN'),(1904,19,'KAB. BANGKA TENGAH'),(1905,19,'KAB. BANGKA BARAT'),(1906,19,'KAB. BELITUNG TIMUR'),(1971,19,'KOTA PANGKAL PINANG'),(2101,21,'KAB. BINTAN'),(2102,21,'KAB. KARIMUN'),(2103,21,'KAB. NATUNA'),(2104,21,'KAB. LINGGA'),(2105,21,'KAB. KEPULAUAN ANAMBAS'),(2171,21,'KOTA BATAM'),(2172,21,'KOTA TANJUNG PINANG'),(3101,31,'KAB. ADM. KEP. SERIBU'),(3171,31,'KOTA ADM. JAKARTA PUSAT'),(3172,31,'KOTA ADM. JAKARTA UTARA'),(3173,31,'KOTA ADM. JAKARTA BARAT'),(3174,31,'KOTA ADM. JAKARTA SELATAN'),(3175,31,'KOTA ADM. JAKARTA TIMUR'),(3201,32,'KAB. BOGOR'),(3202,32,'KAB. SUKABUMI'),(3203,32,'KAB. CIANJUR'),(3204,32,'KAB. BANDUNG'),(3205,32,'KAB. GARUT'),(3206,32,'KAB. TASIKMALAYA'),(3207,32,'KAB. CIAMIS'),(3208,32,'KAB. KUNINGAN'),(3209,32,'KAB. CIREBON'),(3210,32,'KAB. MAJALENGKA'),(3211,32,'KAB. SUMEDANG'),(3212,32,'KAB. INDRAMAYU'),(3213,32,'KAB. SUBANG'),(3214,32,'KAB. PURWAKARTA'),(3215,32,'KAB. KARAWANG'),(3216,32,'KAB. BEKASI'),(3217,32,'KAB. BANDUNG BARAT'),(3218,32,'KAB. PANGANDARAN'),(3271,32,'KOTA BOGOR'),(3272,32,'KOTA SUKABUMI'),(3273,32,'KOTA BANDUNG'),(3274,32,'KOTA CIREBON'),(3275,32,'KOTA BEKASI'),(3276,32,'KOTA DEPOK'),(3277,32,'KOTA CIMAHI'),(3278,32,'KOTA TASIKMALAYA'),(3279,32,'KOTA BANJAR'),(3301,33,'KAB. CILACAP'),(3302,33,'KAB. BANYUMAS'),(3303,33,'KAB. PURBALINGGA'),(3304,33,'KAB. BANJARNEGARA'),(3305,33,'KAB. KEBUMEN'),(3306,33,'KAB. PURWOREJO'),(3307,33,'KAB. WONOSOBO'),(3308,33,'KAB. MAGELANG'),(3309,33,'KAB. BOYOLALI'),(3310,33,'KAB. KLATEN'),(3311,33,'KAB. SUKOHARJO'),(3312,33,'KAB. WONOGIRI'),(3313,33,'KAB. KARANGANYAR'),(3314,33,'KAB. SRAGEN'),(3315,33,'KAB. GROBOGAN'),(3316,33,'KAB. BLORA'),(3317,33,'KAB. REMBANG'),(3318,33,'KAB. PATI'),(3319,33,'KAB. KUDUS'),(3320,33,'KAB. JEPARA'),(3321,33,'KAB. DEMAK'),(3322,33,'KAB. SEMARANG'),(3323,33,'KAB. TEMANGGUNG'),(3324,33,'KAB. KENDAL'),(3325,33,'KAB. BATANG'),(3326,33,'KAB. PEKALONGAN'),(3327,33,'KAB. PEMALANG'),(3328,33,'KAB. TEGAL'),(3329,33,'KAB. BREBES'),(3371,33,'KOTA MAGELANG'),(3372,33,'KOTA SURAKARTA'),(3373,33,'KOTA SALATIGA'),(3374,33,'KOTA SEMARANG'),(3375,33,'KOTA PEKALONGAN'),(3376,33,'KOTA TEGAL'),(3401,34,'KAB. KULON PROGO'),(3402,34,'KAB. BANTUL'),(3403,34,'KAB. GUNUNGKIDUL'),(3404,34,'KAB. SLEMAN'),(3471,34,'KOTA YOGYAKARTA'),(3501,35,'KAB. PACITAN'),(3502,35,'KAB. PONOROGO'),(3503,35,'KAB. TRENGGALEK'),(3504,35,'KAB. TULUNGAGUNG'),(3505,35,'KAB. BLITAR'),(3506,35,'KAB. KEDIRI'),(3507,35,'KAB. MALANG'),(3508,35,'KAB. LUMAJANG'),(3509,35,'KAB. JEMBER'),(3510,35,'KAB. BANYUWANGI'),(3511,35,'KAB. BONDOWOSO'),(3512,35,'KAB. SITUBONDO'),(3513,35,'KAB. PROBOLINGGO'),(3514,35,'KAB. PASURUAN'),(3515,35,'KAB. SIDOARJO'),(3516,35,'KAB. MOJOKERTO'),(3517,35,'KAB. JOMBANG'),(3518,35,'KAB. NGANJUK'),(3519,35,'KAB. MADIUN'),(3520,35,'KAB. MAGETAN'),(3521,35,'KAB. NGAWI'),(3522,35,'KAB. BOJONEGORO'),(3523,35,'KAB. TUBAN'),(3524,35,'KAB. LAMONGAN'),(3525,35,'KAB. GRESIK'),(3526,35,'KAB. BANGKALAN'),(3527,35,'KAB. SAMPANG'),(3528,35,'KAB. PAMEKASAN'),(3529,35,'KAB. SUMENEP'),(3571,35,'KOTA KEDIRI'),(3572,35,'KOTA BLITAR'),(3573,35,'KOTA MALANG'),(3574,35,'KOTA PROBOLINGGO'),(3575,35,'KOTA PASURUAN'),(3576,35,'KOTA MOJOKERTO'),(3577,35,'KOTA MADIUN'),(3578,35,'KOTA SURABAYA'),(3579,35,'KOTA BATU'),(3601,36,'KAB. PANDEGLANG'),(3602,36,'KAB. LEBAK'),(3603,36,'KAB. TANGERANG'),(3604,36,'KAB. SERANG'),(3671,36,'KOTA TANGERANG'),(3672,36,'KOTA CILEGON'),(3673,36,'KOTA SERANG'),(3674,36,'KOTA TANGERANG SELATAN'),(5101,51,'KAB. JEMBRANA'),(5102,51,'KAB. TABANAN'),(5103,51,'KAB. BADUNG'),(5104,51,'KAB. GIANYAR'),(5105,51,'KAB. KLUNGKUNG'),(5106,51,'KAB. BANGLI'),(5107,51,'KAB. KARANGASEM'),(5108,51,'KAB. BULELENG'),(5171,51,'KOTA DENPASAR'),(5201,52,'KAB. LOMBOK BARAT'),(5202,52,'KAB. LOMBOK TENGAH'),(5203,52,'KAB. LOMBOK TIMUR'),(5204,52,'KAB. SUMBAWA'),(5205,52,'KAB. DOMPU'),(5206,52,'KAB. BIMA'),(5207,52,'KAB. SUMBAWA BARAT'),(5208,52,'KAB. LOMBOK UTARA'),(5271,52,'KOTA MATARAM'),(5272,52,'KOTA BIMA'),(5301,53,'KAB. KUPANG'),(5302,53,'KAB TIMOR TENGAH SELATAN'),(5303,53,'KAB. TIMOR TENGAH UTARA'),(5304,53,'KAB. BELU'),(5305,53,'KAB. ALOR'),(5306,53,'KAB. FLORES TIMUR'),(5307,53,'KAB. SIKKA'),(5308,53,'KAB. ENDE'),(5309,53,'KAB. NGADA'),(5310,53,'KAB. MANGGARAI'),(5311,53,'KAB. SUMBA TIMUR'),(5312,53,'KAB. SUMBA BARAT'),(5313,53,'KAB. LEMBATA'),(5314,53,'KAB. ROTE NDAO'),(5315,53,'KAB. MANGGARAI BARAT'),(5316,53,'KAB. NAGEKEO'),(5317,53,'KAB. SUMBA TENGAH'),(5318,53,'KAB. SUMBA BARAT DAYA'),(5319,53,'KAB. MANGGARAI TIMUR'),(5320,53,'KAB. SABU RAIJUA'),(5321,53,'KAB. MALAKA'),(5371,53,'KOTA KUPANG'),(6101,61,'KAB. SAMBAS'),(6102,61,'KAB. MEMPAWAH'),(6103,61,'KAB. SANGGAU'),(6104,61,'KAB. KETAPANG'),(6105,61,'KAB. SINTANG'),(6106,61,'KAB. KAPUAS HULU'),(6107,61,'KAB. BENGKAYANG'),(6108,61,'KAB. LANDAK'),(6109,61,'KAB. SEKADAU'),(6110,61,'KAB. MELAWI'),(6111,61,'KAB. KAYONG UTARA'),(6112,61,'KAB. KUBU RAYA'),(6171,61,'KOTA PONTIANAK'),(6172,61,'KOTA SINGKAWANG'),(6201,62,'KAB. KOTAWARINGIN BARAT'),(6202,62,'KAB. KOTAWARINGIN TIMUR'),(6203,62,'KAB. KAPUAS'),(6204,62,'KAB. BARITO SELATAN'),(6205,62,'KAB. BARITO UTARA'),(6206,62,'KAB. KATINGAN'),(6207,62,'KAB. SERUYAN'),(6208,62,'KAB. SUKAMARA'),(6209,62,'KAB. LAMANDAU'),(6210,62,'KAB. GUNUNG MAS'),(6211,62,'KAB. PULANG PISAU'),(6212,62,'KAB. MURUNG RAYA'),(6213,62,'KAB. BARITO TIMUR'),(6271,62,'KOTA PALANGKARAYA'),(6301,63,'KAB. TANAH LAUT'),(6302,63,'KAB. KOTABARU'),(6303,63,'KAB. BANJAR'),(6304,63,'KAB. BARITO KUALA'),(6305,63,'KAB. TAPIN'),(6306,63,'KAB. HULU SUNGAI SELATAN'),(6307,63,'KAB. HULU SUNGAI TENGAH'),(6308,63,'KAB. HULU SUNGAI UTARA'),(6309,63,'KAB. TABALONG'),(6310,63,'KAB. TANAH BUMBU'),(6311,63,'KAB. BALANGAN'),(6371,63,'KOTA BANJARMASIN'),(6372,63,'KOTA BANJARBARU'),(6401,64,'KAB. PASER'),(6402,64,'KAB. KUTAI KARTANEGARA'),(6403,64,'KAB. BERAU'),(6407,64,'KAB. KUTAI BARAT'),(6408,64,'KAB. KUTAI TIMUR'),(6409,64,'KAB. PENAJAM PASER UTARA'),(6411,64,'KAB. MAHAKAM ULU'),(6471,64,'KOTA BALIKPAPAN'),(6472,64,'KOTA SAMARINDA'),(6474,64,'KOTA BONTANG'),(6501,65,'KAB. BULUNGAN'),(6502,65,'KAB. MALINAU'),(6503,65,'KAB. NUNUKAN'),(6504,65,'KAB. TANA TIDUNG'),(6571,65,'KOTA TARAKAN'),(7101,71,'KAB. BOLAANG MONGONDOW'),(7102,71,'KAB. MINAHASA'),(7103,71,'KAB. KEPULAUAN SANGIHE'),(7104,71,'KAB. KEPULAUAN TALAUD'),(7105,71,'KAB. MINAHASA SELATAN'),(7106,71,'KAB. MINAHASA UTARA'),(7107,71,'KAB. MINAHASA TENGGARA'),(7108,71,'KAB. BOLAANG MONGONDOW UTARA'),(7109,71,'KAB. KEP. SIAU TAGULANDANG BIARO'),(7110,71,'KAB. BOLAANG MONGONDOW TIMUR'),(7111,71,'KAB. BOLAANG MONGONDOW SELATAN'),(7171,71,'KOTA MANADO'),(7172,71,'KOTA BITUNG'),(7173,71,'KOTA TOMOHON'),(7174,71,'KOTA KOTAMOBAGU'),(7201,72,'KAB. BANGGAI'),(7202,72,'KAB. POSO'),(7203,72,'KAB. DONGGALA'),(7204,72,'KAB. TOLI TOLI'),(7205,72,'KAB. BUOL'),(7206,72,'KAB. MOROWALI'),(7207,72,'KAB. BANGGAI KEPULAUAN'),(7208,72,'KAB. PARIGI MOUTONG'),(7209,72,'KAB. TOJO UNA UNA'),(7210,72,'KAB. SIGI'),(7211,72,'KAB. BANGGAI LAUT'),(7212,72,'KAB. MOROWALI UTARA'),(7271,72,'KOTA PALU'),(7301,73,'KAB. KEPULAUAN SELAYAR'),(7302,73,'KAB. BULUKUMBA'),(7303,73,'KAB. BANTAENG'),(7304,73,'KAB. JENEPONTO'),(7305,73,'KAB. TAKALAR'),(7306,73,'KAB. GOWA'),(7307,73,'KAB. SINJAI'),(7308,73,'KAB. BONE'),(7309,73,'KAB. MAROS'),(7310,73,'KAB. PANGKAJENE KEPULAUAN'),(7311,73,'KAB. BARRU'),(7312,73,'KAB. SOPPENG'),(7313,73,'KAB. WAJO'),(7314,73,'KAB. SIDENRENG RAPPANG'),(7315,73,'KAB. PINRANG'),(7316,73,'KAB. ENREKANG'),(7317,73,'KAB. LUWU'),(7318,73,'KAB. TANA TORAJA'),(7322,73,'KAB. LUWU UTARA'),(7324,73,'KAB. LUWU TIMUR'),(7326,73,'KAB. TORAJA UTARA'),(7371,73,'KOTA MAKASSAR'),(7372,73,'KOTA PARE PARE'),(7373,73,'KOTA PALOPO'),(7401,74,'KAB. KOLAKA'),(7402,74,'KAB. KONAWE'),(7403,74,'KAB. MUNA'),(7404,74,'KAB. BUTON'),(7405,74,'KAB. KONAWE SELATAN'),(7406,74,'KAB. BOMBANA'),(7407,74,'KAB. WAKATOBI'),(7408,74,'KAB. KOLAKA UTARA'),(7409,74,'KAB. KONAWE UTARA'),(7410,74,'KAB. BUTON UTARA'),(7411,74,'KAB. KOLAKA TIMUR'),(7412,74,'KAB. KONAWE KEPULAUAN'),(7413,74,'KAB. MUNA BARAT'),(7414,74,'KAB. BUTON TENGAH'),(7415,74,'KAB. BUTON SELATAN'),(7471,74,'KOTA KENDARI'),(7472,74,'KOTA BAU BAU'),(7501,75,'KAB. GORONTALO'),(7502,75,'KAB. BOALEMO'),(7503,75,'KAB. BONE BOLANGO'),(7504,75,'KAB. POHUWATO'),(7505,75,'KAB. GORONTALO UTARA'),(7571,75,'KOTA GORONTALO'),(7601,76,'KAB. PASANGKAYU'),(7602,76,'KAB. MAMUJU'),(7603,76,'KAB. MAMASA'),(7604,76,'KAB. POLEWALI MANDAR'),(7605,76,'KAB. MAJENE'),(7606,76,'KAB. MAMUJU TENGAH'),(8101,81,'KAB. MALUKU TENGAH'),(8102,81,'KAB. MALUKU TENGGARA'),(8103,81,'KAB. KEPULAUAN TANIMBAR'),(8104,81,'KAB. BURU'),(8105,81,'KAB. SERAM BAGIAN TIMUR'),(8106,81,'KAB. SERAM BAGIAN BARAT'),(8107,81,'KAB. KEPULAUAN ARU'),(8108,81,'KAB. MALUKU BARAT DAYA'),(8109,81,'KAB. BURU SELATAN'),(8171,81,'KOTA AMBON'),(8172,81,'KOTA TUAL'),(8201,82,'KAB. HALMAHERA BARAT'),(8202,82,'KAB. HALMAHERA TENGAH'),(8203,82,'KAB. HALMAHERA UTARA'),(8204,82,'KAB. HALMAHERA SELATAN'),(8205,82,'KAB. KEPULAUAN SULA'),(8206,82,'KAB. HALMAHERA TIMUR'),(8207,82,'KAB. PULAU MOROTAI'),(8208,82,'KAB. PULAU TALIABU'),(8271,82,'KOTA TERNATE'),(8272,82,'KOTA TIDORE KEPULAUAN'),(9103,91,'KAB. JAYAPURA'),(9105,91,'KAB. KEPULAUAN YAPEN'),(9106,91,'KAB. BIAK NUMFOR'),(9110,91,'KAB. SARMI'),(9111,91,'KAB. KEEROM'),(9115,91,'KAB. WAROPEN'),(9119,91,'KAB. SUPIORI'),(9120,91,'KAB. MAMBERAMO RAYA'),(9171,91,'KOTA JAYAPURA'),(9201,92,'KAB. SORONG'),(9202,92,'KAB. MANOKWARI'),(9203,92,'KAB. FAK FAK'),(9204,92,'KAB. SORONG SELATAN'),(9205,92,'KAB. RAJA AMPAT'),(9206,92,'KAB. TELUK BINTUNI'),(9207,92,'KAB. TELUK WONDAMA'),(9208,92,'KAB. KAIMANA'),(9209,92,'KAB. TAMBRAUW'),(9210,92,'KAB. MAYBRAT'),(9211,92,'KAB. MANOKWARI SELATAN'),(9212,92,'KAB. PEGUNUNGAN ARFAK'),(9271,92,'KOTA SORONG'),(9301,93,'KAB. MERAUKE'),(9302,93,'KAB. BOVEN DIGOEL'),(9303,93,'KAB. MAPPI'),(9304,93,'KAB. ASMAT'),(9401,94,'KAB. NABIRE'),(9402,94,'KAB. PUNCAK JAYA'),(9403,94,'KAB. PANIAI'),(9404,94,'KAB. MIMIKA'),(9405,94,'KAB. PUNCAK'),(9406,94,'KAB. DOGIYAI'),(9407,94,'KAB. INTAN JAYA'),(9408,94,'KAB. DEIYAI'),(9501,95,'KAB. JAYAWIJAYA'),(9502,95,'KAB. PEGUNUNGAN BINTANG'),(9503,95,'KAB. YAHUKIMO'),(9504,95,'KAB. TOLIKARA'),(9505,95,'KAB. MAMBERAMO TENGAH'),(9506,95,'KAB. YALIMO'),(9507,95,'KAB. LANNY JAYA'),(9508,95,'KAB. NDUGA');
/*!40000 ALTER TABLE `tab_wilayah_kota` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tab_wilayah_provinsi`
--

DROP TABLE IF EXISTS `tab_wilayah_provinsi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tab_wilayah_provinsi` (
  `id_provinsi` int NOT NULL AUTO_INCREMENT,
  `nama_provinsi` varchar(255) NOT NULL,
  PRIMARY KEY (`id_provinsi`)
) ENGINE=InnoDB AUTO_INCREMENT=96 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tab_wilayah_provinsi`
--

LOCK TABLES `tab_wilayah_provinsi` WRITE;
/*!40000 ALTER TABLE `tab_wilayah_provinsi` DISABLE KEYS */;
INSERT INTO `tab_wilayah_provinsi` VALUES (11,'ACEH'),(12,'SUMATERA UTARA'),(13,'SUMATERA BARAT'),(14,'RIAU'),(15,'JAMBI'),(16,'SUMATERA SELATAN'),(17,'BENGKULU'),(18,'LAMPUNG'),(19,'KEPULAUAN BANGKA BELITUNG'),(21,'KEPULAUAN RIAU'),(31,'DKI JAKARTA'),(32,'JAWA BARAT'),(33,'JAWA TENGAH'),(34,'DAERAH ISTIMEWA YOGYAKARTA'),(35,'JAWA TIMUR'),(36,'BANTEN'),(51,'BALI'),(52,'NUSA TENGGARA BARAT'),(53,'NUSA TENGGARA TIMUR'),(61,'KALIMANTAN BARAT'),(62,'KALIMANTAN TENGAH'),(63,'KALIMANTAN SELATAN'),(64,'KALIMANTAN TIMUR'),(65,'KALIMANTAN UTARA'),(71,'SULAWESI UTARA'),(72,'SULAWESI TENGAH'),(73,'SULAWESI SELATAN'),(74,'SULAWESI TENGGARA'),(75,'GORONTALO'),(76,'SULAWESI BARAT'),(81,'MALUKU'),(82,'MALUKU UTARA'),(91,'PAPUA'),(92,'PAPUA BARAT'),(93,'PAPUA SELATAN'),(94,'PAPUA TENGAH'),(95,'PAPUA PEGUNUNGAN');
/*!40000 ALTER TABLE `tab_wilayah_provinsi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `zz_bak_ctc_rebrand`
--

DROP TABLE IF EXISTS `zz_bak_ctc_rebrand`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `zz_bak_ctc_rebrand` (
  `tbl` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pk_col` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pk_val` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `col` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_val` mediumtext COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`tbl`,`pk_val`,`col`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `zz_bak_ctc_rebrand`
--

LOCK TABLES `zz_bak_ctc_rebrand` WRITE;
/*!40000 ALTER TABLE `zz_bak_ctc_rebrand` DISABLE KEYS */;
INSERT INTO `zz_bak_ctc_rebrand` VALUES ('tab_about_page','id','1','detail_about','HSEO (Health, Safety, and Environmental Organizer) adalah perusahaan yang bergerak di bidang Jasa Keselamatan dan Kesehatan Kerja (PJK3) dengan penunjukan resmi dari Kementerian Ketenagakerjaan RI. Kami fokus menyediakan pelatihan dan pembinaan K3 untuk mendukung lingkungan kerja yang aman dan sehat.'),('tab_about_page','id','1','meta_desc','Tentang HSEO, penyedia jasa K3 (PJK3) resmi Kemnaker RI.'),('tab_about_page','id','1','meta_keyword','HSEO, PT Cakra Mitra Sentosa, PJK3'),('tab_about_page','id','1','title','HSEO - Tentang Kami'),('tab_daftar_page','id','1','meta_desc','Form pendaftaran pelatihan K3 HSEO.'),('tab_daftar_page','id','1','meta_keyword','daftar pelatihan K3, HSEO'),('tab_daftar_page','id','1','title','HSEO - Daftar Pelatihan'),('tab_home_page','id','1','meta_desc','HSEO (Health, Safety, and Environmental Organizer) - PJK3 resmi Kemnaker RI.'),('tab_home_page','id','1','meta_keyword','HSEO, pelatihan K3, PJK3, Kemnaker RI'),('tab_home_page','id','1','title','HSEO - Pelatihan K3 Bersertifikat Kemnaker RI'),('tab_jadwal_page','id','1','meta_desc','Jadwal pelatihan K3 terdekat dari HSEO.'),('tab_jadwal_page','id','1','meta_keyword','jadwal pelatihan K3, HSEO'),('tab_jadwal_page','id','1','title','HSEO - Jadwal Pelatihan'),('tab_jadwal_page','id','2','meta_desc','Jadwal pelatihan K3 terdekat dari HSEO.'),('tab_jadwal_page','id','2','meta_keyword','jadwal pelatihan K3, HSEO'),('tab_jadwal_page','id','2','title','HSEO - Jadwal Pelatihan'),('tab_konfig','id_konfig','1','logo','9885365b88e9ea13f2d3c35e0aa0c08e.png'),('tab_konfig','id_konfig','1','nama_web','HSEO'),('tab_kontak_page','id','1','meta_desc','Hubungi HSEO untuk informasi pelatihan K3.'),('tab_kontak_page','id','1','meta_keyword','HSEO, kontak'),('tab_kontak_page','id','1','title','HSEO - Kontak'),('tab_menu','id_menu','55','nama_menu','Setting HSEO'),('tab_training_jadwal','id_jadwal','1','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','10','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','11','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','12','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','13','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','14','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','15','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','16','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','17','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','18','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','19','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','2','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','20','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','21','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','22','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','23','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','24','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','25','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','26','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','27','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','28','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','29','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','3','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','30','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','31','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','32','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','33','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','34','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','35','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','36','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','37','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','38','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','39','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','4','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','40','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','41','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','42','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','5','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','6','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','7','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','8','instruktur','Tim Instruktur HSEO'),('tab_training_jadwal','id_jadwal','9','instruktur','Tim Instruktur HSEO'),('tab_training_page','id','1','meta_desc','Daftar pelatihan K3 bersertifikat Kemnaker RI dari HSEO.'),('tab_training_page','id','1','meta_keyword','pelatihan K3, sertifikasi Kemnaker, HSEO'),('tab_training_page','id','1','title','HSEO - Daftar Pelatihan K3'),('tab_training_page','id','2','meta_desc','Daftar pelatihan K3 bersertifikat Kemnaker RI dari HSEO.'),('tab_training_page','id','2','meta_keyword','pelatihan K3, sertifikasi Kemnaker, HSEO'),('tab_training_page','id','2','title','HSEO - Daftar Pelatihan K3');
/*!40000 ALTER TABLE `zz_bak_ctc_rebrand` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-05  8:22:07
