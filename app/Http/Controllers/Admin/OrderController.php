<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $orders = $query->withCount('items')->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'user');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled'],
            'payment_status' => ['required', 'in:pending,paid,failed'],
        ]);

        $becomesCancelled = $data['status'] === 'cancelled' && $order->status !== 'cancelled';

        DB::transaction(function () use ($order, $data, $becomesCancelled) {
            $order->update($data);

            // Une commande annulée remet les articles en stock (une seule fois).
            if ($becomesCancelled) {
                foreach ($order->items()->with('product')->get() as $item) {
                    if (! $item->product) {
                        continue;
                    }
                    $item->product->increment('stock_quantity', $item->quantity);
                    StockMovement::create([
                        'product_id' => $item->product_id,
                        'type' => 'in',
                        'quantity' => $item->quantity,
                        'reason' => "Annulation commande {$order->order_number}",
                        'user_id' => auth()->id(),
                        'created_at' => now(),
                    ]);
                }
            }
        });

        ActivityLog::log('order_updated', "Commande {$order->order_number} mise à jour : statut {$order->status_label}");

        return back()->with('success', 'Commande mise à jour avec succès.');
    }
}
