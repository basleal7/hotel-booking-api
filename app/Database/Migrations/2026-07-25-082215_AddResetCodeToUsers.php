<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddResetCodeToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'reset_code' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
                'null'       => true,
            ],
            'reset_code_expires' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['reset_code', 'reset_code_expires']);
    }
}