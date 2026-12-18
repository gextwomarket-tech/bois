<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('cart.index');
    }

    public function add(Request $request, Cart $cart, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        abort_unless($product->status === 'active', 404);

        $cart->add($product->id, $data['quantity'] ?? 1);

        $message = __('« :name » a été ajouté au panier.', ['name' => $product->localized_name]);

        if ($request->wantsJson()) {
            return response()->json(['message' => $message, ...Cart::summary()]);
        }

        return back()->with('success', $message);
    }

    public function update(Request $request, Cart $cart, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $data['quantity'] = min($data['quantity'], $product->stock_quantity > 0 ? $product->stock_quantity : 99);

        $cart->update($product->id, $data['quantity']);

        if ($request->wantsJson()) {
            return response()->json(['message' => __('Panier mis à jour.'), ...Cart::summary()]);
        }

        return back()->with('success', __('Panier mis à jour.'));
    }

    public function remove(Request $request, Cart $cart, Product $product)
    {
        $cart->remove($product->id);

        if ($request->wantsJson()) {
            return response()->json(['message' => __('Produit retiré du panier.'), ...Cart::summary()]);
        }

        return back()->with('success', __('Produit retiré du panier.'));
    }
}
