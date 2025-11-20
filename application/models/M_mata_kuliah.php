<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_mata_kuliah extends CI_Model {

    public function get_all_mata_kuliah() {
        return $this->db->get('mata_kuliah')->result_array();
    }

    public function get_mata_kuliah_by_id($id_mata_kuliah) {
        return $this->db->get_where('mata_kuliah', ['id_mata_kuliah' => $id_mata_kuliah])->row_array();
    }

    public function insert_mata_kuliah($data) {
        return $this->db->insert('mata_kuliah', $data);
    }

    public function update_mata_kuliah($id_mata_kuliah, $data) {
        $this->db->where('id_mata_kuliah', $id_mata_kuliah);
        return $this->db->update('mata_kuliah', $data);
    }

    public function delete_mata_kuliah($id_mata_kuliah) {
        $this->db->where('id_mata_kuliah', $id_mata_kuliah);
        return $this->db->delete('mata_kuliah');
    }
}