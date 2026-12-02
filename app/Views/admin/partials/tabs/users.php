<div class="tab-pane fade" id="tab-pengguna" role="tabpanel">
    <div class="glass-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h5 class="fw-bold mb-0" style="color: #5a189a;">
                <i class="fa-solid fa-users-gear text-danger me-2"></i>Daftar Pengguna & Admin
            </h5>
            <small class="text-muted">
                <i class="fa-solid fa-circle-info me-1"></i> Tombol <i class="fa-solid fa-key text-warning"></i> mereset sandi menjadi <strong>12345</strong>
            </small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead>
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Jenjang</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="fw-bold"><?= esc($u['nama_lengkap']) ?></td>
                            <td class="text-muted">@<?= esc($u['username']) ?></td>
                            <td><span class="badge badge-jenjang"><?= esc($u['kategori_user']) ?></span></td>
                            <td>
                                <?php if (session()->get('role') === 'superadmin' && $u['role'] !== 'superadmin'): ?>
                                    <form action="<?= base_url('admin/users/role/' . $u['id']) ?>" method="post" class="d-inline-block">
                                        <?= csrf_field() ?>
                                        <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                        </select>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= strtoupper(esc($u['role'])) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($u['role'] !== 'superadmin'): ?>
                                    <a href="<?= base_url('admin/users/toggle/' . $u['id']) ?>"
                                       class="badge text-decoration-none <?= $u['is_active'] ? 'bg-success' : 'bg-danger' ?>"
                                       title="Klik untuk mengaktifkan / menonaktifkan akun">
                                        <?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-primary">Sistem Utama</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ($u['role'] !== 'superadmin' || session()->get('role') === 'superadmin'): ?>
                                    <a href="<?= base_url('admin/users/reset-password/' . $u['id']) ?>"
                                       onclick="return confirm('Reset kata sandi <?= esc($u['nama_lengkap']) ?> menjadi 12345?')"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Reset Kata Sandi ke 12345">
                                        <i class="fa-solid fa-key"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>