<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    private $nim_mahasiswa;

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') != 'mahasiswa') {
            $this->session->set_flashdata('error', 'Anda bukan Mahasiswa!');
            redirect('auth');
        }
        $this->load->model('M_krs');
        $this->load->model('M_jadwal');
        $this->nim_mahasiswa = $this->session->userdata('kode_peran');
    }

    public function index() {
        redirect('mahasiswa/krs');
    }

    public function krs() {
        // Data KRS
        $krs = $this->M_krs->get_krs_by_nim($this->nim_mahasiswa);
        $data['krs_mahasiswa'] = $krs;
        $data['jadwal_list'] = $this->M_jadwal->get_all_jadwal();
        $data['jadwal_terambil'] = array_column($krs, 'id_jadwal');
        
        // Data Layout
        $data['judul'] = 'Kartu Rencana Studi (KRS)';
        $data['active_menu'] = 'krs';
        $data['konten_view'] = 'mahasiswa/v_mahasiswa_krs';
        
        $this->load->view('layout/v_layout', $data);
    }
    
    public function ambil_kelas($id_jadwal) {
        $exists = $this->M_krs->check_krs_exists($this->nim_mahasiswa, $id_jadwal);
        if (!$exists) {
            $data = ['nim' => $this->nim_mahasiswa, 'id_jadwal' => $id_jadwal];
            $this->M_krs->insert_krs($data);
            $this->session->set_flashdata('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
        } else {
            $this->session->set_flashdata('error', 'Mata kuliah ini sudah ada di KRS Anda.');
        }
        redirect('mahasiswa/krs');
    }
    
    public function batal_kelas($id_rencana_studi) {
        $this->M_krs->delete_krs($id_rencana_studi);
        $this->session->set_flashdata('success', 'Mata kuliah berhasil dibatalkan.');
        redirect('mahasiswa/krs');
    }

    public function khs() {
        // Data KHS
        $khs_data = $this->M_krs->get_khs_by_nim($this->nim_mahasiswa);
        $total_sks = 0;
        $total_nilai_mutu_x_sks = 0;
        
        foreach ($khs_data as $key => $row) {
            $sks = $row['sks'];
            $nilai_mutu = $row['nilai_mutu'];
            $mutu_x_sks = $nilai_mutu * $sks;
            $khs_data[$key]['mutu_x_sks'] = $mutu_x_sks;
            $total_sks += $sks;
            $total_nilai_mutu_x_sks += $mutu_x_sks;
        }

        $data['khs'] = $khs_data;
        $data['total_sks'] = $total_sks;
        $data['ipk'] = ($total_sks > 0) ? ($total_nilai_mutu_x_sks / $total_sks) : 0;
        
        // Data Layout
        $data['judul'] = 'Kartu Hasil Studi (KHS)';
        $data['active_menu'] = 'khs';
        $data['konten_view'] = 'mahasiswa/v_mahasiswa_khs';
        
        $this->load->view('layout/v_layout', $data);
    }
}