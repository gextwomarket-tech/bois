<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class Cart
{
    private const SESSION_KEY = 'cart';

    public function items(): Collection
    {
        $raw = session(self::SESSION_KEY, []);

        if (empty($raw)) {
            return collect();
        }

        $products = Product::query()
            ->whereIn('id', array_keys($raw))
            ->get()
            ->keyBy('id');

        return collect($raw)
            ->map(function ($quantity, $productId) use ($products) {
                $product = $products->get($productId);

                if (! $product) {
                    return null;
                }

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'line_total' => round($product->display_price * $quantity, 2),
                ];
            })
            ->filter()
            ->values();
    }

    public function add(int $productId, int $quantity = 1): void
    {
        $cart = session(self::SESSION_KEY, []);
        $cart[$productId] = min(($cart[$productId] ?? 0) + $quantity, 99);
        session([self::SESSION_KEY => $cart]);
    }

    public function update(int $productId, int $quantity): void
    {
        $cart = session(self::SESSION_KEY, []);

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = min($quantity, 99);
        }

        session([self::SESSION_KEY => $cart]);
    }

    public function remove(int $productId): void
    {
        $cart = session(self::SESSION_KEY, []);
        unset($cart[$productId]);
        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum(session(self::SESSION_KEY, []));
    }

    public function subtotal(): float
    {
        return round($this->items()->sum('line_total'), 2);
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    /** Résumé sérialisable du panier (montants formatés dans la devise du visiteur). */
    public static function summary(): array
    {
        $cart = app(self::class);
        $items = $cart->items();

        return [
            'count' => $cart->count(),
            'subtotal' => $cart->subtotal(),
            'subtotal_formatted' => money($cart->subtotal()),
            'is_empty' => $cart->isEmpty(),
            'items' => $items->map(fn ($item) => [
                'id' => $item['product']->id,
                'name' => $item['product']->localized_name,
                'image_url' => $item['product']->image_url,
                'quantity' => $item['quantity'],
                'unit_price_formatted' => money($item['product']->display_price),
                'line_total' => $item['line_total'],
                'line_total_formatted' => money($item['line_total']),
                'url' => route('catalog.show', $item['product']),
            ])->values()->all(),
        ];
    }
}
