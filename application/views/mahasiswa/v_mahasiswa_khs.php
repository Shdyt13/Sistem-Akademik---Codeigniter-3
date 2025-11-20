<div class="content-card">
    <h1>Kartu Hasil Studi (KHS)</h1>
    <p>Nama: <strong><?php echo $this->session->userdata('nama_user'); ?></strong> (NIM: <?php echo $this->session->userdata('kode_peran'); ?>)</p>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Nilai Huruf</th>
                    <th>Nilai Mutu</th>
                    <th>Mutu x SKS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($khs)): ?>
                    <tr><td colspan="6">Belum ada nilai yang tersedia.</td></tr>
                <?php else: ?>
                    <?php foreach ($khs as $row): ?>
                    <tr>
                        <td><?php echo $row['kode_mata_kuliah']; ?></td>
                        <td><?php echo $row['nama_mata_kuliah']; ?></td>
                        <td><?php echo $row['sks']; ?></td>
                        <td><?php echo $row['nilai_huruf']; ?></td>
                        <td><?php echo number_format($row['nilai_mutu'], 2); ?></td>
                        <td><?php echo number_format($row['mutu_x_sks'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="content-card" style="margin-top: 20px; background: #f4f7fa; width: 40%;">
        <h3 style="margin-top: 0;">Rangkuman IPK</h3>
        <p>
            <strong>Total SKS Diambil:</strong> <?php echo $total_sks; ?>
        </p>
        <p style="font-size: 1.2rem;">
            <strong>IPK (Indeks Prestasi Kumulatif):</strong> 
            <strong><?php echo number_format($ipk, 2); ?></strong> 
        </p>
    </div>
</div>