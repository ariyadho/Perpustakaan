<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class BookReaderController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function read($slug)
    {
        $book = $this->db->table('books')
            ->select('books.*, categories.nama_kategori')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->where('books.slug', $slug)
            ->get()
            ->getRowArray();

        if (! $book) {
            throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
        }

        $isLoggedIn   = session()->get('isLoggedIn') ?? false;
        $userId       = session()->get('user_id');
        $lastPage     = 1;

        // Jika sudah login, ambil riwayat halaman terakhir yang dibaca
        if ($isLoggedIn && $userId) {
            $log = $this->db->table('reading_logs')
                ->where(['user_id' => $userId, 'book_id' => $book['id']])
                ->get()
                ->getRowArray();

            if ($log) {
                $lastPage = (int) $log['halaman_terakhir'];
            }
        }

        $data = [
            'title'         => $book['judul'],
            'book'          => $book,
            'isLoggedIn'    => $isLoggedIn,
            'maxPreview'    => (int) $book['jumlah_halaman_preview'], // Default 2
            'lastPage'      => $lastPage,
            'pdfStreamUrl'  => base_url('stream-pdf/' . $book['slug']),
        ];

        return view('reader/flipbook', $data);
    }

    public function streamPdf($slug)
    {
        $book = $this->db->table('books')->where('slug', $slug)->get()->getRowArray();

        if (! $book) {
            throw PageNotFoundException::forPageNotFound();
        }

        $filePath = WRITEPATH . 'uploads/books/' . $book['file_pdf'];

        if (! is_file($filePath)) {
            throw PageNotFoundException::forPageNotFound('File PDF tidak ditemukan di server.');
        }

        if (ob_get_length()) {
            ob_end_clean();
        }

        $fileSize = filesize($filePath);
        $start    = 0;
        $end      = $fileSize - 1;
        $length   = $fileSize;

        header('Content-Type: application/pdf');
        header('Accept-Ranges: bytes');
        header('Content-Disposition: inline; filename="' . $book['slug'] . '.pdf"');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

        if (isset($_SERVER['HTTP_RANGE'])) {
            if (preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $matches)) {
                $start = (int) $matches[1];
                if ($matches[2] !== '') {
                    $end = (int) $matches[2];
                }
            }

            if ($start > $end || $start >= $fileSize) {
                http_response_code(416);
                header("Content-Range: bytes */{$fileSize}");
                exit;
            }

            $length = $end - $start + 1;
            http_response_code(206);
            header("Content-Range: bytes {$start}-{$end}/{$fileSize}");
        }

        header("Content-Length: {$length}");

        $fp = fopen($filePath, 'rb');
        fseek($fp, $start);
        $buffer = 8192;
        while (! feof($fp) && ($pos = ftell($fp)) <= $end) {
            if ($pos + $buffer > $end) {
                $buffer = $end - $pos + 1;
            }
            echo fread($fp, $buffer);
            flush();
        }
        fclose($fp);
        exit;
    }

    public function saveProgress()
    {
        if (! session()->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'unauthorized']);
        }

        $userId = session()->get('user_id');
        $bookId = $this->request->getPost('book_id');
        $page   = (int) $this->request->getPost('page');

        if ($bookId && $page > 0) {
            $builder = $this->db->table('reading_logs');
            $existing = $builder->where(['user_id' => $userId, 'book_id' => $bookId])->get()->getRow();

            if ($existing) {
                $builder->where('id', $existing->id)->update([
                    'halaman_terakhir' => $page,
                    'updated_at'       => date('Y-m-d H:i:s'),
                ]);
            } else {
                $builder->insert([
                    'user_id'          => $userId,
                    'book_id'          => $bookId,
                    'halaman_terakhir' => $page,
                    'created_at'       => date('Y-m-d H:i:s'),
                    'updated_at'       => date('Y-m-d H:i:s'),
                ]);
            }
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function getLiveReaderConfig()
    {
        if (! session()->get('isLoggedIn')) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Silakan login untuk menggunakan fitur Asisten Baca Gemini Live.'
            ]);
        }

        $apiKey = (string) env('GEMINI_API_KEY', '');
        if ($apiKey === '') {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'GEMINI_API_KEY belum diatur di file .env server.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'wsUrl'  => 'wss://generativelanguage.googleapis.com/ws/google.ai.generativelanguage.v1alpha.GenerativeService.BidiGenerateContent?key=' . $apiKey,
            'model'  => 'models/gemini-3.8-live',
            //'model'  => 'models/gemini-2.5-flash-native-audio-preview-12-2025',
            'voice'  => 'Aoede'
        ]);
    }
}
