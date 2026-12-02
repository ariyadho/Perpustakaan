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

    <div class="glass-card p-4 p-md-5" style="max-width: 480px; width: 100%;">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow"
                 style="width: 72px; height: 72px; background: linear-gradient(45deg, #ff3b5c, #7b2cbf); color: #fff;">
                <i class="fa-solid fa-wand-magic-sparkles fa-2x"></i>
            </div>
            <h3 class="fw-bold mb-1" style="color: #5a189a;">Daftar Sahabat Baca</h3>
            <p class="text-muted small">Gratis & cepat! Tanpa perlu email atau NISN</p>
        </div>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger rounded-4 small">
                <ul class="mb-0 ps-3">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('register') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold small"><i class="fa-solid fa-face-smile text-danger me-1"></i> Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control glass-input" placeholder="Contoh: Budi Santoso" value="<?= old('nama_lengkap') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small"><i class="fa-solid fa-at me-1" style="color: #7b2cbf;"></i> Username (Untuk Login)</label>
                <input type="text" name="username" class="form-control glass-input" placeholder="Contoh: budi123 (tanpa spasi)" value="<?= old('username') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small"><i class="fa-solid fa-graduation-cap text-danger me-1"></i> Kategori / Jenjang Pendidikan</label>
                <select name="kategori_user" class="form-select glass-input" required>
                    <option value="">-- Pilih Jenjang Kamu --</option>
                    <option value="SD/MI" <?= old('kategori_user') == 'SD/MI' ? 'selected' : '' ?>>SD / MI</option>
                    <option value="SMP" <?= old('kategori_user') == 'SMP' ? 'selected' : '' ?>>SMP / MTs</option>
                    <option value="SMA" <?= old('kategori_user') == 'SMA' ? 'selected' : '' ?>>SMA / SMK / MA</option>
                    <option value="Umum" <?= old('kategori_user') == 'Umum' ? 'selected' : '' ?>>Umum / Guru / Orang Tua</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small"><i class="fa-solid fa-key me-1" style="color: #7b2cbf;"></i> Buat Kata Sandi</label>
                <input type="password" name="password" class="form-control glass-input" placeholder="Minimal 5 huruf/angka" required>
            </div>

            <button type="submit" class="btn btn-kid-gradient w-100 mb-3">
                <i class="fa-solid fa-rocket me-2"></i> Daftar & Mulai Membaca
            </button>
        </form>

        <div class="text-center mt-2">
            <p class="small mb-0">Sudah punya akun?
                <a href="<?= base_url('login') ?>" class="fw-bold text-decoration-none" style="color: #7b2cbf;">Masuk di sini</a>
            </p>
        </div>
    </div>

</body>
</html>