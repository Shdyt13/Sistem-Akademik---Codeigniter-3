<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen extends CI_Controller {

    private $nidn_dosen;

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') != 'dosen') {
            $this->session->set_flashdata('error', 'Anda bukan Dosen!');
            redirect('auth');
        }
        $this->load->model('M_perkuliahan');
        $this->nidn_dosen = $this->session->userdata('kode_peran');
    }

    public function index() {
        redirect('dosen/jadwal');
    }

    public function jadwal() {
        // Data Jadwal
        $data['jadwal_mengajar'] = $this->M_perkuliahan->get_jadwal_dosen($this->nidn_dosen);
        
        // Data Layout
        $data['judul'] = 'Jadwal Mengajar';
        $data['active_menu'] = 'jadwal_dosen';
        $data['konten_view'] = 'dosen/v_dosen_jadwal';
        
        $this->load->view('layout/v_layout', $data);
    }

    public function isi_nilai($id_jadwal) {
        // Data Nilai
        $data['jadwal_info'] = $this->M_perkuliahan->get_detail_jadwal($id_jadwal);
        $data['mahasiswa_list'] = $this->M_perkuliahan->get_mahasiswa_kelas($id_jadwal);
        
        // Data Layout
        $data['judul'] = 'Input Nilai: ' . $data['jadwal_info']['nama_mata_kuliah'];
        $data['active_menu'] = 'jadwal_dosen'; // Tetap aktif di menu jadwal
        $data['konten_view'] = 'dosen/v_dosen_isi_nilai';
        
        $this->load->view('layout/v_layout', $data);
    }
    
    public function simpan_nilai_aksi() {
        $id_rencana_studi_list = $this->input->post('id_rencana_studi');
        $nilai_angka_list      = $this->input->post('nilai_angka');
        $nilai_huruf_list      = $this->input->post('nilai_huruf');
        $id_jadwal = $this->input->post('id_jadwal');

        foreach ($id_rencana_studi_list as $key => $id_rencana_studi) {
            $data = [
                'nilai_angka' => $nilai_angka_list[$key],
                'nilai_huruf' => $nilai_huruf_list[$key]
            ];
            $this->M_perkuliahan->update_nilai($id_rencana_studi, $data);
        }
        
        $this->session->set_flashdata('success', 'Nilai mahasiswa berhasil diperbarui.');
        redirect('dosen/isi_nilai/' . $id_jadwal);
    }
}