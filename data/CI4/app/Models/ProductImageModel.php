<?php

namespace App\Models;

use App\Entities\ProductImage;
use CodeIgniter\Model;

class ProductImageModel extends Model
{
    protected $table      = 'product_images';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = ProductImage::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'path',
        'position',
        'product_id',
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
        'path'       => 'required|max_length[257]',
        'position'   => 'required|is_natural',
        'product_id' => 'required|is_natural',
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

    // Methods

    public function findAllByProductId(int $productId): array
    {
        return $this
            ->where('product_id', $productId)
            ->orderBy('position', 'ASC')
            ->findAll();
    }
}
