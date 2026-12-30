<?php

namespace App\Services;

class PriceCalculator
{
    // 税込みの合計を計算する
    public function calculateTotal(int $price, int $quantity, float $taxRate = 0.1): int
    {
        if ($price < 0 || $quantity < 0) {
            throw new \InvalidArgumentException('Price and quantity must be positive');
        }

        $subtotal = $price * $quantity;
        $tax = $subtotal * $taxRate;

        return (int) round($subtotal + $tax);
    }

    // 割引したあとの値段を計算する
    public function applyDiscount(int $price, int $discountPercent): int
    {
        if ($discountPercent < 0 || $discountPercent > 100) {
            throw new \InvalidArgumentException('Discount must be between 0 and 100');
        }

        return (int) round($price * (100 - $discountPercent) / 100);
    }
}
