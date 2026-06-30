<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private function getCart()
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }
        session()->put('cart_init', true);
        $sessionId = session()->getId();
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function index()
    {
        $cart = $this->getCart();
        $items = $cart->items()->with('productVariant.product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        return view('store.checkout', compact('items'));
    }

    public function process(Request $request)
    {
        // Simple validation for V1
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
        ]);

        $cart = $this->getCart();
        $items = $cart->items()->with('productVariant')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item->productVariant->price * $item->quantity;
        }

        $shipping_cost = 20000; // Flat rate for dummy
        $total_amount = $subtotal + $shipping_cost;

        // Create Order (I will forceCreate to bypass strict fillable checks if any)
        $order = Order::forceCreate([
            'user_id' => Auth::id(),
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'total_amount' => $total_amount,
            'status' => 'pending',
            'shipping_cost' => $shipping_cost,
        ]);

        // Create Shipping Address
        \App\Models\ShippingAddress::forceCreate([
            'user_id' => Auth::id(),
            'order_id' => $order->id,
            'name' => $request->first_name . ' ' . $request->last_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'province' => 'Jawa Barat', // dummy
            'postal_code' => $request->postal_code,
        ]);

        // Create Order Items
        foreach ($items as $item) {
            OrderItem::forceCreate([
                'order_id' => $order->id,
                'product_variant_id' => $item->product_variant_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->productVariant->price,
            ]);
        }

        // Empty Cart
        $cart->items()->delete();

        return redirect()->route('payment.show', $order->id);
    }
}
