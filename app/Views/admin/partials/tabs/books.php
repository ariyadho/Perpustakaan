<div class="tab-pane fade" id="tab-koleksi" role="tabpanel">
    <div class="glass-card p-4">
        <!-- Header & Tombol Utama -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-0" style="color: #5a189a;">
                    <i class="fa-solid fa-layer-group text-danger me-2"></i>Daftar Koleksi Buku
                </h5>
                <small class="text-muted">Total seluruh koleksi: <strong><?= count($books) ?></strong> buku</small>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Tombol Hapus Massal (Muncul otomatis jika ada checkbox dicentang) -->
                <form action="<?= base_url('admin/books/bulk-delete') ?>" method="post" id="bulkDeleteForm" class="d-none"
                      onsubmit="return confirm('Hapus semua buku yang dicentang secara permanen?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="book_ids" id="bulkDeleteIds">
                    <button type="submit" class="btn btn-danger btn-sm rounded-3 fw-semibold">
                        <i class="fa-solid fa-trash-can me-1"></i> Hapus Terpilih (<span id="selectedBookCount">0</span>)
                    </button>
                </form>

                <button type="button" class="btn btn-kid-gradient btn-sm" onclick="switchSidebarTab('#tab-tambah-buku')">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Buku
                </button>
            </div>
        </div>

        <!-- Bilah Filter, Pencarian & Sorting -->
        <div class="p-3 rounded-4 bg-white bg-opacity-75 border mb-3">
            <div class="row g-2 align-items-center">
                <!-- Pencarian Kata Kunci -->
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" id="adminBookSearch" class="form-control border-start-0" placeholder="Judul, penulis, penerbit...">
                    </div>
                </div>

                <!-- Filter Jenjang -->
                <div class="col-6 col-md-2">
                    <select id="adminFilterJenjang" class="form-select form-select-sm">
                        <option value="">Semua Jenjang</option>
                        <option value="Semua">Semua Jenjang (Umum)</option>
                        <option value="SD/MI">SD / MI</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA">SMA</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>

                <!-- Filter Kelas Dinamis -->
                <div class="col-6 col-md-2">
                    <select id="adminFilterKelas" class="form-select form-select-sm" disabled>
                        <option value="">Semua Kelas</option>
                    </select>
                </div>

                <!-- Filter Kategori -->
                <div class="col-6 col-md-2">
                    <select id="adminFilterCategory" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= esc($cat['id']) ?>"><?= esc($cat['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Urutkan (Sorting) -->
                <div class="col-6 col-md-2">
                    <select id="adminSortBooks" class="form-select form-select-sm">
                        <option value="newest">Urut: Terbaru</option>
                        <option value="oldest">Urut: Terlama</option>
                        <option value="title_asc">Judul: A - Z</option>
                        <option value="title_desc">Judul: Z - A</option>
                        <option value="preview_desc">Preview Terbanyak</option>
                    </select>
                </div>

                <!-- Reset Filter -->
                <div class="col-12 col-md-1 text-end">
                    <button type="button" id="adminResetBookFilter" class="btn btn-outline-secondary btn-sm w-100" title="Reset Semua Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Tabel Koleksi Buku -->
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0" id="adminBooksTable">
                <thead>
                    <tr>
                        <th style="width: 36px;">
                            <input type="checkbox" class="form-check-input" id="checkAllBooks" title="Pilih Semua di Halaman Ini">
                        </th>
                        <th>Sampul</th>
                        <th>Judul & Kategori</th>
                        <th>Penulis / Penerbit</th>
                        <th>Jenjang & Kelas</th>
                        <th>Preview</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="adminBooksTbody">
                    <?php if (empty($books)): ?>
                        <tr class="no-data-row">
                            <td colspan="7" class="text-center text-muted py-4">Belum ada koleksi buku.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($books as $b): ?>
                            <tr class="book-row"
                                data-id="<?= (int) $b['id'] ?>"
                                data-judul="<?= esc(strtolower($b['judul']), 'attr') ?>"
                                data-penulis="<?= esc(strtolower(($b['penulis'] ?? '') . ' ' . ($b['penerbit'] ?? '')), 'attr') ?>"
                                data-jenjang="<?= esc($b['target_jenjang'], 'attr') ?>"
                                data-kelas="<?= esc($b['target_kelas'] ?? '', 'attr') ?>"
                                data-category="<?= esc($b['category_id'] ?? '', 'attr') ?>"
                                data-preview="<?= (int) $b['jumlah_halaman_preview'] ?>">
                                <td>
                                    <input type="checkbox" class="form-check-input book-checkbox" value="<?= (int) $b['id'] ?>">
                                </td>
                                <td>
                                    <?php if (! empty($b['cover_image'])): ?>
                                        <img src="<?= base_url('uploads/covers/' . $b['cover_image']) ?>" alt="Cover" class="rounded shadow-sm" style="width: 40px; height: 54px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 54px; background: #9d4edd;">
                                            <i class="fa-solid fa-book"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($b['judul']) ?></div>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle">
                                        <?= esc($b['nama_kategori'] ?? 'Tanpa Kategori') ?>
                                    </span>
                                </td>
                                <td>
                                    <div><?= esc($b['penulis'] ?: '-') ?></div>
                                    <?php if (! empty($b['penerbit'])): ?>
                                        <small class="text-muted"><?= esc($b['penerbit']) ?> <?= ! empty($b['tahun_terbit']) ? '(' . esc($b['tahun_terbit']) . ')' : '' ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-jenjang"><?= esc($b['target_jenjang']) ?></span>
                                    <?php if (! empty($b['target_kelas'])): ?>
                                        <span class="badge bg-light text-dark border"><?= esc($b['target_kelas']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= (int) $b['jumlah_halaman_preview'] ?> hal</td>
                                <td class="text-nowrap">
                                    <a href="<?= base_url('buku/' . $b['slug']) ?>" class="btn btn-sm btn-outline-info" title="Lihat Detail & Sinopsis">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('baca/' . $b['slug']) ?>" class="btn btn-sm btn-outline-primary" title="Buka Flipbook">
                                        <i class="fa-solid fa-book-open"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-warning btn-edit-book"
                                        title="Edit Buku"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editBookModal"
                                        data-id="<?= (int) $b['id'] ?>"
                                        data-judul="<?= esc($b['judul'], 'attr') ?>"
                                        data-category="<?= esc($b['category_id'] ?? '', 'attr') ?>"
                                        data-jenjang="<?= esc($b['target_jenjang'], 'attr') ?>"
                                        data-kelas="<?= esc($b['target_kelas'] ?? '', 'attr') ?>"
                                        data-penulis="<?= esc($b['penulis'] ?? '', 'attr') ?>"
                                        data-penerbit="<?= esc($b['penerbit'] ?? '', 'attr') ?>"
                                        data-tahun="<?= esc($b['tahun_terbit'] ?? '', 'attr') ?>"
                                        data-sinopsis="<?= esc($b['sinopsis'] ?? '', 'attr') ?>"
                                        data-live="<?= (int) ($b['is_live_readable'] ?? 0) ?>"
                                        data-preview="<?= (int) $b['jumlah_halaman_preview'] ?>">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <a href="<?= base_url('download/' . $b['slug']) ?>" class="btn btn-sm btn-outline-success" title="Unduh File PDF">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                    <a href="<?= base_url('admin/books/delete/' . $b['id']) ?>" onclick="return confirm('Hapus buku ini secara permanen?')" class="btn btn-sm btn-outline-danger" title="Hapus Buku">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Footer Paginasi & Pilihan Jumlah Baris -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-2 border-top">
            <div class="d-flex align-items-center gap-2">
                <small class="text-muted" id="adminBookPageInfo">Menampilkan 0 buku</small>
                <select id="adminBookPerPage" class="form-select form-select-sm" style="width: auto;">
                    <option value="10" selected>10 / hal</option>
                    <option value="25">25 / hal</option>
                    <option value="50">50 / hal</option>
                    <option value="100">100 / hal</option>
                </select>
            </div>
            <ul class="pagination pagination-sm mb-0 gap-1" id="adminBookPagination"></ul>
        </div>
    </div>
</div>

<!-- Modal Edit Buku -->
<div class="modal fade" id="editBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: #5a189a;">
                    <i class="fa-solid fa-pen-to-square text-danger me-2"></i>Edit Informasi Buku
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editBookForm" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Judul Buku *</label>
                            <input type="text" name="judul" id="edit_book_judul" class="form-control glass-input" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kategori</label>
                            <select name="category_id" id="edit_book_category" class="form-select glass-input">
                                <option value="">-- Tanpa Kategori --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= esc($cat['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Target Jenjang *</label>
                            <select name="target_jenjang" id="edit_book_jenjang" class="form-select glass-input" required>
                                <option value="Semua">Semua Jenjang</option>
                                <option value="SD/MI">SD / MI</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                                <option value="Umum">Umum</option>
                            </select>
                        </div>
                        <div class="col-md-4" id="edit_book_kelas_wrapper">
                            <label class="form-label small fw-bold">Target Kelas</label>
                            <select name="target_kelas" id="edit_book_kelas" class="form-select glass-input">
                                <option value="">Semua Kelas</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Halaman Preview Tamu</label>
                            <input type="number" name="jumlah_halaman_preview" id="edit_book_preview" class="form-control glass-input" min="1" max="20">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Penulis</label>
                            <input type="text" name="penulis" id="edit_book_penulis" class="form-control glass-input">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Penerbit</label>
                            <input type="text" name="penerbit" id="edit_book_penerbit" class="form-control glass-input">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" id="edit_book_tahun" class="form-control glass-input">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold">Sinopsis</label>
                            <textarea name="sinopsis" id="edit_book_sinopsis" class="form-control glass-input" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <div class="form-check form-switch p-2 px-3 rounded-3 bg-light border">
                                <input class="form-check-input ms-0 me-2" type="checkbox" role="switch"
                                    name="is_live_readable" id="edit_book_live" value="1">
                                <label class="form-check-label small fw-bold" for="edit_book_live">
                                    <i class="fa-solid fa-headset text-primary me-1"></i> Bisa Baca Live (AI)
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Ganti Gambar Sampul (Opsional)</label>
                            <input type="file" name="cover_image" class="form-control glass-input" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kid-gradient px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
