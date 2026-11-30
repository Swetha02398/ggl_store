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
    <title>New Order Alert #{{ $order->order_number }} - Golden Green Leaf</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #F4F7F4; color: #292D27;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F4F7F4; padding: 35px 12px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table role="presentation" width="100%" style="max-width: 640px; background-color: #FFFFFF; border-radius: 18px; border: 1px solid #E2EADA; overflow: hidden; box-shadow: 0 10px 30px rgba(23, 77, 53, 0.08);" cellspacing="0" cellpadding="0" border="0">
                    
                    <!-- Top Gold Accent Stripe -->
                    <tr>
                        <td style="background: linear-gradient(90deg, #174D35 0%, #D4AF37 50%, #174D35 100%); height: 6px;"></td>
                    </tr>

                    <!-- Header Banner -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #174D35 0%, #0E3825 100%); padding: 26px 30px; text-align: left; border-bottom: 3px solid #D4AF37;">
                            <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    @if(!empty($logoSrc))
                                    <td width="64" style="vertical-align: middle; padding-right: 16px;">
                                        <div style="background: #FFFFFF; padding: 5px 8px; border-radius: 10px; border: 1.5px solid #D4AF37; display: inline-block;">
                                            <img src="{{ $logoSrc }}" alt="GGL Logo" style="height: 52px; width: auto; max-width: 90px; display: block; object-fit: contain;">
                                        </div>
                                    </td>
                                    @endif
                                    <td style="vertical-align: middle;">
                                        <h1 style="margin: 0; color: #F5E8C7; font-size: 20px; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase;">
                                            Golden Green Leaf
                                        </h1>
                                        <p style="margin: 4px 0 0; color: #EEF3ED; font-size: 13px; font-weight: 500;">
                                            🔔 New Order Alert &bull; புதிய ஆர்டர் வந்துள்ளது
                                        </p>
                                    </td>
                                    <td align="right" style="vertical-align: middle;">
                                        <span style="display: inline-block; padding: 6px 14px; background: rgba(212, 175, 55, 0.2); border: 1px solid #D4AF37; border-radius: 20px; color: #F5E8C7; font-weight: 800; font-size: 13px; font-family: 'Courier New', Courier, monospace;">
                                            #{{ $order->order_number }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Order Highlights Card -->
                    <tr>
                        <td style="padding: 24px 30px 15px;">
                            <div style="background-color: #F8FAF7; border: 1px solid #E2EADA; border-radius: 12px; padding: 18px 20px;">
                                <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                    <tr>
                                        <td width="55%" style="vertical-align: top; padding-right: 15px;">
                                            <p style="margin: 0; font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; color: #647466; font-weight: 700;">Customer Details</p>
                                            <p style="margin: 5px 0 0; font-size: 15px; font-weight: 700; color: #174D35;">{{ $order->customer_name }}</p>
                                            <p style="margin: 3px 0 0; font-size: 12px; color: #4F574B;">📞 <a href="tel:{{ $order->customer_phone }}" style="color: #174D35; text-decoration: none; font-weight: 600;">{{ $order->customer_phone }}</a></p>
                                            <p style="margin: 2px 0 0; font-size: 12px; color: #4F574B;">✉️ <a href="mailto:{{ $order->customer_email }}" style="color: #174D35; text-decoration: none;">{{ $order->customer_email }}</a></p>
                                        </td>
                                        <td width="45%" style="vertical-align: top; text-align: right;">
                                            <p style="margin: 0; font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; color: #647466; font-weight: 700;">Payment &amp; Total</p>
                                            <p style="margin: 4px 0 0; font-size: 20px; font-weight: 800; color: #C8A858; font-family: monospace;">₹{{ number_format($order->total, 2) }}</p>
                                            <p style="margin: 2px 0 0; font-size: 12px; font-weight: 600; color: #174D35;">
                                                Mode: <span style="text-transform: uppercase; color: #2B6E4F; font-weight: 700;">{{ $order->payment_method === 'cash' ? 'Cash on Delivery (COD)' : 'Online (Razorpay)' }}</span>
                                            </p>
                                            <p style="margin: 3px 0 0; font-size: 11px; color: #768071;">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>

                    <!-- Shipping Address Card -->
                    <tr>
                        <td style="padding: 0 30px 16px;">
                            <div style="background-color: #FFFFFF; border: 1px solid #E6ECE2; border-radius: 10px; padding: 14px 18px;">
                                <p style="margin: 0 0 6px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; color: #647466; font-weight: 700;">📍 Delivery Destination</p>
                                <p style="margin: 0; font-size: 13px; color: #292D27; line-height: 1.5;">
                                    <strong>{{ $order->customer_name }}</strong><br>
                                    {{ $order->shipping_address_line1 }}@if($order->shipping_address_line2), {{ $order->shipping_address_line2 }}@endif<br>
                                    {{ $order->shipping_city }}, {{ $order->shipping_state }} - <strong>{{ $order->shipping_pincode }}</strong><br>
                                    Contact: {{ $order->customer_phone }}
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Ordered Products Table -->
                    <tr>
                        <td style="padding: 0 30px 20px;">
                            <p style="margin: 0 0 10px; font-size: 12px; font-weight: 700; text-transform: uppercase; color: #174D35; letter-spacing: 0.8px;">
                                Ordered Products ({{ $order->items->count() }} {{ Str::plural('item', $order->items->count()) }})
                            </p>
                            <table width="100%" cellspacing="0" cellpadding="8" border="0" style="border-collapse: collapse; font-size: 12px;">
                                <thead>
                                    <tr style="background-color: #174D35; color: #FFFFFF;">
                                        <th align="left" style="padding: 10px 12px; border-radius: 8px 0 0 8px; font-weight: 600;">Product</th>
                                        <th align="center" style="padding: 10px 8px; font-weight: 600;">Qty</th>
                                        <th align="right" style="padding: 10px 10px; font-weight: 600;">Unit Price</th>
                                        <th align="right" style="padding: 10px 12px; border-radius: 0 8px 8px 0; font-weight: 600;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr style="border-bottom: 1px solid #EEF3EB;">
                                            <td style="padding: 12px 10px;">
                                                <strong style="color: #174D35; font-size: 13px;">{{ $item->product_name }}</strong>
                                                @if($item->variant_label)
                                                    <span style="display: block; font-size: 11px; color: #768071; margin-top: 2px;">Variant: {{ $item->variant_label }}</span>
                                                @endif
                                            </td>
                                            <td align="center" style="padding: 12px 8px; font-weight: 600; color: #292D27;">{{ $item->quantity }}</td>
                                            <td align="right" style="padding: 12px 10px; font-family: monospace; color: #4F574B;">₹{{ number_format($item->price, 2) }}</td>
                                            <td align="right" style="padding: 12px 12px; font-weight: 700; font-family: monospace; color: #174D35;">₹{{ number_format($item->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" align="right" style="padding: 8px 12px 4px; color: #647466;">Subtotal:</td>
                                        <td align="right" style="padding: 8px 12px 4px; font-family: monospace;">₹{{ number_format($order->subtotal, 2) }}</td>
                                    </tr>
                                    @if($order->discount > 0)
                                    <tr>
                                        <td colspan="3" align="right" style="padding: 4px 12px; color: #2B6E4F; font-weight: 600;">Coupon Discount ({{ $order->coupon_code }}):</td>
                                        <td align="right" style="padding: 4px 12px; font-family: monospace; color: #2B6E4F; font-weight: 700;">-₹{{ number_format($order->discount, 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td colspan="3" align="right" style="padding: 4px 12px; color: #647466;">Shipping Fee:</td>
                                        <td align="right" style="padding: 4px 12px; font-family: monospace;">{{ $order->shipping_fee > 0 ? '₹'.number_format($order->shipping_fee, 2) : 'FREE' }}</td>
                                    </tr>
                                    <tr style="font-weight: 800; font-size: 15px; background-color: #F8FAF7;">
                                        <td colspan="3" align="right" style="padding: 12px; color: #174D35; border-top: 1px solid #E2EADA;">Grand Total:</td>
                                        <td align="right" style="padding: 12px; color: #C8A858; font-family: monospace; border-top: 1px solid #E2EADA;">₹{{ number_format($order->total, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </td>
                    </tr>

                    <!-- Admin Panel Action Button -->
                    <tr>
                        <td align="center" style="padding: 10px 30px 28px;">
                            <a href="{{ route('admin.orders.show', $order->id) }}" style="display: inline-block; background: linear-gradient(135deg, #174D35 0%, #103B29 100%); color: #F5E8C7; text-decoration: none; padding: 13px 32px; border-radius: 10px; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; border: 1.5px solid #D4AF37; box-shadow: 0 4px 14px rgba(23, 77, 53, 0.25);">
                                Manage Order in Admin Panel &rarr;
                            </a>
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
                                Automated Store Management Dispatch &bull; Support: support@gglproducts.com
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
