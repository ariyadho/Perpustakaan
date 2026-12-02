<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' stop-color='%23ff3b5c'/%3E%3Cstop offset='100%25' stop-color='%237b2cbf'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='16' fill='url(%23g)'/%3E%3Cg transform='translate(14, 14) scale(0.07)' fill='%23ffffff'%3E%3Cpath d='M160 96a96 96 0 1 1 192 0A96 96 0 1 1 160 96zm80 152V512l-48.4-24.2c-20.9-10.4-43.5-17-66.8-19.3l-96-9.6C12.5 457.2 0 443.5 0 427V224c0-17.7 14.3-32 32-32H62.3c63.6 0 125.6 19.6 177.7 56zm32 264V248c52.1-36.4 114.1-56 177.7-56H480c17.7 0 32 14.3 32 32V427c0 16.4-12.5 30.2-28.8 31.8l-96 9.6c-23.2 2.3-45.9 8.9-66.8 19.3L272 512z'/%3E%3C/g%3E%3C/svg%3E">

    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/glass-theme.css?v=2') ?>">
</head>
<body class="glass-body">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg glass-navbar sticky-top px-3 px-md-5 py-3 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= base_url('/') ?>" style="color: #7b2cbf;">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm"
                      style="width: 40px; height: 40px; background: linear-gradient(45deg, #ff3b5c, #7b2cbf);">
                    <i class="fa-solid fa-book-open-reader"></i>
                </span>
                <span>Perpus<span style="color: #ff3b5c;">Ceria</span></span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <a href="<?= base_url('/') ?>" class="btn btn-outline-dark btn-sm rounded-3 fw-semibold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Katalog
                </a>
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php $dashUrl = in_array(session()->get('role'), ['admin', 'superadmin'], true) ? 'admin/dashboard' : 'member/dashboard'; ?>
                    <a href="<?= base_url($dashUrl) ?>" class="btn btn-kid-gradient btn-sm">
                        <i class="fa-solid fa-gauge-high me-1"></i> Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-kid-gradient btn-sm px-3">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container py-4 pb-5">
        <!-- Kartu Utama Detail Buku -->
        <div class="glass-card p-4 p-md-5 mb-4">
            <div class="row g-4 align-items-start">
                <!-- Kolom Kiri: Sampul Buku -->
                <div class="col-md-4 col-lg-3 text-center">
                    <div class="rounded-4 overflow-hidden shadow mx-auto" style="max-width: 260px; background: #f3e8ff;">
                        <?php if (! empty($book['cover_image'])): ?>
                            <img src="<?= base_url('uploads/covers/' . $book['cover_image']) ?>"
                                 class="w-100 object-fit-cover" style="aspect-ratio: 3/4;" alt="<?= esc($book['judul']) ?>">
                        <?php else: ?>
                            <div class="w-100 d-flex flex-column align-items-center justify-content-center text-center p-4"
                                 style="aspect-ratio: 3/4; background: linear-gradient(135deg, #ff758f, #9d4edd); color: #fff;">
                                <i class="fa-solid fa-book fa-4x mb-3"></i>
                                <span class="fw-bold"><?= esc($book['judul']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Kolom Kanan: Informasi & Sinopsis -->
                <div class="col-md-8 col-lg-9">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge badge-jenjang px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-graduation-cap me-1"></i>
                            <?= esc($book['target_jenjang']) ?>
                            <?= ! empty($book['target_kelas']) ? ' &bull; ' . esc($book['target_kelas']) : '' ?>
                        </span>
                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-tag me-1"></i><?= esc($book['nama_kategori'] ?? 'Umum') ?>
                        </span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-eye text-primary me-1"></i> Dibaca <?= (int) $totalDibaca ?> kali
                        </span>
                    </div>

                    <h2 class="fw-bold mb-3" style="color: #5a189a;"><?= esc($book['judul']) ?></h2>

                    <!-- Grid Metadata Buku -->
                    <div class="row g-2 mb-4 small">
                        <div class="col-sm-4">
                            <div class="p-2 px-3 rounded-3 bg-white bg-opacity-75 border">
                                <span class="text-muted d-block">Penulis</span>
                                <strong class="text-dark"><?= esc($book['penulis'] ?: 'Anonim') ?></strong>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-2 px-3 rounded-3 bg-white bg-opacity-75 border">
                                <span class="text-muted d-block">Penerbit</span>
                                <strong class="text-dark"><?= esc($book['penerbit'] ?: '-') ?></strong>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-2 px-3 rounded-3 bg-white bg-opacity-75 border">
                                <span class="text-muted d-block">Tahun Terbit</span>
                                <strong class="text-dark"><?= esc($book['tahun_terbit'] ?: '-') ?></strong>
                            </div>
                        </div>
                    </div>

                    <!-- Sinopsis -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2" style="color: #5a189a;">
                            <i class="fa-solid fa-align-left text-danger me-1"></i> Sinopsis Buku
                        </h6>
                        <div class="p-3 rounded-4 bg-white bg-opacity-75 border text-dark" style="line-height: 1.7;">
                            <?php if (! empty(trim((string) $book['sinopsis']))): ?>
                                <?= nl2br(esc($book['sinopsis'])) ?>
                            <?php else: ?>
                                <span class="text-muted fst-italic">Belum ada deskripsi atau sinopsis untuk buku ini. Klik tombol di bawah untuk langsung membaca isinya.</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Tombol Aksi Utama -->
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="<?= base_url('baca/' . $book['slug']) ?>" class="btn btn-kid-gradient px-4 py-2 fw-bold shadow-sm">
                            <i class="fa-solid fa-book-open-reader me-2"></i> Mulai Baca Buku
                        </a>
                    
                        <?php if (session()->get('isLoggedIn')): ?>
                            <a href="<?= base_url('download/' . $book['slug']) ?>" class="btn btn-success px-4 py-2 rounded-3 fw-semibold shadow-sm">
                                <i class="fa-solid fa-file-arrow-down me-1"></i> Unduh PDF
                            </a>
                    
                            <form action="<?= base_url('member/bookmark/toggle/' . $book['id']) ?>" method="post" id="detailBookmarkForm">
                                <?= csrf_field() ?>
                                <button type="submit" id="btnDetailFavorite"
                                        class="btn px-4 py-2 rounded-3 fw-semibold <?= $isFavorited ? 'btn-danger text-white' : 'btn-outline-danger bg-white' ?>">
                                    <i class="<?= $isFavorited ? 'fa-solid' : 'fa-regular' ?> fa-heart me-1" id="iconDetailFavorite"></i>
                                    <span id="textDetailFavorite"><?= $isFavorited ? 'Tersimpan di Favorit' : 'Simpan ke Favorit' ?></span>
                                </button>
                            </form>
                        <?php else: ?>
                            <a href="<?= base_url('login') ?>" class="btn btn-outline-secondary bg-white px-3 py-2 rounded-3 small">
                                <i class="fa-solid fa-lock me-1"></i> Masuk untuk Unduh & Favorit
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if (! session()->get('isLoggedIn')): ?>
                        <div class="mt-3 small text-muted">
                            <i class="fa-solid fa-circle-info text-danger me-1"></i>
                            Pengunjung tamu dapat membaca pratinjau <strong><?= (int) $book['jumlah_halaman_preview'] ?> halaman pertama</strong>.
                            <a href="<?= base_url('register') ?>" class="fw-bold text-decoration-none" style="color: #7b2cbf;">Daftar gratis</a> untuk membaca seluruh halaman.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

		<!-- Rekomendasi Buku Serupa -->
        <?php if (! empty($relatedBooks)): ?>
            <div class="mt-4">
                <h5 class="fw-bold text-white mb-3">
                    <i class="fa-solid fa-sparkles me-2"></i>Buku Terkait Lainnya
                </h5>
                <div class="row g-4">
                    <?php foreach ($relatedBooks as $rel): ?>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="glass-card book-card h-100 d-flex flex-column overflow-hidden">
                                <div class="book-cover-box">
                                    <a href="<?= base_url('buku/' . $rel['slug']) ?>" class="d-flex align-items-center justify-content-center w-100 h-100 text-decoration-none">
                                        <?php if (! empty($rel['cover_image'])): ?>
                                            <img src="<?= base_url('uploads/covers/' . $rel['cover_image']) ?>" class="book-cover-img" alt="<?= esc($rel['judul']) ?>">
                                        <?php else: ?>
                                            <div class="w-100 h-100 rounded-3 d-flex flex-column align-items-center justify-content-center text-center p-3 book-cover-img"
                                                 style="background: linear-gradient(135deg, #ff758f, #9d4edd); color: #fff;">
                                                <i class="fa-solid fa-book fa-3x mb-2"></i>
                                                <small class="fw-bold"><?= esc($rel['judul']) ?></small>
                                            </div>
                                        <?php endif; ?>
                                    </a>

                                    <span class="badge badge-jenjang position-absolute top-0 end-0 m-2 shadow-sm" style="z-index: 2;">
                                        <?= esc($rel['target_jenjang']) ?>
                                        <?= ! empty($rel['target_kelas']) ? ' &bull; ' . esc($rel['target_kelas']) : '' ?>
                                    </span>
                                </div>

                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <small class="text-danger fw-bold mb-1">
                                        <i class="fa-solid fa-tag me-1"></i><?= esc($rel['nama_kategori'] ?? 'Umum') ?>
                                    </small>
                                    <h6 class="fw-bold mb-1 text-truncate" title="<?= esc($rel['judul']) ?>">
                                        <a href="<?= base_url('buku/' . $rel['slug']) ?>" class="text-dark text-decoration-none">
                                            <?= esc($rel['judul']) ?>
                                        </a>
                                    </h6>
                                    <small class="text-muted mb-3"><i class="fa-solid fa-pen-nib me-1"></i><?= esc($rel['penulis'] ?: 'Anonim') ?></small>

                                    <a href="<?= base_url('buku/' . $rel['slug']) ?>" class="btn btn-kid-gradient btn-sm mt-auto w-100">
                                        <i class="fa-solid fa-circle-info me-1"></i> Detail & Baca
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Kontainer Popup Toast -->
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
        document.addEventListener('DOMContentLoaded', function () {
            const favForm   = document.getElementById('detailBookmarkForm');
            const favBtn    = document.getElementById('btnDetailFavorite');
            const favIcon   = document.getElementById('iconDetailFavorite');
            const favText   = document.getElementById('textDetailFavorite');
            const toastEl   = document.getElementById('favoriteToast');
            const toastMsg  = document.getElementById('favoriteToastMessage');
            const toastIcon = document.getElementById('favoriteToastIcon');
            const bsToast   = toastEl ? new bootstrap.Toast(toastEl, { delay: 2500 }) : null;

            favForm?.addEventListener('submit', async function (e) {
                e.preventDefault();
                favBtn.disabled = true;

                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        body: new FormData(this),
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const res = await response.json();

                    if (res.status === 'success') {
                        if (res.isFavorited) {
                            favBtn.className = 'btn px-4 py-2 rounded-3 fw-semibold btn-danger text-white';
                            favIcon.className = 'fa-solid fa-heart me-1';
                            favText.textContent = 'Tersimpan di Favorit';
                            toastEl.style.background = 'linear-gradient(45deg, #ff3b5c, #7b2cbf)';
                            toastIcon.className = 'fa-solid fa-heart';
                        } else {
                            favBtn.className = 'btn px-4 py-2 rounded-3 fw-semibold btn-outline-danger bg-white';
                            favIcon.className = 'fa-regular fa-heart me-1';
                            favText.textContent = 'Simpan ke Favorit';
                            toastEl.style.background = '#343a40';
                            toastIcon.className = 'fa-regular fa-heart';
                        }

                        if (res.csrfHash) {
                            const csrfInput = this.querySelector('input[name="<?= csrf_token() ?>"]');
                            if (csrfInput) csrfInput.value = res.csrfHash;
                        }

                        if (bsToast) {
                            toastMsg.textContent = res.message;
                            bsToast.show();
                        }
                    }
                } catch (err) {
                    console.error(err);
                } finally {
                    favBtn.disabled = false;
                }
            });
        });
    </script>
</body>
</html>
