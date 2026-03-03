<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class SubOrder extends Entity
{
    protected $datamap = [
        'productId' => 'product_id',
        'orderId'   => 'order_id',
    ];

    protected $casts = [
        'id'        => 'integer',
        'quantity'  => 'integer',
        'productId' => 'integer',
        'orderId'   => 'integer',
    ];
}
