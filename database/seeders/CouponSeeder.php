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
                'description' => 'Get 10% instant discount on orders above ₹499 (Max ₹150)',
                'description_ta' => 'ரூ.499-க்கு மேல் ஆர்டர் செய்தால் 10% உடனடி தள்ளுபடி (அதிகபட்சம் ரூ.150)',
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
                'description' => 'Flat ₹100 direct savings on orders above ₹999',
                'description_ta' => 'ரூ.999-க்கு மேல் ஆர்டர் செய்தால் ரூ.100 நேரடி தள்ளுபடி',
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
                'description' => 'Festive 20% bumper discount on orders above ₹1,499 (Max ₹400)',
                'description_ta' => 'ரூ.1,499-க்கு மேல் ஆர்டர் செய்தால் 20% பண்டிகை சிறப்பு சேமிப்பு (அதிகபட்சம் ரூ.400)',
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
