<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show(Order $order)
    {
        // Prevent showing payment page if already paid
        if ($order->status !== 'pending') {
            return redirect()->route('checkout.success', $order->id);
        }

        return view('store.payment', compact('order'));
    }

    public function process(Request $request, Order $order)
    {
        $request->validate([
            'proof' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('proof')) {
            $path = $request->file('proof')->store('payments', 'public');
            
            Payment::create([
                'order_id' => $order->id,
                'method' => 'bank_transfer',
                'amount' => $order->total_amount,
                'status' => 'pending', // pending verification from admin
                'proof_image' => $path
            ]);

            $order->update(['status' => 'processing']);

            return redirect()->route('checkout.success', $order->id)->with('success', 'Pembayaran berhasil dikonfirmasi. Pesanan Anda segera kami proses.');
        }

        return back()->withErrors(['proof' => 'Gagal mengunggah bukti pembayaran.']);
    }

    public function success(Order $order)
    {
        return view('store.checkout-success', compact('order'));
    }
}
