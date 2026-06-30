<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Dummy stats for now
        $stats = [
            'total_orders' => \App\Models\Order::count(),
            'total_revenue' => \App\Models\Order::where('status', 'completed')->sum('total_amount') ?? 0,
            'total_products' => \App\Models\Product::count(),
            'total_users' => \App\Models\User::count(),
        ];

        $recent_orders = \App\Models\Order::with('user')->orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_orders'));
    }
}
