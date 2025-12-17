<?php if ($this->session->flashdata('success')): ?>
  <div id="alertBox" style="background:#dff0d8;color:#3c763d;padding:10px;border-radius:6px;margin-bottom:10px;">
    <?= $this->session->flashdata('success') ?>
  </div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
  <div id="alertBox" style="background:#f2dede;color:#a94442;padding:10px;border-radius:6px;margin-bottom:10px;">
    <?= $this->session->flashdata('error') ?>
  </div>
<?php endif; ?>
<style>
  .status-badge {
    padding: 6px 12px;
    border-radius: 6px;
    color: white;
    font-weight: bold;
    display: inline-block;
    font-size: 13px;
  }
  .status-aktif {
    background: #27ae60;
  }
  .status-nonaktif {
    background: #c0392b;
  }
  .status-ditolak {
    background: #e74c3c;
  }
  .status-menunggu {
    background: #2980b9;
  }
  .status-proses {
    background: #f1c40f;
  }
  table tbody tr:nth-child(even) {
    background: #efeaeaff;
  }
  .actions-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
  }

  .actions-left {
    display: flex;
    gap: 10px;
  }
  .btn {
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    margin: 2px;
    transition: .3s;
    text-decoration: none !important;

  }
  .btn-add {
    background: #27ae60;
    color: #fff;
  }
  .btn-add:hover {
    background: #2ecc71;
  }
  .btn-warning {
    background: #f39c12;
    color: #fff;
  }
  .btn-warning:hover {
    background: #e67e22;
  }
  .btn-danger {
    background: #e74c3c;
    color: #fff;
  }

  .btn-danger:hover {
    background: #c0392b;
  }
  .btn-filter {
    background: #884ea0;
    color: #fff;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    margin-top: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
    border-radius: 8px;
    overflow: hidden;
  }
  table th,
  table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: left;
  }
  table thead {
    background: #a11224;
    color: #fff;
  }
  .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    align-items: center;
    justify-content: center;
    z-index: 999;
  }
  .modal-dialog {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    width: 520px;
    max-width: 95%;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
  }
  .modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
  }
  .modal-header h3 {
    margin: 0;
  }
  .modal-close {
    background: none;
    border: none;
    font-size: 20px;
    font-weight: bold;
    cursor: pointer;
  }
  .modal-body {
    margin-top: 10px;
    padding-right: 5px;
    overflow-y: auto;
    max-height: 60vh;
  }
  .modal-body label {
    display: block;
    margin: 10px 0 5px;
  }
  .form-input,
  .modal-body input,
  .modal-body select,
  .modal-body textarea {
    width: 100%;
    border: 1px solid #ddd;
    padding: 8px;
    border-radius: 6px;
    box-sizing: border-box;
    margin-bottom: 10px;
  }
  .modal-footer {
    margin-top: 10px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
  }
  .btn-cancel {
    background: #bdc3c7;
    color: #fff;
    border-radius: 6px;
    padding: 8px 14px;
  }
  .btn-cancel:hover {
    background: #95a5a6;
  }
  .btn-reject {
    background: #e74c3c;
    color: white;
    padding: 8px 14px;
    border-radius: 6px;
    cursor: pointer;
  }
  .btn-reject:hover {
    background: #c0392b;
  }
  .aksi-td {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }
  .aksi-td form {
    margin: 0;
  }
  .aksi-td .btn {
    padding: 6px 10px;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  #modalViewReason .modal-dialog {
    max-width: 450px;
  }
  #modalViewReason .modal-header {
    border-radius: 8px 8px 0 0;
  }
</style>
<div style="
          background:#a11224;
          padding:15px;
          color:white;
          text-align:center;
          font-size:24px;
          font-weight:bold;
          border-radius:10px;
          margin-bottom:20px;
      ">
  Kerja Sama
</div>
<div class="actions-container">
  <div class="actions-left">
    <?php if ($role == 'staff'): ?>
      <button class="btn btn-add" id="btnOpenAddKerjasama">
        <i class="fas fa-plus"></i> Tambah Kerja Sama
      </button>
    <?php endif; ?>
    <button class="btn btn-filter" id="btnOpenFilter">
      <i class="fas fa-filter"></i> Filter
    </button>
    <a href="<?= site_url('kerjasama/draft') ?>" class="btn btn-warning">
      <i class="fas fa-file"></i> Export
    </a>
  </div>
  <form method="get">
    <input type="text" name="search" placeholder="Cari Judul..." value="<?= $this->input->get('search') ?>">
    <button class="btn btn-add"><i class="fas fa-search"></i></button>
  </form>
</div>
<h2>Daftar Kerja Sama</h2>
<table>
  <thead>
    <tr>
      <th>No</th>
      <th>No Surat</th>
      <th>Judul</th>
      <th>Mitra</th>
      <th>Jenis</th>
      <th>Tgl Mulai</th>
      <th>Tgl Selesai</th>
      <th>Status</th>
      <th>File</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = 1;
    foreach ($kerjasama as $k): ?>
      <tr data-id="<?= $k->kerjasama_id ?>" data-no_surat="<?= $k->no_surat ?>" data-judul="<?= $k->judul ?>"
        data-mitra="<?= $k->mitra_id ?>" data-jenis="<?= $k->jenis ?>" data-pihak1="<?= $k->pihak1 ?>"
        data-pihak2="<?= $k->pihak2 ?>" data-tanggal_mulai="<?= $k->tanggal_mulai ?>"
        data-tanggal_selesai="<?= $k->tanggal_selesai ?>" data-status="<?= $k->status ?>"
        data-created="<?= $k->created_by_name ?>" data-updated="<?= $k->updated_by_name ?>">
        <td><?= $no++ ?></td>
        <td><?= $k->no_surat ?></td>
        <td><?= $k->judul ?></td>
        <td><?= $k->nama_mitra ?></td>
        <td><?= ucwords(str_replace('_', ' ', $k->jenis)) ?></td>
        <td><?= $k->tanggal_mulai ?></td>
        <td><?= $k->tanggal_selesai ?></td>
        <td>
          <?php
          $status = $k->status;
          $today = date("Y-m-d");
          if ($status == "Aktif" && $k->tanggal_mulai > $today) {
            $status = "Proses";
          }
          $class = "";
          if ($status == "Aktif")
            $class = "status-badge status-aktif";
          elseif ($status == "Proses")
            $class = "status-badge status-proses";
          elseif ($status == "Nonaktif")
            $class = "status-badge status-nonaktif";
          elseif ($status == "Ditolak")
            $class = "status-badge status-ditolak";
          elseif ($status == "Menunggu Verifikasi")
            $class = "status-badge status-menunggu";
          ?>
          <span class="<?= $class ?>"><?= $status ?></span>
        </td>
        <td>
          <?php if (!empty($k->link_file)): ?>
            <a href="<?= base_url('uploads/kerjasama/' . $k->link_file) ?>" class="btn btn-add" style="padding:5px 8px;">
              <i class="fas fa-download"></i>
            </a>
          <?php endif; ?>
        </td>
        <td class="aksi-td">
          <?php if ($role == 'staff'): ?>
            <button class="btn btn-warning btnEditKerjasama">
              <i class="fas fa-edit"></i>
            </button>
            <form action="<?= site_url('kerjasama/delete/' . $k->kerjasama_id) ?>" method="post">
              <button class="btn btn-danger" onclick="return confirm('Yakin hapus?')">
                <i class="fas fa-trash"></i>
              </button>
            </form>
            <?php if ($k->status == 'Ditolak'): ?>
              <button class="btn btn-danger viewReasonBtn" data-reason="<?= htmlspecialchars($k->verify_reason ?? '-') ?>">
                <i class="fas fa-info-circle"></i>
              </button>
            <?php endif; ?>

          <?php endif; ?>
          <?php if ($role == 'kabag'): ?>
            <?php if ($k->status == 'Menunggu Verifikasi'): ?>
              <a href="<?= site_url('kerjasama/verifikasi/' . $k->kerjasama_id) ?>" class="btn btn-add">
                <i class="fas fa-check"></i>
              </a>
              <button class="btn btn-danger btnOpenReject" data-id="<?= $k->kerjasama_id ?>">
                <i class="fas fa-times"></i>
              </button>
            <?php endif; ?>
            <?php if ($k->status == 'Ditolak'): ?>
              <button class="btn btn-danger viewReasonBtn" data-reason="<?= htmlspecialchars($k->verify_reason ?? '-') ?>">
                <i class="fas fa-info-circle"></i>
              </button>
            <?php endif; ?>
          <?php endif; ?>
          <?php if ($role == 'admin'): ?>
            <?php if ($k->status == 'Ditolak'): ?>
              <button class="btn btn-danger viewReasonBtn" data-reason="<?= htmlspecialchars($k->verify_reason ?? '-') ?>">
                <i class="fas fa-info-circle"></i>
              </button>
            <?php endif; ?>
            <?php if ($k->status == 'Menunggu Verifikasi'): ?>
              <span style="color:#555;font-size:13px;">Menunggu proses Kabag</span>
            <?php endif; ?>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<div class="modal" id="modalViewReason">
  <div class="modal-dialog">
    <div class="modal-header" style="background:white;color:#333;">
      <h3 style="margin:0;">Alasan Penolakan</h3>
      <button type="button" class="modal-close" onclick="closeModal('modalViewReason')" style="color:white;">✕</button>
    </div>
    <div class="modal-body">
      <div style="
          background:#fbeaea;
          border-left:5px solid #c0392b;
          padding:12px 14px;
          border-radius:6px;
          color:#a94442;
          font-size:15px;
          line-height:1.5;
          white-space:pre-wrap;
        " id="reasonText">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-cancel" onclick="closeModal('modalViewReason')">Tutup</button>
    </div>
  </div>
</div>
<div class="modal" id="modalFilter">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3>Filter Data</h3>
      <button type="button" id="closeFilter">✕</button>
    </div>
    <form action="<?= site_url('kerjasama/filter') ?>" method="post" class="modal-body">
      <label>Jenis</label>
      <select name="filter_jenis">
        <option value="">-- Semua --</option>
        <option value="MoU">MoU</option>
        <option value="PKS">PKS</option>
        <option value="Surat Penawaran Kerja Sama">Surat Penawaran Kerja Sama</option>
      </select>
      <label>Status</label>
      <select name="filter_status">
        <option value="">-- Semua --</option>
        <option value="Aktif">Aktif</option>
        <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
        <option value="Ditolak">Ditolak</option>
        <option value="Nonaktif">Nonaktif</option>
      </select>
      <label>Tanggal Mulai Setelah</label>
      <input type="date" name="filter_tanggal">
      <div class="modal-footer">
        <button class="btn btn-filter">Terapkan</button>
        <button type="button" class="btn" id="btnCancelFilter">Batal</button>
      </div>
    </form>
  </div>
</div>
<div class="modal" id="modalAddKerjasama">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3>Tambah Kerja Sama</h3>
    </div>
    <form action="<?= site_url('kerjasama/create') ?>" method="post" enctype="multipart/form-data" class="modal-body">
      <label>No Surat<input type="text" name="no_surat" required></label>
      <label>Judul<input type="text" name="judul" required></label>
      <label>Mitra
        <select name="mitra_id" required>
          <option value="">-- Pilih Mitra --</option>
          <?php foreach ($mitra as $m): ?>
            <option value="<?= $m->mitra_id ?>"><?= $m->nama_mitra ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Jenis
        <select name="jenis" required>
          <option value="MoU">MoU</option>
          <option value="PKS">PKS</option>
          <option value="IA">IA</option>
          <option value="surat_penawaran_kerja_sama">Surat Penawaran Kerja Sama</option>
        </select>
      </label>
      <label>Pihak 1<input type="text" name="pihak1" required></label>
      <label>Pihak 2<input type="text" name="pihak2" required></label>
      <label>Tanggal Mulai<input type="date" name="tanggal_mulai" required></label>
      <label>Tanggal Selesai<input type="date" name="tanggal_selesai" required></label>
      <label>Upload File<input type="file" name="link_file" accept=".pdf,.doc,.docx"></label>
      <div class="modal-footer">
        <button type="button" class="btn" id="btnCancelAddKerjasama">Batal</button>
        <button type="submit" class="btn btn-add">Simpan</button>
      </div>
    </form>
  </div>
</div>
<div class="modal" id="modalEditKerjasama">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3>Edit Kerja Sama</h3>
      <button type="button" class="modal-close" id="closeEditKerjasama">✕</button>
    </div>
    <form action="<?= site_url('kerjasama/update') ?>" method="post" enctype="multipart/form-data">
      <div class="modal-body">
        <input type="hidden" name="id" id="k_id">
        <label for="k_no_surat">No Surat</label>
        <input type="text" name="no_surat" id="k_no_surat" class="form-input" required>
        <label for="k_judul">Judul</label>
        <input type="text" name="judul" id="k_judul" class="form-input" required>
        <label for="k_mitra">Mitra</label>
        <select name="mitra_id" id="k_mitra" class="form-input" required>
          <?php foreach ($mitra as $m): ?>
            <option value="<?= $m->mitra_id ?>"><?= $m->nama_mitra ?></option>
          <?php endforeach; ?>
        </select>
        <label for="k_jenis">Jenis</label>
        <select name="jenis" id="k_jenis" class="form-input" required>
          <option value="MoU">MoU</option>
          <option value="PKS">PKS</option>
          <option value="IA">IA</option>
          <option value="surat_penawaran_kerja_sama">Surat Penawaran Kerja Sama</option>
        </select>
        <label for="k_pihak1">Pihak 1</label>
        <input type="text" name="pihak1" id="k_pihak1" class="form-input">
        <label for="k_pihak2">Pihak 2</label>
        <input type="text" name="pihak2" id="k_pihak2" class="form-input">
        <label for="k_tanggal_mulai">Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" id="k_tanggal_mulai" class="form-input">
        <label for="k_tanggal_selesai">Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" id="k_tanggal_selesai" class="form-input">
        <label for="k_file">Ganti File</label>
        <input type="file" name="link_file" id="k_file" class="form-input" accept="application/pdf,.doc,.docx">
        <p id="infoEditedBy" style="font-size:13px;color:#666;margin-top:5px;"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" id="btnCancelEditKerjasama">Batal</button>
        <button type="submit" class="btn-warning">Update</button>
      </div>
    </form>
  </div>
</div>
<div class="modal" id="modalReject">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3>Alasan Penolakan</h3>
      <button type="button" id="closeReject">✕</button>
    </div>
    <form action="<?= site_url('kerjasama/tolak') ?>" method="post" class="modal-body">
      <input type="hidden" name="id" id="reject_id">
      <label>Masukkan alasan penolakan:</label>
      <textarea name="alasan_penolakan" required
        style="width:100%;height:90px;border:1px solid #ccc;border-radius:6px;padding:8px;"></textarea>
      <div class="modal-footer">
        <button class="btn btn-reject">Kirim Penolakan</button>
        <button type="button" class="btn" id="btnCancelReject">Batal</button>
      </div>
    </form>
  </div>
</div>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const openModal = id => document.getElementById(id).style.display = "flex";
    const closeModal = id => document.getElementById(id).style.display = "none";
    if (document.getElementById("btnOpenAddKerjasama"))
      document.getElementById("btnOpenAddKerjasama")
        .addEventListener("click", () => openModal("modalAddKerjasama"));
    document.getElementById("btnCancelAddKerjasama")
      .addEventListener("click", () => closeModal("modalAddKerjasama"));
    document.getElementById("btnOpenFilter")
      .addEventListener("click", () => openModal("modalFilter"));
    document.getElementById("closeFilter")
      .addEventListener("click", () => closeModal("modalFilter"));
    document.getElementById("btnCancelFilter")
      .addEventListener("click", () => closeModal("modalFilter"));
    document.getElementById("closeEditKerjasama")
      .addEventListener("click", () => closeModal("modalEditKerjasama"));
    document.getElementById("btnCancelEditKerjasama")
      .addEventListener("click", () => closeModal("modalEditKerjasama"));
    document.querySelectorAll(".btnEditKerjasama").forEach(btn => {
      btn.addEventListener("click", function () {
        const tr = this.closest("tr");
        document.getElementById("k_id").value = tr.dataset.id;
        document.getElementById("k_no_surat").value = tr.dataset.no_surat;
        document.getElementById("k_judul").value = tr.dataset.judul;
        document.getElementById("k_mitra").value = tr.dataset.mitra;
        document.getElementById("k_jenis").value = tr.dataset.jenis;
        document.getElementById("k_pihak1").value = tr.dataset.pihak1;
        document.getElementById("k_pihak2").value = tr.dataset.pihak2;
        document.getElementById("k_tanggal_mulai").value = tr.dataset.tanggal_mulai;
        document.getElementById("k_tanggal_selesai").value = tr.dataset.tanggal_selesai;
        const creator = tr.dataset.created || "-";
        const updater = tr.dataset.updated || creator;
        document.getElementById("infoEditedBy").innerHTML =
          `Terakhir diedit oleh: <b>${updater}</b>`;
        openModal("modalEditKerjasama");
      });
    });
    document.querySelectorAll(".btnOpenReject").forEach(btn => {
      btn.addEventListener("click", function () {
        document.getElementById("reject_id").value = this.dataset.id;
        openModal("modalReject");
      });
    });
    document.getElementById("closeReject")
      .addEventListener("click", () => closeModal("modalReject"));
    document.getElementById("btnCancelReject")
      .addEventListener("click", () => closeModal("modalReject"));
    let alertBox = document.getElementById("alertBox");
    if (alertBox) {
      setTimeout(() => {
        alertBox.style.transition = "opacity .5s";
        alertBox.style.opacity = "0";
        setTimeout(() => alertBox.remove(), 500);
      }, 3000);
    }
  });
  document.querySelectorAll(".viewReasonBtn").forEach(btn => {
    btn.addEventListener("click", function () {
      let reason = this.dataset.reason || "-";
      document.getElementById("reasonText").textContent = reason;
      document.getElementById("modalViewReason").style.display = "flex";
    });
  });
</script>
<script>
  function closeModal(id) {
    document.getElementById(id).style.display = "none";
  }
</script>