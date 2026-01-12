<style>
  body {
    background-color: #f5f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  .app-content-header {
    background-color: #fff;
    border-bottom: 1px solid #dee2e6;
    padding: 20px 0;
    margin-bottom: 20px;
  }
  .app-content {
    padding: 20px 0;
  }
  .card-custom {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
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
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">👨‍🏫 Dashboard Kelas</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Kelas</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <?= $this->session->flashdata('pesan'); ?>

      <div class="card-custom">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="mb-0">🏫 Daftar Kelas</h4>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
            <i class="bi bi-plus-circle"></i> Tambah Data
          </button>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="text-center">
              <tr>
                <th>Id</th>
                <th>Nama Kelas</th>
                <th>Kode Kelas</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($kelas as $k): ?>
              <tr>
                <td><?= $k->id ?></td>
                <td><?= $k->namakelas ?></td>
                <td><?= $k->kodekelas ?></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditKelas<?= $k->id ?>">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>
                  <a href="<?= base_url('kelas/hapus/' . $k->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                    <i class="bi bi-trash"></i> Hapus
                  </a>
                </td>
              </tr>

              <!-- Modal Edit Kelas -->
              <div class="modal fade" id="modalEditKelas<?= $k->id ?>" tabindex="-1">
                <div class="modal-dialog">
                  <form action="<?= base_url('kelas/update') ?>" method="post">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Kelas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $k->id ?>">
                        <div class="mb-3">
                          <label>Nama Kelas</label>
                          <input type="text" name="namakelas" class="form-control" value="<?= $k->namakelas ?>" required>
                        </div>
                        <div class="mb-3">
                          <label>Kode Kelas</label>
                          <input type="text" name="kodekelas" class="form-control" value="<?= $k->kodekelas ?>" required>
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

<!-- Modal Tambah Kelas -->
<div class="modal fade" id="modalTambahKelas" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= base_url('kelas/simpan') ?>" method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Kelas</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Nama Kelas</label>
            <input type="text" name="namakelas" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Kode Kelas</label>
            <input type="text" name="kodekelas" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
