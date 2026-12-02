<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/favicon.svg') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/glass-theme.css') ?>">
</head>
<body class="glass-body">

    <!-- Navbar -->
    <nav class="navbar glass-navbar px-3 px-md-5 py-3 shadow-sm mb-4">
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>" style="color: #7b2cbf;">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Rak Buku
        </a>
        <div class="d-flex align-items-center gap-2">
            <span class="badge badge-jenjang">
                <i class="fa-solid fa-user-graduate me-1"></i> <?= esc(session()->get('kategori_user')) ?>
            </span>
            <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm rounded-3">
                <i class="fa-solid fa-right-from-bracket me-1"></i> Keluar
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success rounded-4 shadow-sm">
                <i class="fa-solid fa-circle-check me-1"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger rounded-4 shadow-sm">
                <i class="fa-solid fa-circle-exclamation me-1"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- Kartu Profil & Lencana Baca -->
        <div class="row g-4 mb-4">
            <div class="col-lg-7">
                <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #5a189a;">
                            <i class="fa-solid fa-face-smile-beam text-danger me-2"></i>Halo, <?= esc(session()->get('nama_lengkap')) ?>!
                        </h4>
                        <p class="text-muted small mb-3">
                            Akun kamu aktif dengan akses penuh untuk membaca seluruh koleksi buku digital.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <div class="px-3 py-2 rounded-4 bg-white bg-opacity-75 border">
                            <small class="text-muted d-block">Buku Dibaca</small>
                            <span class="fw-bold fs-5 text-danger"><?= (int) $totalDibaca ?> Buku</span>
                        </div>
                        <div class="px-3 py-2 rounded-4 bg-white bg-opacity-75 border">
                            <small class="text-muted d-block">Buku Favorit</small>
                            <span class="fw-bold fs-5" style="color: #7b2cbf;" id="statFavoritCount"><?= count($favorit) ?> Buku</span>
                        </div>
                        <a href="<?= base_url('/') ?>" class="btn btn-kid-gradient ms-auto">
                            <i class="fa-solid fa-compass me-1"></i> Jelajahi Katalog
                        </a>
                    </div>
                </div>
            </div>

            <!-- Kartu Lencana (Gamifikasi) -->
            <div class="col-lg-5">
                <div class="glass-card p-4 h-100 d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white shadow flex-shrink-0"
                         style="width: 72px; height: 72px; background: <?= esc($badge['warna']) ?>;">
                        <i class="fa-solid <?= esc($badge['ikon']) ?> fa-2x"></i>
                    </div>
                    <div>
                        <span class="badge bg-warning text-dark mb-1">Lencana Membacamu</span>
                        <h5 class="fw-bold mb-1" style="color: #5a189a;"><?= esc($badge['nama']) ?></h5>
                        <p class="small text-muted mb-0"><?= esc($badge['pesan']) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Tab Ruang Bacaku -->
        <ul class="nav nav-pills gap-2 mb-4" id="memberTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active rounded-pill px-4 fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-riwayat" type="button">
                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Lanjutkan Membaca
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link rounded-pill px-4 fw-semibold bg-white text-dark" data-bs-toggle="pill" data-bs-target="#tab-favorit" type="button">
                    <i class="fa-solid fa-heart text-danger me-1"></i> Buku Favorit (<span id="tabFavoritCount"><?= count($favorit) ?></span>)
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link rounded-pill px-4 fw-semibold bg-white text-dark" data-bs-toggle="pill" data-bs-target="#tab-profil" type="button">
                    <i class="fa-solid fa-user-pen me-1"></i> Edit Profil & Sandi
                </button>
            </li>
        </ul>

        <div class="tab-content mb-5">
            <!-- TAB 1: RIWAYAT BACA -->
            <div class="tab-pane fade show active" id="tab-riwayat">
                <div class="row g-3">
                    <?php if (empty($riwayat)): ?>
                        <div class="col-12">
                            <div class="glass-card p-5 text-center text-muted">
                                <i class="fa-solid fa-book-open fa-3x mb-3 opacity-50"></i>
                                <h6>Kamu belum membaca buku apa pun. Yuk pilih buku di bawah!</h6>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($riwayat as $item): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="glass-card p-3 d-flex align-items-center gap-3 h-100">
                                    <?php if (! empty($item['cover_image'])): ?>
                                        <img src="<?= base_url('uploads/covers/' . $item['cover_image']) ?>" class="rounded-3 shadow-sm flex-shrink-0" style="width: 60px; height: 80px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0"
                                             style="width: 60px; height: 80px; background: linear-gradient(45deg, #ff3b5c, #7b2cbf);">
                                            <i class="fa-solid fa-bookmark fa-lg"></i>
                                        </div>
                                    <?php endif; ?>

                                    <div class="overflow-hidden flex-grow-1">
                                        <h6 class="fw-bold text-truncate mb-1" title="<?= esc($item['judul']) ?>"><?= esc($item['judul']) ?></h6>
                                        <small class="text-danger fw-semibold d-block mb-2">
                                            <i class="fa-solid fa-bookmark me-1"></i>Halaman <?= (int) $item['halaman_terakhir'] ?>
                                        </small>
                                        <a href="<?= base_url('baca/' . $item['slug']) ?>" class="btn btn-kid-gradient btn-sm py-1 px-3">
                                            Lanjut Baca <i class="fa-solid fa-play ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- TAB 2: BUKU FAVORIT -->
            <div class="tab-pane fade" id="tab-favorit">
                <?= $this->include('member/partials/favorit_list') ?>
            </div>

            <!-- TAB 3: EDIT PROFIL -->
            <div class="tab-pane fade" id="tab-profil">
                <div class="glass-card p-4" style="max-width: 520px;">
                    <h5 class="fw-bold mb-3" style="color: #5a189a;">
                        <i class="fa-solid fa-user-gear text-danger me-2"></i>Pengaturan Akun
                    </h5>
                    <form action="<?= base_url('member/profile/update') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Username (Tidak dapat diubah)</label>
                            <input type="text" class="form-control glass-input" value="<?= esc(session()->get('username')) ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control glass-input" value="<?= esc(session()->get('nama_lengkap')) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Jenjang Pendidikan</label>
                            <select name="kategori_user" class="form-select glass-input">
                                <?php foreach (['SD/MI', 'SMP', 'SMA', 'Umum'] as $j): ?>
                                    <option value="<?= $j ?>" <?= session()->get('kategori_user') === $j ? 'selected' : '' ?>><?= $j ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Kata Sandi Baru <span class="text-muted fw-normal">(Kosongkan jika tidak ingin mengganti)</span></label>
                            <input type="password" name="new_password" class="form-control glass-input" placeholder="Minimal 5 karakter">
                        </div>
                        <button type="submit" class="btn btn-kid-gradient px-4">
                            <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- REKOMENDASI BUKU SESUAI JENJANG -->
        <h5 class="fw-bold text-white mb-3">
            <i class="fa-solid fa-wand-magic-sparkles me-2"></i>Rekomendasi Buku Untukmu (<?= esc(session()->get('kategori_user')) ?>)
        </h5>
        <div class="row g-3">
            <?php foreach ($rekomendasi as $rek): ?>
                <div class="col-6 col-md-3">
                    <div class="glass-card h-100 d-flex flex-column overflow-hidden">
                        <div class="position-relative" style="height: 200px; background: #f3e8ff;">
                            <?php if (! empty($rek['cover_image'])): ?>
                                <img src="<?= base_url('uploads/covers/' . $rek['cover_image']) ?>" class="w-100 h-100 object-fit-cover">
                            <?php else: ?>
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #ff758f, #9d4edd);">
                                    <i class="fa-solid fa-book fa-3x"></i>
                                </div>
                            <?php endif; ?>

                            <!-- Tombol Simpan Favorit -->
                            <?php $isFavorited = in_array($rek['id'], $bookmarkedIds ?? []); ?>
                            <form action="<?= base_url('member/bookmark/toggle/' . $rek['id']) ?>" method="post" class="position-absolute top-0 end-0 m-2 bookmark-form" data-book-id="<?= $rek['id'] ?>">
                                <?= csrf_field() ?>
                                <button type="submit"
                                        class="btn btn-sm rounded-circle shadow-sm <?= $isFavorited ? 'btn-danger text-white' : 'btn-light text-danger' ?>"
                                        title="<?= $isFavorited ? 'Hapus dari Favorit' : 'Simpan ke Favorit' ?>">
                                    <i class="<?= $isFavorited ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                                </button>
                            </form>
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <small class="text-danger fw-bold"><?= esc($rek['nama_kategori'] ?? 'Umum') ?></small>
                            <h6 class="fw-bold text-truncate mb-2"><?= esc($rek['judul']) ?></h6>
                            <a href="<?= base_url('baca/' . $rek['slug']) ?>" class="btn btn-kid-gradient btn-sm mt-auto w-100">
                                <i class="fa-solid fa-book-open me-1"></i> Baca Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Kontainer Popup Toast (Pojok Kanan Bawah) -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
        <div id="favoriteToast" class="toast align-items-center text-white border-0 rounded-4 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-semibold d-flex align-items-center gap-2">
                    <i id="favoriteToastIcon" class="fa-solid fa-heart"></i>
                    <span id="favoriteToastMessage">Notifikasi</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script>
        // --- POPUP TOAST & AJAX FAVORIT DI DASHBOARD USER ---
        const toastEl     = document.getElementById('favoriteToast');
        const toastMsgEl  = document.getElementById('favoriteToastMessage');
        const toastIconEl = document.getElementById('favoriteToastIcon');
        const bsToast     = toastEl ? new bootstrap.Toast(toastEl, { delay: 2500 }) : null;

        function showFavoritePopup(message, isFavorited) {
            if (!bsToast) return;
            toastMsgEl.textContent = message;

            if (isFavorited) {
                toastEl.style.background = 'linear-gradient(45deg, #ff3b5c, #7b2cbf)';
                toastIconEl.className = 'fa-solid fa-heart';
            } else {
                toastEl.style.background = '#343a40';
                toastIconEl.className = 'fa-regular fa-heart';
            }

            bsToast.show();
        }

        document.addEventListener('submit', async function (e) {
            const form = e.target.closest('.bookmark-form');
            if (!form) return;

            e.preventDefault();

            const btn      = form.querySelector('button');
            const bookId   = form.dataset.bookId;
            const formData = new FormData(form);

            btn.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const res = await response.json();

                if (res.status === 'success') {
                    // 1. Perbarui angka di Kartu Statistik & Tombol Tab secara langsung
                    const statCountEl = document.getElementById('statFavoritCount');
                    const tabCountEl  = document.getElementById('tabFavoritCount');
                    if (statCountEl) statCountEl.textContent = `${res.totalFavorit} Buku`;
                    if (tabCountEl)  tabCountEl.textContent  = res.totalFavorit;

                    // 2. Perbarui isi daftar di dalam Tab Buku Favorit
                    const tabFavoritContainer = document.getElementById('tab-favorit');
                    if (tabFavoritContainer && res.favoritHtml) {
                        tabFavoritContainer.innerHTML = res.favoritHtml;
                    }

                    // 3. Sinkronkan tampilan ikon hati pada bagian Rekomendasi Buku
                    if (bookId) {
                        document.querySelectorAll(`.bookmark-form[data-book-id="${bookId}"]`).forEach(targetForm => {
                            const targetBtn  = targetForm.querySelector('button');
                            const targetIcon = targetForm.querySelector('i');
                            if (targetBtn && targetIcon && targetIcon.classList.contains('fa-heart')) {
                                if (res.isFavorited) {
                                    targetBtn.className = 'btn btn-sm rounded-circle shadow-sm btn-danger text-white';
                                    targetBtn.title = 'Hapus dari Favorit';
                                    targetIcon.className = 'fa-solid fa-heart';
                                } else {
                                    targetBtn.className = 'btn btn-sm rounded-circle shadow-sm btn-light text-danger';
                                    targetBtn.title = 'Simpan ke Favorit';
                                    targetIcon.className = 'fa-regular fa-heart';
                                }
                            }
                        });
                    }

                    // 4. Perbarui token CSRF di seluruh form
                    if (res.csrfHash) {
                        const csrfName = "<?= csrf_token() ?>";
                        document.querySelectorAll(`input[name="${csrfName}"]`).forEach(input => {
                            input.value = res.csrfHash;
                        });
                    }

                    // 5. Tampilkan popup Toast otomatis
                    showFavoritePopup(res.message, res.isFavorited);
                }
            } catch (err) {
                console.error('Gagal memproses favorit:', err);
            } finally {
                btn.disabled = false;
            }
        });
        
        // Warna aktif tab menyesuaikan tema merah-ungu
        document.querySelectorAll('#memberTab .nav-link').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function () {
                document.querySelectorAll('#memberTab .nav-link').forEach(t => {
                    t.classList.add('bg-white', 'text-dark');
                    t.style.background = '';
                });
                this.classList.remove('bg-white', 'text-dark');
                this.style.background = 'linear-gradient(45deg, #ff3b5c, #7b2cbf)';
                this.style.color = '#fff';
            });
        });
        // Set style awal tab pertama
        const firstTab = document.querySelector('#memberTab .nav-link.active');
        if (firstTab) {
            firstTab.style.background = 'linear-gradient(45deg, #ff3b5c, #7b2cbf)';
            firstTab.style.color = '#fff';
        }
    </script>
</body>
</html>