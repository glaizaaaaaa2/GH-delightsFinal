@component('mail::message')
# Order Update 📦

Hi **{{ $order->user->name }}**,

Your order **#{{ $order->order_number }}** has been updated.

**New Status:** {{ strtoupper($order->status) }}

@if ($order->status === 'shipped')
Your order is on its way! Expect delivery within 1–3 business days.
@elseif ($order->status === 'delivered')
Your order has been delivered! We hope you enjoy your GH Delights treats. 🥐
@elseif ($order->status === 'confirmed')
Great news! We've confirmed your order and our bakers are preparing it fresh for you.
@elseif ($order->status === 'cancelled')
Your order has been cancelled. If you have questions, please contact us.
@endif

@component('mail::table')
| Product | Qty | Subtotal |
|:--------|:---:|---------:|
@foreach ($order->items as $item)
| {{ $item->product->name }} | {{ $item->quantity }} | ₱{{ number_format($item->subtotal, 2) }} |
@endforeach
| | **Total** | **₱{{ number_format($order->total, 2) }}** |
@endcomponent

📎 *Your receipt is attached to this email.*

@component('mail::button', ['url' => route('customer.orders.show', $order)])
View Order Details
@endcomponent

@if ($order->status === 'delivered')
We'd love to hear your feedback! Please leave a review for the products you ordered.
@endif

— *The GH Delights Team*
@endcomponent
