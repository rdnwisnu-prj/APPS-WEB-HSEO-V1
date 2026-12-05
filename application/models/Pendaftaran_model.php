<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftaran_model extends CI_Model
{
    const STATUS = ['baru', 'dikonfirmasi', 'lunas', 'kedaluwarsa', 'batal'];
    /** Batas pembayaran sejak pendaftaran berhasil (jam). */
    const BATAS_BAYAR_JAM = 24;

    /** Status yang tidak menghabiskan kursi / tidak dihitung sebagai pendaftaran aktif. */
    const STATUS_NONAKTIF = ['batal', 'kedaluwarsa'];

    public static function holdBaru()
    {
        return date('Y-m-d H:i:s', time() + self::BATAS_BAYAR_JAM * 3600);
    }

    public function create($data)
    {
        $data['hold_sampai'] = self::holdBaru();
        $data['kode_reg'] = $this->kodeBaru();
        $this->db->insert('tab_pendaftaran', $data);
        return $data['kode_reg'];
    }

    private function kodeBaru()
    {
        do {
            $kode = 'REG-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while ($this->db->where('kode_reg', $kode)->count_all_results('tab_pendaftaran') > 0);
        return $kode;
    }

    /**
     * Pendaftaran aktif (baru belum lewat batas / dikonfirmasi / lunas) dengan email sama untuk batch yang sama
     * (atau pelatihan yang sama bila tanpa batch). Null bila tidak ada.
     */
    public function cariDuplikat($email, $idTraining, $idJadwal)
    {
        $this->base()->where('LOWER(p.email)', strtolower(trim($email)));
        if ($idJadwal) {
            $this->db->where('p.id_jadwal', (int) $idJadwal);
        } else {
            $this->db->where('p.id_jadwal IS NULL', null, false)->where('p.id_training', (int) $idTraining);
        }
        $row = $this->db->group_start()
                ->where_in('p.status', ['dikonfirmasi', 'lunas'])
                ->or_group_start()->where('p.status', 'baru')->group_start()->where('p.hold_sampai IS NULL', null, false)->or_where('p.hold_sampai >=', date('Y-m-d H:i:s'))->group_end()->group_end()
            ->group_end()
            ->order_by('p.created_at', 'DESC')->limit(1)->get()->row_array();
        return $row ?: null;
    }

    public function getByKode($kode)
    {
        return $this->efektif($this->base()->where('p.kode_reg', $kode)->get()->row_array());
    }

    public function getById($id)
    {
        return $this->efektif($this->base()->where('p.id_pendaftaran', (int) $id)->get()->row_array());
    }

    /** Terapkan status efektif (baru lewat batas => kedaluwarsa) pada satu baris; null/[] dibiarkan. */
    private function efektif($row)
    {
        if ($row) {
            $row['status'] = reg_status_efektif($row);
        }
        return $row;
    }

    private function efektifSemua($rows)
    {
        return array_map([$this, 'efektif'], $rows);
    }

    /** Kondisi SQL: 'baru' yang sudah melewati batas bayar (belum sempat di-update). */
    private function sqlBaruLewat()
    {
        return "(p.status = 'baru' AND p.hold_sampai IS NOT NULL AND p.hold_sampai < " . $this->db->escape(date('Y-m-d H:i:s')) . ')';
    }

    private function base()
    {
        return $this->db
            ->select('p.*, t.judul_training, t.slug_training, j.tgl_mulai, j.tgl_selesai, j.lokasi, j.kode_batch')
            ->from('tab_pendaftaran p')
            ->join('tab_training t', 't.id_training = p.id_training')
            ->join('tab_training_jadwal j', 'j.id_jadwal = p.id_jadwal', 'left');
    }

    public function search($status = '', $idTraining = 0, $q = '', $idJadwal = 0)
    {
        $this->base();
        if ($status === 'baru') {
            $this->db->where('p.status', 'baru')->where('NOT ' . $this->sqlBaruLewat(), null, false);
        } elseif ($status === 'kedaluwarsa') {
            $this->db->group_start()->where('p.status', 'kedaluwarsa')->or_where($this->sqlBaruLewat(), null, false)->group_end();
        } elseif (in_array($status, self::STATUS, true)) {
            $this->db->where('p.status', $status);
        }
        if ($idTraining) {
            $this->db->where('p.id_training', (int) $idTraining);
        }
        if ($idJadwal) {
            $this->db->where('p.id_jadwal', (int) $idJadwal);
        }
        if ($q !== '') {
            $this->db->group_start()->like('p.nama', $q)->or_like('p.email', $q)->or_like('p.perusahaan', $q)->or_like('p.kode_reg', $q)->group_end();
        }
        return $this->efektifSemua($this->db->order_by('p.created_at', 'DESC')->get()->result_array());
    }

    public function updateStatus($id, $status, $catatan = null)
    {
        if (!in_array($status, self::STATUS, true)) {
            return false;
        }
        $upd = ['status' => $status, 'catatan_admin' => $catatan];
        if ($status === 'baru') {
            // aktivasi ulang manual oleh admin: beri batas bayar baru agar tidak langsung kedaluwarsa lagi
            $upd['hold_sampai'] = self::holdBaru();
        }
        $this->db->where('id_pendaftaran', (int) $id)->update('tab_pendaftaran', $upd);
        return true;
    }

    public function delete($id)
    {
        $this->db->delete('tab_pendaftaran', ['id_pendaftaran' => (int) $id]);
    }

    public function countByStatus()
    {
        $this->expireHold();
        $out = array_fill_keys(self::STATUS, 0);
        foreach ($this->db->select('status, COUNT(*) AS n')->group_by('status')->get('tab_pendaftaran')->result_array() as $r) {
            if (isset($out[$r['status']])) {
                $out[$r['status']] = (int) $r['n'];
            }
        }
        return $out;
    }

    public function latest($limit = 6)
    {
        $this->expireHold();
        return $this->efektifSemua($this->base()->order_by('p.created_at', 'DESC')->limit($limit)->get()->result_array());
    }

    /**
     * Tandai 'kedaluwarsa' pendaftaran 'baru' yang melewati batas bayar (kursi dilepas). Tidak pernah mengaktifkan ulang.
     * Aman dipanggil sebelum migrasi enum dijalankan: error DB ditelan, tampilan tetap benar lewat reg_status_efektif().
     */
    public function expireHold()
    {
        $debug = $this->db->db_debug;
        $this->db->db_debug = false;
        $this->db->where('status', 'baru')->where('hold_sampai IS NOT NULL', null, false)->where('hold_sampai <', date('Y-m-d H:i:s'))
            ->update('tab_pendaftaran', ['status' => 'kedaluwarsa', 'catatan_admin' => 'Kedaluwarsa otomatis: melewati batas pembayaran 1x24 jam.']);
        $n = $this->db->affected_rows();
        $this->db->db_debug = $debug;
        return max(0, $n);
    }

    /**
     * Tandai lunas + siapkan akun peserta. Return ['peserta' => row, 'password' => plain|null (null bila akun sudah ada)].
     */
    public function tandaiLunas($id)
    {
        $reg = $this->getById($id);
        if (!$reg) {
            return null;
        }
        $this->db->trans_start();
        $email = strtolower(trim($reg['email']));
        $peserta = $this->db->get_where('tab_peserta', ['email' => $email])->row_array();
        $plain = null;
        if (!$peserta) {
            $plain = $this->passwordAcak();
            $this->db->insert('tab_peserta', [
                'email' => $email, 'nama' => $reg['nama'], 'telp' => $reg['telp'],
                'password' => password_hash($plain, PASSWORD_DEFAULT), 'wajib_ganti_pw' => 1,
            ]);
            $peserta = $this->db->get_where('tab_peserta', ['id_peserta' => $this->db->insert_id()])->row_array();
        }
        $this->db->where('id_pendaftaran', (int) $id)->update('tab_pendaftaran', [
            'status' => 'lunas', 'lunas_at' => date('Y-m-d H:i:s'), 'id_peserta' => $peserta['id_peserta'], 'hold_sampai' => null,
        ]);
        $this->db->trans_complete();
        return $this->db->trans_status() ? ['peserta' => $peserta, 'password' => $plain, 'reg' => $reg] : null;
    }

    private function passwordAcak()
    {
        $abc = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $out = '';
        for ($i = 0; $i < 10; $i++) {
            $out .= $abc[random_int(0, strlen($abc) - 1)];
        }
        return $out;
    }

    /** Peserta per batch (untuk export & pengajuan sertifikat). */
    public function byJadwal($idJadwal, $hanyaLunas = true)
    {
        $this->base()->where('p.id_jadwal', (int) $idJadwal);
        if ($hanyaLunas) {
            $this->db->where('p.status', 'lunas');
        } else {
            $this->db->where_not_in('p.status', self::STATUS_NONAKTIF);
        }
        return $this->db->order_by('p.nama')->get()->result_array();
    }

    public function riwayatPeserta($idPeserta)
    {
        return $this->efektifSemua($this->base()->where('p.id_peserta', (int) $idPeserta)->order_by('p.created_at', 'DESC')->get()->result_array());
    }

    /**
     * Riwayat portal: pendaftaran milik akun + pendaftaran lain dengan email sama yang belum lunas (read-only, mis. menunggu/kedaluwarsa).
     */
    public function riwayatAkun($peserta)
    {
        $this->expireHold();
        $rows = $this->base()
            ->group_start()->where('p.id_peserta', (int) $peserta['id_peserta'])
                ->or_group_start()->where('LOWER(p.email)', strtolower(trim($peserta['email'])))->where('p.status <>', 'lunas')->group_end()
            ->group_end()
            ->order_by('p.created_at', 'DESC')->get()->result_array();
        return $this->efektifSemua($rows);
    }
}
