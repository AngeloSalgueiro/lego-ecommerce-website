<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Review extends Entity
{
    protected $datamap = [
        'productId' => 'product_id',
        'userId'    => 'user_id',
    ];

    protected $casts = [
        'id'        => 'integer',
        'rating'    => 'integer',
        'message'   => 'string',
        'productId' => 'integer',
        'userId'    => 'integer',
    ];
}
