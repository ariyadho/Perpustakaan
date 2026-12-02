<div class="row g-3">
    <?php if (empty($favorit)): ?>
        <div class="col-12">
            <div class="glass-card p-5 text-center text-muted">
                <i class="fa-regular fa-heart fa-3x mb-3 opacity-50"></i>
                <h6>Belum ada buku favorit. Klik ikon hati pada katalog buku untuk menyimpannya di sini.</h6>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($favorit as $fav): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="glass-card h-100 d-flex flex-column overflow-hidden">
                    <div style="height: 190px; background: #f3e8ff;">
                        <?php if (! empty($fav['cover_image'])): ?>
                            <img src="<?= base_url('uploads/covers/' . $fav['cover_image']) ?>" class="w-100 h-100 object-fit-cover">
                        <?php else: ?>
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white" style="background: #9d4edd;">
                                <i class="fa-solid fa-book fa-3x"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <h6 class="fw-bold text-truncate mb-2"><?= esc($fav['judul']) ?></h6>
                        <div class="d-flex gap-1 mt-auto">
                            <a href="<?= base_url('baca/' . $fav['slug']) ?>" class="btn btn-kid-gradient btn-sm flex-grow-1">Baca</a>
                            <form action="<?= base_url('member/bookmark/toggle/' . $fav['id']) ?>" method="post" class="bookmark-form" data-book-id="<?= $fav['id'] ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus dari Favorit">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>