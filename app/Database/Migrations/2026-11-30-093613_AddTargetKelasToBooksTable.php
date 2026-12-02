<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTargetKelasToBooksTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('books', [
            'target_kelas' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'after'      => 'target_jenjang',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('books', 'target_kelas');
    }
}