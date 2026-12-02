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
<body class="glass-body d-flex align-items-center justify-content-center p-3">

    <div class="glass-card p-4 p-md-5" style="max-width: 440px; width: 100%;">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow"
                 style="width: 72px; height: 72px; background: linear-gradient(45deg, #ff3b5c, #7b2cbf); color: #fff;">
                <i class="fa-solid fa-book-open-reader fa-2x"></i>
            </div>
            <h3 class="fw-bold mb-1" style="color: #5a189a;">Selamat Datang!</h3>
            <p class="text-muted small">Masuk untuk membuka seluruh halaman buku cerita & pelajaran</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger rounded-4 small">
                <i class="fa-solid fa-circle-exclamation me-1"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success rounded-4 small">
                <i class="fa-solid fa-circle-check me-1"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold small"><i class="fa-solid fa-user text-danger me-1"></i> Username</label>
                <input type="text" name="username" class="form-control glass-input" placeholder="Masukkan username kamu" value="<?= old('username') ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small"><i class="fa-solid fa-lock text-primary me-1" style="color: #7b2cbf !important;"></i> Kata Sandi</label>
                <input type="password" name="password" class="form-control glass-input" placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" class="btn btn-kid-gradient w-100 mb-3">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Sekarang
            </button>
        </form>

        <div class="text-center mt-3">
            <p class="small mb-2">Belum punya akun pembaca?
                <a href="<?= base_url('register') ?>" class="fw-bold text-decoration-none" style="color: #ff3b5c;">Daftar Gratis</a>
            </p>
            <a href="<?= base_url('/') ?>" class="small text-muted text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Rak Buku
            </a>
        </div>
    </div>

</body>
</html>