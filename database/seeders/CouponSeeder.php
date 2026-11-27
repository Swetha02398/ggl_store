<?php

namespace Database\Seeders;

use App\Models\Shared\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coupons = [
            [
                'code' => 'WELCOME10',
                'type' => 'percentage',
                'value' => 10.00,
                'min_order_value' => 499.00,
                'max_discount' => 150.00,
                'starts_at' => now()->subDay(),
                'expires_at' => now()->addMonths(6),
                'usage_limit' => 500,
                'is_active' => true,
            ],
            [
                'code' => 'GGLFLAT100',
                'type' => 'flat',
                'value' => 100.00,
                'min_order_value' => 999.00,
                'max_discount' => null,
                'starts_at' => now()->subDay(),
                'expires_at' => now()->addMonths(6),
                'usage_limit' => 200,
                'is_active' => true,
            ],
            [
                'code' => 'FESTIVE20',
                'type' => 'percentage',
                'value' => 20.00,
                'min_order_value' => 1499.00,
                'max_discount' => 400.00,
                'starts_at' => now()->subDay(),
                'expires_at' => now()->addMonths(3),
                'usage_limit' => 100,
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::updateOrCreate(['code' => $coupon['code']], $coupon);
        }
    }
}
