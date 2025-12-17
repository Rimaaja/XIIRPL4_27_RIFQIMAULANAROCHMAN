<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= isset($title) ? $title : "Dashboard" ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
      box-shadow: 2px 0 8px rgba(0, 0, 0, .2);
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
      transition: .3s;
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
    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
    }
    .btn-add {
      background: #27ae60;
      color: #fff;
    }
    .btn-warning {
      background: #f39c12;
      color: #fff;
    }
    .btn-danger {
      background: #e74c3c;
      color: #fff;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      margin-top: 20px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
    }
    table th,
    table td {
      padding: 10px;
      border-bottom: 1px solid #ddd;
    }
    table thead {
      background: #a11224;
      color: #fff;
    }
    .badge {
      padding: 5px 10px;
      border-radius: 6px;
      font-size: 12px;
    }
    .status-aktif {
      background: #27ae60;
      color: #fff;
    }
    .status-proses {
      background: #f1c40f;
      color: #fff;
    }
    .status-nonaktif {
      background: #e74c3c;
      color: #fff;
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
      <li class="<?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">
        <a href="<?= site_url('dashboard') ?>"><i class="fas fa-home"></i> Beranda</a>
      </li>
      <?php if ($this->session->userdata('role') === 'admin'): ?>>
         <li class="<?= ($this->uri->segment(1) == 'kerjasama') ? 'active' : '' ?>">
          <a href="<?= site_url('kerjasama') ?>"><i class="fas fa-handshake"></i> Kerja Sama</a>
        </li>
        <li class="<?= ($this->uri->segment(1) == 'pengguna') ? 'active' : '' ?>">
          <a href="<?= site_url('pengguna') ?>"><i class="fas fa-user-cog"></i> Pengguna</a>
        </li>
        <li>
          <a href="<?= site_url('auth/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </li>
      <?php elseif ($this->session->userdata('role') === 'staff'): ?>>
        <li class="<?= ($this->uri->segment(1) == 'kerjasama') ? 'active' : '' ?>">
          <a href="<?= site_url('kerjasama') ?>"><i class="fas fa-handshake"></i> Kerja Sama</a>
        </li>
        <li class="<?= ($this->uri->segment(1) == 'mitra') ? 'active' : '' ?>">
          <a href="<?= site_url('mitra') ?>"><i class="fas fa-building"></i> Mitra</a>
        </li>
        <li class="<?= ($this->uri->segment(1) == 'laporan') ? 'active' : '' ?>">
          <a href="<?= site_url('laporan') ?>"><i class="fas fa-chart-bar"></i> Laporan</a>
        </li>
        <li>
          <a href="<?= site_url('auth/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </li>
      <?php elseif ($this->session->userdata('role') === 'kabag'): ?>
        <li class="<?= ($this->uri->segment(1) == 'kerjasama') ? 'active' : '' ?>">
          <a href="<?= site_url('kerjasama') ?>"><i class="fas fa-handshake"></i> Kerja Sama</a>
        </li>
        <li class="<?= ($this->uri->segment(1) == 'mitra') ? 'active' : '' ?>">
          <a href="<?= site_url('mitra') ?>"><i class="fas fa-building"></i> Mitra</a>
        </li>
        <li class="<?= ($this->uri->segment(1) == 'laporan') ? 'active' : '' ?>">
          <a href="<?= site_url('laporan') ?>"><i class="fas fa-chart-bar"></i> Laporan</a>
        </li>
        <li>
          <a href="<?= site_url('auth/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </li>
      <?php endif; ?>
    </ul>
  </div>
  <div class="main-content">