<div class="content-card">
    <h1><?php echo $judul; ?></h1>

    <?php echo form_open($form_action); ?>

        <div class="form-group">
            <label for="nidn">NIDN</label>
            <input type="text" name="nidn" id="nidn" value="<?php echo set_value('nidn', (isset($dosen['nidn']) ? $dosen['nidn'] : '')); ?>" <?php echo isset($dosen['nidn']) ? 'readonly' : ''; ?>>
            </div>

        <div class="form-group">
            <label for="nama">Nama Dosen</label>
            <input type="text" name="nama" id="nama" value="<?php echo set_value('nama', (isset($dosen['nama']) ? $dosen['nama'] : '')); ?>" required>
            </div>

        <button type="submit" class="btn btn-save">Simpan</button>
        <a href="<?php echo base_url('admin/dosen'); ?>" class="btn btn-back" style="margin-left: 10px;">Batal</a>

    <?php echo form_close(); ?>
    
</div>