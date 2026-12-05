-- Rollback 2026_12_ctc_rebrand_data.sql : kembalikan nilai lama dari zz_bak_ctc_rebrand.
START TRANSACTION;
UPDATE tab_konfig t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_konfig' AND b.pk_val=t.id_konfig AND b.col='nama_web' SET t.nama_web=b.old_val;
UPDATE tab_konfig t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_konfig' AND b.pk_val=t.id_konfig AND b.col='logo' SET t.logo=b.old_val;
UPDATE tab_menu t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_menu' AND b.pk_val=t.id_menu AND b.col='nama_menu' SET t.nama_menu=b.old_val;
UPDATE tab_training_jadwal t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_training_jadwal' AND b.pk_val=t.id_jadwal AND b.col='instruktur' SET t.instruktur=b.old_val;
UPDATE tab_about_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_about_page' AND b.pk_val=t.id AND b.col='detail_about' SET t.detail_about=b.old_val;
UPDATE tab_about_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_about_page' AND b.pk_val=t.id AND b.col='title' SET t.title=b.old_val;
UPDATE tab_about_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_about_page' AND b.pk_val=t.id AND b.col='meta_keyword' SET t.meta_keyword=b.old_val;
UPDATE tab_about_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_about_page' AND b.pk_val=t.id AND b.col='meta_desc' SET t.meta_desc=b.old_val;
UPDATE tab_daftar_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_daftar_page' AND b.pk_val=t.id AND b.col='title' SET t.title=b.old_val;
UPDATE tab_daftar_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_daftar_page' AND b.pk_val=t.id AND b.col='meta_keyword' SET t.meta_keyword=b.old_val;
UPDATE tab_daftar_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_daftar_page' AND b.pk_val=t.id AND b.col='meta_desc' SET t.meta_desc=b.old_val;
UPDATE tab_home_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_home_page' AND b.pk_val=t.id AND b.col='title' SET t.title=b.old_val;
UPDATE tab_home_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_home_page' AND b.pk_val=t.id AND b.col='meta_keyword' SET t.meta_keyword=b.old_val;
UPDATE tab_home_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_home_page' AND b.pk_val=t.id AND b.col='meta_desc' SET t.meta_desc=b.old_val;
UPDATE tab_jadwal_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_jadwal_page' AND b.pk_val=t.id AND b.col='title' SET t.title=b.old_val;
UPDATE tab_jadwal_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_jadwal_page' AND b.pk_val=t.id AND b.col='meta_keyword' SET t.meta_keyword=b.old_val;
UPDATE tab_jadwal_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_jadwal_page' AND b.pk_val=t.id AND b.col='meta_desc' SET t.meta_desc=b.old_val;
UPDATE tab_kontak_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_kontak_page' AND b.pk_val=t.id AND b.col='title' SET t.title=b.old_val;
UPDATE tab_kontak_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_kontak_page' AND b.pk_val=t.id AND b.col='meta_keyword' SET t.meta_keyword=b.old_val;
UPDATE tab_kontak_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_kontak_page' AND b.pk_val=t.id AND b.col='meta_desc' SET t.meta_desc=b.old_val;
UPDATE tab_training_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_training_page' AND b.pk_val=t.id AND b.col='title' SET t.title=b.old_val;
UPDATE tab_training_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_training_page' AND b.pk_val=t.id AND b.col='meta_keyword' SET t.meta_keyword=b.old_val;
UPDATE tab_training_page t JOIN zz_bak_ctc_rebrand b ON b.tbl='tab_training_page' AND b.pk_val=t.id AND b.col='meta_desc' SET t.meta_desc=b.old_val;
COMMIT;
-- Setelah verifikasi: DROP TABLE zz_bak_ctc_rebrand;  (opsional, manual)
