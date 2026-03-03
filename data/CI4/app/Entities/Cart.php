<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Cart extends Entity
{
    protected $datamap = [
        'productId' => 'product_id',
        'userId'    => 'user_id',
    ];

    protected $casts = [
        'id'        => 'integer',
        'quantity'  => 'integer',
        'productId' => 'integer',
        'userId'    => 'integer',
    ];
}
