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
    <link rel="stylesheet" href="<?= base_url('assets/css/admin-dashboard.css') ?>">
</head>
<body class="glass-body">

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="admin-wrapper">
        <?= $this->include('admin/partials/sidebar') ?>

        <main class="admin-content">
            <!-- Header Atas -->
            <div class="glass-card p-3 px-4 mb-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-kid-gradient btn-sm d-lg-none" id="openSidebarBtn">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h5 class="fw-bold mb-0" style="color: #5a189a;" id="pageHeaderTitle">
                        <i class="fa-solid fa-sparkles text-danger me-2"></i>Ringkasan Perpustakaan
                    </h5>
                </div>
                <span class="small text-muted d-none d-sm-inline">
                    <i class="fa-regular fa-calendar me-1"></i> <?= date('d M Y') ?>
                </span>
            </div>

            <!-- Notifikasi Flashdata -->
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

            <!-- Konten Dinamis -->
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <?= $this->include('admin/partials/modal_edit_book') ?>

    <script>
        window.ADMIN_CONFIG = {
            workerSrc: <?= json_encode(base_url('assets/vendor/pdfjs/pdf.worker.mjs')) ?>,
            updateBookUrl: <?= json_encode(base_url('admin/books/update')) ?>,
            updateCategoryUrl: <?= json_encode(base_url('admin/categories/update')) ?>,
            streamPdfUrl: <?= json_encode(base_url('stream-pdf')) ?>
        };
        window.ADMIN_BASE_URL = "<?= base_url('admin') ?>";
        window.ADMIN_ACTIVE_TAB = "<?= esc(session()->getFlashdata('active_tab') ?? '') ?>";
    </script>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/admin-dashboard.js?v=' . filemtime(FCPATH . 'assets/js/admin-dashboard.js')) ?>"></script>
</body>
</html>
