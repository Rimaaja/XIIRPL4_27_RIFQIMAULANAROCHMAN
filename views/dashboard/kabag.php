<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Kerja Sama Kepala Bagian</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", sans-serif;
      background: #f4f6f9;
      color: #333;
    }
    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: 220px;
      height: 100%;
      background: #a11224;
      padding-top: 20px;
      box-shadow: 2px 0 8px rgba(0, 0, 0, 0.2);
    }
    .sidebar h2 {
      text-align: center;
      color: #ecf0f1;
      margin-bottom: 30px;
      font-size: 22px;
    }
    .sidebar ul {
      list-style: none;
      padding: 0;
    }
    .sidebar ul li a {
      display: block;
      color: #ecf0f1;
      padding: 12px 20px;
      text-decoration: none;
      margin: 6px 0;
      transition: all .3s;
      border-radius: 6px;
    }
    .sidebar ul li a:hover,
    .sidebar ul li.active a {
      background: #c11a16;
      transform: translateX(5px);
    }
    .main-content {
      margin-left: 220px;
      padding: 20px;
    }
    nav {
      background: #a11224;
      padding: 15px;
      color: #fff;
      border-radius: 10px;
      margin-bottom: 20px;
      text-align: center;
    }
    nav h1 {
      margin: 0;
      font-size: 24px;
    }
    section h2 {
      margin-top: 10px;
      font-size: 18px;
      color: #a11224;
    }
    .cards {
      display: flex;
      gap: 15px;
      margin: 15px 0 30px;
    }
    .card {
      background: #fff;
      flex: 1;
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, .1);
    }
    .card h3 {
      margin: 0;
      font-size: 22px;
      color: #2c3e50;
    }
    .card p {
      margin: 0;
      font-size: 13px;
      color: #555;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
    }
    table thead {
      background: #a11224;
      color: #fff;
    }
    table th,
    table td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    .table-wrapper {
      overflow: auto;
      max-height: 420px;
      border-radius: 8px;
    }
    .no-data {
      color: #666;
      font-style: italic;
    }
    table tbody tr:nth-child(even) {
      background: #efeaeaff;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="logo" style="text-align:center; margin-bottom:15px;">
      <img src="<?= base_url('uploads/teamworkbg.png') ?>" alt="Logo"
        style="width:200px; height:auto; margin-bottom:10px;">
    </div>
    <ul>
      <li class="active"><a href="<?= site_url('dashboard') ?>"><i class="fas fa-home"></i> Beranda</a></li>
      <li><a href="<?= site_url('kerjasama') ?>"><i class="fas fa-handshake"></i> Kerja Sama</a></li>
      <li><a href="<?= site_url('mitra') ?>"><i class="fas fa-building"></i> Mitra</a></li>
      <li><a href="<?= site_url('laporan') ?>"><i class="fas fa-chart-bar"></i> Laporan</a></li>
      <li><a href="<?= site_url('auth/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>
  <div class="main-content">
    <nav>
      <h1>Beranda</h1>
    </nav>
    <section class="content">
      <h2>Ringkasan</h2>
      <div class="cards">
        <div class="card">
          <i class="fas fa-file-alt fa-2x" style="color:#2980b9;"></i>
          <div>
            <h3><?= isset($totalKerjasama) ? (int) $totalKerjasama : 0; ?></h3>
            <p>Total Kerja Sama</p>
          </div>
        </div>
        <div class="card">
          <i class="fas fa-building fa-2x" style="color:#27ae60;"></i>
          <div>
            <h3><?= isset($totalMitra) ? (int) $totalMitra : 0; ?></h3>
            <p>Total Mitra</p>
          </div>
        </div>
      </div>
      <h2>Notifikasi — Kerja Sama Akan Berakhir (30 hari)</h2>
      <?php if (!empty($notifQuery)): ?>
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>No Surat</th>
                <th>Judul</th>
                <th>Mitra</th>
                <th>Tanggal Berakhir</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($notifQuery as $n): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($n->no_surat ?? '-', ENT_QUOTES) ?></td>
                  <td><?= htmlspecialchars($n->judul ?? '-', ENT_QUOTES) ?></td>
                  <td><?= htmlspecialchars($n->nama_mitra ?? '-', ENT_QUOTES) ?></td>
                  <td><?= htmlspecialchars($n->tanggal_selesai ?? '-', ENT_QUOTES) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p class="no-data"><em>Tidak ada kerja sama yang akan berakhir dalam 30 hari ke depan.</em></p>
      <?php endif; ?>
    </section>
  </div>
</body>
</html>