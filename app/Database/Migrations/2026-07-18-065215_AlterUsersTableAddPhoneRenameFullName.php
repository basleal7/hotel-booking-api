<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterUsersTableAddPhoneRenameFullName extends Migration
{
    public function up()
    {
        // Rename 'name' column to 'full_name'
        $this->forge->modifyColumn('users', [
            'name' => [
                'name'       => 'full_name',
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
        ]);

        // Add new 'phone' column
        $this->forge->addColumn('users', [
            'phone' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
                'after'      => 'email',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'phone');

        $this->forge->modifyColumn('users', [
            'full_name' => [
                'name'       => 'name',
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
        ]);
    }
}