<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Daftar extends CI_Controller
{
    const TOKEN_MAKS = 10;

    const TEKS = ['nama', 'email', 'telp', 'perusahaan', 'jabatan', 'kota', 'catatan', 'nik', 'tempat_lahir', 'tgl_lahir', 'jenis_kelamin', 'pendidikan', 'alamat'];

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Setting_model');
        $this->load->model('Training_model');
        $this->load->model('Pendaftaran_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $idJadwal = (int) $this->input->get('jadwal');
        $idTraining = (int) $this->input->get('training');
        if ($idJadwal && ($j = $this->Training_model->getJadwalById($idJadwal))) {
            $idTraining = (int) $j['id_training'];
        } else {
            $idJadwal = 0;
        }

        $data = $this->baseData('Pendaftaran Pelatihan');
        $data['form'] = [
            'id_training' => $idTraining, 'id_jadwal' => $idJadwal, 'jumlah_peserta' => 1, 'metode_bayar' => 'wa',
        ] + array_fill_keys(self::TEKS, '');
        $data['errors'] = (string) $this->session->flashdata('daftar_error');
        $data['form_token'] = $this->tokenBaru();
        $data['start'] = ($idTraining && $idJadwal) ? 1 : 0;
        $this->render($data);
    }

    public function submit()
    {
        if ($this->input->method() !== 'post') {
            redirect('daftar');
        }
        $this->Pendaftaran_model->expireHold();

        // token sekali pakai: cegah kirim ganda (refresh/back/double-click)
        $token = (string) $this->input->post('_dt');
        $tokens = (array) $this->session->userdata('daftar_tokens');
        $selesai = (array) $this->session->userdata('daftar_selesai');
        if (!in_array($token, $tokens, true)) {
            if ($token !== '' && isset($selesai[$token])) {
                $this->session->set_flashdata('daftar_notice', 'Pendaftaran ini sudah tersimpan sebelumnya.');
                redirect(reg_url_status($selesai[$token]), 'location', 303);
            }
            $this->session->set_flashdata('daftar_error', 'Sesi formulir sudah berakhir. Silakan isi ulang formulir.');
            redirect('daftar', 'location', 303);
        }

        $this->form_validation->set_rules('id_training', 'Pelatihan', 'required|integer');
        $this->form_validation->set_rules('nama', 'Nama', 'required|max_length[150]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[150]');
        $this->form_validation->set_rules('telp', 'Telepon', 'required|regex_match[/^[0-9+\-\s()]{8,20}$/]');
        $this->form_validation->set_rules('jumlah_peserta', 'Jumlah peserta', 'required|integer|greater_than[0]|less_than[46]');
        $this->form_validation->set_rules('metode_bayar', 'Metode bayar', 'required|in_list[wa,qris]');
        $this->form_validation->set_rules('nik', 'NIK', 'required|regex_match[/^[0-9]{16}$/]', ['regex_match' => 'NIK harus 16 digit angka.']);
        $this->form_validation->set_rules('tempat_lahir', 'Tempat lahir', 'required|max_length[100]');
        $this->form_validation->set_rules('tgl_lahir', 'Tanggal lahir', 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis kelamin', 'required|in_list[L,P]');
        $this->form_validation->set_rules('pendidikan', 'Pendidikan terakhir', 'required|max_length[50]');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required|max_length[500]');

        $training = $this->Training_model->getAktifById($this->input->post('id_training'));
        $idJadwal = (int) $this->input->post('id_jadwal');
        $jadwal = null;
        $extra = '';
        if ($idJadwal) {
            $jadwal = $this->Training_model->getJadwalById($idJadwal);
            if (!$jadwal || !$training || (int) $jadwal['id_training'] !== (int) $training['id_training']) {
                $extra = 'Batch tidak sesuai dengan pelatihan.';
            } elseif ($jadwal['status'] !== 'buka') {
                $extra = 'Batch yang dipilih sudah tidak dibuka.';
            } else {
                $sisa = kuota_batch($jadwal) - (int) $jadwal['terisi'];
                if ((int) $this->input->post('jumlah_peserta') > $sisa) {
                    $extra = 'Sisa kursi batch ini hanya ' . max(0, $sisa) . '.';
                }
            }
        }
        if (!$training) {
            $extra = 'Pelatihan tidak ditemukan.';
        }

        if ($this->form_validation->run() === false || $extra !== '') {
            $data = $this->baseData('Pendaftaran Pelatihan');
            $data['form'] = $this->input->post(null, false) ?: [];
            $data['form'] += ['id_training' => 0, 'id_jadwal' => 0, 'jumlah_peserta' => 1, 'metode_bayar' => 'wa'] + array_fill_keys(self::TEKS, '');
            $data['errors'] = trim(strip_tags(validation_errors(' ', ' '))) . ' ' . $extra;
            $data['form_token'] = $token; // belum dipakai, tetap berlaku
            $data['start'] = 1;
            return $this->render($data);
        }

        // pendaftar yang sama (email + batch) yang masih aktif: jangan buat baris baru
        $dup = $this->Pendaftaran_model->cariDuplikat($this->input->post('email'), $training['id_training'], $jadwal ? $jadwal['id_jadwal'] : 0);
        if ($dup) {
            // jangan buka halaman status milik pendaftaran lain (cegah kebocoran data via email orang lain)
            $this->session->set_flashdata('daftar_error', 'Email ini sudah terdaftar untuk pelatihan/batch yang sama. Gunakan tautan status yang Anda terima, atau hubungi admin via WhatsApp.');
            redirect('daftar', 'location', 303);
        }

        $kode = $this->Pendaftaran_model->create([
            'id_training' => $training['id_training'],
            'id_jadwal' => $jadwal ? $jadwal['id_jadwal'] : null,
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'telp' => $this->input->post('telp'),
            'perusahaan' => $this->input->post('perusahaan'),
            'jabatan' => $this->input->post('jabatan'),
            'kota' => $this->input->post('kota'),
            'jumlah_peserta' => (int) $this->input->post('jumlah_peserta'),
            'metode_bayar' => $this->input->post('metode_bayar'),
            'catatan' => $this->input->post('catatan'),
            'nik' => $this->input->post('nik'),
            'tempat_lahir' => $this->input->post('tempat_lahir'),
            'tgl_lahir' => $this->input->post('tgl_lahir'),
            'jenis_kelamin' => $this->input->post('jenis_kelamin'),
            'pendidikan' => $this->input->post('pendidikan'),
            'alamat' => $this->input->post('alamat'),
        ]);
        $this->tokenPakai($token, $kode);
        $this->session->set_flashdata('daftar_baru', $kode); // pemicu pengalihan WhatsApp sekali saja
        redirect(reg_url_status($kode), 'location', 303);
    }

    /** Halaman status/panel peserta (belum punya akun). Wajib token HMAC ?t= */
    public function sukses($kode = '')
    {
        $this->Pendaftaran_model->expireHold();
        $reg = $this->Pendaftaran_model->getByKode($kode);
        if (!$reg || !reg_token_valid($reg['kode_reg'], $this->input->get('t'))) {
            show_404();
        }
        $data = $this->baseData('Status Pendaftaran');
        $data['reg'] = $reg;
        $data['sisa'] = $reg['status'] === 'baru' ? reg_sisa_detik($reg) : 0;
        $data['notice'] = (string) $this->session->flashdata('daftar_notice');
        $data['auto_wa'] = $reg['status'] === 'baru' && $this->session->flashdata('daftar_baru') === $reg['kode_reg'];
        $this->load->view('layouts/hseo_header', $data);
        $this->load->view('layouts/hseo_breadcrumb', $data);
        $this->load->view('daftar-sukses', $data);
        $this->load->view('layouts/hseo_footer', $data);
    }

    private function tokenBaru()
    {
        $tokens = (array) $this->session->userdata('daftar_tokens');
        $t = bin2hex(random_bytes(16));
        $tokens[] = $t;
        $this->session->set_userdata('daftar_tokens', array_slice($tokens, -self::TOKEN_MAKS));
        return $t;
    }

    /** Habiskan token; ingat kode hasilnya agar kirim ulang diarahkan ke halaman status. */
    private function tokenPakai($token, $kode)
    {
        $tokens = array_values(array_diff((array) $this->session->userdata('daftar_tokens'), [$token]));
        $selesai = (array) $this->session->userdata('daftar_selesai');
        $selesai[$token] = $kode;
        $this->session->set_userdata(['daftar_tokens' => $tokens, 'daftar_selesai' => array_slice($selesai, -self::TOKEN_MAKS, null, true)]);
    }

    private function baseData($judul)
    {
        $meta = $this->Setting_model->getMetaData('daftar');
        $konfig = $this->Setting_model->getSetting();
        return [
            'title' => ($meta && $meta->title) ? $meta->title : $judul . ' - ' . $konfig['nama_web'],
            'meta_keyword' => $meta->meta_keyword ?? '',
            'meta_desc' => $meta->meta_desc ?? '',
            'page_title' => $judul,
            'konfig' => $konfig,
            'menu_kategori' => $this->Training_model->getKategori(),
        ];
    }

    private function render($data)
    {
        $data['trainings'] = $this->Training_model->getAktifOptions();
        $data['jadwal_opsi'] = $this->Training_model->getJadwalTerdekat();
        $this->load->view('layouts/hseo_header', $data);
        $this->load->view('layouts/hseo_breadcrumb', $data);
        $this->load->view('daftar', $data);
        $this->load->view('layouts/hseo_footer', $data);
    }
}
