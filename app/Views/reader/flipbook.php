<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baca: <?= esc($book['judul']) ?></title>

    <!-- Favicon Font Awesome -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' stop-color='%23ff3b5c'/%3E%3Cstop offset='100%25' stop-color='%237b2cbf'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='16' fill='url(%23g)'/%3E%3Cg transform='translate(14, 14) scale(0.07)' fill='%23ffffff'%3E%3Cpath d='M160 96a96 96 0 1 1 192 0A96 96 0 1 1 160 96zm80 152V512l-48.4-24.2c-20.9-10.4-43.5-17-66.8-19.3l-96-9.6C12.5 457.2 0 443.5 0 427V224c0-17.7 14.3-32 32-32H62.3c63.6 0 125.6 19.6 177.7 56zm32 264V248c52.1-36.4 114.1-56 177.7-56H480c17.7 0 32 14.3 32 32V427c0 16.4-12.5 30.2-28.8 31.8l-96 9.6c-23.2 2.3-45.9 8.9-66.8 19.3L272 512z'/%3E%3C/g%3E%3C/svg%3E">

    <!-- CSS Lokal -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/glass-theme.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/flipbook.css') ?>">
</head>
<body class="glass-body d-flex flex-column min-vh-100" id="readerBody">

    <!-- Navbar Atas -->
    <nav class="navbar glass-navbar px-3 px-md-4 py-2 shadow-sm">
        <div class="container-fluid d-flex justify-content-between align-items-center gap-2">
            <!-- Kiri: Kembali & Judul Buku -->
            <div class="d-flex align-items-center gap-2 overflow-hidden">
                <a href="<?= base_url('/') ?>" class="btn btn-outline-dark btn-sm rounded-3 flex-shrink-0">
                    <i class="fa-solid fa-arrow-left me-1"></i> <span class="d-none d-sm-inline">Kembali</span>
                </a>
                <span class="fw-bold text-truncate" style="color: #5a189a; max-width: 260px;" title="<?= esc($book['judul']) ?>">
                    <i class="fa-solid fa-book-open text-danger me-1"></i> <?= esc($book['judul']) ?>
                </span>
            </div>

            <!-- Kanan: Status Akses & Alat Bantu (Zoom, Audio, Fullscreen) -->
            <div class="d-flex align-items-center gap-1 gap-md-2 flex-shrink-0">
                <!-- Kontrol Zoom -->
                <div class="btn-group btn-group-sm" role="group" aria-label="Zoom Controls">
                    <button type="button" id="btn-zoom-out" class="btn btn-outline-dark" title="Perkecil (Zoom Out)">
                        <i class="fa-solid fa-magnifying-glass-minus"></i>
                    </button>
                    <button type="button" id="btn-zoom-reset" class="btn btn-outline-dark fw-semibold" title="Reset Ukuran (100%)">
                        <span id="zoom-level-text">100%</span>
                    </button>
                    <button type="button" id="btn-zoom-in" class="btn btn-outline-dark" title="Perbesar (Zoom In)">
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </button>
                </div>

                <!-- Tombol Suara Kertas -->
                <button type="button" id="btn-toggle-sound" class="btn btn-outline-dark btn-sm rounded-3" title="Matikan/Nyalakan Suara Kertas">
                    <i class="fa-solid fa-volume-high text-danger" id="sound-icon"></i>
                </button>

                <?php if ($isLoggedIn && ! empty($book['is_live_readable'])): ?>
                    <button type="button" id="btn-gemini-live" class="btn btn-warning btn-sm rounded-pill fw-semibold px-3">
                        <i class="fa-solid fa-headset me-1" id="live-icon"></i>
                        <span id="live-label">Bacakan (Live)</span>
                    </button>
                <?php endif; ?>

                <!-- Tombol Fullscreen -->
                <button type="button" id="btn-fullscreen" class="btn btn-outline-dark btn-sm rounded-3" title="Layar Penuh">
                    <i class="fa-solid fa-expand" id="fullscreen-icon"></i>
                </button>

                <?php if (! $isLoggedIn): ?>
                    <a href="<?= base_url('register') ?>" class="btn btn-kid-gradient btn-sm ms-1">
                        <i class="fa-solid fa-lock-open me-1"></i> <span class="d-none d-md-inline">Daftar Full Akses</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Area Utama Flipbook -->
    <main id="flipbook-wrapper" class="flex-grow-1">
        <!-- Indikator Loading -->
        <div id="loading-indicator" class="glass-card p-4 text-center" style="max-width: 360px;">
            <div class="spinner-border text-danger mb-3" role="status" style="width: 3rem; height: 3rem;"></div>
            <h6 class="fw-bold mb-1" style="color: #5a189a;">Menyiapkan Halaman Buku...</h6>
            <small class="text-muted" id="loading-progress">Mengunduh dokumen PDF...</small>
        </div>

        <!-- Panggung Zoom & Kontainer Flipbook -->
        <div id="flipbook-zoom-stage" style="display: none;">
            <div id="flipbook-container"></div>
        </div>
    </main>

    <!-- Kontrol Navigasi & Jump to Page Bawah -->
    <footer class="glass-navbar py-2 px-3 border-top">
        <div class="container d-flex flex-wrap justify-content-center align-items-center gap-2 gap-md-3">
            <!-- Tombol Sebelumnya -->
            <button id="btn-prev" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-semibold" disabled>
                <i class="fa-solid fa-chevron-left me-1"></i> <span class="d-none d-sm-inline">Sebelumnya</span>
            </button>

            <!-- Info Halaman -->
            <span id="page-info" class="badge bg-dark px-3 py-2 rounded-pill small">
                Memuat...
            </span>

            <!-- Input Lompat Halaman (Jump to Page) -->
            <form id="jump-page-form" class="d-flex align-items-center gap-1" title="Lompat ke nomor halaman">
                <input type="number" id="jump-page-input" class="form-control form-control-sm text-center rounded-pill"
                       style="width: 72px;" min="1" placeholder="Hal..." disabled>
                <button type="submit" id="btn-jump-page" class="btn btn-outline-primary btn-sm rounded-pill px-2" disabled>
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                </button>
            </form>

            <!-- Tombol Berikutnya -->
            <button id="btn-next" class="btn btn-kid-gradient btn-sm rounded-pill px-3" disabled>
                <span class="d-none d-sm-inline">Berikutnya</span> <i class="fa-solid fa-chevron-right ms-1"></i>
            </button>
        </div>
    </footer>

    <!-- Audio Efek Suara Kertas (Opsional jika file .mp3 tersedia di lokal) -->
    <audio id="page-flip-audio" src="<?= base_url('assets/audio/page-flip.mp3') ?>" preload="auto"></audio>

    <!-- Konfigurasi dari PHP ke JavaScript -->
    <script>
        window.READER_CONFIG = {
            bookId: <?= (int) $book['id'] ?>,
            bookTitle: <?= json_encode($book['judul']) ?>,
            pdfUrl: <?= json_encode($pdfStreamUrl) ?>,
            workerSrc: <?= json_encode(base_url('assets/vendor/pdfjs/pdf.worker.mjs')) ?>,
            isLoggedIn: <?= $isLoggedIn ? 'true' : 'false' ?>,
            maxPreview: <?= (int) $maxPreview ?>,
            lastPage: <?= (int) $lastPage ?>,
            loginUrl: <?= json_encode(base_url('login')) ?>,
            registerUrl: <?= json_encode(base_url('register')) ?>,
            saveProgressUrl: <?= json_encode(base_url('baca/save-progress')) ?>,
            csrfName: <?= json_encode(csrf_token()) ?>,
            csrfHash: <?= json_encode(csrf_hash()) ?>,
	    liveConfigUrl: "<?= base_url('baca/live-config') ?>"
        };
    </script>

    <!-- JS Lokal -->
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/page-flip/page-flip.browser.js') ?>"></script>
    <script src="<?= base_url('assets/js/gemini-live-reader.js?v=6') ?>"></script>
    <script type="module" src="<?= base_url('assets/js/flipbook-reader.js?v=6') ?>"></script>
</body>
</html>
