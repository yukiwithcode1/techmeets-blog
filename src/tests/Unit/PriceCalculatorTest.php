<?php

namespace Tests\Unit;

use App\Services\PriceCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PriceCalculatorTest extends TestCase
{
    private PriceCalculator $calculator;

    // どのテストの前にも、毎回ここが動く(共通の準備)
    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new PriceCalculator();
    }

    // 正常系: 1000円の20%引きは800円
    public function test_apply_discount(): void
    {
        $this->assertSame(800, $this->calculator->applyDiscount(1000, 20));
    }

    // 境界値: 0%引きは、値段がそのまま
    public function test_discount_0_percent(): void
    {
        $this->assertSame(1000, $this->calculator->applyDiscount(1000, 0));
    }

    // 境界値: 100%引きは0円
    public function test_discount_100_percent(): void
    {
        $this->assertSame(0, $this->calculator->applyDiscount(1000, 100));
    }

    // 異常系: -1%引きは断る
    public function test_discount_minus_1_percent_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->applyDiscount(1000, -1);
    }

    // 異常系: 101%引きは断る
    public function test_discount_101_percent_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->applyDiscount(1000, 101);
    }

    // 正常系: 100円を2個、税0%なら200円
    public function test_total_without_tax(): void
    {
        $this->assertSame(200, $this->calculator->calculateTotal(100, 2, 0));
    }

    // 正常系: 100円を2個、税10%なら220円
    public function test_total_with_tax(): void
    {
        $this->assertSame(220, $this->calculator->calculateTotal(100, 2, 0.1));
    }

    // 異常系: マイナスの値段は断る
    public function test_negative_price_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculateTotal(-100, 2);
    }
}
