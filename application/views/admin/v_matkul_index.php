<div class="content-card">
    <h1>Kelola Data Mata Kuliah</h1>

    <a href="<?php echo base_url('admin/mata_kuliah_tambah'); ?>" class="btn btn-add" style="margin-bottom: 15px; display: inline-block;">Tambah Mata Kuliah</a>

    <?php if($this->session->flashdata('success')): ?>
        <div class="success">
            <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mata_kuliah as $mk): ?>
                <tr>
                    <td><?php echo $mk['kode_mata_kuliah']; ?></td>
                    <td><?php echo $mk['nama_mata_kuliah']; ?></td>
                    <td><?php echo $mk['sks']; ?></td>
                    <td>
                        <a href="<?php echo base_url('admin/mata_kuliah_edit/' . $mk['id_mata_kuliah']); ?>" class="btn btn-edit">Edit</a>
                        <a href="<?php echo base_url('admin/mata_kuliah_hapus/' . $mk['id_mata_kuliah']); ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>