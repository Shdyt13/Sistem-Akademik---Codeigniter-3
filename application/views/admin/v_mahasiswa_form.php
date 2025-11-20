<div class="content-card">
    <h1><?php echo $judul; ?></h1>

    <?php echo form_open($form_action); ?>

        <div class="form-group">
            <label for="nim">NIM</label>
            <input type="text" name="nim" id="nim" value="<?php echo set_value('nim', (isset($mahasiswa['nim']) ? $mahasiswa['nim'] : '')); ?>" <?php echo isset($mahasiswa['nim']) ? 'readonly' : ''; ?>>
            <?php echo form_error('nim', '<div style="color: red; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
        </div>

        <div class="form-group">
            <label for="nama">Nama Mahasiswa</label>
            <input type="text" name="nama" id="nama" value="<?php echo set_value('nama', (isset($mahasiswa['nama']) ? $mahasiswa['nama'] : '')); ?>" required>
            <?php echo form_error('nama', '<div style="color: red; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
        </div>

        <button type="submit" class="btn btn-save">Simpan</button>
        <a href="<?php echo base_url('admin/mahasiswa'); ?>" class="btn btn-back" style="margin-left: 10px;">Batal</a>

    <?php echo form_close(); ?>
    
</div> 