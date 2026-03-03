<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DiscountSeeder extends Seeder
{
    public function run(): void
    {
        $discountType = $this->db->table('discount_types')
            ->where('name', 'PERCENTAGE')
            ->get()
            ->getRow();

        if (!$discountType) {
            return;
        }

        $category = $this->db->table('categories')
            ->where('name', 'City')
            ->get()
            ->getRow();

        if ($category) {
            $this->db->table('products')
                ->where('category_id', $category->id)
                ->update([
                    'discount_id' => $discountType->id,
                    'discount_value' => 50.00
                ]);
        }

        $category = $this->db->table('categories')
            ->where('name', 'Star Wars™')
            ->get()
            ->getRow();

        if ($category) {
            $this->db->table('products')
                ->where('category_id', $category->id)
                ->update([
                    'discount_id' => $discountType->id,
                    'discount_value' => 40.00
                ]);
        }
    }
}
