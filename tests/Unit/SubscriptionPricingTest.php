<?php

namespace Tests\Unit;

use App\Models\Gym\Coupon;
use App\Models\Gym\Offer;
use App\Services\Gym\SubscriptionPricing;
use PHPUnit\Framework\TestCase;

class SubscriptionPricingTest extends TestCase
{
    public function test_no_discounts_unpaid(): void
    {
        $p = SubscriptionPricing::calculate(500, null, null, 0);
        $this->assertSame(500.0, $p->total);
        $this->assertSame('unpaid', $p->paymentStatus);
    }

    public function test_percentage_offer_and_fixed_coupon_stack(): void
    {
        $offer = new Offer(['type' => 'percentage', 'value' => 10, 'status' => 'active']);
        $coupon = new Coupon(['discount_type' => 'fixed', 'discount_value' => 50]);

        $p = SubscriptionPricing::calculate(1000, $offer, $coupon, 400);

        $this->assertSame(100.0, $p->offerDiscount);
        $this->assertSame(50.0, $p->couponDiscount);
        $this->assertSame(850.0, $p->total);
        $this->assertSame(450.0, $p->remaining);
        $this->assertSame('partial', $p->paymentStatus);
    }

    public function test_inactive_offer_is_ignored(): void
    {
        $offer = new Offer(['type' => 'fixed', 'value' => 200, 'status' => 'inactive']);
        $this->assertSame(500.0, SubscriptionPricing::calculate(500, $offer, null, 0)->total);
    }

    public function test_total_never_negative_and_overpayment_is_capped(): void
    {
        $coupon = new Coupon(['discount_type' => 'fixed', 'discount_value' => 9999]);
        $p = SubscriptionPricing::calculate(300, null, $coupon, 100);

        $this->assertSame(0.0, $p->total);
        $this->assertSame(0.0, $p->paid);
        $this->assertSame('paid', $p->paymentStatus);
    }

    public function test_percentage_is_clamped_to_100(): void
    {
        $offer = new Offer(['type' => 'percentage', 'value' => 250, 'status' => 'active']);
        $this->assertSame(0.0, SubscriptionPricing::calculate(400, $offer, null, 0)->total);
    }
}
