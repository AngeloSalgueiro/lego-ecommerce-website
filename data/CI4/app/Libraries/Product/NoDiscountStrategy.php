<?php

namespace App\Libraries\Product;

class NoDiscountStrategy implements DiscountStrategyInterface
{
    public function calculate(float $price): float
    {
        return $price;
    }
}
