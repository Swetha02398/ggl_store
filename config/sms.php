<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SMS Configuration & Notification Templates
    |--------------------------------------------------------------------------
    |
    | Note for Tamil SMS:
    | Under TRAI / Indian telecom regulations, sending SMS in regional languages
    | like Tamil requires registering a Unicode DLT (Distributed Ledger Technology)
    | approved template with your SMS gateway provider (e.g. Textlocal, Fast2SMS,
    | Kaleyra). Unicode messages are counted at 70 characters per SMS credit.
    |
    */

    'enabled' => env('SMS_ENABLED', false),
    'provider' => env('SMS_PROVIDER', 'log'), // log, textlocal, msg91

    'templates' => [
        'order_confirmed' => [
            'en' => 'Thank you for your order with Golden Green Leaf! Your order #:order_number for Rs.:total has been confirmed. Delivery via :shipping_method (expected: :delivery_days). Track at :track_url - GGL',
            'ta' => 'கோல்டன் கிரீன் லீப் மூலம் ஆர்டர் செய்ததற்கு நன்றி! தங்களின் ஆர்டர் எண் #:order_number (ரூ.:total) உறுதிசெய்யப்பட்டது. டெலிவரி முறை: :shipping_method (எதிர்பார்க்கப்படும் நாட்கள்: :delivery_days). பின்தொடர: :track_url - GGL',
            'dlt_template_id_en' => env('SMS_DLT_ORDER_CONFIRMED_EN', ''),
            'dlt_template_id_ta' => env('SMS_DLT_ORDER_CONFIRMED_TA', ''),
        ],
        'order_shipped' => [
            'en' => 'Your Golden Green Leaf order #:order_number has been shipped via :shipping_method. Expected delivery: :delivery_days. Track here: :track_url - GGL',
            'ta' => 'தங்களின் கோல்டன் கிரீன் லீப் ஆர்டர் எண் #:order_number :shipping_method மூலம் அனுப்பப்பட்டுள்ளது. எதிர்பார்க்கப்படும் டெலிவரி: :delivery_days. பின்தொடர: :track_url - GGL',
            'dlt_template_id_en' => env('SMS_DLT_ORDER_SHIPPED_EN', ''),
            'dlt_template_id_ta' => env('SMS_DLT_ORDER_SHIPPED_TA', ''),
        ],
        'order_delivered' => [
            'en' => 'Your Golden Green Leaf order #:order_number has been successfully delivered. Thank you for choosing natural purity! - GGL',
            'ta' => 'தங்களின் கோல்டன் கிரீன் லீப் ஆர்டர் எண் #:order_number வெற்றிகரமாக டெலிவரி செய்யப்பட்டது. இயற்கை நன்மைகளைத் தேர்ந்தெடுத்தமைக்கு நன்றி! - GGL',
            'dlt_template_id_en' => env('SMS_DLT_ORDER_DELIVERED_EN', ''),
            'dlt_template_id_ta' => env('SMS_DLT_ORDER_DELIVERED_TA', ''),
        ],
    ],

];
