<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_jadwal extends CI_Model {

    // Fungsi READ (Get All) dengan JOIN
    public function get_all_jadwal() {
        $this->db->select('
            jadwal.*, 
            mata_kuliah.nama_mata_kuliah, 
            mata_kuliah.sks,
            dosen.nama AS nama_dosen, 
            ruangan.nama_ruangan
        ');
        $this->db->from('jadwal');
        // JOIN ke 3 tabel
        $this->db->join('mata_kuliah', 'jadwal.id_mata_kuliah = mata_kuliah.id_mata_kuliah');
        $this->db->join('dosen', 'jadwal.nidn = dosen.nidn');
        $this->db->join('ruangan', 'jadwal.id_ruangan = ruangan.id_ruangan');
        
        $this->db->order_by('jadwal.hari', 'ASC');
        $this->db->order_by('jadwal.jam', 'ASC');
        
        return $this->db->get()->result_array();
    }

    // Fungsi READ (Get by ID)
    public function get_jadwal_by_id($id) {
        return $this->db->get_where('jadwal', ['id' => $id])->row_array();
    }

    // Fungsi CREATE
    public function insert_jadwal($data) {
        return $this->db->insert('jadwal', $data);
    }

    // Fungsi UPDATE
    public function update_jadwal($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('jadwal', $data);
    }

    // Fungsi DELETE
    public function delete_jadwal($id) {
        $this->db->where('id', $id);
        return $this->db->delete('jadwal');
    }
}