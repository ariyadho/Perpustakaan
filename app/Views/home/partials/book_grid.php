<!-- Bilah Informasi & Pengaturan Jumlah Buku per Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 px-2">
    <span class="text-white small fw-semibold">
        <i class="fa-solid fa-book me-1"></i> Menampilkan <?= count($books) ?> dari <?= (int) $totalBooks ?> buku
    </span>

    <div class="d-flex align-items-center gap-2">
        <label for="per_page" class="text-white small fw-semibold text-nowrap">Tampilkan:</label>
        <select id="per_page" class="form-select form-select-sm rounded-3" style="width: auto;">
            <option value="10" <?= $perPage === 12 ? 'selected' : '' ?>>12 buku</option>
            <option value="20" <?= $perPage === 24 ? 'selected' : '' ?>>24 buku</option>
            <option value="30" <?= $perPage === 36 ? 'selected' : '' ?>>36 buku</option>
        </select>
    </div>
</div>

<!-- Daftar Rak Buku -->
<div class="row g-4">
    <?php if (empty($books)): ?>
        <div class="col-12">
            <div class="glass-card p-5 text-center">
                <i class="fa-solid fa-book-open fa-3x text-muted mb-3"></i>
                <h5>Buku tidak ditemukan.</h5>
                <p class="text-muted small mb-0">Coba gunakan kata kunci lain atau ubah filter jenjang dan kelas.</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($books as $book): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="glass-card book-card h-100 d-flex flex-column overflow-hidden">
                    <div class="book-cover-box">
                        <a href="<?= base_url('buku/' . $book['slug']) ?>" class="d-flex align-items-center justify-content-center w-100 h-100 text-decoration-none">
                            <?php if (! empty($book['cover_image'])): ?>
                                <img src="<?= base_url('uploads/covers/' . $book['cover_image']) ?>" class="book-cover-img" alt="<?= esc($book['judul']) ?>">
                            <?php else: ?>
                                <div class="w-100 h-100 rounded-3 d-flex flex-column align-items-center justify-content-center text-center p-3 book-cover-img"
                                     style="background: linear-gradient(135deg, #ff758f, #9d4edd); color: #fff;">
                                    <i class="fa-solid fa-book fa-3x mb-2"></i>
                                    <small class="fw-bold"><?= esc($book['judul']) ?></small>
                                </div>
                            <?php endif; ?>
                        </a>

                        <?php if (session()->get('isLoggedIn')): ?>
                            <?php $isFavorited = in_array($book['id'], $bookmarkedIds ?? []); ?>
                            <form action="<?= base_url('member/bookmark/toggle/' . $book['id']) ?>" method="post" class="position-absolute top-0 start-0 m-2 bookmark-form" style="z-index: 2;">
                                <?= csrf_field() ?>
                                <button type="submit"
                                        class="btn btn-sm rounded-circle shadow-sm <?= $isFavorited ? 'btn-danger text-white' : 'btn-light text-danger' ?>"
                                        title="<?= $isFavorited ? 'Hapus dari Favorit' : 'Simpan ke Favorit' ?>">
                                    <i class="<?= $isFavorited ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                                </button>
                            </form>
                        <?php endif; ?>

                        <span class="badge badge-jenjang position-absolute top-0 end-0 m-2 shadow-sm" style="z-index: 2;">
                            <?= esc($book['target_jenjang']) ?>
                            <?= ! empty($book['target_kelas']) ? ' &bull; ' . esc($book['target_kelas']) : '' ?>
                        </span>
                    </div>

                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <small class="text-danger fw-bold mb-1">
                            <i class="fa-solid fa-tag me-1"></i><?= esc($book['nama_kategori'] ?? 'Umum') ?>
                        </small>
                        <h6 class="fw-bold mb-1 text-truncate" title="<?= esc($book['judul']) ?>">
                            <a href="<?= base_url('buku/' . $book['slug']) ?>" class="text-dark text-decoration-none">
                                <?= esc($book['judul']) ?>
                            </a>
                        </h6>
                        <small class="text-muted mb-3"><i class="fa-solid fa-pen-nib me-1"></i><?= esc($book['penulis'] ?: 'Anonim') ?></small>

                        <a href="<?= base_url('buku/' . $book['slug']) ?>" class="btn btn-kid-gradient btn-sm mt-auto w-100">
                            <i class="fa-solid fa-circle-info me-1"></i> Detail & Baca
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Navigasi Halaman (Pagination) -->
<?php if ($pager->getPageCount() > 1): ?>
    <div class="glass-card p-3 mt-4" id="ajaxPaginationBox">
        <?= $pager->links('default', 'glass_pager') ?>
    </div>
<?php endif; ?>
