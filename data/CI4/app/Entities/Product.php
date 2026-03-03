<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use App\Libraries\Product\DiscountStrategyInterface;
use App\Libraries\Product\PercentageDiscountStrategy;
use App\Libraries\Product\FixedAmountDiscountStrategy;
use App\Libraries\Product\NoDiscountStrategy;
class Product extends Entity
{
    protected $datamap = [
        'createdBy' => 'created_by',
        'categoryId' => 'category_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'slug' => 'string',
        'name' => 'string',
        'description' => 'string',
        'price' => 'float',
        'stock' => 'integer',
        'categoryId' => 'integer',
        'discountId' => 'integer',
        'discountValue' => 'float',
        'createdBy' => 'integer'
    ];

    private ?DiscountStrategyInterface $discount_strategy = null;

    public function setDiscountStrategy(DiscountStrategyInterface $strategy): void
    {
        $this->discount_strategy = $strategy;
    }

    private function buildDiscountStrategy(): void
    {
        $discountModel = model('DiscountTypeModel');
        $type = $discountModel
            ->find($this->discount_id)['name'] ?? null;

        $value = (float) ($this->discount_value ?? 0.0);

        switch ($type) {
            case 'PERCENTAGE':
            $this->setDiscountStrategy(new PercentageDiscountStrategy($value));
            break;
                
            case 'FIXED':
            $this->setDiscountStrategy(new FixedAmountDiscountStrategy($value));
            break;
                
            default:
            $this->setDiscountStrategy(new NoDiscountStrategy());
            break;
        }
    }

    public function getDiscountStrategy(): DiscountStrategyInterface
    {
        if ($this->discount_strategy == null) {
            $this->buildDiscountStrategy();
        }

        return $this->discount_strategy;
    }

    public function getFinalPrice(): float
    {
        $price = $this->attributes['price'] ?? 0.0;

        return $this->getDiscountStrategy()->calculate((float) $price);
    }
}
