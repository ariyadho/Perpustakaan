<?php

namespace App\Controllers;

class DownloadController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Mengunduh file PDF buku berdasarkan slug
     */
    public function book(string $slug)
    {
        // 1. Cek apakah pengguna sudah login (hapus blok ini jika tamu boleh ikut mengunduh)
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')
                ->with('error', 'Silakan masuk (login) terlebih dahulu untuk mengunduh file buku.');
        }

        // 2. Cari data buku di database
        $book = $this->db->table('books')
            ->where('slug', $slug)
            ->get()
            ->getRowArray();

        if (! $book) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
        }

        // 3. Validasi keberadaan file fisik di server
        $filePath = WRITEPATH . 'uploads/books/' . $book['file_pdf'];

        if (empty($book['file_pdf']) || ! is_file($filePath)) {
            return redirect()->back()
                ->with('error', 'Maaf, file fisik buku tidak ditemukan di server.');
        }

        // 4. Catat riwayat unduhan ke log aktivitas (jika helper tersedia)
        if (function_exists('catat_aktivitas')) {
            catat_aktivitas('Download Buku', 'Mengunduh PDF: ' . $book['judul']);
        }

        // 5. Buat nama file unduhan yang bersih dan sesuai judul buku
        $cleanFilename = preg_replace('/[^a-zA-Z0-9\s\-_]/', '', $book['judul']);
        $cleanFilename = trim(preg_replace('/\s+/', ' ', $cleanFilename)) ?: 'Buku-PerpusCeria';
        $downloadName  = $cleanFilename . '.pdf';

        // 6. Kirim respons unduhan file dari CodeIgniter 4
        return $this->response->download($filePath, null)->setFileName($downloadName);
    }
}
