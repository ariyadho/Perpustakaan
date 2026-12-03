<!-- Info Jumlah & Pilihan Per Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="text-white small">
        Menampilkan <strong><?= count($books) ?></strong> dari <strong><?= (int) $totalBooks ?></strong> koleksi buku
    </div>

    <div class="d-flex align-items-center gap-2">
        <label for="per_page" class="text-white small fw-semibold text-nowrap">Tampilkan:</label>
        <select id="per_page" class="form-select form-select-sm rounded-3" style="width: auto;">
            <option value="12" <?= (int) $perPage === 12 ? 'selected' : '' ?>>12 buku</option>
            <option value="24" <?= (int) $perPage === 24 ? 'selected' : '' ?>>24 buku</option>
            <option value="36" <?= (int) $perPage === 36 ? 'selected' : '' ?>>36 buku</option>
        </select>
    </div>
</div>

<!-- Grid Rak Buku Responsif -->
<?php if (empty($books)): ?>
    <div class="glass-card p-5 text-center">
        <i class="fa-solid fa-book-open fa-3x text-muted mb-3"></i>
        <h5 class="fw-bold text-dark">Buku tidak ditemukan</h5>
        <p class="text-muted mb-0">Coba ubah kata kunci pencarian atau pilih jenjang/kategori lainnya.</p>
    </div>
<?php else: ?>
    <div class="row g-3 g-md-4">
        <?php foreach ($books as $b): ?>
            <?php $isSaved = in_array((int) $b['id'], $bookmarkedIds ?? [], true); ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="glass-card book-card h-100 d-flex flex-column overflow-hidden">
                    <!-- Kotak Sampul Rasio 3:4 Responsif -->
                    <div class="book-cover-box">
                        <a href="<?= base_url('buku/' . $b['slug']) ?>" class="d-flex align-items-center justify-content-center w-100 h-100 text-decoration-none">
                            <?php if (! empty($b['cover_image'])): ?>
                                <img src="<?= base_url('uploads/covers/' . $b['cover_image']) ?>"
                                     class="book-cover-img"
                                     alt="<?= esc($b['judul']) ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="w-100 h-100 rounded-3 d-flex flex-column align-items-center justify-content-center text-center p-3 book-cover-img"
                                     style="background: linear-gradient(135deg, #ff758f, #9d4edd); color: #fff;">
                                    <i class="fa-solid fa-book fa-3x mb-2"></i>
                                    <small class="fw-bold line-clamp-2"><?= esc($b['judul']) ?></small>
                                </div>
                            <?php endif; ?>
                        </a>

                        <!-- Badge Jenjang & Kelas -->
                        <span class="badge badge-jenjang position-absolute top-0 end-0 m-2 shadow-sm" style="z-index: 2;">
                            <?= esc($b['target_jenjang']) ?>
                            <?= ! empty($b['target_kelas']) ? ' &bull; ' . esc($b['target_kelas']) : '' ?>
                        </span>

                        <!-- Tombol Favorit (Jika Login) -->
                        <?php if (session()->get('isLoggedIn')): ?>
                            <form action="<?= base_url('member/bookmark/toggle/' . $b['id']) ?>" method="post" class="bookmark-form position-absolute top-0 start-0 m-2" style="z-index: 2;">
                                <?= csrf_field() ?>
                                <button type="submit"
                                        class="btn btn-sm rounded-circle shadow-sm <?= $isSaved ? 'btn-danger text-white' : 'btn-light text-danger' ?>"
                                        style="width: 32px; height: 32px; padding: 0;"
                                        title="Simpan ke Favorit">
                                    <i class="<?= $isSaved ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <!-- Informasi Buku -->
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <small class="text-danger fw-bold mb-1 text-truncate">
                            <i class="fa-solid fa-tag me-1"></i><?= esc($b['nama_kategori'] ?? 'Umum') ?>
                        </small>

                        <h6 class="fw-bold mb-1 text-truncate" title="<?= esc($b['judul']) ?>">
                            <a href="<?= base_url('buku/' . $b['slug']) ?>" class="text-dark text-decoration-none">
                                <?= esc($b['judul']) ?>
                            </a>
                        </h6>

                        <small class="text-muted mb-3 text-truncate">
                            <i class="fa-solid fa-pen-nib me-1"></i><?= esc($b['penulis'] ?: 'Anonim') ?>
                        </small>

                        <div class="d-flex gap-1 mt-auto">
                            <a href="<?= base_url('buku/' . $b['slug']) ?>" class="btn btn-kid-gradient btn-sm flex-grow-1 fw-semibold">
                                <i class="fa-solid fa-book-open me-1"></i> Detail & Baca
                            </a>
                            
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Navigasi Halaman (Pagination) -->
<?php if ($pager->getPageCount() > 1): ?>
    <div class="glass-card p-3 mt-4" id="ajaxPaginationBox">
        <?= $pager->links('default', 'glass_pager') ?>
    </div>
<?php endif; ?>