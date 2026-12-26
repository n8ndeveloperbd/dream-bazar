<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number }} — Dream Bazar</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #202820; margin: 0; padding: 32px; background: #f7f8f6; }
        .sheet { max-width: 780px; margin: 0 auto; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 36px; }
        .row { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; }
        .brand { font-size: 24px; font-weight: 800; color: #164B35; }
        .brand span { color: #F58232; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f7f8f6; font-size: 12px; text-transform: uppercase; color: #666; }
        .right { text-align: right; }
        .totals { margin-top: 20px; margin-left: auto; width: 260px; font-size: 14px; }
        .totals div { display: flex; justify-content: space-between; padding: 5px 0; }
        .totals .grand { font-size: 18px; font-weight: 800; color: #164B35; border-top: 2px solid #164B35; padding-top: 8px; margin-top: 6px; }
        .btn { display: inline-block; margin-bottom: 16px; padding: 8px 16px; background: #164B35; color: #fff; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; border: 0; cursor: pointer; }
        @media print { body { background: #fff; padding: 0; } .sheet { border: 0; } .no-print { display: none; } }
    </style>
</head>
<body>
    <div style="max-width:780px;margin:0 auto;" class="no-print">
        <button class="btn" onclick="window.print()">Print Invoice</button>
    </div>
    <div class="sheet">
        <div class="row">
            <div>
                <div class="brand">DREAM <span>BAZAR</span></div>
                <div style="font-size:12px;color:#666;margin-top:4px;">{{ config('dreambazar.brand.address_en') }}</div>
                <div style="font-size:12px;color:#666;">Phone: {{ config('dreambazar.brand.phone') }}</div>
            </div>
            <div class="right">
                <div style="font-size:20px;font-weight:800;">INVOICE</div>
                <div style="font-size:14px;font-weight:700;color:#164B35;">{{ $order->order_number }}</div>
                <div style="font-size:12px;color:#666;">Date: {{ $order->created_at?->format('d M Y, h:i A') }}</div>
                <div style="font-size:12px;color:#666;">Status: {{ ucfirst(str_replace('_', ' ', $order->status)) }}</div>
            </div>
        </div>

        <hr style="border:0;border-top:1px solid #eee;margin:22px 0;">

        <div class="row">
            <div>
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#777;">Bill / Ship To</div>
                <div style="font-size:15px;font-weight:700;margin-top:4px;">{{ $order->customer_name }}</div>
                <div style="font-size:13px;">{{ $order->customer_phone }}</div>
                <div style="font-size:13px;color:#444;margin-top:2px;">{{ $order->delivery_address }}</div>
            </div>
            <div class="right">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#777;">Payment & Courier</div>
                <div style="font-size:13px;margin-top:4px;">Method: <strong>Cash on Delivery</strong></div>
                <div style="font-size:13px;">Courier: {{ $order->courier_name ?? 'Not Assigned' }}</div>
                @if($order->tracking_code)
                    <div style="font-size:13px;">Tracking: {{ $order->tracking_code }}</div>
                @endif
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="right">Qty</th>
                    <th class="right">Unit Price</th>
                    <th class="right">Line Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach(($order->items_snapshot ?? []) as $item)
                    <tr>
                        <td>{{ $item['name_en'] ?? $item['name_bn'] ?? 'Product' }}</td>
                        <td class="right">{{ (int) ($item['qty'] ?? 1) }}</td>
                        <td class="right">৳{{ number_format((int) ($item['price'] ?? 0)) }}</td>
                        <td class="right">৳{{ number_format((int) ($item['price'] ?? 0) * (int) ($item['qty'] ?? 1)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div><span>Subtotal</span><span>৳{{ number_format($order->subtotal) }}</span></div>
            <div><span>Delivery Charge</span><span>৳{{ number_format($order->delivery_charge) }}</span></div>
            <div class="grand"><span>Total (COD)</span><span>৳{{ number_format($order->total) }}</span></div>
        </div>

        @if($order->notes)
            <div style="margin-top:24px;padding:12px;background:#f7f8f6;border-radius:8px;font-size:13px;">
                <strong>Customer Note:</strong> {{ $order->notes }}
            </div>
        @endif
    </div>
</body>
</html>
