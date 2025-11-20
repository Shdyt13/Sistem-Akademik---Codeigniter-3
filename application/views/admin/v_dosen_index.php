<h1>Kelola Data Dosen</h1>

<a href="<?php echo base_url('admin/dosen_tambah'); ?>" class="btn btn-add" style="margin-bottom: 15px; display: inline-block;">Tambah Dosen</a>

<?php if($this->session->flashdata('success')): ?>
    <div class="success">
        <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>NIDN</th>
            <th>Nama Dosen</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($dosen as $dsn): ?>
        <tr>
            <td><?php echo $dsn['nidn']; ?></td>
            <td><?php echo $dsn['nama']; ?></td>
            <td>
                <a href="<?php echo base_url('admin/dosen_edit/' . $dsn['nidn']); ?>" class="btn btn-edit">Edit</a>
                <a href="<?php echo base_url('admin/dosen_hapus/' . $dsn['nidn']); ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>