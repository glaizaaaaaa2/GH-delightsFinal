<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Mail\OrderPlaced;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        return view('customer.cart', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['qty' => 'required|integer|min:1|max:' . $product->stock]);

        $cart = Session::get('cart', []);
        $key  = $product->id;

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $request->qty;
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'name'       => $product->name,
                'price'      => $product->price,
                'photo'      => $product->primaryPhotoUrl(),
                'qty'        => $request->qty,
            ];
        }

        Session::put('cart', $cart);
        return back()->with('success', $product->name . ' added to cart.');
    }

    public function remove(int $productId)
    {
        $cart = Session::get('cart', []);
        unset($cart[$productId]);
        Session::put('cart', $cart);
        return back()->with('success', 'Item removed.');
    }

    public function update(Request $request)
    {
        $cart = Session::get('cart', []);
        foreach ($request->quantities as $id => $qty) {
            if (isset($cart[$id]) && $qty > 0) {
                $cart[$id]['qty'] = (int)$qty;
            }
        }
        Session::put('cart', $cart);
        return back()->with('success', 'Cart updated.');
    }

    public function checkout()
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) return redirect()->route('cart')->with('error', 'Your cart is empty.');
        return view('customer.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'shipping_name'    => 'required|string|max:255',
            'shipping_address' => 'required|string',
            'shipping_phone'   => 'required|string|max:20',
            'payment_method'   => 'required|in:cod,gcash,bank',
        ]);

        $cart = Session::get('cart', []);
        if (empty($cart)) return redirect()->route('cart');

        DB::beginTransaction();
        try {
            $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['qty']);
            $tax      = $subtotal * 0.12;
            $total    = $subtotal + $tax;

            $order = Order::create([
                'user_id'          => Auth::id(),
                'subtotal'         => $subtotal,
                'tax'              => $tax,
                'total'            => $total,
                'shipping_name'    => $request->shipping_name,
                'shipping_address' => $request->shipping_address,
                'shipping_phone'   => $request->shipping_phone,
                'payment_method'   => $request->payment_method,
                'notes'            => $request->notes,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['qty'],
                    'unit_price' => $item['price'],
                    'subtotal'   => $item['price'] * $item['qty'],
                ]);

                // Deduct stock
                Product::find($item['product_id'])?->decrement('stock', $item['qty']);
            }

            Session::forget('cart');
            DB::commit();

            // Send order confirmation email
            Mail::to(Auth::user()->email)->send(new OrderPlaced($order->load('items.product', 'user')));

            return redirect()->route('customer.orders.show', $order)
                ->with('success', 'Order placed! Confirmation email sent.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Order failed: ' . $e->getMessage());
        }
    }
}
