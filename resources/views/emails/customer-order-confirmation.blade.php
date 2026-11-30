<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation #{{ $order->order_number }} - Golden Green Leaf</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #F8F7F1; color: #292D27;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F8F7F1; padding: 30px 10px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" style="max-width: 620px; background-color: #FFFFFF; border-radius: 16px; border: 1px solid #E5D5A5; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06);" cellspacing="0" cellpadding="0" border="0">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #174D35; padding: 26px 30px; text-align: center; border-bottom: 3px solid #D4AF37;">
                            <h1 style="margin: 0; color: #E5D5A5; font-size: 22px; font-weight: 700; letter-spacing: 0.5px;">
                                GOLDEN GREEN LEAF (GGL)
                            </h1>
                            <p style="margin: 4px 0 0; color: #EEF3ED; font-size: 13px;">
                                Pure Farm Harvests of Tamil Nadu • தமிழ்நாட்டின் தூய இயற்கை விளைபொருட்கள்
                            </p>
                        </td>
                    </tr>

                    <!-- Thank You Greeting -->
                    <tr>
                        <td style="padding: 26px 30px 15px;">
                            <h2 style="margin: 0; font-size: 18px; color: #174D35;">
                                வணக்கம் {{ $order->customer_name }},
                            </h2>
                            <p style="margin: 8px 0 0; font-size: 13px; color: #4F574B; line-height: 1.5;">
                                Thank you for choosing Golden Green Leaf! We are delighted to confirm your order <strong>#{{ $order->order_number }}</strong>. Our team is hand-packaging your authentic natural products with extreme care.
                            </p>
                        </td>
                    </tr>

                    <!-- Order Summary Box -->
                    <tr>
                        <td style="padding: 0 30px 20px;">
                            <div style="background-color: #F9F8F3; border: 1px solid #E5D5A5; border-radius: 12px; padding: 18px 20px;">
                                <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                    <tr>
                                        <td>
                                            <p style="margin: 0; font-size: 11px; text-transform: uppercase; color: #768071;">Order Reference</p>
                                            <p style="margin: 2px 0 0; font-size: 14px; font-weight: 700; color: #174D35; font-family: monospace;">#{{ $order->order_number }}</p>
                                        </td>
                                        <td align="right">
                                            <p style="margin: 0; font-size: 11px; text-transform: uppercase; color: #768071;">Payment Mode</p>
                                            <p style="margin: 2px 0 0; font-size: 13px; font-weight: 700; color: #B28A36;">
                                                {{ $order->payment_method === 'cash' ? 'Cash on Delivery (COD)' : 'Online Paid (Razorpay)' }}
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>

                    <!-- Items List -->
                    <tr>
                        <td style="padding: 0 30px 20px;">
                            <table width="100%" cellspacing="0" cellpadding="8" border="0" style="border-collapse: collapse; font-size: 12px;">
                                <thead>
                                    <tr style="background-color: #174D35; color: #FFFFFF;">
                                        <th align="left" style="padding: 8px 10px; border-radius: 6px 0 0 6px;">Product</th>
                                        <th align="center" style="padding: 8px 10px;">Qty</th>
                                        <th align="right" style="padding: 8px 10px; border-radius: 0 6px 6px 0;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr style="border-bottom: 1px solid #EAE6DB;">
                                            <td style="padding: 10px;">
                                                <strong style="color: #174D35;">{{ $item->product_name }}</strong>
                                                @if($item->variant_label)
                                                    <span style="display: block; font-size: 11px; color: #768071;">{{ $item->variant_label }}</span>
                                                @endif
                                            </td>
                                            <td align="center" style="padding: 10px; font-weight: 600;">{{ $item->quantity }}</td>
                                            <td align="right" style="padding: 10px; font-weight: 700; font-family: monospace; color: #174D35;">₹{{ number_format($item->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    @if($order->discount > 0)
                                    <tr>
                                        <td colspan="2" align="right" style="padding: 6px 10px; color: #2B6E4F;">Discount:</td>
                                        <td align="right" style="padding: 6px 10px; font-family: monospace; color: #2B6E4F;">-₹{{ number_format($order->discount, 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td colspan="2" align="right" style="padding: 6px 10px; color: #768071;">Shipping:</td>
                                        <td align="right" style="padding: 6px 10px; font-family: monospace;">{{ $order->shipping_fee > 0 ? '₹'.number_format($order->shipping_fee, 2) : 'FREE' }}</td>
                                    </tr>
                                    <tr style="font-weight: 800; font-size: 14px; background-color: #F9F8F3;">
                                        <td colspan="2" align="right" style="padding: 10px; color: #174D35;">Total Paid / Payable:</td>
                                        <td align="right" style="padding: 10px; color: #B28A36; font-family: monospace;">₹{{ number_format($order->total, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </td>
                    </tr>

                    <!-- Shipping Address Info -->
                    <tr>
                        <td style="padding: 0 30px 20px;">
                            <div style="background-color: #FFFFFF; border: 1px solid #EAE6DB; border-radius: 10px; padding: 14px 18px;">
                                <p style="margin: 0 0 6px; font-size: 11px; text-transform: uppercase; color: #768071; font-weight: 600;">📦 Delivery Destination</p>
                                <p style="margin: 0; font-size: 13px; color: #292D27; line-height: 1.4;">
                                    {{ $order->shipping_address_line1 }}@if($order->shipping_address_line2), {{ $order->shipping_address_line2 }}@endif<br>
                                    {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pincode }}<br>
                                    Phone: {{ $order->customer_phone }}
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #F1EFE8; padding: 20px 30px; text-align: center; border-top: 1px solid #E5D5A5; font-size: 12px; color: #768071;">
                            <strong>Golden Green Leaf (GGL)</strong> • Sree Karkuvel Agencies<br>
                            63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001<br>
                            Support: support@gglproducts.com | Phone: +91 8089881225
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
