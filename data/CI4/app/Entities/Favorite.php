<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Favorite extends Entity
{
    protected $datamap = [
        'userId'    => 'user_id',
        'productId' => 'product_id',
    ];

    protected $casts = [
        'id'        => 'integer',
        'userId'    => 'integer',
        'productId' => 'integer',
    ];
}
