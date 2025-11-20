<div class="content-card">
    
    <h1>Kelola Data Mahasiswa</h1>

    <a href="<?php echo base_url('admin/mahasiswa_tambah'); ?>" class="btn btn-add" style="margin-bottom: 15px; display: inline-block;">Tambah Mahasiswa</a>

    <?php if($this->session->flashdata('success')): ?>
        <div class="success">
            <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mahasiswa as $mhs): ?>
                <tr>
                    <td><?php echo $mhs['nim']; ?></td>
                    <td><?php echo $mhs['nama']; ?></td>
                    <td>
                        <a href="<?php echo base_url('admin/mahasiswa_edit/' . $mhs['nim']); ?>" class="btn btn-edit">Edit</a>
                        <a href="<?php echo base_url('admin/mahasiswa_hapus/' . $mhs['nim']); ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
</div>
