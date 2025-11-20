<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Session Guard
        if ($this->session->userdata('role') != 'admin') {
            $this->session->set_flashdata('error', 'Anda bukan Admin!');
            redirect('auth');
        }
        
        // Load model M_mahasiswa
        $this->load->model('M_mahasiswa');
        $this->load->model('M_dosen');
        $this->load->model('M_ruangan');
        $this->load->model('M_mata_kuliah');
        $this->load->model('M_jadwal');
        $this->load->model('M_user');
    }

    public function index() {
        // Halaman dashboard default admin
        // Langsung arahkan ke halaman kelola mahasiswa
        redirect('admin/mahasiswa');
    }

    // FUNGSI UNTUK MAHASISWA (READ)
    public function mahasiswa() {
        // 1. Ambil data dari model
        $data['mahasiswa'] = $this->M_mahasiswa->get_all_mahasiswa();
        
        // 2. Siapkan data untuk layout
        $data['judul'] = 'Kelola Mahasiswa';
        $data['active_menu'] = 'mahasiswa'; // Untuk highlight sidebar
        $data['konten_view'] = 'admin/v_mahasiswa_index'; // File konten yang akan diload

        // 3. Load layout utama
        $this->load->view('layout/v_layout', $data);
    }

    // ========================================================
    //               FUNGSI UNTUK MAHASISWA (DELETE)
    // ========================================================

    public function mahasiswa_hapus($nim) {
        // Panggil fungsi delete di model
        $this->M_mahasiswa->delete_mahasiswa($nim);
        
        // Set pesan sukses
        $this->session->set_flashdata('success', 'Data mahasiswa berhasil dihapus.');
        
        // Redirect kembali ke halaman daftar mahasiswa
        redirect('admin/mahasiswa');
    }

    // FUNGSI UNTUK MAHASISWA (CREATE)

    // Menampilkan halaman form tambah
    public function mahasiswa_tambah() {
        // Siapkan data untuk layout
        $data['judul'] = 'Tambah Mahasiswa';
        $data['active_menu'] = 'mahasiswa'; // <-- INI KUNCINYA
        $data['konten_view'] = 'admin/v_mahasiswa_form';

        // Siapkan data untuk form
        $data['form_action'] = 'admin/mahasiswa_simpan';
        $data['mahasiswa'] = null; // 'null' menandakan ini form tambah

        // Load layout utama
        $this->load->view('layout/v_layout', $data);
    }

    public function mahasiswa_simpan() {
        // 1. Atur Aturan Validasi
        // Aturan untuk NIM: "required|is_unique[mahasiswa.nim]"
        // Artinya: Wajib diisi | Harus unik di tabel 'mahasiswa' kolom 'nim'
        $this->form_validation->set_rules('nim', 'NIM', 'required|is_unique[mahasiswa.nim]', [
            'required' => 'NIM tidak boleh kosong!',
            'is_unique' => 'NIM ini sudah terdaftar!'
        ]);
        
        // Aturan untuk Nama: "required"
        // Artinya: Wajib diisi
        $this->form_validation->set_rules('nama', 'Nama Mahasiswa', 'required', [
            'required' => 'Nama Mahasiswa tidak boleh kosong!'
        ]);

        // 2. Jalankan Validasi
        if ($this->form_validation->run() == FALSE) {
            // Jika validasi GAGAL:
            // Kembali ke halaman form tambah, tapi dengan pesan error.
            // Panggil ulang fungsi mahasiswa_tambah()
            $this->mahasiswa_tambah(); 
            
        } else {
            // Jika validasi BERHASIL:
            // Ambil data dari form POST
            $data = [
                'nim'  => $this->input->post('nim'),
                'nama' => $this->input->post('nama')
            ];

            // Panggil fungsi insert di model
            $this->M_mahasiswa->insert_mahasiswa($data);

            // Set pesan sukses
            $this->session->set_flashdata('success', 'Data mahasiswa berhasil ditambahkan.');

            // Redirect kembali ke halaman daftar mahasiswa
            redirect('admin/mahasiswa');
        }
    }

    // FUNGSI UNTUK MAHASISWA (UPDATE)

    // Menampilkan halaman form edit
    public function mahasiswa_edit($nim) {
        // Siapkan data untuk layout
        $data['judul'] = 'Edit Mahasiswa';
        $data['active_menu'] = 'mahasiswa'; 
        $data['konten_view'] = 'admin/v_mahasiswa_form';

        // Siapkan data untuk form
        $data['form_action'] = 'admin/mahasiswa_update/' . $nim;
        $data['mahasiswa'] = $this->M_mahasiswa->get_mahasiswa_by_nim($nim);

        // Load layout utama
        $this->load->view('layout/v_layout', $data);
    }

    // Mengupdate data di database
    public function mahasiswa_update($nim) {
        // Ambil data dari form POST
        $data = [
            'nama' => $this->input->post('nama')
        ];

        // Panggil fungsi update di model
        $this->M_mahasiswa->update_mahasiswa($nim, $data);

        // Set pesan sukses
        $this->session->set_flashdata('success', 'Data mahasiswa berhasil diupdate.');

        // Redirect kembali ke halaman daftar mahasiswa
        redirect('admin/mahasiswa');
    }

    // FUNGSI UNTUK DOSEN (READ)
    public function dosen() {
        // 1. Ambil data
        $data['dosen'] = $this->M_dosen->get_all_dosen();

        // 2. Siapkan data untuk layout
        $data['judul'] = 'Kelola Dosen';
        $data['active_menu'] = 'dosen'; // Untuk highlight sidebar
        $data['konten_view'] = 'admin/v_dosen_index'; // File konten

        // 3. Load layout utama
        $this->load->view('layout/v_layout', $data);
    }

    // FUNGSI UNTUK DOSEN (CREATE)
    public function dosen_tambah() {
        $data['judul'] = 'Tambah Dosen';
        $data['active_menu'] = 'dosen'; 
        $data['konten_view'] = 'admin/v_dosen_form';
        
        $data['form_action'] = 'admin/dosen_simpan';
        $data['dosen'] = null;
        
        $this->load->view('layout/v_layout', $data);
    }

    public function dosen_simpan() {
        $data = [
            'nidn' => $this->input->post('nidn'),
            'nama' => $this->input->post('nama')
        ];
        $this->M_dosen->insert_dosen($data);
        $this->session->set_flashdata('success', 'Data dosen berhasil ditambahkan.');
        redirect('admin/dosen');
    }

    // FUNGSI UNTUK DOSEN (UPDATE)
    public function dosen_edit($nidn) {
        $data['judul'] = 'Edit Dosen';
        $data['active_menu'] = 'dosen'; // <-- Kunci perbaikan
        $data['konten_view'] = 'admin/v_dosen_form';
        
        $data['form_action'] = 'admin/dosen_update/' . $nidn;
        $data['dosen'] = $this->M_dosen->get_dosen_by_nidn($nidn);
        
        $this->load->view('layout/v_layout', $data);
    }

    public function dosen_update($nidn) {
        $data = [
            'nama' => $this->input->post('nama')
        ];
        $this->M_dosen->update_dosen($nidn, $data);
        $this->session->set_flashdata('success', 'Data dosen berhasil diupdate.');
        redirect('admin/dosen');
    }

    // FUNGSI UNTUK DOSEN (DELETE)
    public function dosen_hapus($nidn) {
        $this->M_dosen->delete_dosen($nidn);
        $this->session->set_flashdata('success', 'Data dosen berhasil dihapus.');
        redirect('admin/dosen');
    }

    // FUNGSI UNTUK RUANGAN
    public function ruangan() {
        $data['ruangan'] = $this->M_ruangan->get_all_ruangan();

        // Data untuk layout
        $data['judul'] = 'Kelola Ruangan';
        $data['active_menu'] = 'ruangan'; // Untuk highlight sidebar
        $data['konten_view'] = 'admin/v_ruangan_index'; // File konten

        // Load layout utama
        $this->load->view('layout/v_layout', $data);
    }

    public function ruangan_tambah() {
        $data['judul'] = 'Tambah Ruangan';
        $data['active_menu'] = 'ruangan';
        $data['konten_view'] = 'admin/v_ruangan_form';
        
        $data['form_action'] = 'admin/ruangan_simpan';
        $data['ruangan'] = null;
        
        $this->load->view('layout/v_layout', $data);
    }

    public function ruangan_simpan() {
        $data = [
            'nama_ruangan' => $this->input->post('nama_ruangan')
        ];
        $this->M_ruangan->insert_ruangan($data);
        $this->session->set_flashdata('success', 'Data ruangan berhasil ditambahkan.');
        redirect('admin/ruangan');
    }

    public function ruangan_edit($id_ruangan) {
        $data['judul'] = 'Edit Ruangan';
        $data['active_menu'] = 'ruangan'; 
        $data['konten_view'] = 'admin/v_ruangan_form';
        
        $data['form_action'] = 'admin/ruangan_update/' . $id_ruangan;
        $data['ruangan'] = $this->M_ruangan->get_ruangan_by_id($id_ruangan);
        
        $this->load->view('layout/v_layout', $data);
    }

    public function ruangan_update($id_ruangan) {
        $data = [
            'nama_ruangan' => $this->input->post('nama_ruangan')
        ];
        // id_ruangan didapat dari parameter URL
        $this->M_ruangan->update_ruangan($id_ruangan, $data);
        $this->session->set_flashdata('success', 'Data ruangan berhasil diupdate.');
        redirect('admin/ruangan');
    }

    public function ruangan_hapus($id_ruangan) {
        $this->M_ruangan->delete_ruangan($id_ruangan);
        $this->session->set_flashdata('success', 'Data ruangan berhasil dihapus.');
        redirect('admin/ruangan');
    }

    // FUNGSI UNTUK MATA KULIAH  
    public function mata_kuliah() {
        $data['mata_kuliah'] = $this->M_mata_kuliah->get_all_mata_kuliah();

        // Data untuk layout
        $data['judul'] = 'Kelola Mata Kuliah';
        $data['active_menu'] = 'mata_kuliah'; // Untuk highlight sidebar
        $data['konten_view'] = 'admin/v_matkul_index'; // File konten

        // Load layout utama
        $this->load->view('layout/v_layout', $data);
    }

    public function mata_kuliah_tambah() {
        $data['judul'] = 'Tambah Mata Kuliah';
        $data['active_menu'] = 'mata_kuliah'; 
        $data['konten_view'] = 'admin/v_matkul_form';
        
        $data['form_action'] = 'admin/mata_kuliah_simpan';
        $data['mata_kuliah'] = null;
        
        $this->load->view('layout/v_layout', $data);
    }

    public function mata_kuliah_simpan() {
        $data = [
            'kode_mata_kuliah' => $this->input->post('kode_mata_kuliah'),
            'nama_mata_kuliah' => $this->input->post('nama_mata_kuliah'),
            'sks'              => $this->input->post('sks')
        ];
        $this->M_mata_kuliah->insert_mata_kuliah($data);
        $this->session->set_flashdata('success', 'Data mata kuliah berhasil ditambahkan.');
        redirect('admin/mata_kuliah');
    }

    public function mata_kuliah_edit($id_mata_kuliah) {
        $data['judul'] = 'Edit Mata Kuliah';
        $data['active_menu'] = 'mata_kuliah'; 
        $data['konten_view'] = 'admin/v_matkul_form';
        
        $data['form_action'] = 'admin/mata_kuliah_update/' . $id_mata_kuliah;
        $data['mata_kuliah'] = $this->M_mata_kuliah->get_mata_kuliah_by_id($id_mata_kuliah);
        
        $this->load->view('layout/v_layout', $data);
    }

    public function mata_kuliah_update($id_mata_kuliah) {
        $data = [
            'kode_mata_kuliah' => $this->input->post('kode_mata_kuliah'),
            'nama_mata_kuliah' => $this->input->post('nama_mata_kuliah'),
            'sks'              => $this->input->post('sks')
        ];
        $this->M_mata_kuliah->update_mata_kuliah($id_mata_kuliah, $data);
        $this->session->set_flashdata('success', 'Data mata kuliah berhasil diupdate.');
        redirect('admin/mata_kuliah');
    }

    public function mata_kuliah_hapus($id_mata_kuliah) {
        $this->M_mata_kuliah->delete_mata_kuliah($id_mata_kuliah);
        $this->session->set_flashdata('success', 'Data mata kuliah berhasil dihapus.');
        redirect('admin/mata_kuliah');
    }

    // ========================================================
    //               FUNGSI UNTUK JADWAL
    // ========================================================

    public function jadwal() {
        $data['jadwal'] = $this->M_jadwal->get_all_jadwal();

        // Data untuk layout
        $data['judul'] = 'Kelola Jadwal';
        $data['active_menu'] = 'jadwal'; // Untuk highlight sidebar
        $data['konten_view'] = 'admin/v_jadwal_index'; // File konten

        // Load layout utama
        $this->load->view('layout/v_layout', $data);
    }

    // Fungsi untuk menampilkan form tambah 
    public function jadwal_tambah() {
        $data['judul'] = 'Tambah Jadwal';
        $data['active_menu'] = 'jadwal'; 
        $data['konten_view'] = 'admin/v_jadwal_form';
        
        $data['form_action'] = 'admin/jadwal_simpan';
        $data['jadwal'] = null;

        // Ambil data untuk dropdown dari model lain
        $data['mata_kuliah_list'] = $this->M_mata_kuliah->get_all_mata_kuliah();
        $data['dosen_list'] = $this->M_dosen->get_all_dosen();
        $data['ruangan_list'] = $this->M_ruangan->get_all_ruangan();

        $this->load->view('layout/v_layout', $data);
    }

    // Fungsi untuk menyimpan data baru
    public function jadwal_simpan() {
        $data = [
            'nama_kelas'     => $this->input->post('nama_kelas'),
            'id_mata_kuliah' => $this->input->post('id_mata_kuliah'),
            'id_ruangan'     => $this->input->post('id_ruangan'),
            'nidn'           => $this->input->post('nidn'),
            'hari'           => $this->input->post('hari'),
            'jam'            => $this->input->post('jam')
        ];
        $this->M_jadwal->insert_jadwal($data);
        $this->session->set_flashdata('success', 'Data jadwal berhasil ditambahkan.');
        redirect('admin/jadwal');
    }

    // Fungsi untuk menampilkan form edit
    public function jadwal_edit($id) {
        $data['judul'] = 'Edit Jadwal';
        $data['active_menu'] = 'jadwal'; 
        $data['konten_view'] = 'admin/v_jadwal_form';
        
        $data['form_action'] = 'admin/jadwal_update/' . $id;
        $data['jadwal'] = $this->M_jadwal->get_jadwal_by_id($id);
        
        // Ambil data untuk dropdown
        $data['mata_kuliah_list'] = $this->M_mata_kuliah->get_all_mata_kuliah();
        $data['dosen_list'] = $this->M_dosen->get_all_dosen();
        $data['ruangan_list'] = $this->M_ruangan->get_all_ruangan();

        $this->load->view('layout/v_layout', $data);
    }

    // Fungsi untuk mengupdate data
    public function jadwal_update($id) {
        $data = [
            'nama_kelas'     => $this->input->post('nama_kelas'),
            'id_mata_kuliah' => $this->input->post('id_mata_kuliah'),
            'id_ruangan'     => $this->input->post('id_ruangan'),
            'nidn'           => $this->input->post('nidn'),
            'hari'           => $this->input->post('hari'),
            'jam'            => $this->input->post('jam')
        ];
        $this->M_jadwal->update_jadwal($id, $data);
        $this->session->set_flashdata('success', 'Data jadwal berhasil diupdate.');
        redirect('admin/jadwal');
    }

    public function jadwal_hapus($id) {
        $this->M_jadwal->delete_jadwal($id);
        $this->session->set_flashdata('success', 'Data jadwal berhasil dihapus.');
        redirect('admin/jadwal');
    }
   
    // FUNGSI UNTUK MANAJEMEN USER
    public function user() {
        $data['users'] = $this->M_user->get_all_users();
        
        $data['judul'] = 'Kelola User';
        $data['active_menu'] = 'user';
        $data['konten_view'] = 'admin/v_user_index';

        $this->load->view('layout/v_layout', $data);
    }

    public function user_tambah() {
        $data['judul'] = 'Tambah User Baru';
        $data['active_menu'] = 'user';
        $data['konten_view'] = 'admin/v_user_form';
        
        $data['form_action'] = 'admin/user_simpan';
        $data['user'] = null; // Form tambah

        $this->load->view('layout/v_layout', $data);
    }

    public function user_simpan() {
        $this->form_validation->set_rules('nama_user', 'Nama User', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[user.username]');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');
        $this->form_validation->set_rules('kode_peran', 'Kode Peran', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->user_tambah(); // Kembali ke form tambah jika gagal
        } else {
            $data = [
                'nama_user'  => $this->input->post('nama_user'),
                'username'   => $this->input->post('username'),
                'password'   => $this->input->post('password'),
                'role'       => $this->input->post('role'),
                'kode_peran' => $this->input->post('kode_peran')
            ];
            
            $this->M_user->insert_user($data);
            $this->session->set_flashdata('success', 'User baru berhasil ditambahkan.');
            redirect('admin/user');
        }
    }

    public function user_edit($id_user) {
        $data['judul'] = 'Edit User';
        $data['active_menu'] = 'user';
        $data['konten_view'] = 'admin/v_user_form';
        
        $data['form_action'] = 'admin/user_update/' . $id_user;
        $data['user'] = $this->M_user->get_user_by_id($id_user);

        $this->load->view('layout/v_layout', $data);
    }

    public function user_update($id_user) {
        $this->form_validation->set_rules('nama_user', 'Nama User', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[user.username.id_user.' . $id_user . ']');
        $this->form_validation->set_rules('role', 'Role', 'required');
        $this->form_validation->set_rules('kode_peran', 'Kode Peran', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->user_edit($id_user); // Kembali ke form edit jika gagal
        } else {
            $data = [
                'nama_user'  => $this->input->post('nama_user'),
                'username'   => $this->input->post('username'),
                'password'   => $this->input->post('password'),
                'role'       => $this->input->post('role'),
                'kode_peran' => $this->input->post('kode_peran')
            ];
            
            $this->M_user->update_user($id_user, $data);
            $this->session->set_flashdata('success', 'Data user berhasil diupdate.');
            redirect('admin/user');
        }
    }

    public function user_hapus($id_user) {
    
        if ($id_user == $this->session->userdata('id_user')) {
            $this->session->set_flashdata('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
            redirect('admin/user');
        }
        
        $this->M_user->delete_user($id_user);
        $this->session->set_flashdata('success', 'User berhasil dihapus.');
        redirect('admin/user');
    }

}
