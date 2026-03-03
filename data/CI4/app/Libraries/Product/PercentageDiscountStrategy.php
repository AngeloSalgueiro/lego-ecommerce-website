<?php

namespace App\Libraries\Product;

class PercentageDiscountStrategy implements DiscountStrategyInterface
{
    protected float $percent;
    public $name = "Percentage"; 

    public function __construct(float $percent)
    {
        $this->percent = $percent;
    }

    public function calculate(float $price): float
    {
        $final = $price * (1 - ($this->percent / 100));
        return round((float) max(0.0, $final), 2);
    }
}
