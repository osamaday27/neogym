<?php

namespace App\Services\Gym;

use App\Models\Gym\Coupon;
use App\Models\Gym\Offer;

/**
 * Pure, side-effect-free price calculator. The single source of truth for
 * subscription totals — never trust totals posted from the browser.
 */
final class SubscriptionPricing
{
    public function __construct(
        public readonly float $price,
        public readonly float $offerDiscount,
        public readonly float $couponDiscount,
        public readonly float $total,
        public readonly float $paid,
        public readonly float $remaining,
        public readonly string $paymentStatus,
    ) {
    }

    public static function calculate(float $price, ?Offer $offer, ?Coupon $coupon, float $paid): self
    {
        $price = round(max($price, 0), 2);

        $offerDiscount = $offer && $offer->status === 'active'
            ? self::discount($price, $offer->type, (float) $offer->value)
            : 0.0;

        $couponDiscount = $coupon
            ? self::discount($price, $coupon->discount_type, (float) $coupon->discount_value)
            : 0.0;

        $total = round(max($price - $offerDiscount - $couponDiscount, 0), 2);
        $paid = round(min(max($paid, 0), $total), 2);
        $remaining = round($total - $paid, 2);

        return new self($price, $offerDiscount, $couponDiscount, $total, $paid, $remaining, self::status($total, $paid));
    }

    public static function status(float $total, float $paid): string
    {
        if ($paid >= $total) {
            return 'paid';
        }

        return $paid > 0 ? 'partial' : 'unpaid';
    }

    public function totalDiscount(): float
    {
        return round($this->offerDiscount + $this->couponDiscount, 2);
    }

    private static function discount(float $price, ?string $type, float $value): float
    {
        $amount = $type === 'percentage' ? $price * min(max($value, 0), 100) / 100 : max($value, 0);

        return round(min($amount, $price), 2);
    }
}
