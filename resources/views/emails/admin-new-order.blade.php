<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Order Alert #{{ $order->order_number }}</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #F8F7F1; color: #292D27;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F8F7F1; padding: 30px 10px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table role="presentation" width="100%" style="max-width: 620px; background-color: #FFFFFF; border-radius: 16px; border: 1px solid #E5D5A5; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06);" cellspacing="0" cellpadding="0" border="0">
                    
                    <!-- Header Banner -->
                    <tr>
                        <td style="background-color: #174D35; padding: 24px 30px; text-align: left; border-bottom: 3px solid #D4AF37;">
                            <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td>
                                        <h1 style="margin: 0; color: #E5D5A5; font-size: 20px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;">
                                            Golden Green Leaf (GGL)
                                        </h1>
                                        <p style="margin: 4px 0 0; color: #EEF3ED; font-size: 13px;">
                                            🎉 New Order Received! • புதிய ஆர்டர் வந்துள்ளது
                                        </p>
                                    </td>
                                    <td align="right">
                                        <span style="display: inline-block; padding: 6px 12px; background: rgba(212,175,55,0.2); border: 1px solid #D4AF37; border-radius: 20px; color: #E5D5A5; font-weight: 700; font-size: 12px; font-family: monospace;">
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
                            <div style="background-color: #F9F8F3; border: 1px solid #E5D5A5; border-radius: 12px; padding: 18px 20px;">
                                <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                    <tr>
                                        <td width="50%" style="vertical-align: top; padding-right: 10px;">
                                            <p style="margin: 0; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #768071; font-weight: 600;">Customer Details</p>
                                            <p style="margin: 4px 0 0; font-size: 14px; font-weight: 700; color: #174D35;">{{ $order->customer_name }}</p>
                                            <p style="margin: 2px 0 0; font-size: 12px; color: #4F574B;">📞 {{ $order->customer_phone }}</p>
                                            <p style="margin: 2px 0 0; font-size: 12px; color: #4F574B;">✉️ {{ $order->customer_email }}</p>
                                        </td>
                                        <td width="50%" style="vertical-align: top; text-align: right;">
                                            <p style="margin: 0; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #768071; font-weight: 600;">Payment & Total</p>
                                            <p style="margin: 4px 0 0; font-size: 18px; font-weight: 800; color: #B28A36;">₹{{ number_format($order->total, 2) }}</p>
                                            <p style="margin: 2px 0 0; font-size: 12px; font-weight: 600; color: #174D35;">
                                                Mode: <span style="text-transform: uppercase; color: #2B6E4F;">{{ $order->payment_method === 'cash' ? 'Cash on Delivery (COD)' : 'Online (Razorpay)' }}</span>
                                            </p>
                                            <p style="margin: 2px 0 0; font-size: 11px; color: #768071;">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>

                    <!-- Shipping Address -->
                    <tr>
                        <td style="padding: 0 30px 15px;">
                            <div style="background-color: #FFFFFF; border: 1px solid #EAE6DB; border-radius: 10px; padding: 14px 18px;">
                                <p style="margin: 0 0 6px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #768071; font-weight: 600;">📍 Delivery Address</p>
                                <p style="margin: 0; font-size: 13px; color: #292D27; line-height: 1.4;">
                                    {{ $order->shipping_address_line1 }}@if($order->shipping_address_line2), {{ $order->shipping_address_line2 }}@endif<br>
                                    {{ $order->shipping_city }}, {{ $order->shipping_state }} - <strong>{{ $order->shipping_pincode }}</strong>
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Line Items Table -->
                    <tr>
                        <td style="padding: 0 30px 20px;">
                            <p style="margin: 0 0 10px; font-size: 12px; font-weight: 700; text-transform: uppercase; color: #174D35; letter-spacing: 0.5px;">
                                Ordered Products ({{ $order->items->count() }} items)
                            </p>
                            <table width="100%" cellspacing="0" cellpadding="8" border="0" style="border-collapse: collapse; font-size: 12px;">
                                <thead>
                                    <tr style="background-color: #174D35; color: #FFFFFF;">
                                        <th align="left" style="padding: 8px 10px; border-radius: 6px 0 0 6px;">Item</th>
                                        <th align="center" style="padding: 8px 10px;">Qty</th>
                                        <th align="right" style="padding: 8px 10px;">Price</th>
                                        <th align="right" style="padding: 8px 10px; border-radius: 0 6px 6px 0;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr style="border-bottom: 1px solid #EAE6DB;">
                                            <td style="padding: 10px;">
                                                <strong style="color: #174D35;">{{ $item->product_name }}</strong>
                                                @if($item->variant_label)
                                                    <span style="display: block; font-size: 11px; color: #768071;">Variant: {{ $item->variant_label }}</span>
                                                @endif
                                            </td>
                                            <td align="center" style="padding: 10px; font-weight: 600;">{{ $item->quantity }}</td>
                                            <td align="right" style="padding: 10px; font-family: monospace;">₹{{ number_format($item->price, 2) }}</td>
                                            <td align="right" style="padding: 10px; font-weight: 700; font-family: monospace; color: #174D35;">₹{{ number_format($item->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" align="right" style="padding: 6px 10px; color: #768071;">Subtotal:</td>
                                        <td align="right" style="padding: 6px 10px; font-family: monospace;">₹{{ number_format($order->subtotal, 2) }}</td>
                                    </tr>
                                    @if($order->discount > 0)
                                    <tr>
                                        <td colspan="3" align="right" style="padding: 6px 10px; color: #2B6E4F;">Coupon Discount ({{ $order->coupon_code }}):</td>
                                        <td align="right" style="padding: 6px 10px; font-family: monospace; color: #2B6E4F;">-₹{{ number_format($order->discount, 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td colspan="3" align="right" style="padding: 6px 10px; color: #768071;">Shipping Fee:</td>
                                        <td align="right" style="padding: 6px 10px; font-family: monospace;">{{ $order->shipping_fee > 0 ? '₹'.number_format($order->shipping_fee, 2) : 'FREE' }}</td>
                                    </tr>
                                    <tr style="font-weight: 800; font-size: 14px; background-color: #F9F8F3;">
                                        <td colspan="3" align="right" style="padding: 10px; color: #174D35;">Grand Total:</td>
                                        <td align="right" style="padding: 10px; color: #B28A36; font-family: monospace;">₹{{ number_format($order->total, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </td>
                    </tr>

                    <!-- Action Button -->
                    <tr>
                        <td align="center" style="padding: 10px 30px 30px;">
                            <a href="{{ route('admin.orders.show', $order->id) }}" style="display: inline-block; background-color: #174D35; color: #E5D5A5; text-decoration: none; padding: 12px 28px; border-radius: 8px; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; border: 1px solid #D4AF37;">
                                Manage Order in Admin Panel →
                            </a>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #F1EFE8; padding: 16px 30px; text-align: center; border-top: 1px solid #E5D5A5; font-size: 11px; color: #768071;">
                            Golden Green Leaf (GGL) • Sree Karkuvel Agencies, Pudukkottai, Tamil Nadu.<br>
                            This is an automated administrative notification sent directly to the store manager.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
