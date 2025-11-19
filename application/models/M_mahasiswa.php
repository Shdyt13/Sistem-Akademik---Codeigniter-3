<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_mahasiswa extends CI_Model {

    // Fungsi untuk mengambil semua data mahasiswa
    public function get_all_mahasiswa() {
        // 'mahasiswa' adalah nama tabel di database
        return $this->db->get('mahasiswa')->result_array();
    }

    // Fungsi untuk mengambil data mahasiswa berdasarkan NIM
    public function get_mahasiswa_by_nim($nim) {
        return $this->db->get_where('mahasiswa', ['nim' => $nim])->row_array();
    }

    // Fungsi untuk menambah data mahasiswa
    public function insert_mahasiswa($data) {
        // $data adalah array asosiatif (kolom => nilai)
        return $this->db->insert('mahasiswa', $data);
    }

    // Fungsi untuk mengupdate data mahasiswa
    public function update_mahasiswa($nim, $data) {
        $this->db->where('nim', $nim);
        return $this->db->update('mahasiswa', $data);
    }

    // Fungsi untuk menghapus data mahasiswa
    public function delete_mahasiswa($nim) {
        $this->db->where('nim', $nim);
        return $this->db->delete('mahasiswa');
    }
}