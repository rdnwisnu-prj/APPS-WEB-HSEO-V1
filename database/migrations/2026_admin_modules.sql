-- Migrasi modul admin HSEO: tabel baru, rename role, seed menu + akses superadmin.
-- Idempoten: aman dijalankan ulang.

UPDATE tab_role SET nama_role = 'Superadmin' WHERE id_role = 1;

CREATE TABLE IF NOT EXISTS tab_training_dokumentasi (
  id_dokumentasi INT NOT NULL AUTO_INCREMENT,
  id_training INT NULL,
  id_jadwal INT NULL,
  judul VARCHAR(200) NOT NULL,
  deskripsi TEXT NULL,
  foto VARCHAR(255) NULL,
  tgl_dokumentasi DATE NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  urutan INT NOT NULL DEFAULT 0,
  created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_dokumentasi),
  KEY idx_dok_training (id_training)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tab_pengaturan_hseo (
  kunci VARCHAR(60) NOT NULL,
  nilai TEXT NULL,
  PRIMARY KEY (kunci)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO tab_pengaturan_hseo (kunci, nilai) VALUES
 ('wa_admin',''),('rekening',''),('teks_pendaftaran',''),('earlybird_default_hari','7'),('email_notifikasi','');

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tab_artikel_detail' AND COLUMN_NAME = 'id_training');
SET @sql := IF(@has = 0, 'ALTER TABLE tab_artikel_detail ADD COLUMN id_training INT NULL', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- Seed menu (hanya jika tab_menu kosong)
INSERT INTO tab_menu (header, nama_menu, icon_menu, url_menu, segment_menu, order_menu, is_dropdown)
SELECT * FROM (
 SELECT 'Utama' h,'Dashboard' n,'ti ti-layout-dashboard' i,'Admin/Panel' u,'panel' s,1 o,0 d UNION ALL
 SELECT 'Master Konten','Pelatihan','ti ti-school','Admin/Training','training',10,0 UNION ALL
 SELECT 'Master Konten','Kategori Pelatihan','ti ti-category','Admin/TrainingKategori','kategori',11,0 UNION ALL
 SELECT 'Master Konten','Jadwal Pelatihan','ti ti-calendar-event','Admin/Jadwal','jadwal',12,0 UNION ALL
 SELECT 'Master Konten','Pendaftar','ti ti-users','Admin/Pendaftar','pendaftar',13,0 UNION ALL
 SELECT 'Master Konten','Dokumentasi Pelatihan','ti ti-camera','Admin/Dokumentasi','dokumen',14,0 UNION ALL
 SELECT 'Master Konten','Artikel Pelatihan','ti ti-article','Admin/Artikel','artikel',15,0 UNION ALL
 SELECT 'Master Konten','Testimoni','ti ti-message-star','Admin/Testimonial','testi',16,0 UNION ALL
 SELECT 'Master Konten','Galeri','ti ti-photo','Admin/Galeri','galeri',17,0 UNION ALL
 SELECT 'Pengaturan & Sistem','Manajemen Menu','ti ti-menu-2','Admin/Menu','menu',30,0 UNION ALL
 SELECT 'Pengaturan & Sistem','Manajemen Role / Akses','ti ti-shield-lock','Admin/Role','role',31,0 UNION ALL
 SELECT 'Pengaturan & Sistem','Manajemen User','ti ti-user-cog','Admin/User','user',32,0 UNION ALL
 SELECT 'Pengaturan & Sistem','Pengaturan Website','ti ti-settings','Admin/PengaturanWeb','setweb',33,0 UNION ALL
 SELECT 'Pengaturan & Sistem','Pengaturan HSEO','ti ti-adjustments','Admin/PengaturanHseo','sethseo',34,0 UNION ALL
 SELECT 'Pengaturan & Sistem','Laporan','ti ti-report','Admin/Laporan','laporan',35,0
) x WHERE (SELECT COUNT(*) FROM tab_menu) = 0;

-- Akses penuh superadmin (role 1) ke semua menu
INSERT INTO tab_access (role_id, menu_access, submenu_access, access)
SELECT 1, m.id_menu, 0, 1 FROM tab_menu m
WHERE NOT EXISTS (SELECT 1 FROM tab_access a WHERE a.role_id = 1 AND a.menu_access = m.id_menu);
