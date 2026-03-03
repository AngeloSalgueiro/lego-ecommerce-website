<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SubOrderSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'quantity' => 1,
                'product_id' => 1,
                'order_id' => 1,
            ],
            [
                'quantity' => 1,
                'product_id' => 2,
                'order_id' => 1,
            ],
            [
                'quantity' => 1,
                'product_id' => 3,
                'order_id' => 1,
            ],
        ];

        $this->db->table('sub_orders')->insertBatch($data);
    }
}
