<?php
// 1. Memuat Header
// $judul akan otomatis tersedia di v_header.php
$this->load->view('layout/v_header');

// 2. Memuat Sidebar
// $active_menu akan otomatis tersedia di v_sidebar.php
$this->load->view('layout/v_sidebar');

// 3. Memuat Konten Utama (Dinamis)
// $konten_view adalah nama file, dan $mahasiswa (contohnya) akan otomatis tersedia
$this->load->view($konten_view);

// 4. Memuat Footer
$this->load->view('layout/v_footer');
?>