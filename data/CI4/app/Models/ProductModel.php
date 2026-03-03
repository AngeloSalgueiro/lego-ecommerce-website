<?php

namespace App\Models;

use App\Entities\Product;
use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType = Product::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'slug',
        'name',
        'description',
        'price',
        'stock',
        'category_id',
        'discount_id',
        'discount_value',
        'created_by',
        'deleted_at',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'slug' => 'required|min_length[8]|max_length[64]|alpha_dash',
        'name' => 'required|min_length[8]|max_length[64]',
        'description' => 'permit_empty|max_length[512]',
        'price' => 'required|decimal|greater_than[0]',
        'stock' => 'required|is_natural',
        'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
        'created_by' => 'required|is_natural_no_zero|less_than[256]'
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    // Methods

    public function findBySlug(string $slug): object|null
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('slug', $slug)
            ->first();
    }

    public function findById(int $id): object|null
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.id', $id)
            ->first();
    }
    public function findByCategory(int $id): array
    {
        $products = $this->select('*')
            ->where('category_id', $id)
            ->findAll();
        $imageModel = model('ProductImageModel');
        foreach ($products as $product) {
            $product->images = $imageModel->findAllByProductId($product->id);
        }

        return $products;
    }
    public function getPaginatedProducts(int $perPage = 12): array
    {
        $products = $this
            ->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->paginate($perPage);

        $imageModel = model('ProductImageModel');
        foreach ($products as $product) {
            $product->images = $imageModel->findAllByProductId($product->id);
        }

        return $products;
    }

    public function getProducts(int $limit = 0): array
    {
        $products = $this
            ->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->findAll($limit);

        $imageModel = model('ProductImageModel');
        foreach ($products as $product) {
            $product->images = $imageModel->findAllByProductId($product->id);
        }

        return $products;
    }
}
