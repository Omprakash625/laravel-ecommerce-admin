<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function buyNow($id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        $quantity = isset($cart[$id]) ? $cart[$id]['quantity'] : 1;

        if ($product->stock < $quantity) {
            return back()->with('error', 'Not enough stock available');
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $product->price * $quantity,
            'status' => 'pending'
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $product->price
        ]);

        $product->decrement('stock', $quantity);

        $cart = session()->get('cart', []);

        if(isset($cart[$id])){
            unset($cart[$id]);
            session()->put('cart',$cart);
        }

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order placed successfully');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Cart is empty');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $total,
            'status' => 'pending'
        ]);

        foreach ($cart as $product_id => $item) {

            $product = Product::findOrFail($product_id);

            if ($product->stock < $item['quantity']) {
                return back()->with('error', 'Product out of stock');
            }

            // reduce stock
            $product->decrement('stock', $item['quantity']);

            // save order item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product_id,
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order placed successfully');
    }
}
