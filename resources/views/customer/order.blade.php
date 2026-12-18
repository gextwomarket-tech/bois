<x-customer-layout>
    <x-slot name="title">{{ __('Commande') }} #{{ $order->order_number }}</x-slot>

    <a href="{{ route('customer.dashboard') }}" class="link-more mb-3">
        <span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_back</span>
        {{ __('Retour à mes commandes') }}
    </a>

    <div class="card p-5 sm:p-8 flex flex-col gap-6">
        <div class="flex items-center justify-between flex-wrap gap-2">
            <div>
                <span class="text-xs text-on-surface-variant">{{ __('Commande') }}</span>
                <h1 class="page-title break-all">#{{ $order->order_number }}</h1>
                <p class="text-xs text-on-surface-variant mt-0.5">{{ __('Passée le :date', ['date' => $order->created_at->isoFormat('L LT')]) }}</p>
            </div>
            <x-order-status-badge :status="$order->status" />
        </div>

        <x-order-timeline :status="$order->status" />

        <div class="border-t border-outline-variant pt-5">
            <h2 class="font-semibold text-sm text-on-surface mb-3">{{ __('Articles') }}</h2>
            <div class="flex flex-col gap-2">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-on-surface-variant">{{ $item->quantity }}× {{ $item->product_name }}</span>
                        <span class="text-on-surface">{{ $order->money($item->line_total) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="border-t border-outline-variant pt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <h2 class="font-semibold text-on-surface mb-1">{{ __('Livraison') }}</h2>
                <p class="text-on-surface-variant">{{ $order->shipping_address }}<br>{{ $order->shipping_postal_code }} {{ $order->shipping_city }}</p>
            </div>
            <div>
                <h2 class="font-semibold text-on-surface mb-1">{{ __('Paiement') }}</h2>
                <p class="text-on-surface-variant">
                    {{ $order->payment_method_label }}@if($order->card_last4) · {{ strtoupper($order->card_brand) }} •••• {{ $order->card_last4 }}@endif<br>
                    {{ __('Statut du paiement') }} : {{ $order->payment_status === 'paid' ? __('Payé') : ($order->payment_status === 'failed' ? __('Échoué') : __('En attente')) }}
                </p>
                @if($order->payment_status !== 'paid' && $order->payment_method === 'fedapay' && $order->status !== 'cancelled')
                    <a href="{{ route('payment.fedapay.start', $order) }}" class="btn-primary mt-3 !py-2.5">{{ $order->payment_status === 'failed' ? __('Réessayer le paiement') : __('Payer en toute sécurité') }}</a>
                @endif
            </div>
        </div>

        <div class="border-t border-outline-variant pt-5 flex flex-col gap-1.5 text-sm">
            <div class="flex items-center justify-between text-on-surface-variant">
                <span>{{ __('Sous-total') }}</span>
                <span>{{ $order->money($order->subtotal) }}</span>
            </div>
            <div class="flex items-center justify-between text-on-surface-variant">
                <span>{{ __('Livraison') }}</span>
                <span>{{ $order->shipping_cost > 0 ? $order->money($order->shipping_cost) : __('Gratuite') }}</span>
            </div>
            @if($order->payment_fee > 0)
            <div class="flex items-center justify-between text-on-surface-variant"><span>{{ __('Frais de paiement') }}</span><span>{{ $order->money($order->payment_fee) }}</span></div>
            @endif
            <div class="flex items-center justify-between font-semibold text-on-surface border-t border-outline-variant pt-1.5">
                <span>{{ __('Total') }}</span>
                <span>{{ $order->money($order->total) }}</span>
            </div>
        </div>
    </div>
</x-customer-layout>
