<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_perkuliahan extends CI_Model {

    // 1. Mengambil jadwal yang diampu oleh Dosen spesifik
    public function get_jadwal_dosen($nidn) {
        $this->db->select('
            jadwal.*, 
            mata_kuliah.nama_mata_kuliah, 
            mata_kuliah.sks,
            ruangan.nama_ruangan
        ');
        $this->db->from('jadwal');
        $this->db->join('mata_kuliah', 'jadwal.id_mata_kuliah = mata_kuliah.id_mata_kuliah');
        $this->db->join('ruangan', 'jadwal.id_ruangan = ruangan.id_ruangan');
        
        // Filter HANYA untuk NIDN dosen yang login 
        $this->db->where('jadwal.nidn', $nidn); 
        
        return $this->db->get()->result_array();
    }
    
    // 2. Mengambil detail satu jadwal (untuk judul halaman)
    public function get_detail_jadwal($id_jadwal) {
        $this->db->select('jadwal.*, mata_kuliah.nama_mata_kuliah');
        $this->db->from('jadwal');
        $this->db->join('mata_kuliah', 'jadwal.id_mata_kuliah = mata_kuliah.id_mata_kuliah');
        $this->db->where('jadwal.id', $id_jadwal);
        return $this->db->get()->row_array();
    }

    // 3. Mengambil daftar mahasiswa yang ada di satu kelas (jadwal)
    public function get_mahasiswa_kelas($id_jadwal) {
        $this->db->select('
            rencana_studi.id_rencana_studi,
            mahasiswa.nim,
            mahasiswa.nama,
            rencana_studi.nilai_angka,
            rencana_studi.nilai_huruf
        ');
        $this->db->from('rencana_studi');
        $this->db->join('mahasiswa', 'rencana_studi.nim = mahasiswa.nim');
        
        // Filter HANYA untuk mahasiswa di jadwal/kelas ini
        $this->db->where('rencana_studi.id_jadwal', $id_jadwal); 
        
        return $this->db->get()->result_array();
    }
    
    // 4. Update nilai untuk satu entry di rencana_studi
    public function update_nilai($id_rencana_studi, $data) {
        $this->db->where('id_rencana_studi', $id_rencana_studi);
        return $this->db->update('rencana_studi', $data);
    }
}