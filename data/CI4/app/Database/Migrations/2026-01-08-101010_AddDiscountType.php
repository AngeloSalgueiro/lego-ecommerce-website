<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDiscountType extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type' => 'SMALLINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => '64',
                'unique' => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('discount_types');

        $data = [
            ['name' => 'PERCENTAGE'],
            ['name' => 'FIXED'],
        ];

        $this->db->table('discount_types')->insertBatch($data);
    }

    public function down(): void
    {
        $this->forge->dropTable('discount_types');
    }
}
