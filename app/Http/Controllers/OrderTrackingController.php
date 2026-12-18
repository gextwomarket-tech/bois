<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index', ['order' => null]);
    }

    public function find(Request $request)
    {
        $data = $request->validate([
            'order_number' => ['required', 'string'],
            'customer_email' => ['required', 'email'],
        ]);

        $order = Order::query()
            ->where('order_number', $data['order_number'])
            ->where('customer_email', $data['customer_email'])
            ->with('items')
            ->first();

        if (! $order) {
            return back()->withInput()->with('error', __('Aucune commande trouvée avec ces informations.'));
        }

        return view('tracking.index', compact('order'));
    }
}
