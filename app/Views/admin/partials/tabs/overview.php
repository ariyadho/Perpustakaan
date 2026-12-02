<div class="tab-pane fade show active" id="tab-dashboard" role="tabpanel">
    <!-- Statistik Angka -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="glass-card p-4 d-flex align-items-center gap-3">
                <div class="rounded-4 p-3 text-white shadow-sm" style="background: #ff3b5c;">
                    <i class="fa-solid fa-book fa-2x"></i>
                </div>
                <div>
                    <small class="text-muted fw-bold">Total Koleksi Buku</small>
                    <h2 class="fw-bold mb-0"><?= (int) $stats['total_books'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 d-flex align-items-center gap-3">
                <div class="rounded-4 p-3 text-white shadow-sm" style="background: #7b2cbf;">
                    <i class="fa-solid fa-users fa-2x"></i>
                </div>
                <div>
                    <small class="text-muted fw-bold">Anggota Terdaftar</small>
                    <h2 class="fw-bold mb-0"><?= (int) $stats['total_users'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 d-flex align-items-center gap-3">
                <div class="rounded-4 p-3 text-white shadow-sm" style="background: #9d4edd;">
                    <i class="fa-solid fa-book-open-reader fa-2x"></i>
                </div>
                <div>
                    <small class="text-muted fw-bold">Aktivitas Membaca</small>
                    <h2 class="fw-bold mb-0"><?= (int) $stats['total_reads'] ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- 5 Buku Paling Sering Dibaca -->
        <div class="col-lg-7">
            <div class="glass-card p-4 h-100">
                <h6 class="fw-bold mb-3" style="color: #5a189a;">
                    <i class="fa-solid fa-fire text-danger me-2"></i>5 Buku Paling Sering Dibaca
                </h6>
                <?php if (empty($stats['popular_books'])): ?>
                    <p class="text-muted small mb-0">Belum ada data aktivitas membaca dari anggota.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle small mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">#</th>
                                    <th>Judul Buku</th>
                                    <th>Jenjang</th>
                                    <th class="text-end">Dibaca</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stats['popular_books'] as $idx => $pb): ?>
                                    <tr>
                                        <td>
                                            <span class="badge rounded-circle <?= $idx === 0 ? 'bg-danger' : 'bg-secondary' ?>">
                                                <?= $idx + 1 ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('baca/' . $pb['slug']) ?>" class="fw-semibold text-decoration-none text-dark">
                                                <?= esc($pb['judul']) ?>
                                            </a>
                                        </td>
                                        <td><span class="badge badge-jenjang"><?= esc($pb['target_jenjang']) ?></span></td>
                                        <td class="text-end fw-bold text-danger"><?= (int) $pb['total_dibaca'] ?>x</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Anggota Berdasarkan Jenjang & Pintasan -->
        <div class="col-lg-5">
            <div class="glass-card p-4 mb-4">
                <h6 class="fw-bold mb-3" style="color: #5a189a;">
                    <i class="fa-solid fa-graduation-cap text-danger me-2"></i>Anggota Berdasarkan Jenjang
                </h6>
                <?php if (empty($stats['by_jenjang'])): ?>
                    <p class="text-muted small mb-0">Belum ada data anggota terdaftar.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush bg-transparent">
                        <?php foreach ($stats['by_jenjang'] as $j): ?>
                            <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                                <span class="fw-semibold"><?= esc($j['kategori_user']) ?></span>
                                <span class="badge badge-jenjang"><?= (int) $j['total'] ?> Anggota</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="glass-card p-4">
                <h6 class="fw-bold mb-2" style="color: #5a189a;">
                    <i class="fa-solid fa-bolt text-warning me-2"></i>Pintasan Cepat
                </h6>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button type="button" class="btn btn-kid-gradient btn-sm" onclick="switchSidebarTab('#tab-tambah-buku')">
                        <i class="fa-solid fa-plus me-1"></i> Unggah Buku
                    </button>
                    <button type="button" class="btn btn-outline-dark btn-sm rounded-3" onclick="switchSidebarTab('#tab-koleksi')">
                        <i class="fa-solid fa-list me-1"></i> Koleksi Buku
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>