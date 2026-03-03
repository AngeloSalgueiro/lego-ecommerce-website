<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class User extends Entity
{
    protected $datamap = [
        'firstName'       => 'first_name',
        'lastName'        => 'last_name',
        'phoneNumber'     => 'phone_number',
        'zipCode'         => 'zip_code',
        'cardNumber'      => 'card_number',
        'cardExpiryMonth' => 'card_expiry_month',
        'cardExpiryYear'  => 'card_expiry_year',
    ];

    protected $casts = [
        'id'              => 'integer',
        'firstName'       => 'string',
        'lastName'        => 'string',
        'email'           => 'string',
        'password'        => 'string',
        'phoneNumber'     => 'string',
        'address'         => 'string',
        'city'            => 'string',
        'zipCode'         => 'integer',
        'country'         => 'string',  
        'cardNumber'      => 'string',
        'cardExpiryMonth' => 'integer',
        'cardExpiryYear'  => 'integer',
    ];
}
