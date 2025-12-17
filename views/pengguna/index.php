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
  .btn {
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    margin: 2px;
    transition: .15s;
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
  .actions {
    margin-bottom: 15px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    margin-top: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
    border-radius: 8px;
    overflow: hidden;
  }
  table th,
  table td {
    padding: 10px;
    border-bottom: 1px solid #eee;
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
  .badge-role {
    padding: 4px 10px;
    border-radius: 6px;
    color: #fff;
    font-size: 13px;
  }
  .role-admin {
    background: #27ae60;
  }
  .role-staff {
    background: #2980b9;
  }
  .role-kabag {
    background: #8e44ad;
  }
  .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.45);
    align-items: center;
    justify-content: center;
    z-index: 999;
  }
  .modal-dialog {
    background: #fff;
    padding: 18px;
    border-radius: 10px;
    width: 520px;
    max-width: 95%;
  }
  .modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
  }
  .modal-body label {
    display: block;
    margin: 8px 0 4px;
  }
  .modal-body input,
  .modal-body select {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 6px;
  }
  .modal-footer {
    text-align: right;
    margin-top: 12px;
  }
</style>
<div style="
        background:#a11224;
        padding:15px;
        color:white;
        text-align:center;
        font-size:24px;
        font-weight:bold;F
        border-radius:10px;
        margin-bottom:20px;
    ">
  Pengguna
</div>
<div class="actions">
  <button type="button" class="btn btn-add" id="btnOpenAddPengguna"><i class="fas fa-plus"></i> Tambah Pengguna</button>
</div>
<h2>Daftar Pengguna</h2>
<table>
  <thead>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Email</th>
      <th>Role</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = 1;
    foreach ($pengguna as $r): ?>
      <?php $role = strtolower($r->role); ?>
      <tr data-id="<?= (int) $r->id ?>" data-nama="<?= htmlspecialchars($r->name, ENT_QUOTES) ?>"
        data-email="<?= htmlspecialchars($r->email, ENT_QUOTES) ?>" data-role="<?= $role ?>">
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($r->name) ?></td>
        <td><?= htmlspecialchars($r->email) ?></td>
        <td>
          <span class="badge-role role-<?= $role ?>">
            <?= ucfirst($role) ?>
          </span>
        </td>
        <td class="actions-col">
          <button type="button" class="btn btn-warning btnEditPengguna" title="Edit"><i class="fas fa-edit"></i></button>
          <form action="<?= site_url('pengguna/delete/' . (int) $r->id) ?>" method="post" style="display:inline;">
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus pengguna ini?')"
              title="Hapus">
              <i class="fas fa-trash"></i>
            </button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<div class="modal" id="modalAddPengguna">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3>Tambah Pengguna</h3>
      <button type="button" class="modal-close" id="closeAddPengguna"><i class="fas fa-times"></i></button>
    </div>
    <form action="<?= site_url('pengguna/create') ?>" method="post" class="modal-body">
      <label>Nama<input type="text" name="name" required></label>
      <label>Email<input type="email" name="email" required></label>
      <label>Password<input type="password" name="password" required></label>
      <label>Role
        <select name="role" required>
          <option value="admin">Admin</option>
          <option value="staff">Staff</option>
          <option value="kabag">Kepala Bagian</option>
        </select>
      </label>
      <div class="modal-footer">
        <button type="button" class="btn" id="btnCancelAddPengguna">Batal</button>
        <button type="submit" class="btn btn-add">Simpan</button>
      </div>
    </form>
  </div>
</div>
<div class="modal" id="modalEditPengguna">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3>Edit Pengguna</h3>
      <button type="button" class="modal-close" id="closeEditPengguna"><i class="fas fa-times"></i></button>
    </div>
    <form action="<?= site_url('pengguna/update') ?>" method="post" class="modal-body">
      <input type="hidden" name="id" id="p_id">
      <label>Nama<input type="text" name="name" id="p_nama" required></label>
      <label>Email<input type="email" name="email" id="p_email" required></label>
      <label>Password (kosongkan jika tidak ingin diganti)<input type="password" name="password"></label>
      <label>Role
        <select name="role" id="p_role" required>
          <option value="admin">Admin</option>
          <option value="staff">Staff</option>
          <option value="kabag">Kepala Bagian</option>
        </select>
      </label>
      <div class="modal-footer">
        <button type="button" class="btn" id="btnCancelEditPengguna">Batal</button>
        <button type="submit" class="btn btn-warning">Update</button>
      </div>
    </form>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const openModal = id => document.getElementById(id).style.display = 'flex';
    const closeModal = id => document.getElementById(id).style.display = 'none';
    document.getElementById('btnOpenAddPengguna').addEventListener('click', () => openModal('modalAddPengguna'));
    document.getElementById('btnCancelAddPengguna').addEventListener('click', () => closeModal('modalAddPengguna'));
    document.getElementById('closeAddPengguna').addEventListener('click', () => closeModal('modalAddPengguna'));
    document.getElementById('btnCancelEditPengguna').addEventListener('click', () => closeModal('modalEditPengguna'));
    document.getElementById('closeEditPengguna').addEventListener('click', () => closeModal('modalEditPengguna'));
    document.querySelectorAll('.btnEditPengguna').forEach(btn => {
      btn.addEventListener('click', function () {
        const tr = this.closest('tr');
        if (!tr) return;
        document.getElementById('p_id').value = tr.dataset.id || '';
        document.getElementById('p_nama').value = tr.dataset.nama || '';
        document.getElementById('p_email').value = tr.dataset.email || '';
        document.getElementById('p_role').value = (tr.dataset.role || 'staff').toLowerCase();
        openModal('modalEditPengguna');
      });
    });
    let alertBox = document.getElementById("alertBox");
    if (alertBox) {
      setTimeout(() => {
        alertBox.style.transition = "opacity 0.4s ease";
        alertBox.style.opacity = "0";
        setTimeout(() => alertBox.remove(), 500);
      }, 3000);
    }
  });
</script>
<?php $this->load->view('layout/footer'); ?>