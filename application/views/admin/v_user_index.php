<h1>Kelola Data User (Akun Login)</h1>

<a href="<?php echo base_url('admin/user_tambah'); ?>" class="btn btn-add" style="margin-bottom: 15px; display: inline-block;">Tambah User</a>

<?php if($this->session->flashdata('success')): ?>
    <div class="success">
        <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>ID User</th>
            <th>Nama User</th>
            <th>Username</th>
            <th>Role</th>
            <th>Kode Peran (NIM/NIDN)</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo $user['id_user']; ?></td>
            <td><?php echo $user['nama_user']; ?></td>
            <td><?php echo $user['username']; ?></td>
            <td><?php echo $user['role']; ?></td>
            <td><?php echo $user['kode_peran']; ?></td>
            <td>
                <a href="<?php echo base_url('admin/user_edit/' . $user['id_user']); ?>" class="btn btn-edit">Edit</a>
                <a href="<?php echo base_url('admin/user_hapus/' . $user['id_user']); ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus user ini?');">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>