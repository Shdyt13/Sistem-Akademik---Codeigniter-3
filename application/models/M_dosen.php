<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dosen extends CI_Model {

    // Fungsi untuk mengambil semua data dosen
    public function get_all_dosen() {
        return $this->db->get('dosen')->result_array();
    }

    // Fungsi untuk mengambil data dosen berdasarkan NIDN
    public function get_dosen_by_nidn($nidn) {
        return $this->db->get_where('dosen', ['nidn' => $nidn])->row_array();
    }

    // Fungsi untuk menambah data dosen
    public function insert_dosen($data) {
        return $this->db->insert('dosen', $data);
    }

    // Fungsi untuk mengupdate data dosen
    public function update_dosen($nidn, $data) {
        $this->db->where('nidn', $nidn);
        return $this->db->update('dosen', $data);
    }

    // Fungsi untuk menghapus data dosen
    public function delete_dosen($nidn) {
        $this->db->where('nidn', $nidn);
        return $this->db->delete('dosen');
    }
}