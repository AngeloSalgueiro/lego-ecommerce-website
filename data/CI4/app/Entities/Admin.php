<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Admin extends Entity
{
    protected $casts = [
        'id'       => 'integer',
        'username' => 'string',
        'password' => 'string',
    ];
}
