<div class="tab-pane fade" id="tab-maintenance" role="tabpanel">
    <div class="row g-4">
        <!-- Kartu 1: Bersihkan File Session -->
        <div class="col-md-6">
            <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-4 p-3 text-white" style="background: #7b2cbf;">
                            <i class="fa-solid fa-cookie-bite fa-xl"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0" style="color: #5a189a;">Bersihkan File Session</h6>
                            <small class="text-muted">Folder: <code>writable/session/</code></small>
                        </div>
                    </div>
                    <p class="small text-muted">
                        Menghapus file sesi pengguna yang sudah kedaluwarsa di server Debian agar ruang penyimpanan tetap lega. Sesi login Anda saat ini tidak akan terhapus.
                    </p>
                    <div class="p-2 px-3 rounded-3 bg-white bg-opacity-75 border small mb-3">
                        Total File: <strong><?= (int) $maintenance['session_count'] ?> file</strong> &bull;
                        Ukuran: <strong><?= esc($maintenance['session_size']) ?></strong>
                    </div>
                </div>
                <form action="<?= base_url('admin/maintenance/clear-sessions') ?>" method="post"
                      onsubmit="return confirm('Hapus seluruh file session lama di server?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-kid-gradient btn-sm w-100">
                        <i class="fa-solid fa-broom me-1"></i> Hapus Session Lama
                    </button>
                </form>
            </div>
        </div>

        <!-- Kartu 2: Bersihkan File Log Sistem CI4 -->
        <div class="col-md-6">
            <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-4 p-3 text-white" style="background: #ff3b5c;">
                            <i class="fa-solid fa-file-code fa-xl"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0" style="color: #5a189a;">Bersihkan System & Error Logs</h6>
                            <small class="text-muted">Folder: <code>writable/logs/</code></small>
                        </div>
                    </div>
                    <p class="small text-muted">
                        Menghapus file catatan galat (<code>log-*.log</code>) yang dihasilkan oleh CodeIgniter 4 di server lokal.
                    </p>
                    <div class="p-2 px-3 rounded-3 bg-white bg-opacity-75 border small mb-3">
                        Total File: <strong><?= (int) $maintenance['log_count'] ?> file</strong> &bull;
                        Ukuran: <strong><?= esc($maintenance['log_size']) ?></strong>
                    </div>
                </div>
                <form action="<?= base_url('admin/maintenance/clear-system-logs') ?>" method="post"
                      onsubmit="return confirm('Hapus seluruh file log sistem CI4?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 w-100 fw-semibold">
                        <i class="fa-solid fa-trash-can me-1"></i> Hapus File System Logs
                    </button>
                </form>
            </div>
        </div>

        <!-- Kartu 3: Kosongkan Tabel Log Database -->
        <div class="col-12">
            <div class="glass-card p-4">
                <h6 class="fw-bold mb-2" style="color: #5a189a;">
                    <i class="fa-solid fa-database text-danger me-2"></i>Pembersihan Tabel Riwayat Database
                </h6>
                <p class="small text-muted mb-3">
                    Kosongkan riwayat aktivitas atau data pengunjung di database apabila catatan sudah terlalu banyak.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <form action="<?= base_url('admin/maintenance/clear-db-logs') ?>" method="post"
                          onsubmit="return confirm('Kosongkan seluruh riwayat Log Aktivitas?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="log_type" value="activity">
                        <button type="submit" class="btn btn-outline-dark btn-sm rounded-3">
                            <i class="fa-solid fa-eraser me-1"></i> Kosongkan Log Aktivitas
                        </button>
                    </form>

                    <form action="<?= base_url('admin/maintenance/clear-db-logs') ?>" method="post"
                          onsubmit="return confirm('Kosongkan seluruh riwayat Log Visitor?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="log_type" value="visitor">
                        <button type="submit" class="btn btn-outline-dark btn-sm rounded-3">
                            <i class="fa-solid fa-eraser me-1"></i> Kosongkan Log Visitor
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>