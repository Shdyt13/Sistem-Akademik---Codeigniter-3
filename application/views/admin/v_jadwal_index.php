<div class="content-card">
    <h1>Kelola Data Jadwal</h1>

    <a href="<?php echo base_url('admin/jadwal_tambah'); ?>" class="btn btn-add" style="margin-bottom: 15px; display: inline-block;">Tambah Jadwal</a>

    <?php if($this->session->flashdata('success')): ?>
        <div class="success">
            <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama Kelas</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen Pengampu</th>
                    <th>Ruangan</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jadwal as $jdw): ?>
                <tr>
                    <td><?php echo $jdw['nama_kelas']; ?></td>
                    <td><?php echo $jdw['nama_mata_kuliah']; ?></td>
                    <td><?php echo $jdw['sks']; ?></td>
                    <td><?php echo $jdw['nama_dosen']; ?></td>
                    <td><?php echo $jdw['nama_ruangan']; ?></td>
                    <td><?php echo $jdw['hari']; ?></td>
                    <td><?php echo $jdw['jam']; ?></td>
                    <td>
                        <a href="<?php echo base_url('admin/jadwal_edit/' . $jdw['id']); ?>" class="btn btn-edit">Edit</a>
                        <a href="<?php echo base_url('admin/jadwal_hapus/' . $jdw['id']); ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
</div>