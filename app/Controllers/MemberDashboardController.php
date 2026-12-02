<?php

namespace App\Controllers;

class MemberDashboardController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $userId  = session()->get('user_id');
        $jenjang = session()->get('kategori_user');

        // 1. Riwayat baca (Lanjutkan Membaca)
        $riwayat = $this->db->table('reading_logs')
            ->select('reading_logs.*, books.judul, books.slug, books.cover_image, books.penulis')
            ->join('books', 'books.id = reading_logs.book_id')
            ->where('reading_logs.user_id', $userId)
            ->orderBy('reading_logs.updated_at', 'DESC')
            ->get()
            ->getResultArray();

        // 2. Daftar Buku Favorit (Bookmarks)
        $favorit = $this->db->table('bookmarks')
            ->select('bookmarks.id as bookmark_id, books.*')
            ->join('books', 'books.id = bookmarks.book_id')
            ->where('bookmarks.user_id', $userId)
            ->orderBy('bookmarks.id', 'DESC')
            ->get()
            ->getResultArray();

        // 3. Rekomendasi sesuai jenjang user
        $rekomendasi = $this->db->table('books')
            ->select('books.*, categories.nama_kategori')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->groupStart()
                ->where('target_jenjang', $jenjang)
                ->orWhere('target_jenjang', 'Semua')
            ->groupEnd()
            ->orderBy('RAND()')
            ->limit(4)
            ->get()
            ->getResultArray();

        // 4. Hitung Lencana Baca (Gamifikasi)
        $totalDibaca = count($riwayat);
        $badge = [
            'nama'  => 'Pembaca Baru',
            'ikon'  => 'fa-seedling',
            'warna' => '#9d4edd',
            'pesan' => 'Baca 1 buku untuk membuka lencana pertamamu!',
        ];

        if ($totalDibaca >= 10) {
            $badge = [
                'nama'  => 'Bintang Perpustakaan',
                'ikon'  => 'fa-crown',
                'warna' => '#ff3b5c',
                'pesan' => 'Luar biasa! Kamu sudah membaca 10+ buku!',
            ];
        } elseif ($totalDibaca >= 5) {
            $badge = [
                'nama'  => 'Penjelajah Cerita',
                'ikon'  => 'fa-rocket',
                'warna' => '#7b2cbf',
                'pesan' => 'Hebat! Terus baca hingga 10 buku untuk gelar Bintang Perpustakaan.',
            ];
        } elseif ($totalDibaca >= 1) {
            $badge = [
                'nama'  => 'Kutu Buku Pemula',
                'ikon'  => 'fa-medal',
                'warna' => '#e85d04',
                'pesan' => 'Bagus! Baca ' . (5 - $totalDibaca) . ' buku lagi untuk naik tingkat.',
            ];
        }

        return view('member/dashboard', [
            'title'       => 'Ruang Bacaku',
            'riwayat'     => $riwayat,
            'favorit'     => $favorit,
            'bookmarkedIds' => array_column($favorit, 'id'),
            'rekomendasi' => $rekomendasi,
            'badge'       => $badge,
            'totalDibaca' => $totalDibaca,
        ]);
    }

    public function toggleBookmark($bookId)
    {
        $userId  = session()->get('user_id');
        $builder = $this->db->table('bookmarks');
        $exists  = $builder->where(['user_id' => $userId, 'book_id' => $bookId])->get()->getRow();

        if ($exists) {
            $builder->where('id', $exists->id)->delete();
            $isFavorited = false;
            $msg         = 'Buku dihapus dari daftar favorit.';
        } else {
            $builder->insert([
                'user_id'    => $userId,
                'book_id'    => $bookId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $isFavorited = true;
            $msg         = 'Buku disimpan ke daftar favorit!';
        }

        if ($this->request->isAJAX()) {
            // Ambil daftar favorit terbaru milik user
            $favorit = $this->db->table('bookmarks')
                ->select('bookmarks.id as bookmark_id, books.*')
                ->join('books', 'books.id = bookmarks.book_id')
                ->where('bookmarks.user_id', $userId)
                ->orderBy('bookmarks.id', 'DESC')
                ->get()
                ->getResultArray();

            return $this->response->setJSON([
                'status'        => 'success',
                'isFavorited'   => $isFavorited,
                'message'       => $msg,
                'totalFavorit'  => count($favorit),
                'favoritHtml'   => view('member/partials/favorit_list', ['favorit' => $favorit]),
                'csrfHash'      => csrf_hash(),
            ]);
        }

        return redirect()->back()->with('success', $msg);
    }

    public function updateProfile()
    {
        $userId   = session()->get('user_id');
        $nama     = trim((string) $this->request->getPost('nama_lengkap'));
        $jenjang  = $this->request->getPost('kategori_user');
        $password = (string) $this->request->getPost('new_password');

        if (strlen($nama) < 3) {
            return redirect()->back()->with('error', 'Nama lengkap minimal 3 karakter.');
        }

        $updateData = [
            'nama_lengkap'  => esc($nama),
            'kategori_user' => in_array($jenjang, ['SD/MI', 'SMP', 'SMA', 'Umum']) ? $jenjang : 'Umum',
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        if ($password !== '') {
            if (strlen($password) < 5) {
                return redirect()->back()->with('error', 'Kata sandi baru minimal 5 karakter.');
            }
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->db->table('users')->where('id', $userId)->update($updateData);

        // Perbarui session
        session()->set([
            'nama_lengkap'  => $updateData['nama_lengkap'],
            'kategori_user' => $updateData['kategori_user'],
        ]);

        return redirect()->to('/member/dashboard')->with('success', 'Profil kamu berhasil diperbarui!');
    }
}