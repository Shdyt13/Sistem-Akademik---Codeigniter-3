<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_ruangan extends CI_Model {

    // Primary key-nya 'id_ruangan' 
    
    public function get_all_ruangan() {
        return $this->db->get('ruangan')->result_array();
    }

    public function get_ruangan_by_id($id_ruangan) {
        return $this->db->get_where('ruangan', ['id_ruangan' => $id_ruangan])->row_array();
    }

    public function insert_ruangan($data) {
        return $this->db->insert('ruangan', $data);
    }

    public function update_ruangan($id_ruangan, $data) {
        $this->db->where('id_ruangan', $id_ruangan);
        return $this->db->update('ruangan', $data);
    }

    public function delete_ruangan($id_ruangan) {
        $this->db->where('id_ruangan', $id_ruangan);
        return $this->db->delete('ruangan');
    }
}