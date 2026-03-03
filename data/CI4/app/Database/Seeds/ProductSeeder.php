<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        helper('url');
        $csvPath = __DIR__ . '/lego_seeding.csv';
        if (!file_exists($csvPath)) {
            return;
        }

        $file = fopen($csvPath, 'r');
        $headers = fgetcsv($file);

        $headerMap = array_flip($headers);

        $categories = [];
        $products = [];

        while (($row = fgetcsv($file)) !== false) {
            $categoryName = $row[$headerMap['category']];
            if (!empty($categoryName) && !in_array($categoryName, $categories)) {
                $categories[] = $categoryName;
            }
            $products[] = $row;
        }
        fclose($file);

        $categoryIdMap = [];
        foreach ($categories as $catName) {
            $this->db->table('categories')->insert([
                'name' => $catName,
            ]);
            $categoryIdMap[$catName] = $this->db->insertID();
        }

        $productData = [];
        $productImages = [];
        $seenNames = [];
        $seenSlugs = [];

        foreach ($products as $row) {
            $catName = $row[$headerMap['category']];
            if (!isset($categoryIdMap[$catName])) {
                continue;
            }

            $name = $row[$headerMap['name']];
            $code = $row[$headerMap['code']];

            if (isset($seenNames[$name])) {
                $name = $name . ' (' . $code . ')';
            }
            $seenNames[$name] = true;

            $slug = slugify($name);

            if (strlen($slug) > 64) {
                $slug = substr($slug, 0, 64);
            }

            if (isset($seenSlugs[$slug])) {
                $slug = $slug . '-' . $code;
                if (strlen($slug) > 64) {
                    $slugBase = substr($slug, 0, 64 - strlen($code) - 1);
                    $slug = $slugBase . '-' . $code;
                }
            }
            $seenSlugs[$slug] = true;

            $price = $row[$headerMap['price']];

            $productData[] = [
                'slug' => $slug,
                'name' => $name,
                'price' => $price,
                'category_id' => $categoryIdMap[$catName],
                'created_by' => 1,
                'discount_id' => null,
                'discount_value' => 0.0,
            ];

            $productImages[$slug] = $row[$headerMap['new_image_name']] ?? null;
        }

        if (!empty($productData)) {
            $this->db->table('products')->insertBatch($productData);

            $slugs = array_column($productData, 'slug');
            $savedProducts = $this->db->table('products')->select('id, slug')->whereIn('slug', $slugs)->get()->getResult();

            $imageData = [];
            foreach ($savedProducts as $product) {
                if (!empty($productImages[$product->slug])) {
                    $imageData[] = [
                        'path' => "uploads/" . $productImages[$product->slug],
                        'position' => 1,
                        'product_id' => $product->id,
                    ];
                }
            }

            if (!empty($imageData)) {
                $this->db->table('product_images')->insertBatch($imageData);
            }
        }
    }
}