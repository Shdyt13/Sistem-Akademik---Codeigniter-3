<div class="sidebar">
    <div class="sidebar-header">
        <h2>Sistem Akademik</h2>
        <span>Role: <?php echo ucfirst($this->session->userdata('role')); ?></span>
    </div>

    <div class="sidebar-nav">
        <ul>
            <?php $role = $this->session->userdata('role'); ?>

            <?php if ($role == 'admin'): ?>
                <li><a href="<?php echo base_url('admin/mahasiswa'); ?>" 
                     class="<?php echo ($active_menu == 'mahasiswa') ? 'active' : ''; ?>">Mahasiswa</a></li>
                <li><a href="<?php echo base_url('admin/dosen'); ?>"
                     class="<?php echo ($active_menu == 'dosen') ? 'active' : ''; ?>">Dosen</a></li>
                <li><a href="<?php echo base_url('admin/ruangan'); ?>"
                     class="<?php echo ($active_menu == 'ruangan') ? 'active' : ''; ?>">Ruangan</a></li>
                <li><a href="<?php echo base_url('admin/mata_kuliah'); ?>"
                     class="<?php echo ($active_menu == 'mata_kuliah') ? 'active' : ''; ?>">Mata Kuliah</a></li>
                <li><a href="<?php echo base_url('admin/jadwal'); ?>"
                     class="<?php echo ($active_menu == 'jadwal') ? 'active' : ''; ?>">Jadwal</a></li>
                <li><a href="<?php echo base_url('admin/user'); ?>"
                     class="<?php echo ($active_menu == 'user') ? 'active' : ''; ?>">Manajemen User</a></li>

            <?php elseif ($role == 'mahasiswa'): ?>
                <li><a href="<?php echo base_url('mahasiswa/krs'); ?>"
                     class="<?php echo ($active_menu == 'krs') ? 'active' : ''; ?>">Rencana Studi (KRS)</a></li>
                <li><a href="<?php echo base_url('mahasiswa/khs'); ?>"
                     class="<?php echo ($active_menu == 'khs') ? 'active' : ''; ?>">Hasil Studi (KHS)</a></li>

            <?php elseif ($role == 'dosen'): ?>
                <li><a href="<?php echo base_url('dosen/jadwal'); ?>"
                     class="<?php echo ($active_menu == 'jadwal_dosen') ? 'active' : ''; ?>">Jadwal Mengajar</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <div class="sidebar-footer">
        <a href="<?php echo base_url('auth/logout'); ?>" class="logout-btn">Logout</a>
    </div>
</div>

<div class="content">