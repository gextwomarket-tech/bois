<x-admin-layout>
    <x-slot name="title">Commande #{{ $order->order_number }}</x-slot>

    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1 text-sm text-on-surface-variant hover:text-primary transition-colors mb-4">
        <span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_back</span>
        Retour aux commandes
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 flex flex-col gap-6">
            <div class="card p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs text-on-surface-variant">Commande</span>
                        <h1 class="font-display font-bold text-xl text-on-surface">#{{ $order->order_number }}</h1>
                        <p class="text-xs text-on-surface-variant mt-0.5">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    <x-order-status-badge :status="$order->status" />
                </div>

                <div class="border-t border-surface-container-highest/50 pt-space-md flex flex-col gap-3">
                    @foreach($order->items as $item)
                        <div class="flex items-center gap-3">
                            <img src="{{ $item->product->image_url ?? asset('images/placeholder-product.svg') }}" class="w-12 h-12 rounded-lg object-cover shrink-0">
                            <div class="flex-1 min-w-0">
                                <span class="text-sm text-on-surface block">{{ $item->product_name }}</span>
                                <span class="text-xs text-on-surface-variant">SKU {{ $item->product_sku }} · {{ $item->quantity }} × {{ $order->money($item->price) }}</span>
                            </div>
                            <span class="text-sm font-semibold text-on-surface shrink-0">{{ $order->money($item->line_total) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-surface-container-highest/50 pt-space-md flex flex-col gap-1.5 text-sm">
                    <div class="flex items-center justify-between text-on-surface-variant">
                        <span>Sous-total</span>
                        <span>{{ $order->money($order->subtotal) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-on-surface-variant">
                        <span>Livraison</span>
                        <span>{{ $order->shipping_cost > 0 ? $order->money($order->shipping_cost) : __('Gratuite') }}</span>
                    </div>
                    @if($order->payment_fee > 0)
                        <div class="flex items-center justify-between text-on-surface-variant">
                            <span>Frais de paiement</span>
                            <span>{{ $order->money($order->payment_fee) }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between text-on-surface-variant">
                        <span>Moyen de paiement</span>
                        <span>{{ $order->payment_method_label }}</span>
                    </div>
                    <div class="flex items-center justify-between text-on-surface-variant">
                        <span>Devise</span>
                        <span>{{ $order->currency_code ?? 'EUR' }}@if($order->exchange_rate && (float) $order->exchange_rate !== 1.0) (1 € = {{ rtrim(rtrim(number_format($order->exchange_rate, 6, '.', ''), '0'), '.') }})@endif</span>
                    </div>
                    <div class="flex items-center justify-between font-semibold text-on-surface border-t border-surface-container-highest/50 pt-1.5">
                        <span>Total</span>
                        <span>{{ $order->money($order->total) }}</span>
                    </div>
                </div>

                @if($order->notes)
                    <div class="border-t border-surface-container-highest/50 pt-space-md">
                        <span class="text-xs uppercase tracking-wider text-outline font-semibold">Note client</span>
                        <p class="text-sm text-on-surface-variant mt-1">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>

            <div class="card p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <span class="text-xs uppercase tracking-wider text-outline font-semibold">Client</span>
                    <p class="text-sm text-on-surface mt-1">{{ $order->customer_name }}</p>
                    <p class="text-sm text-on-surface-variant">{{ $order->customer_email }}</p>
                    @if($order->customer_phone)
                        <p class="text-sm text-on-surface-variant">{{ $order->customer_phone }}</p>
                    @endif
                </div>
                <div>
                    <span class="text-xs uppercase tracking-wider text-outline font-semibold">Livraison</span>
                    <p class="text-sm text-on-surface-variant mt-1">{{ $order->shipping_address }}<br>{{ $order->shipping_postal_code }} {{ $order->shipping_city }}</p>
                </div>
            </div>
        </div>

        <div class="card p-6 flex flex-col gap-4">
            <span class="font-semibold text-on-surface">Gestion de la commande</span>
            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PATCH')
                <div>
                    <x-input-label for="status" value="Statut de la commande" />
                    <select id="status" name="status" class="field !py-2.5 !text-sm">
                        @foreach(\App\Models\Order::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="payment_status" value="Statut du paiement" />
                    <select id="payment_status" name="payment_status" class="field !py-2.5 !text-sm">
                        <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Payé</option>
                        <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Échoué</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary btn-sm">
                    Mettre à jour
                </button>
            </form>

            @if($order->user)
                <div class="border-t border-surface-container-highest/50 pt-space-md text-sm">
                    <span class="text-xs uppercase tracking-wider text-outline font-semibold">Compte client</span>
                    <p class="text-on-surface-variant mt-1">{{ $order->user->name }} ({{ $order->user->email }})</p>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
