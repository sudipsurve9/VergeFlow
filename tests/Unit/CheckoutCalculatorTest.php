<?php

namespace Tests\Unit;

use App\Models\Coupon;
use App\Services\CheckoutCalculator;
use PHPUnit\Framework\TestCase;

class CheckoutCalculatorTest extends TestCase
{
    public function test_percentage_discount_applies_and_caps(): void
    {
        $calculator = new CheckoutCalculator();
        $coupon = new Coupon([
            'type' => 'percentage',
            'value' => 20,
            'maximum_discount' => 15,
        ]);

        $this->assertSame(15.0, $calculator->discountForCoupon($coupon, 100));
    }

    public function test_fixed_discount_does_not_exceed_subtotal(): void
    {
        $calculator = new CheckoutCalculator();
        $coupon = new Coupon([
            'type' => 'fixed',
            'value' => 50,
        ]);

        $this->assertSame(40.0, $calculator->discountForCoupon($coupon, 40));
    }
}
