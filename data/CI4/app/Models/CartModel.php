<?php

namespace App\Models;

use App\Entities\Cart;
use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table      = 'carts';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = Cart::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'quantity',
        'product_id',
        'user_id',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'quantity'   => 'required|integer|greater_than[0]',
        'product_id' => 'required|integer|greater_than[0]',
        'user_id'    => 'required|integer|greater_than[0]'
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
