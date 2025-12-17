<div class="card" style="padding:20px;">
  <h2 style="margin-bottom:15px;">Draft Laporan Kerja Sama</h2>
  <div style="margin-bottom:15px;">
    <a href="<?= site_url('kerjasama/export') ?>" class="btn btn-danger">
      <i class="fas fa-file-pdf"></i> Export PDF
    </a>
    <a href="<?= site_url('kerjasama') ?>" class="btn btn-secondary">Kembali</a>
  </div>
  <table border="1" width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; font-size:14px;">
    <thead style="background:#f7e600;">
      <tr>
        <th>No</th>
        <th>No Surat</th>
        <th>Judul</th>
        <th>Mitra</th>
        <th>Jenis</th>
        <th>Pihak 1</th>
        <th>Pihak 2</th>
        <th>Tgl Mulai</th>
        <th>Tgl Selesai</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; foreach ($kerjasama as $k): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $k->no_surat; ?></td>
          <td><?= $k->judul; ?></td>
          <td><?= $k->nama_mitra; ?></td>
          <td><?= ucwords(str_replace('_', ' ', $k->jenis)); ?></td>
          <td><?= $k->pihak1; ?></td>
          <td><?= $k->pihak2; ?></td>
          <td><?= $k->tanggal_mulai; ?></td>
          <td><?= $k->tanggal_selesai; ?></td>
          <td>
            <?php if ($k->status == "Aktif"): ?>
              <span style="color:green;font-weight:bold;">Aktif</span>
            <?php elseif ($k->status == "Ditolak"): ?>
              <span style="color:red;font-weight:bold;">Ditolak</span>
            <?php elseif ($k->status == "Nonaktif"): ?>
              <span style="color:#b40000;font-weight:bold;">Nonaktif</span>
            <?php else: ?>
              <span style="color:blue;font-weight:bold;">Menunggu Verifikasi</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
