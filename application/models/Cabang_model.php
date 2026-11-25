<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cabang_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->ensureCabangSchema();
    }

    private function ensureCabangSchema()
    {
        if (!$this->db->table_exists('tab_cabang')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `tab_cabang` (
                    `id_cabang` int NOT NULL AUTO_INCREMENT,
                    `nama_cabang` varchar(100) DEFAULT NULL,
                    `tipe_cabang` varchar(45) DEFAULT NULL,
                    `lokasi` varchar(100) DEFAULT NULL,
                    `status` tinyint(1) DEFAULT NULL,
                    PRIMARY KEY (`id_cabang`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            return;
        }

        $column = $this->db->query("SHOW COLUMNS FROM `tab_cabang` LIKE 'nama_cabang'")->row_array();
        if (!empty($column) && (
            stripos($column['Type'], 'varchar(100)') === false
            || (isset($column['Null']) && strtoupper($column['Null']) === 'NO')
        )) {
            $this->db->query('ALTER TABLE `tab_cabang` MODIFY `nama_cabang` VARCHAR(100) NULL');
        }

        if (!$this->db->field_exists('tipe_cabang', 'tab_cabang')) {
            $this->db->query('ALTER TABLE `tab_cabang` ADD `tipe_cabang` VARCHAR(45) NULL AFTER `nama_cabang`');
        }

        if (!$this->db->field_exists('lokasi', 'tab_cabang')) {
            $this->db->query('ALTER TABLE `tab_cabang` ADD `lokasi` VARCHAR(100) NULL AFTER `tipe_cabang`');
        }

        if (!$this->db->field_exists('status', 'tab_cabang')) {
            $this->db->query('ALTER TABLE `tab_cabang` ADD `status` TINYINT(1) NULL AFTER `lokasi`');
        }

        $this->db->query('UPDATE `tab_cabang` SET `status` = 1 WHERE `status` IS NULL');

        if ($this->db->field_exists('induk', 'tab_cabang')) {
            $this->db->query("
                UPDATE `tab_cabang`
                SET `tipe_cabang` = `induk`
                WHERE (`tipe_cabang` IS NULL OR `tipe_cabang` = '')
                    AND `induk` IS NOT NULL
                    AND `induk` != ''
            ");
            $this->db->query('ALTER TABLE `tab_cabang` DROP COLUMN `induk`');
        }
    }

    public function getData()
    {
        $this->db->order_by('id_cabang', 'DESC');
        return $this->db->get('tab_cabang')->result_array();
    }

    public function getCabangsById($id_cabang)
    {
        return $this->db->get_where('tab_cabang', ['id_cabang' => $id_cabang])->row_array();
    }

    public function storeData($data) 
    {
        $this->db->insert('tab_cabang', $data);
    }

    public function editData($id_cabang, $data)
    {
        $this->db->where('id_cabang', $id_cabang);
        $this->db->update('tab_cabang', $data);
    }
    

    public function deleteData($id_cabang)
    {
        $this->db->delete('tab_cabang', ['id_cabang' => $id_cabang]);
    }
}
