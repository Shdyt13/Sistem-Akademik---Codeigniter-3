<div class="content-card">
    <h1><?php echo $judul; ?></h1>

    <?php echo form_open($form_action); ?>
        
        <?php if(isset($mata_kuliah['id_mata_kuliah'])): ?>
            <input type="hidden" name="id_mata_kuliah" value="<?php echo $mata_kuliah['id_mata_kuliah']; ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="kode_mata_kuliah">Kode Mata Kuliah</label>
            <input type="text" name="kode_mata_kuliah" id="kode_mata_kuliah" value="<?php echo set_value('kode_mata_kuliah', (isset($mata_kuliah['kode_mata_kuliah']) ? $mata_kuliah['kode_mata_kuliah'] : '')); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="nama_mata_kuliah">Nama Mata Kuliah</label>
            <input type="text" name="nama_mata_kuliah" id="nama_mata_kuliah" value="<?php echo set_value('nama_mata_kuliah', (isset($mata_kuliah['nama_mata_kuliah']) ? $mata_kuliah['nama_mata_kuliah'] : '')); ?>" required>
        </div>

        <div class="form-group">
            <label for="sks">SKS</label>
            <input type="number" name="sks" id="sks" value="<?php echo set_value('sks', (isset($mata_kuliah['sks']) ? $mata_kuliah['sks'] : '')); ?>" required>
        </div>

        <button type="submit" class="btn btn-save">Simpan</button>
        <a href="<?php echo base_url('admin/mata_kuliah'); ?>" class="btn btn-back" style="margin-left: 10px;">Batal</a>

    <?php echo form_close(); ?>
    
</div>