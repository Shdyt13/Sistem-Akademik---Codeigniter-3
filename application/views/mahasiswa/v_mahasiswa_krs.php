<div class="content-card">
    <h1>Kartu Rencana Studi (KRS)</h1>
    <p>Nama: <strong><?php echo $this->session->userdata('nama_user'); ?></strong> (NIM: <?php echo $this->session->userdata('kode_peran'); ?>)</p>

    <?php if($this->session->flashdata('success')): ?>
        <div class="success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if($this->session->flashdata('error')): ?>
        <div class="error"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <h2>KRS Anda Saat Ini</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen</th>
                    <th>Status Nilai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($krs_mahasiswa)): ?>
                    <tr><td colspan="6">Anda belum mengambil mata kuliah.</td></tr>
                <?php else: ?>
                    <?php foreach ($krs_mahasiswa as $krs): ?>
                    <tr>
                        <td><?php echo $krs['nama_kelas']; ?></td>
                        <td><?php echo $krs['nama_mata_kuliah']; ?></td>
                        <td><?php echo $krs['sks']; ?></td>
                        <td><?php echo $krs['nama_dosen']; ?></td>
                        <td><?php echo $krs['nilai_huruf'] ? $krs['nilai_huruf'] : 'Belum Dinilai'; ?></td>
                        <td>
                            <a href="<?php echo base_url('mahasiswa/batal_kelas/' . $krs['id_rencana_studi']); ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin membatalkan mata kuliah ini?');">Batal</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h2 style="margin-top: 30px;">Daftar Jadwal Mata Kuliah Ditawarkan</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen</th>
                    <th>Ruangan</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jadwal_list as $jdw): ?>
                <tr>
                    <td><?php echo $jdw['nama_kelas']; ?></td>
                    <td><?php echo $jdw['nama_mata_kuliah']; ?></td>
                    <td><?php echo $jdw['sks']; ?></td>
                    <td><?php echo $jdw['nama_dosen']; ?></td>
                    <td><?php echo $jdw['nama_ruangan']; ?></td>
                    <td><?php echo $jdw['hari']; ?></td>
                    <td><?php echo $jdw['jam']; ?></td>
                    <td>
                        <?php if (in_array($jdw['id'], $jadwal_terambil)): ?>
                            <span class="btn btn-back" style="cursor: not-allowed; opacity: 0.7;">Sudah Diambil</span>
                        <?php else: ?>
                            <a href="<?php echo base_url('mahasiswa/ambil_kelas/' . $jdw['id']); ?>" class="btn btn-add">Ambil</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>