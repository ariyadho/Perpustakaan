<div class="tab-pane fade" id="tab-kategori" role="tabpanel">
    <div class="row g-4">
        <div class="col-md-5">
            <div class="glass-card p-4">
                <h6 class="fw-bold mb-3" style="color: #5a189a;">
                    <i class="fa-solid fa-folder-plus text-danger me-2"></i>Tambah Kategori Baru
                </h6>
                <form action="<?= base_url('admin/categories/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control glass-input" placeholder="Misal: Dongeng Nusantara, IPA, Sejarah" required>
                    </div>
                    <button type="submit" class="btn btn-kid-gradient w-100">
                        <i class="fa-solid fa-plus me-1"></i> Simpan Kategori
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-7">
            <div class="glass-card p-4">
                <h6 class="fw-bold mb-3" style="color: #5a189a;">
                    <i class="fa-solid fa-tags text-danger me-2"></i>Daftar Kategori Tersedia
                </h6>
                <?php if (empty($categories)): ?>
                    <p class="text-muted small mb-0">Belum ada kategori.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Kategori</th>
                                    <th class="text-end" style="width: 110px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $cat): ?>
                                    <tr>
                                        <td class="fw-semibold">
                                            <i class="fa-solid fa-tag text-danger me-2"></i><?= esc($cat['nama_kategori']) ?>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <button type="button" class="btn btn-sm btn-outline-warning btn-edit-category"
                                                title="Edit Kategori"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editCategoryModal"
                                                data-id="<?= $cat['id'] ?>"
                                                data-nama="<?= esc($cat['nama_kategori']) ?>">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <a href="<?= base_url('admin/categories/delete/' . $cat['id']) ?>"
                                               onclick="return confirm('Hapus kategori ini? Buku di dalamnya tidak akan terhapus.')"
                                               class="btn btn-sm btn-outline-danger" title="Hapus Kategori">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content glass-card border-0">
            <div class="modal-header border-bottom-0">
                <h6 class="modal-title fw-bold" style="color: #5a189a;">
                    <i class="fa-solid fa-pen text-danger me-1"></i> Edit Kategori
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCategoryForm" action="" method="post">
                <?= csrf_field() ?>
                <div class="modal-body pt-0">
                    <label class="form-label small fw-bold">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="edit_nama_kategori" class="form-control glass-input" required>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kid-gradient btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>