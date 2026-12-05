<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Training_model extends CI_Model
{
    /* ================= PUBLIK ================= */

    public function getKategori()
    {
        return $this->db->where('aktif', 1)->order_by('urutan', 'ASC')->get('tab_training_kategori')->result_array();
    }

    public function getKategoriBySlug($slug)
    {
        return $this->db->get_where('tab_training_kategori', ['slug_kategori' => $slug, 'aktif' => 1])->row_array();
    }

    public function getSertifikasiList()
    {
        return array_column(
            $this->db->distinct()->select('sertifikasi')->where('aktif', 1)->order_by('sertifikasi')->get('tab_training')->result_array(),
            'sertifikasi'
        );
    }

    public function getList($idKategori = null, $keyword = '', $limit = 12, $offset = 0)
    {
        $this->applyListFilter($idKategori, $keyword);
        return $this->db
            ->select('tab_training.*, tab_training_kategori.nama_kategori, tab_training_kategori.slug_kategori')
            ->order_by('tab_training.urutan', 'ASC')
            ->limit($limit, $offset)
            ->get()->result_array();
    }

    public function countList($idKategori = null, $keyword = '')
    {
        $this->applyListFilter($idKategori, $keyword);
        return $this->db->count_all_results();
    }

    public function getBySlug($slug)
    {
        return $this->db
            ->select('tab_training.*, tab_training_kategori.nama_kategori, tab_training_kategori.slug_kategori')
            ->from('tab_training')
            ->join('tab_training_kategori', 'tab_training_kategori.id_kategori = tab_training.id_kategori')
            ->where('tab_training.slug_training', $slug)
            ->where('tab_training.aktif', 1)
            ->get()->row_array();
    }

    public function getAktifById($id)
    {
        return $this->db->get_where('tab_training', ['id_training' => (int) $id, 'aktif' => 1])->row_array();
    }

    public function getAktifOptions()
    {
        return $this->db
            ->select('id_training, judul_training, slug_training')
            ->where('aktif', 1)->order_by('urutan', 'ASC')->get('tab_training')->result_array();
    }

    public function getUnggulan($limit = 6)
    {
        return $this->db
            ->select('tab_training.*, tab_training_kategori.nama_kategori')
            ->from('tab_training')
            ->join('tab_training_kategori', 'tab_training_kategori.id_kategori = tab_training.id_kategori')
            ->where(['tab_training.aktif' => 1, 'tab_training.unggulan' => 1])
            ->order_by('tab_training.urutan', 'ASC')
            ->limit($limit)->get()->result_array();
    }

    /**
     * Program unggulan beranda: pelatihan aktif, diurutkan dari jumlah peserta terbanyak (DESC).
     * Peserta valid = pendaftaran status bukan 'batal'/'kedaluwarsa' dan bukan 'baru' yang hold-nya kedaluwarsa
     * (sama dengan perhitungan "terisi" di jadwalBase()).
     * Pelatihan dianggap PENUH bila punya batch mendatang (status <> 'selesai', tgl_mulai >= hari ini)
     * namun tidak satu pun berstatus 'buka' dengan sisa kursi > 0 (kuota_batch() - terisi).
     * Pelatihan tanpa batch mendatang tidak dianggap penuh (pendaftaran tanpa batch tetap diizinkan di /daftar).
     * Urutan proses: filter kuota -> sort -> limit.
     */
    public function getUnggulanPopuler($limit = 6)
    {
        $peserta = "(SELECT COALESCE(SUM(p.jumlah_peserta),0) FROM tab_pendaftaran p WHERE p.id_training = tab_training.id_training AND p.status NOT IN ('batal','kedaluwarsa') AND NOT (p.status = 'baru' AND p.hold_sampai IS NOT NULL AND p.hold_sampai < NOW())) AS total_peserta";
        $rows = $this->db
            ->select('tab_training.*, tab_training_kategori.nama_kategori, ' . $peserta, false)
            ->from('tab_training')
            ->join('tab_training_kategori', 'tab_training_kategori.id_kategori = tab_training.id_kategori')
            ->where('tab_training.aktif', 1)
            ->get()->result_array();

        // status batch mendatang per pelatihan
        $batch = [];
        foreach ($this->getJadwalTerdekat() as $j) {
            $id = (int) $j['id_training'];
            if (!isset($batch[$id])) {
                $batch[$id] = false;
            }
            if ($j['status'] === 'buka' && kuota_batch($j) - (int) $j['terisi'] > 0) {
                $batch[$id] = true;
            }
        }

        // 1) filter kuota penuh
        $rows = array_values(array_filter($rows, function ($t) use ($batch) {
            $id = (int) $t['id_training'];
            return !isset($batch[$id]) || $batch[$id];
        }));
        // 2) sort: peserta DESC, lalu unggulan, lalu urutan admin
        usort($rows, function ($a, $b) {
            $c = (int) $b['total_peserta'] - (int) $a['total_peserta'];
            if ($c !== 0) {
                return $c;
            }
            $c = (int) $b['unggulan'] - (int) $a['unggulan'];
            return $c !== 0 ? $c : (int) $a['urutan'] - (int) $b['urutan'];
        });
        // 3) limit
        return array_slice($rows, 0, (int) $limit);
    }

    public function getTerkait($idKategori, $excludeId, $limit = 3)
    {
        return $this->db
            ->where(['aktif' => 1, 'id_kategori' => $idKategori, 'id_training !=' => $excludeId])
            ->order_by('urutan', 'ASC')->limit($limit)->get('tab_training')->result_array();
    }

    private function jadwalBase()
    {
        $terisi = "(SELECT COALESCE(SUM(p.jumlah_peserta),0) FROM tab_pendaftaran p WHERE p.id_jadwal = tab_training_jadwal.id_jadwal AND p.status NOT IN ('batal','kedaluwarsa') AND NOT (p.status = 'baru' AND p.hold_sampai IS NOT NULL AND p.hold_sampai < NOW())) AS terisi";
        $this->db
            ->select('tab_training_jadwal.*, ' . $terisi . ', tab_training.judul_training, tab_training.slug_training, tab_training.metode, tab_training.sertifikasi, tab_training.durasi, tab_training.harga_normal, tab_training.harga_earlybird, tab_training.earlybird_sampai, tab_training_kategori.nama_kategori, tab_training_kategori.slug_kategori', false)
            ->from('tab_training_jadwal')
            ->join('tab_training', 'tab_training.id_training = tab_training_jadwal.id_training')
            ->join('tab_training_kategori', 'tab_training_kategori.id_kategori = tab_training.id_kategori')
            ->where('tab_training.aktif', 1);
    }

    public function getJadwalByTraining($idTraining)
    {
        $this->jadwalBase();
        return $this->db
            ->where('tab_training_jadwal.id_training', $idTraining)
            ->where('tab_training_jadwal.tgl_mulai >=', date('Y-m-d'))
            ->order_by('tab_training_jadwal.tgl_mulai', 'ASC')->get()->result_array();
    }

    public function getJadwalTerdekat($limit = null)
    {
        $this->jadwalBase();
        $this->db->where('tab_training_jadwal.tgl_mulai >=', date('Y-m-d'))
            ->where('tab_training_jadwal.status <>', 'selesai')
            ->order_by('tab_training_jadwal.tgl_mulai', 'ASC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get()->result_array();
    }

    public function getJadwalById($id)
    {
        $this->jadwalBase();
        return $this->db->where('tab_training_jadwal.id_jadwal', (int) $id)->get()->row_array();
    }

    public function getFaq($idTraining)
    {
        return $this->db->order_by('urutan', 'ASC')->get_where('tab_training_faq', ['id_training' => $idTraining])->result_array();
    }

    /** Filter program sertifikasi: kemnaker | bnsp | lainnya (selain keduanya). */
    public $program = null;

    private function applyListFilter($idKategori, $keyword)
    {
        $this->db
            ->from('tab_training')
            ->join('tab_training_kategori', 'tab_training_kategori.id_kategori = tab_training.id_kategori')
            ->where('tab_training.aktif', 1);
        if ($idKategori) {
            $this->db->where('tab_training.id_kategori', $idKategori);
        }
        if ($keyword !== '') {
            $this->db->like('tab_training.judul_training', $keyword);
        }
        if ($this->program === 'kemnaker') {
            $this->db->like('tab_training.sertifikasi', 'Kemnaker');
        } elseif ($this->program === 'bnsp') {
            $this->db->like('tab_training.sertifikasi', 'BNSP');
        } elseif ($this->program === 'lainnya') {
            $this->db->not_like('tab_training.sertifikasi', 'Kemnaker')->not_like('tab_training.sertifikasi', 'BNSP');
        }
    }

    /* ================= ADMIN ================= */

    public function adminList()
    {
        return $this->db
            ->select('tab_training.*, tab_training_kategori.nama_kategori')
            ->from('tab_training')
            ->join('tab_training_kategori', 'tab_training_kategori.id_kategori = tab_training.id_kategori')
            ->order_by('tab_training.urutan', 'ASC')->get()->result_array();
    }

    public function getById($id)
    {
        return $this->db->get_where('tab_training', ['id_training' => (int) $id])->row_array();
    }

    public function save($id, $data)
    {
        if ($id) {
            $this->db->where('id_training', (int) $id)->update('tab_training', $data);
            return (int) $id;
        }
        $this->db->insert('tab_training', $data);
        return $this->db->insert_id();
    }

    public function slugUnik($judul, $exceptId = 0)
    {
        $base = make_slug($judul);
        $slug = $base;
        $i = 2;
        while (true) {
            $this->db->where('slug_training', $slug);
            if ($exceptId) {
                $this->db->where('id_training !=', (int) $exceptId);
            }
            if ($this->db->count_all_results('tab_training') == 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }

    public function deleteTraining($id)
    {
        $row = $this->getById($id);
        if ($row) {
            hapus_gambar('training', $row['gambar']);
            $this->db->delete('tab_training', ['id_training' => (int) $id]);
        }
    }

    // Kategori
    public function kategoriAll()
    {
        return $this->db
            ->select('tab_training_kategori.*, (SELECT COUNT(*) FROM tab_training t WHERE t.id_kategori = tab_training_kategori.id_kategori) AS jml', false)
            ->order_by('urutan', 'ASC')->get('tab_training_kategori')->result_array();
    }

    public function kategoriById($id)
    {
        return $this->db->get_where('tab_training_kategori', ['id_kategori' => (int) $id])->row_array();
    }

    public function kategoriSave($id, $data)
    {
        if ($id) {
            $this->db->where('id_kategori', (int) $id)->update('tab_training_kategori', $data);
        } else {
            $this->db->insert('tab_training_kategori', $data);
        }
    }

    public function kategoriDelete($id)
    {
        $this->db->delete('tab_training_kategori', ['id_kategori' => (int) $id]);
    }

    public function kategoriPunyaTraining($id)
    {
        return $this->db->where('id_kategori', (int) $id)->count_all_results('tab_training') > 0;
    }

    // Jadwal / batch
    public function jadwalAdminList($idTraining = null)
    {
        $this->jadwalBase();
        if ($idTraining) {
            $this->db->where('tab_training_jadwal.id_training', (int) $idTraining);
        }
        return $this->db->order_by('tab_training_jadwal.tgl_mulai', 'DESC')->get()->result_array();
    }

    public function jadwalSave($id, $data)
    {
        if ($id) {
            $this->db->where('id_jadwal', (int) $id)->update('tab_training_jadwal', $data);
            return (int) $id;
        }
        $this->db->insert('tab_training_jadwal', $data);
        return (int) $this->db->insert_id();
    }

    public function jadwalDelete($id)
    {
        $this->db->delete('tab_training_jadwal', ['id_jadwal' => (int) $id]);
    }

    // FAQ
    public function faqSave($id, $data)
    {
        if ($id) {
            $this->db->where('id_faq', (int) $id)->update('tab_training_faq', $data);
        } else {
            $this->db->insert('tab_training_faq', $data);
        }
    }

    public function faqDelete($id)
    {
        $this->db->delete('tab_training_faq', ['id_faq' => (int) $id]);
    }

    public function faqById($id)
    {
        return $this->db->get_where('tab_training_faq', ['id_faq' => (int) $id])->row_array();
    }

    public function countAktif()
    {
        return $this->db->where('aktif', 1)->count_all_results('tab_training');
    }
}
