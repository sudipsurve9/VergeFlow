<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CheckoutCalculator
{
    public function summarize(Collection $cartItems, ?string $couponCode = null, ?Client $client = null): array
    {
        $subtotal = round((float) $cartItems->sum(function ($item) {
            return $item->total;
        }), 2);

        $coupon = $this->findValidCoupon($couponCode, $subtotal);
        $discount = 0;
        $freeShipping = false;

        if ($coupon) {
            $discount = $this->discountForCoupon($coupon, $subtotal);
            $freeShipping = $coupon->type === 'free_shipping';
        }

        $shipping = $freeShipping ? 0.0 : (float) ($client?->getSetting('shipping_amount', 0) ?? 0);
        $taxable = max(0, $subtotal - $discount);
        $gstPercent = (float) ($client?->getSetting('gst_percent', 0) ?? 0);
        $tax = round($taxable * ($gstPercent / 100), 2);
        $total = round($taxable + $tax + $shipping, 2);

        return [
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'tax_amount' => $tax,
            'shipping_amount' => $shipping,
            'total' => $total,
            'gst_percent' => $gstPercent,
            'coupon' => $coupon,
            'coupon_code' => $coupon?->code,
        ];
    }

    public function findValidCoupon(?string $code, float $subtotal): ?Coupon
    {
        if (!$code) {
            return null;
        }

        $coupon = Coupon::where('code', $code)
            ->where(function ($query) {
                $query->where('status', 'active')->orWhere('is_active', true);
            })
            ->first();

        if (!$coupon) {
            return null;
        }

        $today = now()->toDateString();
        if ($coupon->start_date && $coupon->start_date->toDateString() > $today) {
            return null;
        }
        if ($coupon->end_date && $coupon->end_date->toDateString() < $today) {
            return null;
        }
        if ($coupon->minimum_amount && $subtotal < (float) $coupon->minimum_amount) {
            return null;
        }
        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return null;
        }

        if (Auth::check() && $coupon->usage_limit_per_user) {
            $used = CouponUsage::where('user_id', Auth::id())->where('coupon_id', $coupon->id)->count();
            if ($used >= $coupon->usage_limit_per_user) {
                return null;
            }
        }

        return $coupon;
    }

    public function discountForCoupon(Coupon $coupon, float $subtotal): float
    {
        if ($coupon->type === 'percentage') {
            $discount = round($subtotal * ((float) $coupon->value / 100), 2);
            if ($coupon->maximum_discount) {
                $discount = min($discount, (float) $coupon->maximum_discount);
            }
            return $discount;
        }

        if ($coupon->type === 'fixed') {
            return min((float) $coupon->value, $subtotal);
        }

        return 0;
    }

    public function recordUsage(Coupon $coupon, int $userId, float $discountAmount): void
    {
        CouponUsage::create([
            'user_id' => $userId,
            'coupon_id' => $coupon->id,
            'discount_amount' => $discountAmount,
        ]);
        $coupon->increment('used_count');
    }
}
