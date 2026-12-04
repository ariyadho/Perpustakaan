<?php

namespace App\Controllers;

class AdminDashboardController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    private function generateCleanSlug(string $judul): string
    {
        // 1. Konversi huruf beraksen/diakritik (misal: ī -> i, ā -> a, ū -> u) ke ASCII
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $judul);
            if ($converted !== false) {
                $judul = $converted;
            }
        }

        // 2. Buat slug standar dan buang sisa karakter non-ASCII yang mungkin tertinggal
        $slug = url_title($judul, '-', true);
        $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
        $slug = preg_replace('/-+/', '-', trim($slug, '-'));

        if ($slug === '') {
            $slug = 'buku';
        }

        return $slug . '-' . substr(uniqid(), -5);
    }

    public function index()
    {
        // 1. Statistik Ringkas & 5 Buku Paling Sering Dibaca
        $stats = [
            'total_books'   => $this->db->table('books')->countAllResults(),
            'total_users'   => $this->db->table('users')->where('role', 'user')->countAllResults(),
            'total_reads'   => $this->db->table('reading_logs')->countAllResults(),
            'by_jenjang'    => $this->db->table('users')
                ->select('kategori_user, COUNT(id) as total')
                ->where('role', 'user')
                ->groupBy('kategori_user')
                ->get()
                ->getResultArray(),
            'popular_books' => $this->db->table('reading_logs')
                ->select('books.judul, books.slug, books.target_jenjang, COUNT(reading_logs.id) as total_dibaca')
                ->join('books', 'books.id = reading_logs.book_id')
                ->groupBy('reading_logs.book_id')
                ->orderBy('total_dibaca', 'DESC')
                ->limit(5)
                ->get()
                ->getResultArray(),
        ];

        // 2. Daftar Koleksi Buku (beserta nama kategori)
        $books = $this->db->table('books')
            ->select('books.*, categories.nama_kategori')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->orderBy('books.id', 'DESC')
            ->get()
            ->getResultArray();

        // 3. Daftar Kategori
        $categories = $this->db->table('categories')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        // 4. Daftar Pengguna & Admin
        $users = $this->db->table('users')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        // 5. Log Aktivitas & Log Visitor
        $activityLogs = $this->db->table('activity_logs')
            ->orderBy('id', 'DESC')
            ->limit(100)
            ->get()
            ->getResultArray();

        $visitorLogs = $this->db->table('visitor_logs')
            ->orderBy('id', 'DESC')
            ->limit(100)
            ->get()
            ->getResultArray();

        $visitorToday = $this->db->table('visitor_logs')
            ->where('tanggal', date('Y-m-d'))
            ->countAllResults();

        // 6. Informasi File Session & System Logs untuk Tab Maintenance
        $sessionFiles = glob(WRITEPATH . 'session/ci_session*') ?: [];
        $logFiles     = glob(WRITEPATH . 'logs/log-*.log') ?: [];

        $sessionSize = 0;
        foreach ($sessionFiles as $f) {
            if (is_file($f)) {
                $sessionSize += filesize($f);
            }
        }

        $logSize = 0;
        foreach ($logFiles as $f) {
            if (is_file($f)) {
                $logSize += filesize($f);
            }
        }

        $maintenance = [
            'session_count' => count($sessionFiles),
            'session_size'  => round($sessionSize / 1024, 2) . ' KB',
            'log_count'     => count($logFiles),
            'log_size'      => round($logSize / 1024, 2) . ' KB',
        ];

        return view('admin/dashboard', [
            'title'        => 'Dashboard Admin - PerpusCeria',
            'stats'        => $stats,
            'books'        => $books,
            'categories'   => $categories,
            'users'        => $users,
            'activityLogs' => $activityLogs,
            'visitorLogs'  => $visitorLogs,
            'visitorToday' => $visitorToday,
            'maintenance'  => $maintenance,
        ]);
    }

    public function storeBook()
    {
        if (empty($_POST) && empty($_FILES) && (int) $this->request->getServer('CONTENT_LENGTH') > 0) {
            $maxPost = ini_get('post_max_size');
            return redirect()->to('/admin/dashboard')
                ->with('active_tab', '#tab-tambah-buku')
                ->with(
                    'error',
                    "Ukuran file terlalu besar dan ditolak server! Batas maksimal server saat ini adalah <strong>{$maxPost}</strong>. Naikkan <code>upload_max_filesize</code> dan <code>post_max_size</code> di <code>php.ini</code>."
                );
        }

        $rules = [
            'judul'          => 'required|min_length[2]|max_length[255]',
            'target_jenjang' => 'required|in_list[Semua,SD/MI,SMP,SMA,Umum]',
            'file_pdf'       => 'uploaded[file_pdf]|ext_in[file_pdf,pdf]|max_size[file_pdf,81920]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/admin/dashboard')
                ->withInput()
                ->with('active_tab', '#tab-tambah-buku')
                ->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $judul   = trim((string) $this->request->getPost('judul'));
        $slug    = $this->generateCleanSlug($judul);
        $jenjang = $this->request->getPost('target_jenjang');
        $kelas   = in_array($jenjang, ['SD/MI', 'SMP', 'SMA'], true)
            ? trim((string) $this->request->getPost('target_kelas'))
            : null;

        // Pastikan folder tujuan PDF & sampul tersedia
        $pdfDir   = WRITEPATH . 'uploads/books';
        $coverDir = FCPATH . 'uploads/covers';
        if (! is_dir($pdfDir)) {
            mkdir($pdfDir, 0775, true);
        }
        if (! is_dir($coverDir)) {
            mkdir($coverDir, 0775, true);
        }

        // Simpan file PDF ke writable/uploads/books
        $pdfFile = $this->request->getFile('file_pdf');
        $pdfName = $pdfFile->getRandomName();
        $pdfFile->move($pdfDir, $pdfName);

        // Proses Sampul (Upload Gambar atau Ekstrak Base64 Halaman 1 PDF)
        $coverName   = null;
        $coverOption = $this->request->getPost('cover_option');

        if ($coverOption === 'upload') {
            $coverFile = $this->request->getFile('cover_image');
            if ($coverFile && $coverFile->isValid() && ! $coverFile->hasMoved()) {
                $coverName = $coverFile->getRandomName();
                $coverFile->move($coverDir, $coverName);
            }
        } elseif ($coverOption === 'auto') {
            $base64 = (string) $this->request->getPost('auto_cover_base64');
            if (preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,/i', $base64, $type)) {
                $rawBase64 = substr($base64, strpos($base64, ',') + 1);
                $rawBase64 = str_replace(' ', '+', $rawBase64);
                $decoded   = base64_decode($rawBase64);

                if ($decoded !== false) {
                    $ext       = strtolower($type[1]) === 'jpeg' ? 'jpg' : strtolower($type[1]);
                    $coverName = 'cover_' . uniqid() . '.' . $ext;
                    file_put_contents($coverDir . DIRECTORY_SEPARATOR . $coverName, $decoded);
                }
            }
        }

        $this->db->table('books')->insert([
            'category_id'            => $this->request->getPost('category_id') ?: null,
            'judul'                  => esc($judul),
            'slug'                   => $slug,
            'penulis'                => esc(trim((string) $this->request->getPost('penulis'))),
            'penerbit'               => esc(trim((string) $this->request->getPost('penerbit'))),
            'tahun_terbit'           => $this->request->getPost('tahun_terbit') ?: null,
            'sinopsis'               => esc(trim((string) $this->request->getPost('sinopsis'))),
            'target_jenjang'         => $jenjang,
            'target_kelas'           => ($kelas !== '') ? esc($kelas) : null,
            'cover_image'            => $coverName,
            'file_pdf'               => $pdfName,
            'jumlah_halaman_preview' => (int) ($this->request->getPost('jumlah_halaman_preview') ?: 5),
            'created_at'             => date('Y-m-d H:i:s'),
            'updated_at'             => date('Y-m-d H:i:s'),
            'is_live_readable'       => $this->request->getPost('is_live_readable') ? 1 : 0,
        ]);

        if (function_exists('catat_aktivitas')) {
            catat_aktivitas('Tambah Buku', 'Mengunggah buku: ' . $judul);
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-koleksi')
            ->with('success', 'Buku baru berhasil ditambahkan ke perpustakaan!');
    }

    public function updateBook($id)
    {
        $book = $this->db->table('books')->where('id', $id)->get()->getRowArray();
        if (! $book) {
            return redirect()->to('/admin/dashboard')
                ->with('active_tab', '#tab-koleksi')
                ->with('error', 'Buku tidak ditemukan.');
        }

        $judul   = trim((string) $this->request->getPost('judul'));
        $jenjang = $this->request->getPost('target_jenjang');
        $kelas   = in_array($jenjang, ['SD/MI', 'SMP', 'SMA'], true)
            ? trim((string) $this->request->getPost('target_kelas'))
            : null;

        $updateData = [
            'category_id'            => $this->request->getPost('category_id') ?: null,
            'judul'                  => esc($judul),
            'penulis'                => esc(trim((string) $this->request->getPost('penulis'))),
            'penerbit'               => esc(trim((string) $this->request->getPost('penerbit'))),
            'tahun_terbit'           => $this->request->getPost('tahun_terbit') ?: null,
            'sinopsis'               => esc(trim((string) $this->request->getPost('sinopsis'))),
            'target_jenjang'         => $jenjang,
            'target_kelas'           => ($kelas !== '') ? esc($kelas) : null,
            'jumlah_halaman_preview' => (int) ($this->request->getPost('jumlah_halaman_preview') ?: 2),
            'updated_at'             => date('Y-m-d H:i:s'),
            'is_live_readable'       => $this->request->getPost('is_live_readable') ? 1 : 0,
        ];

        // Ganti sampul jika admin mengunggah gambar baru
        $coverFile = $this->request->getFile('cover_image');
        if ($coverFile && $coverFile->isValid() && ! $coverFile->hasMoved()) {
            $coverDir = FCPATH . 'uploads/covers';
            if (! is_dir($coverDir)) {
                mkdir($coverDir, 0775, true);
            }
            if (! empty($book['cover_image']) && is_file($coverDir . '/' . $book['cover_image'])) {
                @unlink($coverDir . '/' . $book['cover_image']);
            }
            $newCover = $coverFile->getRandomName();
            $coverFile->move($coverDir, $newCover);
            $updateData['cover_image'] = $newCover;
        }

        $this->db->table('books')->where('id', $id)->update($updateData);

        if (function_exists('catat_aktivitas')) {
            catat_aktivitas('Edit Buku', 'Memperbarui data buku: ' . $judul);
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-koleksi')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function deleteBook($id)
    {
        $book = $this->db->table('books')->where('id', $id)->get()->getRowArray();
        if ($book) {
            if (! empty($book['file_pdf']) && is_file(WRITEPATH . 'uploads/books/' . $book['file_pdf'])) {
                @unlink(WRITEPATH . 'uploads/books/' . $book['file_pdf']);
            }
            if (! empty($book['cover_image']) && is_file(FCPATH . 'uploads/covers/' . $book['cover_image'])) {
                @unlink(FCPATH . 'uploads/covers/' . $book['cover_image']);
            }
            $this->db->table('books')->where('id', $id)->delete();

            if (function_exists('catat_aktivitas')) {
                catat_aktivitas('Hapus Buku', 'Menghapus buku: ' . $book['judul']);
            }
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-koleksi')
            ->with('success', 'Buku berhasil dihapus secara permanen.');
    }

    public function storeCategory()
    {
        $nama = trim((string) $this->request->getPost('nama_kategori'));
        if ($nama === '') {
            return redirect()->to('/admin/dashboard')
                ->with('active_tab', '#tab-kategori')
                ->with('error', 'Nama kategori tidak boleh kosong.');
        }

        $this->db->table('categories')->insert([
            'nama_kategori' => esc($nama),
            'slug'          => url_title($nama, '-', true) . '-' . rand(10, 99),
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        if (function_exists('catat_aktivitas')) {
            catat_aktivitas('Tambah Kategori', 'Menambahkan kategori: ' . $nama);
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-kategori')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function updateCategory($id)
    {
        $nama = trim((string) $this->request->getPost('nama_kategori'));

        if ($nama === '') {
            return redirect()->to('/admin/dashboard')
                ->with('active_tab', '#tab-kategori')
                ->with('error', 'Nama kategori tidak boleh kosong.');
        }

        $this->db->table('categories')->where('id', $id)->update([
            'nama_kategori' => esc($nama),
            'slug'          => url_title($nama, '-', true) . '-' . rand(10, 99),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        if (function_exists('catat_aktivitas')) {
            catat_aktivitas('Edit Kategori', 'Memperbarui kategori menjadi: ' . $nama);
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-kategori')
            ->with('success', 'Nama kategori berhasil diperbarui.');
    }

    public function deleteCategory($id)
    {
        $cat = $this->db->table('categories')->where('id', $id)->get()->getRowArray();
        if ($cat) {
            $this->db->table('categories')->where('id', $id)->delete();

            if (function_exists('catat_aktivitas')) {
                catat_aktivitas('Hapus Kategori', 'Menghapus kategori: ' . $cat['nama_kategori']);
            }
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-kategori')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    public function toggleUserStatus($id)
    {
        $user = $this->db->table('users')->where('id', $id)->get()->getRowArray();
        if ($user && $user['role'] !== 'superadmin') {
            $newStatus = $user['is_active'] == 1 ? 0 : 1;
            $this->db->table('users')->where('id', $id)->update([
                'is_active'  => $newStatus,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if (function_exists('catat_aktivitas')) {
                $statusText = $newStatus === 1 ? 'Mengaktifkan' : 'Menonaktifkan';
                catat_aktivitas('Status User', "{$statusText} akun @" . $user['username']);
            }
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-pengguna')
            ->with('success', 'Status pengguna berhasil diperbarui.');
    }

    public function updateUserRole($id)
    {
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('/admin/dashboard')
                ->with('active_tab', '#tab-pengguna')
                ->with('error', 'Hanya Superadmin yang dapat mengubah hak akses.');
        }

        $newRole = $this->request->getPost('role');
        $user    = $this->db->table('users')->where('id', $id)->get()->getRowArray();

        if ($user && $user['role'] !== 'superadmin' && in_array($newRole, ['admin', 'user'], true)) {
            $this->db->table('users')->where('id', $id)->update([
                'role'       => $newRole,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if (function_exists('catat_aktivitas')) {
                catat_aktivitas('Ubah Peran', "Mengubah peran @{$user['username']} menjadi {$newRole}");
            }
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-pengguna')
            ->with('success', 'Peran pengguna berhasil diubah.');
    }

    public function resetUserPassword($id)
    {
        $user = $this->db->table('users')->where('id', $id)->get()->getRowArray();

        if (! $user) {
            return redirect()->to('/admin/dashboard')
                ->with('active_tab', '#tab-pengguna')
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        if ($user['role'] === 'superadmin' && session()->get('role') !== 'superadmin') {
            return redirect()->to('/admin/dashboard')
                ->with('active_tab', '#tab-pengguna')
                ->with('error', 'Tidak memiliki izin untuk mereset akun Superadmin.');
        }

        $defaultPassword = '12345';

        $this->db->table('users')->where('id', $id)->update([
            'password'   => password_hash($defaultPassword, PASSWORD_DEFAULT),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if (function_exists('catat_aktivitas')) {
            catat_aktivitas('Reset Password', 'Mereset kata sandi akun @' . $user['username']);
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-pengguna')
            ->with(
                'success',
                'Kata sandi untuk <strong>' . esc($user['nama_lengkap']) . '</strong> (@' . esc($user['username']) . ') berhasil direset menjadi: <strong>12345</strong>'
            );
    }

    public function clearSessions()
    {
        $currentSessionFile = 'ci_session' . session_id();
        $files   = glob(WRITEPATH . 'session/ci_session*') ?: [];
        $deleted = 0;

        foreach ($files as $file) {
            if (is_file($file) && basename($file) !== $currentSessionFile) {
                if (@unlink($file)) {
                    $deleted++;
                }
            }
        }

        if (function_exists('catat_aktivitas')) {
            catat_aktivitas('Maintenance', "Membersihkan {$deleted} file session lama.");
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-maintenance')
            ->with('success', "Berhasil menghapus <strong>{$deleted}</strong> file session lama (sesi Anda saat ini tetap dipertahankan).");
    }

    public function clearSystemLogs()
    {
        $files   = glob(WRITEPATH . 'logs/log-*.log') ?: [];
        $deleted = 0;

        foreach ($files as $file) {
            if (is_file($file) && @unlink($file)) {
                $deleted++;
            }
        }

        if (function_exists('catat_aktivitas')) {
            catat_aktivitas('Maintenance', "Menghapus {$deleted} file error/system log CI4.");
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-maintenance')
            ->with('success', "Berhasil menghapus <strong>{$deleted}</strong> file log sistem di writable/logs/.");
    }

    public function clearDbLogs()
    {
        $target = $this->request->getPost('log_type');

        if ($target === 'activity') {
            $this->db->table('activity_logs')->truncate();
            if (function_exists('catat_aktivitas')) {
                catat_aktivitas('Maintenance', 'Mengosongkan riwayat Log Aktivitas.');
            }
            return redirect()->to('/admin/dashboard')
                ->with('active_tab', '#tab-maintenance')
                ->with('success', 'Tabel Log Aktivitas berhasil dikosongkan.');
        }

        if ($target === 'visitor') {
            $this->db->table('visitor_logs')->truncate();
            if (function_exists('catat_aktivitas')) {
                catat_aktivitas('Maintenance', 'Mengosongkan riwayat Log Visitor.');
            }
            return redirect()->to('/admin/dashboard')
                ->with('active_tab', '#tab-maintenance')
                ->with('success', 'Tabel Log Visitor berhasil dikosongkan.');
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-maintenance')
            ->with('error', 'Jenis log tidak valid.');
    }

    public function bulkDeleteBooks()
    {
        $rawIds = (string) $this->request->getPost('book_ids');
        $ids    = array_filter(array_map('intval', explode(',', $rawIds)));

        if (empty($ids)) {
            return redirect()->to('/admin/dashboard')
                ->with('active_tab', '#tab-koleksi')
                ->with('error', 'Tidak ada buku yang dipilih untuk dihapus.');
        }

        $books = $this->db->table('books')->whereIn('id', $ids)->get()->getResultArray();
        $deletedCount = 0;

        foreach ($books as $book) {
            if (! empty($book['file_pdf']) && is_file(WRITEPATH . 'uploads/books/' . $book['file_pdf'])) {
                @unlink(WRITEPATH . 'uploads/books/' . $book['file_pdf']);
            }
            if (! empty($book['cover_image']) && is_file(FCPATH . 'uploads/covers/' . $book['cover_image'])) {
                @unlink(FCPATH . 'uploads/covers/' . $book['cover_image']);
            }
            $deletedCount++;
        }

        $this->db->table('books')->whereIn('id', $ids)->delete();

        if (function_exists('catat_aktivitas')) {
            catat_aktivitas('Hapus Massal Buku', "Menghapus {$deletedCount} buku sekaligus.");
        }

        return redirect()->to('/admin/dashboard')
            ->with('active_tab', '#tab-koleksi')
            ->with('success', "Berhasil menghapus <strong>{$deletedCount}</strong> buku terpilih secara permanen.");
    }
}
