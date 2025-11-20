<h1><?php echo $judul; ?></h1>

<div class="container-form">
    <?php echo form_open($form_action); ?>
        
        <div class="form-group">
            <label for="nama_user">Nama User</label>
            <input type="text" name="nama_user" id="nama_user" value="<?php echo set_value('nama_user', (isset($user['nama_user']) ? $user['nama_user'] : '')); ?>">
            <?php echo form_error('nama_user', '<div style="color: red; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" value="<?php echo set_value('username', (isset($user['username']) ? $user['username'] : '')); ?>">
            <?php echo form_error('username', '<div style="color: red; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" value="">
            
            <?php if(isset($user['id_user'])): // Jika ini form edit ?>
                <small style="color: blue;">*Kosongkan password jika tidak ingin mengubahnya.</small>
            <?php else: // Jika ini form tambah ?>
                <small style="color: red;">*Password wajib diisi untuk user baru.</small>
            <?php endif; ?>
            
            <?php echo form_error('password', '<div style="color: red; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
        </div>
        
        <div class="form-group">
            <label for="role">Role</label>
            <select name="role" id="role">
                <option value="">-- Pilih Role --</option>
                <option value="admin" <?php echo set_select('role', 'admin', (isset($user['role']) && $user['role'] == 'admin')); ?>>Admin</option>
                <option value="dosen" <?php echo set_select('role', 'dosen', (isset($user['role']) && $user['role'] == 'dosen')); ?>>Dosen</option>
                <option value="mahasiswa" <?php echo set_select('role', 'mahasiswa', (isset($user['role']) && $user['role'] == 'mahasiswa')); ?>>Mahasiswa</option>
            </select>
            <?php echo form_error('role', '<div style="color: red; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
        </div>

        <div class="form-group">
            <label for="kode_peran">Kode Peran (NIM/NIDN)</label>
            <input type="text" name="kode_peran" id="kode_peran" value="<?php echo set_value('kode_peran', (isset($user['kode_peran']) ? $user['kode_peran'] : '')); ?>">
            <small>*Wajib diisi NIM jika role Mahasiswa, atau NIDN jika role Dosen.</small>
            <?php echo form_error('kode_peran', '<div style="color: red; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
        </div>

        <button type="submit" class="btn btn-save">Simpan</button>
        <a href="<?php echo base_url('admin/user'); ?>" class="btn btn-back">Batal</a>

    <?php echo form_close(); ?>
</div>