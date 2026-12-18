<x-storefront-layout :minimalHeader="true">
    <x-slot name="title">{{ __('Commande confirmée') }} — {{ config('app.name') }}</x-slot>

    @php($failed = $order->payment_status === 'failed')
    @php($awaitingGateway = ($method?->driver ?? $order->payment_method) === 'fedapay' && $order->payment_status !== 'paid')

    <x-prototype-watermark />

    <div class="glow">
    <div class="max-w-2xl mx-auto px-margin-mobile md:px-0 py-12">
        <x-prototype-notice class="mb-8" />
        <div class="flex flex-col items-center text-center gap-3 mb-8">
            <div class="h-20 w-20 rounded-full shadow-pop flex items-center justify-center {{ $failed ? 'bg-error-container text-error' : 'bg-primary text-sun' }}">
                <span aria-hidden="true" class="material-symbols-outlined text-[36px]" style="font-variation-settings: 'FILL' 1;">{{ $failed ? 'error' : 'check_circle' }}</span>
            </div>
            <h1 class="page-title">{{ $failed ? __('Paiement non abouti') : __('Merci, votre commande est confirmée !') }}</h1>
            <p class="text-on-surface-variant max-w-md">
                @if($failed)
                    {{ __('Le paiement n\'a pas abouti. Votre commande est conservée, vous pouvez réessayer.') }}
                @else
                    {{ __('Commande') }} <span class="text-on-surface font-semibold">#{{ $order->order_number }}</span> —
                    {{ __('un récapitulatif a été enregistré, vous pouvez suivre son statut à tout moment.') }}
                @endif
            </p>
        </div>

        <div class="card shadow-lift divide-y divide-outline-variant">
            <div class="p-6 flex flex-col gap-3">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-on-surface-variant">{{ $item->quantity }}× {{ $item->product_name }}</span>
                        <span class="font-medium">{{ $order->money($item->line_total) }}</span>
                    </div>
                @endforeach
                <div class="pt-3 border-t border-outline-variant/70 flex flex-col gap-1.5 text-sm text-on-surface-variant">
                    <div class="flex items-center justify-between"><span>{{ __('Livraison') }}</span><span>{{ $order->shipping_cost > 0 ? $order->money($order->shipping_cost) : __('Gratuite') }}</span></div>
                    @if($order->payment_fee > 0)
                        <div class="flex items-center justify-between"><span>{{ __('Frais de paiement') }}</span><span>{{ $order->money($order->payment_fee) }}</span></div>
                    @endif
                </div>
                <div class="pt-3 border-t border-outline-variant/70 flex items-center justify-between font-bold text-lg">
                    <span>{{ __('Total') }} ({{ $order->currency_code }})</span>
                    <span>{{ $order->money($order->total) }}</span>
                </div>
            </div>

            <dl class="p-6 text-sm flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <dt class="text-on-surface-variant">{{ __('Moyen de paiement') }}</dt>
                    <dd class="font-semibold">{{ $order->payment_method_label }}@if($order->card_last4) · {{ strtoupper($order->card_brand) }} •••• {{ $order->card_last4 }}@endif</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="text-on-surface-variant">{{ __('Statut du paiement') }}</dt>
                    <dd class="font-semibold flex items-center gap-1.5 {{ $order->payment_status === 'paid' ? 'text-green-700' : ($failed ? 'text-error' : 'text-secondary') }}">
                        <span class="h-2 w-2 rounded-full bg-current"></span>
                        {{ $order->payment_status === 'paid' ? __('Payé') : ($failed ? __('Échoué') : __('En attente')) }}
                    </dd>
                </div>
            </dl>

            @if($method && $method->localized_instructions && $order->payment_status !== 'paid')
                <div class="p-6 text-sm bg-secondary-fixed/40 rounded-b-2xl">
                    <p class="font-semibold mb-1 flex items-center gap-2"><span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary">info</span>{{ __('Instructions de paiement') }}</p>
                    <p class="text-on-surface-variant whitespace-pre-line">{{ $method->localized_instructions }}</p>
                </div>
            @endif
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-8">
            @if($awaitingGateway)
                <a href="{{ route('payment.fedapay.start', $order) }}" class="btn-primary">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px]">lock</span>{{ $failed ? __('Réessayer le paiement') : __('Payer en toute sécurité') }}
                </a>
            @endif
            <a href="{{ route('tracking.index') }}?order_number={{ $order->order_number }}&customer_email={{ urlencode($order->customer_email) }}" class="{{ $awaitingGateway ? 'btn-outline' : 'btn-primary' }}">
                {{ __('Suivre ma commande') }}
            </a>
            <a href="{{ route('catalog.index') }}" class="btn-ghost">{{ __('Continuer mes achats') }}</a>
        </div>
    </div>
    </div>
</x-storefront-layout>
