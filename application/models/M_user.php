<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model {

    public function get_all_users() {
        return $this->db->get('user')->result_array();
    }

    public function get_user_by_id($id_user) {
        return $this->db->get_where('user', ['id_user' => $id_user])->row_array();
    }

    // Fungsi insert dengan password_hash()
    public function insert_user($data) {
        // Hash password sebelum disimpan
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->db->insert('user', $data);
    }

    // Fungsi update dengan logika password
    public function update_user($id_user, $data) {
        // Cek apakah ada password baru yang diinput
        if (!empty($data['password'])) {
            // Jika ada, hash password baru
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            // Jika tidak ada password baru, hapus 'password' dari array
            // agar tidak menimpa password lama dengan string kosong
            unset($data['password']);
        }
        
        $this->db->where('id_user', $id_user);
        return $this->db->update('user', $data);
    }

    public function delete_user($id_user) {
        $this->db->where('id_user', $id_user);
        return $this->db->delete('user');
    }
}