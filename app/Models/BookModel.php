<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table            = 'books';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'category_id',
        'judul',
        'slug',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'sinopsis',
        'target_jenjang',
        'target_kelas',
        'cover_image',
        'file_pdf',
        'jumlah_halaman_preview',
        'is_live_readable',
    ];
}