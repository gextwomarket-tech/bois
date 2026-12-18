<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::orderBy('name')->get();

        $movements = StockMovement::with(['product', 'user'])
            ->latest('created_at')
            ->limit(30)
            ->get();

        return view('admin.stock.index', [
            'products' => $products,
            'movements' => $movements,
            'preselected' => (int) $request->input('product_id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($data['type'] === 'out' && $data['quantity'] > $product->stock_quantity) {
            return back()->withInput()->with('error', "Quantité de sortie supérieure au stock disponible ({$product->stock_quantity}).");
        }

        DB::transaction(function () use ($data, $product) {
            StockMovement::create([
                'product_id' => $product->id,
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'reason' => $data['reason'] ?? null,
                'user_id' => auth()->id(),
                'created_at' => now(),
            ]);

            $delta = $data['type'] === 'in' ? $data['quantity'] : -$data['quantity'];
            $product->increment('stock_quantity', $delta);

            $label = $data['type'] === 'in' ? 'Entrée' : 'Sortie';
            ActivityLog::log('stock_movement', "{$label} de stock : {$product->name} ({$data['quantity']} unités)");
        });

        return redirect()->route('admin.stock.index')->with('success', 'Mouvement de stock enregistré avec succès.');
    }
}
