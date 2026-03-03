<?php

namespace App\Models;

use CodeIgniter\Model;

class DiscountTypeModel extends Model
{
    protected $table = 'discount_types';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name'];
    protected $useTimestamps = true;
}
