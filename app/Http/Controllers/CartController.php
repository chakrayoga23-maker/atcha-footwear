<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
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
        return view('store.cart', compact('items'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = $this->getCart();
        
        $cartItem = $cart->items()->where('product_variant_id', $request->product_variant_id)->first();
        
        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            $cart->items()->create([
                'product_variant_id' => $request->product_variant_id,
                'quantity' => $request->quantity
            ]);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $cartItem = CartItem::findOrFail($id);
        if ($request->quantity > 0) {
            $cartItem->update(['quantity' => $request->quantity]);
        } else {
            $cartItem->delete();
        }
        return redirect()->back();
    }

    public function remove($id)
    {
        CartItem::findOrFail($id)->delete();
        return redirect()->back();
    }
}
