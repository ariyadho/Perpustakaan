<div class="tab-pane fade" id="tab-logs" role="tabpanel">
    <div class="row g-4">
        <!-- Log Aktivitas -->
        <div class="col-lg-6">
            <div class="glass-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="color: #5a189a;">
                        <i class="fa-solid fa-list-check text-danger me-2"></i>Log Aktivitas Sistem (100 Terakhir)
                    </h6>
                </div>
                <div class="table-responsive" style="max-height: 450px;">
                    <table class="table table-sm table-hover align-middle small mb-0">
                        <thead class="sticky-top bg-white">
                            <tr>
                                <th>Waktu</th>
                                <th>User</th>
                                <th>Aksi & Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($activityLogs)): ?>
                                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada catatan aktivitas.</td></tr>
                            <?php else: ?>
                                <?php foreach ($activityLogs as $al): ?>
                                    <tr>
                                        <td class="text-nowrap text-muted"><?= date('d/m H:i', strtotime($al['created_at'])) ?></td>
                                        <td class="fw-semibold">@<?= esc($al['username']) ?></td>
                                        <td>
                                            <span class="badge bg-primary bg-opacity-75"><?= esc($al['aksi']) ?></span>
                                            <div class="text-muted"><?= esc($al['keterangan']) ?></div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Log Visitor (Pengunjung) -->
        <div class="col-lg-6">
            <div class="glass-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="color: #5a189a;">
                        <i class="fa-solid fa-eye text-danger me-2"></i>Log Visitor (Pengunjung)
                    </h6>
                    <span class="badge badge-jenjang">Hari Ini: <?= (int) $visitorToday ?> Pengunjung</span>
                </div>
                <div class="table-responsive" style="max-height: 450px;">
                    <table class="table table-sm table-hover align-middle small mb-0">
                        <thead class="sticky-top bg-white">
                            <tr>
                                <th>Tanggal</th>
                                <th>Alamat IP</th>
                                <th>Perangkat / Browser</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($visitorLogs)): ?>
                                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data pengunjung.</td></tr>
                            <?php else: ?>
                                <?php foreach ($visitorLogs as $vl): ?>
                                    <tr>
                                        <td class="text-nowrap"><?= date('d M Y', strtotime($vl['tanggal'])) ?></td>
                                        <td class="fw-semibold text-danger"><?= esc($vl['ip_address']) ?></td>
                                        <td class="text-truncate" style="max-width: 220px;" title="<?= esc($vl['user_agent']) ?>">
                                            <?= esc($vl['user_agent']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>