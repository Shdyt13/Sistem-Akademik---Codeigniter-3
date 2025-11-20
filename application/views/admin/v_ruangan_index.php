<div class="content-card">
    <h1>Kelola Data Ruangan</h1>

    <a href="<?php echo base_url('admin/ruangan_tambah'); ?>" class="btn btn-add" style="margin-bottom: 15px; display: inline-block;">Tambah Ruangan</a>

    <?php if($this->session->flashdata('success')): ?>
        <div class="success">
            <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID Ruangan</th>
                    <th>Nama Ruangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ruangan as $rng): ?>
                <tr>
                    <td><?php echo $rng['id_ruangan']; ?></td>
                    <td><?php echo $rng['nama_ruangan']; ?></td>
                    <td>
                        <a href="<?php echo base_url('admin/ruangan_edit/' . $rng['id_ruangan']); ?>" class="btn btn-edit">Edit</a>
                        <a href="<?php echo base_url('admin/ruangan_hapus/' . $rng['id_ruangan']); ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>