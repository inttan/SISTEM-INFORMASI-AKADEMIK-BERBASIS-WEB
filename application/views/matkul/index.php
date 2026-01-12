<style>
  /* Styling umum untuk dashboard */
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
          <h3 class="mb-0">📚 Dashboard Matkul</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Matkul</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- App Content -->
  <div class="app-content">
    <div class="container-fluid">
      <?= $this->session->flashdata('pesan'); ?>

      <div class="card-custom">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="mb-0">📖 Daftar Mata Kuliah</h4>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahMatkul">
            <i class="bi bi-plus-circle"></i> Tambah Data
          </button>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="text-center">
              <tr>
                <th>Id</th>
                <th>Nama Mata Kuliah</th>
                <th>Kode Mata Kuliah</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($matkul as $m): ?>
              <tr>
                <td><?= $m->id ?></td>
                <td><?= $m->namamatkul ?></td>
                <td><?= $m->kodematkul ?></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditMatkul<?= $m->id ?>">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>
                  <a href="<?= base_url('matkul/hapus/' . $m->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                    <i class="bi bi-trash"></i> Hapus
                  </a>
                </td>
              </tr>

              <!-- Modal Edit Mata Kuliah -->
              <div class="modal fade" id="modalEditMatkul<?= $m->id ?>" tabindex="-1">
                <div class="modal-dialog">
                  <form action="<?= base_url('matkul/update') ?>" method="post">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Mata Kuliah</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $m->id ?>">
                        <div class="mb-3">
                          <label>Nama Mata Kuliah</label>
                          <input type="text" name="namamatkul" class="form-control" value="<?= $m->namamatkul ?>" required>
                        </div>
                        <div class="mb-3">
                          <label>Kode Mata Kuliah</label>
                          <input type="text" name="kodematkul" class="form-control" value="<?= $m->kodematkul ?>" required>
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

<!-- Modal Tambah Mata Kuliah -->
<div class="modal fade" id="modalTambahMatkul" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= base_url('matkul/simpan') ?>" method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Mata Kuliah</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Nama Mata Kuliah</label>
            <input type="text" name="namamatkul" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Kode Mata Kuliah</label>
            <input type="text" name="kodematkul" class="form-control" required>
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
