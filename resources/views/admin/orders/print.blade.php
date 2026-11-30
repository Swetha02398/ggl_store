<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packing Slip - {{ $order->order_number }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            font-size: 13px;
            line-height: 1.5;
            color: #111827;
            background: #ffffff;
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #111827;
            padding-bottom: 20px;
            margin-bottom: 24px;
        }
        .brand-header-flex {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 8px;
        }
        .brand-logo-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #111827;
            border-radius: 8px;
            padding: 6px 12px;
        }
        .brand-logo {
            height: 56px;
            width: auto;
            display: block;
            object-fit: contain;
        }
        .brand-title {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            text-transform: uppercase;
            color: #111827;
            line-height: 1.1;
        }
        .brand-tagline {
            font-size: 11px;
            font-weight: 600;
            color: #15803d;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-top: 3px;
        }
        .brand-sub {
            font-size: 11px;
            color: #4b5563;
            margin-top: 2px;
        }
        .invoice-tag {
            text-align: right;
        }
        .invoice-tag h1 {
            font-size: 22px;
            font-weight: 800;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .order-meta {
            font-family: monospace;
            font-size: 12px;
            color: #374151;
            margin-top: 4px;
        }
        .grid {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }
        .box {
            flex: 1;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 14px;
            background: #f9fafb;
        }
        .box-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
            margin-bottom: 8px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        th {
            background: #f3f4f6;
            text-align: left;
            padding: 10px 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #d1d5db;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 12px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-mono { font-family: monospace; }
        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 24px;
        }
        .totals-table {
            width: 320px;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 6px 12px;
            border-bottom: 1px solid #f3f4f6;
        }
        .grand-total {
            font-size: 15px;
            font-weight: 800;
            border-top: 2px solid #111827 !important;
            border-bottom: 2px solid #111827 !important;
        }
        .footer-note {
            margin-top: 30px;
            padding-top: 16px;
            border-top: 1px dashed #d1d5db;
            font-size: 11px;
            color: #6b7280;
            text-align: center;
        }
        .print-btn-bar {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #111827;
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: none;
        }
        @media print {
            .print-btn-bar { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <button class="print-btn-bar" onclick="window.print()">Print Packing Slip</button>

    <div class="header">
        <div>
            <div class="brand-header-flex">
                <div class="brand-logo-wrap">
                    <img src="{{ asset('assets/logo/ggl-logo-dark.jpeg') }}" alt="Golden Green Leaf" class="brand-logo">
                </div>
                <div>
                    <div class="brand-title">Golden Green Leaf</div>
                    <div class="brand-tagline">Pure &bull; Natural &bull; Premium</div>
                </div>
            </div>
            <div class="brand-sub">Sree Karkuvel Agencies (Proprietor: Subha)</div>
            <div class="brand-sub">63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001</div>
            <div class="brand-sub">Phone: 8089881225, 8189828844 | GSTIN: 33FWSPS1961M1ZN</div>
        </div>
        <div class="invoice-tag">
            <h1>PACKING SLIP</h1>
            <div class="order-meta">ORDER: #{{ $order->order_number }}</div>
            <div class="order-meta">DATE: {{ $order->created_at->format('d M Y, h:i A') }}</div>
        </div>
    </div>

    <div class="grid">
        <div class="box">
            <div class="box-title">Ship To Customer</div>
            <div style="font-weight: 700; font-size: 13px;">{{ $order->customer_name }}</div>
            <div>{{ $order->shipping_address_line1 }}</div>
            @if($order->shipping_address_line2)
                <div>{{ $order->shipping_address_line2 }}</div>
            @endif
            <div>{{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pincode }}</div>
            <div style="margin-top: 6px; font-family: monospace;">Phone: +91 {{ $order->customer_phone }}</div>
            <div>Email: {{ $order->customer_email }}</div>
        </div>

        <div class="box">
            <div class="box-title">Dispatch & Logistics</div>
            <div><strong>Status:</strong> {{ $order->status }}</div>
            <div><strong>Courier:</strong> {{ $order->courier_name ?? 'Pending Assignment' }}</div>
            <div><strong>AWB / Tracking:</strong> <span class="font-mono">{{ $order->tracking_number ?? 'N/A' }}</span></div>
            <div style="margin-top: 6px;"><strong>Payment Method:</strong> {{ ($order->payment_method === 'cash' || $order->payments()->latest()->first()?->payment_gateway === 'cash') ? 'Cash on Delivery (COD)' : 'Razorpay (Paid Online)' }}</div>
            @if($order->notes)
                <div style="margin-top: 6px; font-style: italic; color: #4b5563;">Instructions: "{{ $order->notes }}"</div>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 45%;">Product Description</th>
                <th style="width: 15%;">SKU</th>
                <th style="width: 10%;" class="text-center">Qty</th>
                <th style="width: 12%;" class="text-right">Unit MRP</th>
                <th style="width: 13%;" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item->product_name }}</strong>
                        <div style="font-size: 11px; color: #4b5563;">Pack: {{ $item->variant_label }}</div>
                    </td>
                    <td class="font-mono">{{ $item->sku }}</td>
                    <td class="text-center font-mono"><strong>{{ $item->quantity }}</strong></td>
                    <td class="text-right font-mono">&#8377;{{ number_format($item->price, 2) }}</td>
                    <td class="text-right font-mono">&#8377;{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-section">
        <table class="totals-table">
            <tr>
                <td style="color: #6b7280;">Subtotal (MRP):</td>
                <td class="text-right font-mono">&#8377;{{ number_format($order->subtotal, 2) }}</td>
            </tr>
            @if($order->discount > 0)
                <tr>
                    <td style="color: #059669;">Coupon Discount ({{ $order->coupon_code }}):</td>
                    <td class="text-right font-mono" style="color: #059669;">-&#8377;{{ number_format($order->discount, 2) }}</td>
                </tr>
            @endif
            <tr>
                <td style="color: #6b7280;">Standard Delivery:</td>
                @if((float)$order->shipping_fee > 0)
                    <td class="text-right font-mono">&#8377;{{ number_format($order->shipping_fee, 2) }}</td>
                @else
                    <td class="text-right font-mono" style="color: #059669;">FREE</td>
                @endif
            </tr>
            <tr class="grand-total">
                <td>Total MRP:</td>
                <td class="text-right font-mono">&#8377;{{ number_format($order->total, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer-note">
        <p>Thank you for choosing Golden Green Leaf &trade; - Pure natural harvests from Tamil Nadu.</p>
        <p>This is a computer generated packing slip. GSTIN: 33FWSPS1961M1ZN | Support: support@gglproducts.com</p>
    </div>

</body>
</html>
