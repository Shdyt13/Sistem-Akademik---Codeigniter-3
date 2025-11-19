<div class="content-card">
    <h1>Jadwal Mengajar Anda</h1>
    <p>Selamat Datang, <strong><?php echo $this->session->userdata('nama_user'); ?></strong> (NIDN: <?php echo $this->session->userdata('kode_peran'); ?>)</p>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Ruangan</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($jadwal_mengajar)): ?>
                    <tr><td colspan="7">Anda tidak memiliki jadwal mengajar.</td></tr>
                <?php else: ?>
                    <?php foreach ($jadwal_mengajar as $jdw): ?>
                    <tr>
                        <td><?php echo $jdw['nama_kelas']; ?></td>
                        <td><?php echo $jdw['nama_mata_kuliah']; ?></td>
                        <td><?php echo $jdw['sks']; ?></td>
                        <td><?php echo $jdw['nama_ruangan']; ?></td>
                        <td><?php echo $jdw['hari']; ?></td>
                        <td><?php echo $jdw['jam']; ?></td>
                        <td>
                            <a href="<?php echo base_url('dosen/isi_nilai/' . $jdw['id']); ?>" class="btn btn-nilai">Isi Nilai</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>