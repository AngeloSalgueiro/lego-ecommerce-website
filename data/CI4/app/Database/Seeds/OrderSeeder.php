<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['user_id' => 2],
            ['user_id' => 2],
            ['user_id' => 2],
        ];

        $this->db->table('orders')->insertBatch($data);
        $this->call('SubOrderSeeder');
    }
}
