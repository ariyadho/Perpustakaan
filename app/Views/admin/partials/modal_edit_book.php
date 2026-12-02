<div class="modal fade" id="editBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-0">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold" style="color: #5a189a;">
                    <i class="fa-solid fa-pen-to-square text-danger me-2"></i>Edit Data Buku
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editBookForm" action="" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body pt-0">
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Judul Buku *</label>
                        <input type="text" name="judul" id="edit_judul" class="form-control glass-input" required>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Kategori</label>
                            <select name="category_id" id="edit_category" class="form-select glass-input">
                                <option value="">-- Pilih --</option>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= esc($c['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Target Jenjang</label>
                            <select name="target_jenjang" id="edit_jenjang" class="form-select glass-input">
                                <option value="Semua">Semua Jenjang</option>
                                <option value="SD/MI">SD / MI</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                                <option value="Umum">Umum</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Penulis</label>
                            <input type="text" name="penulis" id="edit_penulis" class="form-control glass-input">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Batas Preview (Hal)</label>
                            <input type="number" name="jumlah_halaman_preview" id="edit_preview" class="form-control glass-input" min="1" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-8">
                            <label class="form-label small fw-bold">Penerbit</label>
                            <input type="text" name="penerbit" id="edit_penerbit" class="form-control glass-input">
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Tahun</label>
                            <input type="number" name="tahun_terbit" id="edit_tahun" class="form-control glass-input" placeholder="2026">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold">Sinopsis Singkat</label>
                        <textarea name="sinopsis" id="edit_sinopsis" rows="2" class="form-control glass-input"></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold">Ganti File PDF <span class="text-muted fw-normal">(Kosongkan jika tetap)</span></label>
                        <input type="file" name="file_pdf" id="edit_file_pdf" class="form-control glass-input" accept="application/pdf">
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold d-block">Pengaturan Sampul / Cover</label>
                        <div class="btn-group w-100 mb-2" role="group">
                            <input type="radio" class="btn-check" name="cover_source" id="edit_cover_keep" value="keep" checked>
                            <label class="btn btn-outline-secondary btn-sm" for="edit_cover_keep">Tetap</label>

                            <input type="radio" class="btn-check" name="cover_source" id="edit_cover_pdf" value="pdf">
                            <label class="btn btn-outline-primary btn-sm" for="edit_cover_pdf">Halaman 1 PDF</label>

                            <input type="radio" class="btn-check" name="cover_source" id="edit_cover_upload" value="upload">
                            <label class="btn btn-outline-primary btn-sm" for="edit_cover_upload">Upload Gambar</label>
                        </div>

                        <input type="hidden" name="generated_cover" id="edit_generated_cover">

                        <div id="edit_pdf_cover_box" class="text-center p-2 rounded-3 bg-white bg-opacity-50 border d-none">
                            <img id="edit_cover_preview" src="" alt="Preview Cover" class="img-fluid rounded shadow-sm d-none" style="max-height: 140px;">
                            <small id="edit_cover_status" class="text-muted d-block">Merender halaman 1 PDF...</small>
                        </div>

                        <div id="edit_upload_cover_box" class="d-none">
                            <input type="file" name="cover_image" class="form-control glass-input" accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kid-gradient btn-sm px-4">
                        <i class="fa-solid fa-check me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>