<div class="tab-pane fade" id="tab-tambah-buku" role="tabpanel">
    <div class="glass-card p-4">
        <h5 class="fw-bold mb-3" style="color: #5a189a;">
            <i class="fa-solid fa-cloud-arrow-up text-danger me-2"></i>Unggah Koleksi Buku Baru
        </h5>

        <form action="<?= base_url('admin/books/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Judul Buku *</label>
                    <input type="text" name="judul" class="form-control glass-input" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Kategori</label>
                    <select name="category_id" class="form-select glass-input">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= esc($cat['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Halaman Preview Tamu</label>
                    <input type="number" name="jumlah_halaman_preview" class="form-control glass-input" value="5" min="2" max="20">
                </div>

                <!-- Target Jenjang & Target Kelas -->
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Target Jenjang *</label>
                    <select name="target_jenjang" id="add_target_jenjang" class="form-select glass-input" required>
                        <option value="Semua">Semua Jenjang</option>
                        <option value="SD/MI">SD / MI</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA">SMA</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>
                <div class="col-md-4" id="add_target_kelas_wrapper" style="display: none;">
                    <label class="form-label small fw-bold">Target Kelas</label>
                    <select name="target_kelas" id="add_target_kelas" class="form-select glass-input">
                        <option value="">Semua Kelas</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Penulis</label>
                    <input type="text" name="penulis" class="form-control glass-input">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control glass-input">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control glass-input" placeholder="2026">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">File Buku (PDF, Maks 50MB) *</label>
                    <input type="file" name="file_pdf" id="file_pdf_input" class="form-control glass-input" accept="application/pdf" required>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold">Sinopsis / Deskripsi Singkat</label>
                    <textarea name="sinopsis" class="form-control glass-input" rows="2"></textarea>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch p-2 px-3 rounded-3 bg-white bg-opacity-75 border w-100">
                        <input class="form-check-input ms-0 me-2" type="checkbox" role="switch"
                            name="is_live_readable" id="add_is_live_readable" value="1">
                        <label class="form-check-label small fw-bold" for="add_is_live_readable">
                            <i class="fa-solid fa-headset text-primary me-1"></i> Bisa Baca Live (AI)
                        </label>
                    </div>
                </div>

                <!-- Pilihan Sampul Buku -->
                <div class="col-12">
                    <label class="form-label small fw-bold d-block">Sumber Sampul Buku</label>
                    <div class="d-flex flex-wrap gap-3 mb-2">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="cover_option" id="opt_auto" value="auto" checked>
                            <label class="form-check-label small fw-semibold" for="opt_auto">Otomatis dari Halaman 1 PDF</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="cover_option" id="opt_upload" value="upload">
                            <label class="form-check-label small fw-semibold" for="opt_upload">Unggah Gambar Manual</label>
                        </div>
                    </div>

                    <div id="box_auto_cover" class="p-3 rounded-4 bg-white bg-opacity-75 border text-center" style="max-width: 240px;">
                        <input type="hidden" name="auto_cover_base64" id="auto_cover_base64">
                        <img id="cover_preview_img" src="" alt="Preview Sampul" class="img-fluid rounded shadow-sm d-none mb-2" style="max-height: 180px;">
                        <small class="text-muted d-block" id="cover_status_text">Pilih file PDF untuk melihat pratinjau sampul.</small>
                    </div>

                    <div id="box_upload_cover" class="d-none">
                        <input type="file" name="cover_image" class="form-control glass-input" accept="image/*">
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-kid-gradient px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan & Terbitkan Buku
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<script type="module">
    import * as pdfjsLib from "<?= base_url('assets/vendor/pdfjs/pdf.mjs') ?>";

    pdfjsLib.GlobalWorkerOptions.workerSrc = "<?= base_url('assets/vendor/pdfjs/pdf.worker.mjs') ?>";

    document.addEventListener('DOMContentLoaded', function () {
        const pdfInput       = document.getElementById('file_pdf_input');
        const optAuto        = document.getElementById('opt_auto');
        const optUpload      = document.getElementById('opt_upload');
        const boxAuto        = document.getElementById('box_auto_cover');
        const boxUpload      = document.getElementById('box_upload_cover');
        const base64Input    = document.getElementById('auto_cover_base64');
        const previewImg     = document.getElementById('cover_preview_img');
        const statusText     = document.getElementById('cover_status_text');
        const submitBtn      = pdfInput?.closest('form')?.querySelector('button[type="submit"]');

        // Toggle tampilan pilihan sumber sampul
        function toggleCoverOption() {
            if (optUpload && optUpload.checked) {
                boxAuto?.classList.add('d-none');
                boxUpload?.classList.remove('d-none');
            } else {
                boxAuto?.classList.remove('d-none');
                boxUpload?.classList.add('d-none');
            }
        }

        optAuto?.addEventListener('change', toggleCoverOption);
        optUpload?.addEventListener('change', toggleCoverOption);

        // Ekstrak halaman 1 PDF otomatis saat file PDF dipilih
        pdfInput?.addEventListener('change', async function (e) {
            const file = e.target.files[0];
            if (!file) return;

            base64Input.value = '';
            previewImg.classList.add('d-none');
            statusText.innerHTML = '<span class="spinner-border spinner-border-sm text-danger me-1"></span> Mengambil sampul halaman 1...';
            if (submitBtn) submitBtn.disabled = true;

            try {
                const arrayBuffer = await file.arrayBuffer();
                const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
                const page = await pdf.getPage(1);

                // Render dengan skala 1.2 agar resolusi sampul tajam tetapi ukuran string ringan
                const viewport = page.getViewport({ scale: 1.2 });
                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                canvas.width = viewport.width;
                canvas.height = viewport.height;

                await page.render({
                    canvasContext: context,
                    viewport: viewport
                }).promise;

                // Konversi ke JPEG kualitas 85% agar ringan saat dikirim via POST
                const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
                base64Input.value = dataUrl;
                previewImg.src = dataUrl;
                previewImg.classList.remove('d-none');
                statusText.innerHTML = '<i class="fa-solid fa-circle-check text-success me-1"></i> Sampul halaman 1 siap!';
            } catch (err) {
                console.error('Gagal mengekstrak sampul PDF:', err);
                statusText.innerHTML = '<span class="text-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i> Gagal mengambil sampul otomatis. Silakan gunakan opsi Unggah Gambar Manual.</span>';
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    });
</script>
