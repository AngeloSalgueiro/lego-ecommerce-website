<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Order extends Entity
{
    protected $datamap = [
        'userId' => 'user_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'userId' => 'integer',
    ];
}
