@component('mail::message')
# Order Confirmed! 🎉

Hi **{{ $order->user->name }}**,

Thank you for ordering from **GH Delights**! Your order has been received and we're getting it ready for you.

## Order Details

**Order #:** {{ $order->order_number }}
**Date:** {{ $order->created_at->format('F d, Y') }}
**Payment:** {{ strtoupper($order->payment_method) }}

@component('mail::table')
| Product | Qty | Price |
|:--------|:---:|------:|
@foreach ($order->items as $item)
| {{ $item->product->name }} | {{ $item->quantity }} | ₱{{ number_format($item->subtotal, 2) }} |
@endforeach
| | **Subtotal** | ₱{{ number_format($order->subtotal, 2) }} |
| | **VAT (12%)** | ₱{{ number_format($order->tax, 2) }} |
| | **TOTAL** | **₱{{ number_format($order->total, 2) }}** |
@endcomponent

**Shipping to:** {{ $order->shipping_address }}

@component('mail::button', ['url' => route('customer.orders.show', $order), 'color' => 'primary'])
View My Order
@endcomponent

Thanks for choosing GH Delights! Made with 🤍 in the Philippines.

— *The GH Delights Team*
@endcomponent
