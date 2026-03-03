<?php

namespace App\Libraries\Product;

interface DiscountStrategyInterface
{
    /**
     * Calcul le prix final en fonction du prix donnée.
     * @param float $price
     * @return float
     */
    public function calculate(float $price): float;
}
