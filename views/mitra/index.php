<?php if ($this->session->flashdata('success')): ?>
  <div id="alertBox" style="background:#dff0d8;color:#3c763d;padding:10px;
       border-radius:6px;margin-bottom:10px;">
    <?= $this->session->flashdata('success') ?>
  </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
  <div id="alertBox" style="background:#f2dede;color:#a94442;padding:10px;
       border-radius:6px;margin-bottom:10px;">
    <?= $this->session->flashdata('error') ?>
  </div>
<?php endif; ?>

<style>
  .btn {
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    margin: 2px;
    transition: .3s;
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

  .btn-import {
    background: #2980b9;
    color: #fff;
  }

  .btn-import:hover {
    background: #3498db;
  }

  .actions {
    margin-bottom: 15px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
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

  .actions-col {
    display: flex;
    gap: 6px;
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
  }

  .modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
  }

  .modal-header h3 {
    margin: 0;
  }

  .modal-body label {
    display: block;
    margin: 10px 0 5px;
  }

  .modal-body input {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 6px;
  }

  .modal-footer {
    text-align: right;
    margin-top: 15px;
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
  Mitra
</div>
<div class="actions">
  <button type="button" class="btn btn-add" id="btnOpenAddMitra">
    <i class="fas fa-plus"></i> Tambah Mitra
  </button>
  <button type="button" class="btn btn-import" id="btnOpenImportMitra">
    <i class="fas fa-file-import"></i> Import Excel
  </button>
</div>

<h2>Daftar Mitra</h2>
<table>
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Mitra</th>
      <th>Alamat</th>
      <th>Kontak</th>
      <th>Email</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = 1;
    foreach ($mitra as $r): ?>
      <tr data-id="<?= (int) $r->mitra_id ?>" data-nama="<?= htmlspecialchars($r->nama_mitra, ENT_QUOTES) ?>"
        data-alamat="<?= htmlspecialchars($r->alamat, ENT_QUOTES) ?>"
        data-kontak="<?= htmlspecialchars($r->kontak, ENT_QUOTES) ?>"
        data-email="<?= htmlspecialchars($r->email, ENT_QUOTES) ?>">
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($r->nama_mitra) ?></td>
        <td><?= htmlspecialchars($r->alamat) ?></td>
        <td><?= htmlspecialchars($r->kontak) ?></td>
        <td><?= htmlspecialchars($r->email) ?></td>
        <td class="actions-col">
          <button type="button" class="btn btn-warning btnEditMitra" title="Edit"><i class="fas fa-edit"></i></button>
          <form action="<?= site_url('mitra/delete/' . (int) $r->mitra_id) ?>" method="post" style="display:inline;">
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus mitra ini?')" title="Hapus">
              <i class="fas fa-trash"></i>
            </button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<div class="modal" id="modalAddMitra">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3>Tambah Mitra</h3>
      <button type="button" class="modal-close" id="closeAddMitra"><i class="fas fa-times"></i></button>
    </div>
    <form action="<?= site_url('mitra/create') ?>" method="post" class="modal-body">
      <label>Nama Mitra<input type="text" name="nama_mitra" required></label>
      <label>Alamat<input type="text" name="alamat" required></label>
      <label>Kontak<input type="text" name="kontak" required></label>
      <label>Email<input type="email" name="email" required></label>
      <div class="modal-footer">
        <button type="button" class="btn" id="btnCancelAddMitra">Batal</button>
        <button type="submit" class="btn btn-add">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modalImportMitra">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3>Import Mitra dari Excel</h3>
      <button type="button" class="modal-close" id="closeImportMitra"><i class="fas fa-times"></i></button>
    </div>
    <form action="<?= site_url('mitra/import') ?>" method="post" enctype="multipart/form-data" class="modal-body">
      <label>Pilih File Excel (.xlsx / .xls)</label>
      <input type="file" name="file_excel" accept=".xlsx,.xls" required>
      <div class="modal-footer">
        <button type="button" class="btn" id="btnCancelImportMitra">Batal</button>
        <button type="submit" class="btn btn-import">Upload</button>
      </div>
    </form>
  </div>
</div>
<div class="modal" id="modalEditMitra">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3>Edit Mitra</h3>
      <button type="button" class="modal-close" id="closeEditMitra"><i class="fas fa-times"></i></button>
    </div>
    <form action="<?= site_url('mitra/update') ?>" method="post" class="modal-body">
      <input type="hidden" name="id" id="m_id">
      <label>Nama Mitra<input type="text" name="nama_mitra" id="m_nama" required></label>
      <label>Alamat<input type="text" name="alamat" id="m_alamat" required></label>
      <label>Kontak<input type="text" name="kontak" id="m_kontak" required></label>
      <label>Email<input type="email" name="email" id="m_email" required></label>
      <div class="modal-footer">
        <button type="button" class="btn" id="btnCancelEditMitra">Batal</button>
        <button type="submit" class="btn btn-warning">Update</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const openModal = id => document.getElementById(id).style.display = 'flex';
    const closeModal = id => document.getElementById(id).style.display = 'none';
    // Import
    document.getElementById('btnOpenImportMitra').addEventListener('click', () => openModal('modalImportMitra'));
    document.getElementById('btnCancelImportMitra').addEventListener('click', () => closeModal('modalImportMitra'));
    document.getElementById('closeImportMitra').addEventListener('click', () => closeModal('modalImportMitra'));
    // Tambah
    document.getElementById('btnOpenAddMitra').addEventListener('click', () => openModal('modalAddMitra'));
    document.getElementById('btnCancelAddMitra').addEventListener('click', () => closeModal('modalAddMitra'));
    document.getElementById('closeAddMitra').addEventListener('click', () => closeModal('modalAddMitra'));
    // Edit
    document.getElementById('btnCancelEditMitra').addEventListener('click', () => closeModal('modalEditMitra'));
    document.getElementById('closeEditMitra').addEventListener('click', () => closeModal('modalEditMitra'));
    // Isi form edit dari tabel
    document.querySelectorAll('.btnEditMitra').forEach(btn => {
      btn.addEventListener('click', function () {
        const tr = this.closest('tr');
        if (!tr) return;
        document.getElementById('m_id').value = tr.dataset.id || '';
        document.getElementById('m_nama').value = tr.dataset.nama || '';
        document.getElementById('m_alamat').value = tr.dataset.alamat || '';
        document.getElementById('m_kontak').value = tr.dataset.kontak || '';
        document.getElementById('m_email').value = tr.dataset.email || '';
        openModal('modalEditMitra');
      });
    });

    // Auto-hide alert
    let alertBox = document.getElementById("alertBox");
    if (alertBox) {
      setTimeout(() => {
        alertBox.style.transition = "opacity 0.5s ease";
        alertBox.style.opacity = "0";
        setTimeout(() => alertBox.remove(), 500);
      }, 3000);
    }
  });
</script>

<?php $this->load->view('layout/footer'); ?>