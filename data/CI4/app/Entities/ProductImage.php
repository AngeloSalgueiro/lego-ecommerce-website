<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class ProductImage extends Entity
{
    protected $datamap = [
        'productId' => 'product_id',
    ];

    protected $casts = [
        'id'        => 'integer',
        'path'      => 'string',
        'position'  => 'integer',
        'productId' => 'integer',
    ];
}
