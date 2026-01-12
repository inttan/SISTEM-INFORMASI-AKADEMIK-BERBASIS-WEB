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
          <h3 class="mb-0">🎓 Dashboard Mahasiswa</h3>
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
          <h4 class="mb-0">👩‍🎓 Daftar Mahasiswa</h4>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahMahasiswa">
            <i class="bi bi-plus-circle"></i> Tambah Data
          </button>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="text-center">
              <tr>
                <th>Id</th>
                <th>Nama</th>
                <th>NPM</th>
                <th>Prodi</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($mahasiswa as $m): ?>
              <tr>
                <td><?= $m->id ?></td>
                <td><?= $m->nama ?></td>
                <td><?= $m->npm ?></td>
                <td><?= $m->prodi ?></td>
                <td><?= $m->alamat ?></td>
                <td><?= $m->email ?></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditMahasiswa<?= $m->id ?>">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>
                  <a href="<?= base_url('mahasiswa/hapus/' . $m->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                    <i class="bi bi-trash"></i> Hapus
                  </a>
                </td>
              </tr>

              <!-- Modal Edit Mahasiswa -->
              <div class="modal fade" id="modalEditMahasiswa<?= $m->id ?>" tabindex="-1">
                <div class="modal-dialog">
                  <form action="<?= base_url('mahasiswa/update') ?>" method="post">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Mahasiswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $m->id ?>">
                        <div class="mb-3">
                          <label>Nama</label>
                          <input type="text" name="nama" class="form-control" value="<?= $m->nama ?>" required>
                        </div>
                        <div class="mb-3">
                          <label>NPM</label>
                          <input type="text" name="npm" class="form-control" value="<?= $m->npm ?>" required>
                        </div>
                        <div class="mb-3">
                          <label>Prodi</label>
                          <input type="text" name="prodi" class="form-control" value="<?= $m->prodi ?>" required>
                        </div>
                        <div class="mb-3">
                          <label>Alamat</label>
                          <input type="text" name="alamat" class="form-control" value="<?= $m->alamat ?>" required>
                        </div>
                        <div class="mb-3">
                          <label>Email</label>
                          <input type="email" name="email" class="form-control" value="<?= $m->email ?>" required>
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

<!-- Modal Tambah Mahasiswa -->
<div class="modal fade" id="modalTambahMahasiswa" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= base_url('mahasiswa/simpan') ?>" method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Mahasiswa</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
          <div class="mb-3"><label>NPM</label><input type="text" name="npm" class="form-control" required></div>
          <div class="mb-3"><label>Prodi</label><input type="text" name="prodi" class="form-control" required></div>
          <div class="mb-3"><label>Alamat</label><input type="text" name="alamat" class="form-control" required></div>
          <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
