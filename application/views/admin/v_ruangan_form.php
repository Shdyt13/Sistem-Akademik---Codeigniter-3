<div class="content-card">
    <h1><?php echo $judul; ?></h1>

    <?php echo form_open($form_action); ?>
        
        <?php if(isset($ruangan['id_ruangan'])): ?>
            <input type="hidden" name="id_ruangan" value="<?php echo $ruangan['id_ruangan']; ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nama_ruangan">Nama Ruangan</label>
            <input type="text" name="nama_ruangan" id="nama_ruangan" value="<?php echo set_value('nama_ruangan', (isset($ruangan['nama_ruangan']) ? $ruangan['nama_ruangan'] : '')); ?>" required>
            </div>

        <button type="submit" class="btn btn-save">Simpan</button>
        <a href="<?php echo base_url('admin/ruangan'); ?>" class="btn btn-back" style="margin-left: 10px;">Batal</a>

    <?php echo form_close(); ?>
    
</div>