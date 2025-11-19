<div class="content-card">
    <h1><?php echo $judul; ?></h1>

    <?php echo form_open($form_action); ?>
        
        <?php if(isset($jadwal['id'])): ?>
            <input type="hidden" name="id" value="<?php echo $jadwal['id']; ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nama_kelas">Nama Kelas</label>
            <input type="text" name="nama_kelas" id="nama_kelas" value="<?php echo set_value('nama_kelas', (isset($jadwal['nama_kelas']) ? $jadwal['nama_kelas'] : '')); ?>" required>
        </div>

        <div class="form-group">
            <label for="id_mata_kuliah">Mata Kuliah</label>
            <select name="id_mata_kuliah" id="id_mata_kuliah" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                <?php foreach ($mata_kuliah_list as $mk): ?>
                    <option value="<?php echo $mk['id_mata_kuliah']; ?>" 
                        <?php echo (isset($jadwal['id_mata_kuliah']) && $jadwal['id_mata_kuliah'] == $mk['id_mata_kuliah']) ? 'selected' : ''; ?>>
                        <?php echo $mk['nama_mata_kuliah']; ?> (<?php echo $mk['sks']; ?> SKS)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="nidn">Dosen</label>
            <select name="nidn" id="nidn" required>
                <option value="">-- Pilih Dosen --</option>
                <?php foreach ($dosen_list as $dsn): ?>
                    <option value="<?php echo $dsn['nidn']; ?>"
                        <?php echo (isset($jadwal['nidn']) && $jadwal['nidn'] == $dsn['nidn']) ? 'selected' : ''; ?>>
                        <?php echo $dsn['nama']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="id_ruangan">Ruangan</label>
            <select name="id_ruangan" id="id_ruangan" required>
                <option value="">-- Pilih Ruangan --</option>
                <?php foreach ($ruangan_list as $rng): ?>
                    <option value="<?php echo $rng['id_ruangan']; ?>"
                        <?php echo (isset($jadwal['id_ruangan']) && $jadwal['id_ruangan'] == $rng['id_ruangan']) ? 'selected' : ''; ?>>
                        <?php echo $rng['nama_ruangan']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="hari">Hari</label>
            <input type="text" name="hari" id="hari" value="<?php echo set_value('hari', (isset($jadwal['hari']) ? $jadwal['hari'] : '')); ?>" required>
        </div>

        <div class="form-group">
            <label for="jam">Jam (HH:MM)</label>
            <input type="time" name="jam" id="jam" value="<?php echo set_value('jam', (isset($jadwal['jam']) ? $jadwal['jam'] : '')); ?>" required>
        </div>

        <button type="submit" class="btn btn-save">Simpan</button>
        <a href="<?php echo base_url('admin/jadwal'); ?>" class="btn btn-back" style="margin-left: 10px;">Batal</a>

    <?php echo form_close(); ?>
    
</div>