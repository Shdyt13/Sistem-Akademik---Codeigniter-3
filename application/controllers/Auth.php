<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // $this->load->model('M_auth'); 
    }

    public function index() {
        // Jika user sudah login, redirect ke dashboardnya
        if ($this->session->userdata('role')) {
            $this->redirect_user();
        }
        $this->load->view('v_login');
    }

    public function login_action() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // 1. Cek user di database
        $user = $this->db->get_where('user', ['username' => $username])->row_array(); 

        // 2. Jika user ada
        if ($user) {
            // 3. Cek password
            if (password_verify($password, $user['password'])) {    
                
                // 4. Buat session
                $data_session = [
                    'id_user'   => $user['id_user'],
                    'username'  => $user['username'],
                    'nama_user' => $user['nama_user'],
                    'role'      => $user['role'],
                    'kode_peran'=> $user['kode_peran']
                ];
                $this->session->set_userdata($data_session);

                // 5. Redirect ke dashboard sesuai role
                $this->redirect_user();

            } else {
                // Password salah
                $this->session->set_flashdata('error', 'Password salah!');
                redirect('auth');
            }
        } else {
            // User tidak ditemukan
            $this->session->set_flashdata('error', 'Username tidak ditemukan!');
            redirect('auth');
        }
    }

    private function redirect_user() {
        $role = $this->session->userdata('role');
        if ($role == 'admin') {
            redirect('admin');
        } elseif ($role == 'mahasiswa') {
            redirect('mahasiswa');
        } elseif ($role == 'dosen') {
            redirect('dosen');
        } else {
            // Jika ada role lain yang tidak dikenal
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}