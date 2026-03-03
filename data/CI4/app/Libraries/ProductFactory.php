<?php

namespace App\Libraries;

use App\Entities\Product;

class ProductFactory
{
    public static function create(array $data): Product
    {
        $product = new Product();
        $product->fill($data);

        $product->slug = slugify($data['name']);
        return $product;
    }
}
