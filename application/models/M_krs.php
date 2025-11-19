<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_krs extends CI_Model {

    // Fungsi untuk mengambil KRS (rencana studi) seorang mahasiswa berdasarkan NIM
    public function get_krs_by_nim($nim) {
        $this->db->select('
            rencana_studi.id_rencana_studi,
            rencana_studi.id_jadwal,
            jadwal.nama_kelas,
            mata_kuliah.nama_mata_kuliah,
            mata_kuliah.sks,
            dosen.nama AS nama_dosen,
            rencana_studi.nilai_huruf
        ');
        $this->db->from('rencana_studi');
        $this->db->join('jadwal', 'rencana_studi.id_jadwal = jadwal.id');
        $this->db->join('mata_kuliah', 'jadwal.id_mata_kuliah = mata_kuliah.id_mata_kuliah');
        $this->db->join('dosen', 'jadwal.nidn = dosen.nidn');
        $this->db->where('rencana_studi.nim', $nim); // Filter berdasarkan NIM 
        
        return $this->db->get()->result_array();
    }

    // Fungsi untuk mengecek apakah KRS sudah ada
    public function check_krs_exists($nim, $id_jadwal) {
        $this->db->where('nim', $nim);
        $this->db->where('id_jadwal', $id_jadwal);
        $query = $this->db->get('rencana_studi');
        
        return $query->num_rows() > 0;
    }

    // Fungsi untuk menambah data ke rencana_studi
    public function insert_krs($data) {
        return $this->db->insert('rencana_studi', $data);
    }
    
    // Fungsi untuk menghapus data dari rencana_studi
    public function delete_krs($id_rencana_studi) {
        $this->db->where('id_rencana_studi', $id_rencana_studi);
        return $this->db->delete('rencana_studi');
    }
    public function get_khs_by_nim($nim) {
        $this->db->select('
            mata_kuliah.kode_mata_kuliah,
            mata_kuliah.nama_mata_kuliah,
            mata_kuliah.sks,
            rencana_studi.nilai_huruf,
            nilai_mutu.nilai_mutu
        ');
        $this->db->from('rencana_studi');
        $this->db->join('jadwal', 'rencana_studi.id_jadwal = jadwal.id');
        $this->db->join('mata_kuliah', 'jadwal.id_mata_kuliah = mata_kuliah.id_mata_kuliah');
        
        // Penting: LEFT JOIN ke nilai_mutu, siapa tahu ada nilai yg belum di-set
        $this->db->join('nilai_mutu', 'rencana_studi.nilai_huruf = nilai_mutu.nilai_huruf', 'left');
        
        $this->db->where('rencana_studi.nim', $nim);
        
        // Hanya tampilkan yang sudah ada nilainya
        $this->db->where('rencana_studi.nilai_huruf IS NOT NULL');
        
        return $this->db->get()->result_array();
    }
}