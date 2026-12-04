<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIsLiveReadableToBooksTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('books', [
            'is_live_readable' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0, // Default = 0 (Tidak)
                'after'      => 'jumlah_halaman_preview',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('books', 'is_live_readable');
    }
}