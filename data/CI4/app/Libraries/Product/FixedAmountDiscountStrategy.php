<?php

namespace App\Libraries\Product;

class FixedAmountDiscountStrategy implements DiscountStrategyInterface
{
    protected float $amount;

    public function __construct(float $amount)
    {
        $this->amount = $amount;
    }

    public function calculate(float $price): float
    {
        $final = $price - $this->amount;
        return round((float) max(0.0, $final), 2);
    }
}
