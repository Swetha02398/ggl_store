@php
    $logoPath = public_path('assets/logo/ggl-logo.png');
    if (!file_exists($logoPath)) {
        $logoPath = public_path('images/brand/ggl-logo.png');
    }
    $logoSrc = '';
    if (isset($message) && is_object($message) && method_exists($message, 'embed') && file_exists($logoPath)) {
        $logoSrc = $message->embed($logoPath);
    } elseif (isset($logoInlineCid)) {
        $logoSrc = 'cid:' . $logoInlineCid;
    } elseif (file_exists($logoPath)) {
        $logoSrc = asset('assets/logo/ggl-logo.png');
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation #{{ $order->order_number }} - Golden Green Leaf</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #F4F7F4; color: #292D27;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F4F7F4; padding: 35px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" style="max-width: 640px; background-color: #FFFFFF; border-radius: 18px; border: 1px solid #E2EADA; overflow: hidden; box-shadow: 0 10px 30px rgba(23, 77, 53, 0.08);" cellspacing="0" cellpadding="0" border="0">
                    
                    <!-- Top Gold Accent Stripe -->
                    <tr>
                        <td style="background: linear-gradient(90deg, #174D35 0%, #D4AF37 50%, #174D35 100%); height: 6px;"></td>
                    </tr>

                    <!-- Header Banner -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #174D35 0%, #0E3825 100%); padding: 30px 30px 26px 30px; text-align: center; border-bottom: 3px solid #D4AF37;">
                            @if(!empty($logoSrc))
                            <div style="display: inline-block; background: #FFFFFF; padding: 6px 14px; border-radius: 12px; border: 1.5px solid #D4AF37; box-shadow: 0 4px 12px rgba(0,0,0,0.2); margin-bottom: 14px;">
                                <img src="{{ $logoSrc }}" alt="Golden Green Leaf Logo" style="height: 60px; width: auto; max-width: 130px; display: block; object-fit: contain;">
                            </div>
                            @endif

                            <div>
                                <span style="display: inline-block; padding: 4px 16px; background: rgba(212, 175, 55, 0.2); border: 1px solid #D4AF37; border-radius: 20px; color: #F5E8C7; font-weight: 700; font-size: 11px; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 8px;">
                                    Order Confirmed &bull; ஆர்டர் உறுதிசெய்யப்பட்டது
                                </span>
                            </div>

                            <h1 style="margin: 0; color: #F5E8C7; font-size: 22px; font-weight: 800; letter-spacing: 0.5px;">
                                GOLDEN GREEN LEAF (GGL)
                            </h1>
                            <p style="margin: 5px 0 0; color: #EEF3ED; font-size: 12.5px; font-weight: 500;">
                                Pure Farm Harvests of Tamil Nadu &bull; தமிழ்நாட்டின் தூய இயற்கை விளைபொருட்கள்
                            </p>
                        </td>
                    </tr>

                    <!-- Thank You Greeting -->
                    <tr>
                        <td style="padding: 28px 30px 16px;">
                            <h2 style="margin: 0; font-size: 18px; color: #174D35; font-weight: 700;">
                                வணக்கம் {{ $order->customer_name }},
                            </h2>
                            <p style="margin: 8px 0 0; font-size: 13.5px; color: #4F574B; line-height: 1.6;">
                                Thank you for your order! We are delighted to confirm receipt of your order <strong>#{{ $order->order_number }}</strong>. Our team is carefully packaging your authentic farm products to reach you safely.
                            </p>
                        </td>
                    </tr>

                    <!-- Order Summary Box -->
                    <tr>
                        <td style="padding: 0 30px 20px;">
                            <div style="background-color: #F8FAF7; border: 1px solid #E2EADA; border-radius: 12px; padding: 18px 20px;">
                                <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                    <tr>
                                        <td>
                                            <p style="margin: 0; font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; color: #647466; font-weight: 700;">Order Reference</p>
                                            <p style="margin: 4px 0 0; font-size: 15px; font-weight: 800; color: #174D35; font-family: 'Courier New', Courier, monospace;">#{{ $order->order_number }}</p>
                                            <p style="margin: 2px 0 0; font-size: 11px; color: #768071;">Placed on: {{ $order->created_at->format('d M Y, h:i A') }}</p>
                                        </td>
                                        <td align="right">
                                            <p style="margin: 0; font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; color: #647466; font-weight: 700;">Payment Mode</p>
                                            <p style="margin: 4px 0 0; font-size: 13px; font-weight: 700; color: #B28A36;">
                                                {{ $order->payment_method === 'cash' ? 'Cash on Delivery (COD)' : 'Online Paid (Razorpay)' }}
                                            </p>
                                            <p style="margin: 2px 0 0; font-size: 11px; color: #2B6E4F; font-weight: 600;">Status: Confirmed</p>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>

                    <!-- Items List -->
                    <tr>
                        <td style="padding: 0 30px 20px;">
                            <p style="margin: 0 0 10px; font-size: 12px; font-weight: 700; text-transform: uppercase; color: #174D35; letter-spacing: 0.8px;">
                                Order Items
                            </p>
                            <table width="100%" cellspacing="0" cellpadding="8" border="0" style="border-collapse: collapse; font-size: 12px;">
                                <thead>
                                    <tr style="background-color: #174D35; color: #FFFFFF;">
                                        <th align="left" style="padding: 10px 12px; border-radius: 8px 0 0 8px; font-weight: 600;">Product</th>
                                        <th align="center" style="padding: 10px 8px; font-weight: 600;">Qty</th>
                                        <th align="right" style="padding: 10px 12px; border-radius: 0 8px 8px 0; font-weight: 600;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr style="border-bottom: 1px solid #EEF3EB;">
                                            <td style="padding: 12px 10px;">
                                                <strong style="color: #174D35; font-size: 13px;">{{ $item->product_name }}</strong>
                                                @if($item->variant_label)
                                                    <span style="display: block; font-size: 11px; color: #768071; margin-top: 2px;">{{ $item->variant_label }}</span>
                                                @endif
                                            </td>
                                            <td align="center" style="padding: 12px 8px; font-weight: 600; color: #292D27;">{{ $item->quantity }}</td>
                                            <td align="right" style="padding: 12px 12px; font-weight: 700; font-family: monospace; color: #174D35;">₹{{ number_format($item->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2" align="right" style="padding: 8px 12px 4px; color: #647466;">Subtotal:</td>
                                        <td align="right" style="padding: 8px 12px 4px; font-family: monospace;">₹{{ number_format($order->subtotal, 2) }}</td>
                                    </tr>
                                    @if($order->discount > 0)
                                    <tr>
                                        <td colspan="2" align="right" style="padding: 4px 12px; color: #2B6E4F; font-weight: 600;">Coupon Discount ({{ $order->coupon_code }}):</td>
                                        <td align="right" style="padding: 4px 12px; font-family: monospace; color: #2B6E4F; font-weight: 700;">-₹{{ number_format($order->discount, 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td colspan="2" align="right" style="padding: 4px 12px; color: #647466;">Shipping:</td>
                                        <td align="right" style="padding: 4px 12px; font-family: monospace;">{{ $order->shipping_fee > 0 ? '₹'.number_format($order->shipping_fee, 2) : 'FREE' }}</td>
                                    </tr>
                                    <tr style="font-weight: 800; font-size: 15px; background-color: #F8FAF7;">
                                        <td colspan="2" align="right" style="padding: 12px; color: #174D35; border-top: 1px solid #E2EADA;">Total Paid / Payable:</td>
                                        <td align="right" style="padding: 12px; color: #C8A858; font-family: monospace; border-top: 1px solid #E2EADA;">₹{{ number_format($order->total, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </td>
                    </tr>

                    <!-- Shipping Address Info -->
                    <tr>
                        <td style="padding: 0 30px 22px;">
                            <div style="background-color: #FFFFFF; border: 1px solid #E6ECE2; border-radius: 10px; padding: 14px 18px;">
                                <p style="margin: 0 0 6px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; color: #647466; font-weight: 700;">📦 Delivery Destination</p>
                                <p style="margin: 0; font-size: 13px; color: #292D27; line-height: 1.5;">
                                    <strong>{{ $order->customer_name }}</strong><br>
                                    {{ $order->shipping_address_line1 }}@if($order->shipping_address_line2), {{ $order->shipping_address_line2 }}@endif<br>
                                    {{ $order->shipping_city }}, {{ $order->shipping_state }} - <strong>{{ $order->shipping_pincode }}</strong><br>
                                    Phone: {{ $order->customer_phone }}
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Help & Customer Care -->
                    <tr>
                        <td style="padding: 0 30px 24px;">
                            <div style="background-color: #F8FAF7; border-radius: 8px; padding: 12px 14px; text-align: center; font-size: 12px; color: #526052; border: 1px solid #E6ECE2;">
                                💬 Have questions regarding this order? Contact our customer support at <strong style="color: #174D35;">+91 8089881225</strong> or reply to <strong style="color: #174D35;">support@gglproducts.com</strong>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #F2F6F1; padding: 22px 30px; text-align: center; border-top: 1px solid #E2EADA; font-size: 11px; color: #647466; line-height: 1.6;">
                            <p style="margin: 0 0 5px 0; font-weight: 700; color: #174D35; font-size: 12px;">
                                Golden Green Leaf (GGL) &bull; Sree Karkuvel Agencies
                            </p>
                            <p style="margin: 0 0 6px 0;">
                                63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001
                            </p>
                            <p style="margin: 0 0 10px 0; color: #819483;">
                                Authentic Farm Harvests of Tamil Nadu &bull; Support: support@gglproducts.com | +91 8089881225
                            </p>
                            <div style="border-top: 1px solid #E0E8DC; padding-top: 10px; color: #8FA291; font-size: 10.5px;">
                                &copy; {{ date('Y') }} Golden Green Leaf. All rights reserved.
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
