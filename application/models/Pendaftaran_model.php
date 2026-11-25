<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftaran_model extends CI_Model
{
    const STATUS = ['baru', 'dikonfirmasi', 'lunas', 'batal'];

    public function create($data)
    {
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

    public function getByKode($kode)
    {
        return $this->base()->where('p.kode_reg', $kode)->get()->row_array();
    }

    public function getById($id)
    {
        return $this->base()->where('p.id_pendaftaran', (int) $id)->get()->row_array();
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
        if (in_array($status, self::STATUS, true)) {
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
        return $this->db->order_by('p.created_at', 'DESC')->get()->result_array();
    }

    public function updateStatus($id, $status, $catatan = null)
    {
        if (!in_array($status, self::STATUS, true)) {
            return false;
        }
        $this->db->where('id_pendaftaran', (int) $id)->update('tab_pendaftaran', ['status' => $status, 'catatan_admin' => $catatan]);
        return true;
    }

    public function delete($id)
    {
        $this->db->delete('tab_pendaftaran', ['id_pendaftaran' => (int) $id]);
    }

    public function countByStatus()
    {
        $out = array_fill_keys(self::STATUS, 0);
        foreach ($this->db->select('status, COUNT(*) AS n')->group_by('status')->get('tab_pendaftaran')->result_array() as $r) {
            $out[$r['status']] = (int) $r['n'];
        }
        return $out;
    }

    public function latest($limit = 6)
    {
        return $this->base()->order_by('p.created_at', 'DESC')->limit($limit)->get()->result_array();
    }

    /** Lepas slot yang tidak dibayar sampai batas hold (status baru + hold lewat). */
    public function expireHold()
    {
        $this->db->where('status', 'baru')->where('hold_sampai IS NOT NULL', null, false)->where('hold_sampai <', date('Y-m-d H:i:s'))
            ->update('tab_pendaftaran', ['status' => 'batal', 'catatan_admin' => 'Dibatalkan otomatis: melewati batas pembayaran.']);
        return $this->db->affected_rows();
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
            $this->db->where('p.status <>', 'batal');
        }
        return $this->db->order_by('p.nama')->get()->result_array();
    }

    public function riwayatPeserta($idPeserta)
    {
        return $this->base()->where('p.id_peserta', (int) $idPeserta)->order_by('p.created_at', 'DESC')->get()->result_array();
    }
}
