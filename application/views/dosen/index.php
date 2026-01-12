<!--begin::App Main-->
<style>
  body {
    background-color: #f5f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .app-content-header {
    background-color: #ffffff;
    border-bottom: 1px solid #dee2e6;
    padding: 20px 0;
    margin-bottom: 20px;
  }

  .app-content {
    padding: 20px 0;
  }

  .card-custom {
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    padding: 25px;
  }

  .table th {
    background-color: #e9ecef;
  }

  .btn-success, .btn-primary {
    border-radius: 8px;
  }

  .btn-warning, .btn-danger {
    border-radius: 6px;
  }

  .btn i {
    margin-right: 5px;
  }

  .breadcrumb {
    background-color: transparent;
    padding: 0;
    margin-bottom: 0;
  }
</style>

<main class="app-main">
  <!-- App Content Header -->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">📋 Dashboard Dosen</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- App Content -->
  <div class="app-content">
    <div class="container-fluid">
      <div class="card-custom">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="mb-0">👨‍🏫 Daftar Dosen</h4>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahDosen">
            <i class="bi bi-plus-circle"></i> Tambah Data
          </button>
        </div>

        <?php if ($this->session->flashdata('pesan')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= $this->session->flashdata('pesan'); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="text-center">
              <tr>
                <th>Id</th>
                <th>Nama Dosen</th>
                <th>NIDN</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($dosen as $d): ?>
              <tr>
                <td><?= $d->id ?></td>
                <td><?= $d->nama ?></td>
                <td><?= $d->nidn ?></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditDosen<?= $d->id ?>">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>
                  <a href="<?= base_url('dosen/hapus/' . $d->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                    <i class="bi bi-trash"></i> Hapus
                  </a>
                </td>
              </tr>

              <!-- Modal Edit Dosen -->
              <div class="modal fade" id="modalEditDosen<?= $d->id ?>" tabindex="-1">
                <div class="modal-dialog">
                  <form action="<?= base_url('dosen/update') ?>" method="post">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Dosen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $d->id ?>">
                        <div class="mb-3">
                          <label>Nama Dosen</label>
                          <input type="text" name="nama" class="form-control" value="<?= $d->nama ?>" required>
                        </div>
                        <div class="mb-3">
                          <label>NIDN</label>
                          <input type="text" name="nidn" class="form-control" value="<?= $d->nidn ?>" required>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Modal Tambah Dosen -->
<div class="modal fade" id="modalTambahDosen" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= base_url('dosen/simpan') ?>" method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Dosen</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Nama Dosen</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>NIDN</label>
            <input type="text" name="nidn" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
