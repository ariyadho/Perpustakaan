<?php

namespace App\Controllers;

use App\Models\BookModel;

class HomeController extends BaseController
{
    public function index()
    {
        $db        = \Config\Database::connect();
        $bookModel = new \App\Models\BookModel();

        $jenjang  = $this->request->getGet('jenjang');
        $kelas    = $this->request->getGet('kelas');
        $kategori = $this->request->getGet('kategori');
        $keyword  = trim((string) $this->request->getGet('q'));
        $perPage  = (int) ($this->request->getGet('per_page') ?: 12);

        if (! in_array($perPage, [12, 24, 36], true)) {
            $perPage = 12;
        }

        // Bangun kueri menggunakan BookModel agar paginate() otomatis membaca ?page=2, 3, dst.
        $bookModel->select('books.*, categories.nama_kategori')
                  ->join('categories', 'categories.id = books.category_id', 'left');

        if (! empty($jenjang) && $jenjang !== 'Semua') {
            $bookModel->where('books.target_jenjang', $jenjang);
        }
        if (! empty($kelas)) {
            $bookModel->where('books.target_kelas', $kelas);
        }
        if (! empty($kategori)) {
            $bookModel->where('books.category_id', $kategori);
        }
        if (! empty($keyword)) {
            $bookModel->groupStart()
                      ->like('books.judul', $keyword)
                      ->orLike('books.penulis', $keyword)
                      ->groupEnd();
        }

        $bookModel->orderBy('books.id', 'DESC');

        $bookmarkedIds = [];
        if (session()->get('isLoggedIn')) {
            $bm = $db->table('bookmarks')
                     ->select('book_id')
                     ->where('user_id', session()->get('user_id'))
                     ->get()
                     ->getResultArray();
            $bookmarkedIds = array_column($bm, 'book_id');
        }
        
        $books = $bookModel->paginate($perPage);
        $pager = $bookModel->pager;

        $data = [
            'title'         => 'Perpustakaan Digital Ceria',
            'books'         => $books, // Otomatis membaca ?page=X
            'pager'         => $pager,
            'perPage'       => $perPage,
            'totalBooks'    => $pager->getTotal(),
            'categories'    => $db->table('categories')->get()->getResultArray(),
            'bookmarkedIds' => $bookmarkedIds,
            'filter'        => [
                'jenjang'  => $jenjang,
                'kelas'    => $kelas,
                'kategori' => $kategori,
                'q'        => $keyword,
            ],
        ];

        // Jika request berasal dari AJAX (klik halaman 2/3, filter, atau per_page)
        if ($this->request->isAJAX()) {
            return view('home/partials/book_grid', $data);
        }

        return view('home/index', $data);
    }

    public function detail($slug)
    {
        $db = \Config\Database::connect();

        $book = $db->table('books')
            ->select('books.*, categories.nama_kategori')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->where('books.slug', $slug)
            ->get()
            ->getRowArray();

        if (! $book) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
        }

        // Hitung total kali dibaca
        $totalDibaca = $db->table('reading_logs')
            ->where('book_id', $book['id'])
            ->countAllResults();

        // Cek apakah buku sudah difavoritkan oleh user yang sedang login
        $isFavorited = false;
        if (session()->get('isLoggedIn')) {
            $isFavorited = $db->table('bookmarks')
                ->where([
                    'user_id' => session()->get('user_id'),
                    'book_id' => $book['id'],
                ])
                ->countAllResults() > 0;
        }

        // Ambil 8 buku terkait dengan sistem skor relevansi & pola baca siswa
        $bookId  = (int) $book['id'];
        $catId   = (int) ($book['category_id'] ?? 0);
        $jenjang = $db->escape($book['target_jenjang'] ?? '');
        $kelas   = $db->escape($book['target_kelas'] ?? '');
        $penulis = $db->escape($book['penulis'] ?? '');

        $relatedBooks = $db->query("
            SELECT 
                b.*, 
                c.nama_kategori,
                (
                    (CASE WHEN b.target_kelas = {$kelas} AND {$kelas} != '' THEN 5 ELSE 0 END) +
                    (CASE WHEN b.category_id = {$catId} AND {$catId} > 0 THEN 4 ELSE 0 END) +
                    (CASE WHEN b.penulis = {$penulis} AND {$penulis} != '' THEN 3 ELSE 0 END) +
                    (CASE WHEN b.target_jenjang = {$jenjang} THEN 2 ELSE 0 END) +
                    COALESCE(co_read.shared_readers, 0) * 2
                ) AS relevance_score
            FROM books b
            LEFT JOIN categories c ON c.id = b.category_id
            LEFT JOIN (
                -- Hitung berapa banyak pembaca buku ini yang juga membaca buku lain
                SELECT rl2.book_id, COUNT(DISTINCT rl2.user_id) AS shared_readers
                FROM reading_logs rl1
                JOIN reading_logs rl2 ON rl1.user_id = rl2.user_id
                WHERE rl1.book_id = {$bookId} 
                  AND rl2.book_id != {$bookId}
                  AND rl1.user_id IS NOT NULL
                GROUP BY rl2.book_id
            ) co_read ON co_read.book_id = b.id
            WHERE b.id != {$bookId}
            ORDER BY relevance_score DESC, b.id DESC
            LIMIT 8
        ")->getResultArray();

        return view('home/detail', [
            'title'        => esc($book['judul']) . ' - Detail Buku',
            'book'         => $book,
            'totalDibaca'  => $totalDibaca,
            'isFavorited'  => $isFavorited,
            'relatedBooks' => $relatedBooks,
        ]);
    }
}
