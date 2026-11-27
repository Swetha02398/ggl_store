<?php

namespace App\Services\Shared;

use App\Models\Shared\Coupon;

class CouponService
{
    public function validateCoupon(string $code, float $cartSubtotal): array
    {
        $code = strtoupper(trim($code));
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return [
                'success' => false,
                'message' => "Coupon code '{$code}' does not exist.",
                'coupon' => null,
                'discount' => 0.0,
            ];
        }

        $validation = $coupon->isValidFor($cartSubtotal);
        if (!$validation['valid']) {
            return [
                'success' => false,
                'message' => $validation['message'],
                'coupon' => $coupon,
                'discount' => 0.0,
            ];
        }

        $discount = $coupon->calculateDiscount($cartSubtotal);

        return [
            'success' => true,
            'message' => "Coupon '{$coupon->code}' applied successfully!",
            'coupon' => $coupon,
            'discount' => $discount,
        ];
    }
}
