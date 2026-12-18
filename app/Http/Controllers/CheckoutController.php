<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Mail\OrderReceivedMail;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Services\Cart;
use App\Services\CurrencyManager;
use App\Services\FedaPay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public const SHIPPING_COST = 4.90;
    public const FREE_SHIPPING_THRESHOLD = 60;

    public function index(Cart $cart)
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', __('Votre panier est vide.'));
        }

        $subtotal = $cart->subtotal();
        $shipping = $this->shippingFor($subtotal);
        $methods = PaymentMethod::forCheckout();

        return view('checkout.index', [
            'items' => $cart->items(),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'methods' => $methods,
            'methodsJson' => $methods->map(fn (PaymentMethod $m) => [
                'code' => $m->code,
                'driver' => $m->driver,
                'fee' => $m->fee,
                'fee_formatted' => money($m->fee),
                'total_formatted' => money($subtotal + $shipping + $m->fee),
            ])->values(),
            'total' => round($subtotal + $shipping, 2),
        ]);
    }

    public function store(Request $request, Cart $cart, CurrencyManager $currencies)
    {
        if ($cart->isEmpty()) {
            if ($request->wantsJson()) {
                return response()->json(['message' => __('Votre panier est vide.')], 422);
            }

            return redirect()->route('cart.index')->with('error', __('Votre panier est vide.'));
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_email' => ['required', 'email', 'max:190'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'payment_method' => ['required', Rule::in(PaymentMethod::forCheckout()->pluck('code')->all())],
            'notes' => ['nullable', 'string', 'max:500'],
            'card_brand' => ['nullable', 'in:visa,mastercard,amex,other'],
            'card_last4' => ['nullable', 'digits:4'],
        ]);

        $method = PaymentMethod::forCheckout()->firstWhere('code', $data['payment_method']);

        if (! $method->isAvailable()) {
            return $this->fail($request, __('Ce moyen de paiement est momentanément indisponible.'));
        }

        if ($method->driver !== 'card_demo') {
            $data['card_brand'] = $data['card_last4'] = null;
        }
        $currency = $currencies->current();

        $items = $cart->items();
        $subtotal = $cart->subtotal();
        $shipping = $this->shippingFor($subtotal);
        $fee = (float) $method->fee;
        $total = round($subtotal + $shipping + $fee, 2);

        foreach ($items as $item) {
            if ($item['quantity'] > $item['product']->stock_quantity) {
                $message = __('Stock insuffisant pour « :name » (disponible : :qty).', [
                    'name' => $item['product']->localized_name,
                    'qty' => $item['product']->stock_quantity,
                ]);

                if ($request->wantsJson()) {
                    return response()->json(['message' => $message], 422);
                }

                return back()->withInput()->with('error', $message);
            }
        }

        $order = DB::transaction(function () use ($data, $items, $subtotal, $shipping, $fee, $total, $method, $currency) {
            $order = Order::create([
                ...$data,
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'payment_fee' => $fee,
                'total' => $total,
                'currency_code' => $currency->code,
                'exchange_rate' => $currency->rate,
                'locale' => app()->getLocale(),
                'status' => 'pending',
                'payment_status' => $method->driver === 'card_demo' ? 'paid' : 'pending',
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'product_sku' => $item['product']->sku,
                    'price' => $item['product']->display_price,
                    'quantity' => $item['quantity'],
                    'line_total' => $item['line_total'],
                ]);

                $item['product']->decrement('stock_quantity', $item['quantity']);
            }

            ActivityLog::log('order_created', "Nouvelle commande {$order->order_number} ({$order->customer_name})");

            return $order;
        });

        $cart->clear();
        session(['last_order_id' => $order->id]);
        $this->sendConfirmation($order);

        $target = $method->driver === 'fedapay'
            ? route('payment.fedapay.start', $order)
            : route('checkout.confirmation', $order);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $method->driver === 'fedapay' ? __('Redirection vers le paiement sécurisé…') : __('Commande confirmée !'),
                'redirect' => $target,
            ]);
        }

        return redirect()->to($target)->with('success', __('Commande confirmée !'));
    }

    public function confirmation(Order $order)
    {
        $owns = auth()->check() && $order->user_id === auth()->id();
        $justPlaced = session('last_order_id') === $order->id;

        abort_unless($owns || $justPlaced, 403);

        $method = $order->payment_method === PaymentMethod::FALLBACK_CODE
            ? PaymentMethod::fallback()
            : PaymentMethod::where('code', $order->payment_method)->first();

        return view('checkout.confirmation', compact('order', 'method'));
    }

    /** Un problème d'envoi ne doit jamais faire échouer une commande déjà enregistrée. */
    private function sendConfirmation(Order $order): void
    {
        $order->load('items');

        // Alerte interne : la commande est déjà visible dans le tableau de bord, le support la reçoit aussi par e-mail.
        try {
            $to = array_values(array_unique(array_filter([site('order_email') ?: site('email'), config('mail.admin_address')])));
            if ($to) {
                Mail::to($to)->send(new OrderReceivedMail($order));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        try {
            Mail::to($order->customer_email)->send(new OrderConfirmationMail($order));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private function fail(Request $request, string $message)
    {
        return $request->wantsJson()
            ? response()->json(['message' => $message], 422)
            : back()->withInput()->with('error', $message);
    }

    private function shippingFor(float $subtotal): float
    {
        return $subtotal >= self::FREE_SHIPPING_THRESHOLD ? 0 : self::SHIPPING_COST;
    }
}
