<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->withCount('items')
            ->latest()
            ->paginate(10);

        $stats = [
            'total_orders' => Order::where('user_id', $request->user()->id)->count(),
            'in_progress' => Order::where('user_id', $request->user()->id)->whereIn('status', ['pending', 'processing', 'shipped'])->count(),
            'total_spent' => Order::where('user_id', $request->user()->id)->where('payment_status', 'paid')->sum('total'),
        ];

        return view('customer.dashboard', compact('orders', 'stats'));
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('items.product');

        return view('customer.order', compact('order'));
    }
}
