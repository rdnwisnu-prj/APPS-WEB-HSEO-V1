<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Konten dinamis: banner, testimonial, statistik. */
class Konten_model extends CI_Model
{
    /* ---- publik ---- */
    public function banner($tipe)
    {
        $today = date('Y-m-d');
        return $this->db
            ->where('tipe', $tipe)->where('aktif', 1)
            ->group_start()->where('mulai IS NULL', null, false)->or_where('mulai <=', $today)->group_end()
            ->group_start()->where('selesai IS NULL', null, false)->or_where('selesai >=', $today)->group_end()
            ->order_by('urutan', 'ASC')->get('tab_banner')->result_array();
    }

    public function testimonialAktif($limit = 6)
    {
        return $this->db->where('aktif', 1)->order_by('urutan', 'ASC')->limit($limit)->get('tab_testimonial')->result_array();
    }

    public function statistik()
    {
        return $this->db->order_by('urutan', 'ASC')->get('tab_statistik')->result_array();
    }

    /* ---- CRUD generik (tabel dibatasi whitelist) ---- */
    const TABLES = [
        'banner' => ['tab_banner', 'id_banner', 'urutan ASC, id_banner DESC'],
        'testimonial' => ['tab_testimonial', 'id_testimonial', 'urutan ASC'],
        'statistik' => ['tab_statistik', 'id_statistik', 'urutan ASC'],
        'artikel' => ['tab_artikel_detail', 'id_artikel', 'tgl_pub_artikel DESC, id_artikel DESC'],
        'galeri' => ['tab_galeri_detail', 'id', 'tgl_galeri DESC, id DESC'],
        'menu' => ['tab_menu', 'id_menu', 'order_menu ASC, id_menu ASC'],
        'submenu' => ['tab_submenu', 'id_submenu', 'menu_id ASC, order_submenu ASC'],
        'role' => ['tab_role', 'id_role', 'id_role ASC'],
        'user' => ['tab_user', 'id_user', 'id_user ASC'],
        'dokumentasi' => ['tab_training_dokumentasi', 'id_dokumentasi', 'tgl_dokumentasi DESC, id_dokumentasi DESC'],
    ];

    public function all($key)
    {
        [$t, , $o] = self::TABLES[$key];
        return $this->db->order_by($o, '', false)->get($t)->result_array();
    }

    public function find($key, $id)
    {
        [$t, $pk] = self::TABLES[$key];
        return $this->db->get_where($t, [$pk => (int) $id])->row_array();
    }

    public function save($key, $id, $data)
    {
        [$t, $pk] = self::TABLES[$key];
        if ($id) {
            $this->db->where($pk, (int) $id)->update($t, $data);
            return (int) $id;
        }
        $this->db->insert($t, $data);
        return $this->db->insert_id();
    }

    public function remove($key, $id)
    {
        [$t, $pk] = self::TABLES[$key];
        $this->db->delete($t, [$pk => (int) $id]);
    }
}
