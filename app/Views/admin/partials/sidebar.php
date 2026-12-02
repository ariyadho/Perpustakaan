<aside class="admin-sidebar p-3 shadow-sm" id="adminSidebar">
    <div class="d-flex align-items-center justify-content-between px-2 py-3 mb-3 border-bottom">
        <a href="<?= base_url('/') ?>" class="text-decoration-none d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm"
                  style="width: 40px; height: 40px; background: linear-gradient(45deg, #ff3b5c, #7b2cbf);">
                <i class="fa-solid fa-book-open-reader"></i>
            </span>
            <div>
                <div class="fw-bold lh-1" style="color: #7b2cbf; font-size: 1.15rem;">
                    Perpustakaan<span style="color: #ff3b5c;">Digital</span>
                </div>
                <small class="text-muted" style="font-size: 0.75rem;">Panel Administrator</small>
            </div>
        </a>
        <button class="btn btn-sm btn-light d-lg-none" id="closeSidebarBtn">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="p-3 rounded-4 mb-3 text-white shadow-sm" style="background: linear-gradient(135deg, #7b2cbf, #ff3b5c);">
        <div class="small opacity-75">Masuk sebagai:</div>
        <div class="fw-bold text-truncate"><?= esc(session()->get('nama_lengkap')) ?></div>
        <span class="badge bg-white text-dark mt-1"><?= strtoupper(esc(session()->get('role'))) ?></span>
    </div>

    <nav class="nav flex-column sidebar-nav flex-grow-1" id="adminTabMenu" role="tablist">
        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-dashboard" type="button" role="tab">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </button>
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-tambah-buku" type="button" role="tab">
            <i class="fa-solid fa-cloud-arrow-up"></i> Tambah Buku
        </button>
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-koleksi" type="button" role="tab">
            <i class="fa-solid fa-book-bookmark"></i> Koleksi Buku
            <span class="badge bg-light text-dark ms-auto"><?= count($books) ?></span>
        </button>
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-kategori" type="button" role="tab">
            <i class="fa-solid fa-tags"></i> Kategori
            <span class="badge bg-light text-dark ms-auto"><?= count($categories) ?></span>
        </button>
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-pengguna" type="button" role="tab">
            <i class="fa-solid fa-users-gear"></i> Pengguna
            <span class="badge bg-light text-dark ms-auto"><?= count($users) ?></span>
        </button>
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-logs" type="button" role="tab">
            <i class="fa-solid fa-clock-rotate-left"></i> Log & Visitor
        </button>
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-maintenance" type="button" role="tab">
            <i class="fa-solid fa-screwdriver-wrench"></i> Maintenance
        </button>
    </nav>

    <div class="pt-3 border-top d-flex flex-column gap-2">
        <a href="<?= base_url('/') ?>" class="btn btn-outline-dark btn-sm rounded-3 w-100">
            <i class="fa-solid fa-globe me-1"></i> Lihat Halaman Depan
        </a>
        <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm rounded-3 w-100">
            <i class="fa-solid fa-right-from-bracket me-1"></i> Keluar
        </a>
    </div>
</aside>