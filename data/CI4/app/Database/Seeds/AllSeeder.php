<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AllSeeder extends Seeder
{
    public function run()
    {
        $this->call('AdminSeeder');
        $this->call('ProductSeeder');
        $this->call('UserSeeder');
        $this->call('DiscountSeeder');
        $this->call('StockSeeder');
    }
}
