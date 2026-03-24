<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8"/>
  <style>
    body { font-family: DejaVu Sans, sans-serif; color: #3d2214; font-size: 13px; margin: 0; padding: 0; }
    .header { background: #4a2c14; color: #fff; padding: 30px 40px; }
    .logo { font-size: 24px; font-weight: bold; }
    .logo span { color: #e8c99a; font-style: italic; }
    .receipt-title { font-size: 12px; opacity: 0.7; text-transform: uppercase; letter-spacing: 0.1em; margin-top: 4px; }
    .body { padding: 30px 40px; }
    .order-meta { display: table; width: 100%; margin-bottom: 28px; }
    .meta-left, .meta-right { display: table-cell; vertical-align: top; width: 50%; }
    .meta-label { font-size: 10px; text-transform: uppercase; letter-spacing: 0.1em; color: #999; }
    .meta-value { font-size: 14px; font-weight: bold; color: #4a2c14; margin-bottom: 12px; }
    table.items { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    table.items th { background: #f5e6d0; padding: 10px 12px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #7a5240; }
    table.items td { padding: 10px 12px; border-bottom: 1px solid #f0e8e0; }
    .totals { text-align: right; }
    .totals table { display: inline-table; }
    .totals td { padding: 4px 8px; }
    .totals .total-row td { font-weight: bold; font-size: 16px; color: #c97b5a; border-top: 2px solid #e8c99a; padding-top: 8px; }
    .status-badge { display: inline-block; padding: 4px 14px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.08em; }
    .footer { background: #fdf6ee; padding: 20px 40px; text-align: center; color: #999; font-size: 11px; border-top: 1px solid #f0e8e0; }
  </style>
</head>
<body>

<div class="header">
  <div class="logo">GH <span>Delights</span></div>
  <div class="receipt-title">Official Receipt</div>
</div>

<div class="body">
  <div class="order-meta">
    <div class="meta-left">
      <div class="meta-label">Order Number</div>
      <div class="meta-value">{{ $order->order_number }}</div>

      <div class="meta-label">Date</div>
      <div class="meta-value">{{ $order->created_at->format('F d, Y') }}</div>

      <div class="meta-label">Status</div>
      <div class="meta-value">{{ ucfirst($order->status) }}</div>
    </div>
    <div class="meta-right">
      <div class="meta-label">Customer</div>
      <div class="meta-value">{{ $order->user->name }}</div>

      <div class="meta-label">Email</div>
      <div class="meta-value">{{ $order->user->email }}</div>

      <div class="meta-label">Shipping Address</div>
      <div class="meta-value">{{ $order->shipping_address }}</div>

      <div class="meta-label">Phone</div>
      <div class="meta-value">{{ $order->shipping_phone }}</div>
    </div>
  </div>

  <table class="items">
    <thead>
      <tr>
        <th>Product</th>
        <th style="text-align:center">Qty</th>
        <th style="text-align:right">Unit Price</th>
        <th style="text-align:right">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($order->items as $item)
      <tr>
        <td>{{ $item->product->name }}</td>
        <td style="text-align:center">{{ $item->quantity }}</td>
        <td style="text-align:right">₱{{ number_format($item->unit_price, 2) }}</td>
        <td style="text-align:right">₱{{ number_format($item->subtotal, 2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <div class="totals">
    <table>
      <tr>
        <td style="color:#999">Subtotal</td>
        <td>₱{{ number_format($order->subtotal, 2) }}</td>
      </tr>
      <tr>
        <td style="color:#999">VAT (12%)</td>
        <td>₱{{ number_format($order->tax, 2) }}</td>
      </tr>
      <tr class="total-row">
        <td>TOTAL</td>
        <td>₱{{ number_format($order->total, 2) }}</td>
      </tr>
    </table>
  </div>

  <div style="margin-top: 28px; padding: 16px; background: #fdf6ee; border-radius: 12px; font-size: 12px; color: #7a5240;">
    <strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }} &nbsp;|&nbsp;
    <strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}
  </div>
</div>

<div class="footer">
  <p>Thank you for your order! 🤍 GH Delights — Made with love in the Philippines</p>
  <p>Questions? Email us at support@ghdelights.com</p>
</div>

</body>
</html>
