<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'username' => 'admin',
                'password' => password_hash('admin', PASSWORD_DEFAULT),
            ],
            [
                'username' => 'andy',
                'password' => password_hash('andy', PASSWORD_DEFAULT),
            ],
        ];

        $this->db->table('admins')->insertBatch($data);
    }
}
