      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="./index.html" class="brand-link">
           
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">CRUD</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="menu"
              data-accordion="false"
            >
              <li class="nav-item menu-open">
                <a href="#" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>
                    Dashboard
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="<?= base_url('dosen') ?>" class="nav-link active">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Dosen</p>
                    </a>
                  </li>
                  <li class="nav-item">
                      <a href="<?= base_url('mahasiswa') ?>" class="nav-link active">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Mahasiswa</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?= base_url('matkul') ?>" class="nav-link active">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Mata Kuliah</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?= base_url('kelas') ?>" class="nav-link active">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Kelas</p>
                    </a>
                  </li>
                </ul>
              </li>
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->