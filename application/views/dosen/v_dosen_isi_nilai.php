<div class="content-card">
    <h1>Input Nilai: <?php echo $jadwal_info['nama_mata_kuliah']; ?> (Kelas <?php echo $jadwal_info['nama_kelas']; ?>)</h1>

    <a href="<?php echo base_url('dosen/jadwal'); ?>" class="btn btn-back" style="margin-bottom: 20px;">Kembali ke Jadwal</a>

    <?php if($this->session->flashdata('success')): ?>
        <div class="success" style="margin-top: 20px;">
            <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php echo form_open('dosen/simpan_nilai_aksi'); ?>
    
    <input type="hidden" name="id_jadwal" value="<?php echo $jadwal_info['id']; ?>">

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Nilai Angka (0-100)</th>
                    <th>Nilai Huruf (A, B, C...)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswa_list)): ?>
                    <tr><td colspan="4">Belum ada mahasiswa yang mengambil kelas ini.</td></tr>
                <?php else: ?>
                    <?php foreach ($mahasiswa_list as $mhs): ?>
                    <tr>
                        <td><?php echo $mhs['nim']; ?></td>
                        <td><?php echo $mhs['nama']; ?></td>
                        <td class="form-group" style="padding: 5px;">
                            <input type="hidden" name="id_rencana_studi[]" value="<?php echo $mhs['id_rencana_studi']; ?>">
                            <input type="number" name="nilai_angka[]" value="<?php echo $mhs['nilai_angka']; ?>" placeholder="0-100" style="margin-bottom: 0;">
                        </td>
                        <td class="form-group" style="padding: 5px;">
                            <input type="text" name="nilai_huruf[]" value="<?php echo $mhs['nilai_huruf']; ?>" placeholder="Contoh: A, B+, C" style="text-transform:uppercase; margin-bottom: 0;">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if (!empty($mahasiswa_list)): ?>
        <button type="submit" class="btn btn-save" style="margin-top: 15px;">Simpan Semua Perubahan Nilai</button>
    <?php endif; ?>

    <?php echo form_close(); ?>

</div>