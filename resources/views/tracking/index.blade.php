<x-storefront-layout>
    <x-slot name="title">{{ __('Suivi de commande') }} — {{ config('app.name') }}</x-slot>

    <x-page-hero :title="__('Suivre ma commande')" :subtitle="__('Retrouvez le statut de votre commande à l\'aide de son numéro et de votre adresse email.')" :eyebrow="__('Suivi')" icon="local_shipping" :items="[['label' => __('Suivi de commande')]]" />

    <div class="max-w-2xl mx-auto px-margin-mobile md:px-0 py-10">

        <form action="{{ route('tracking.find') }}" method="POST" class="card shadow-lift p-6 flex flex-col gap-4 mb-8">
            @csrf
            <div>
                <x-input-label for="order_number" value="{{ __('Numéro de commande *') }}" />
                <x-text-input id="order_number" name="order_number" type="text" required placeholder="CMD-2026-00001" value="{{ old('order_number', request('order_number')) }}" />
                <x-input-error :messages="$errors->get('order_number')" />
            </div>
            <div>
                <x-input-label for="customer_email" value="{{ __('Adresse email *') }}" />
                <x-text-input id="customer_email" name="customer_email" type="email" required value="{{ old('customer_email', request('customer_email')) }}" />
                <x-input-error :messages="$errors->get('customer_email')" />
            </div>
            <button type="submit" class="btn-primary">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">search</span>
                {{ __('Rechercher ma commande') }}
            </button>
        </form>

        @if($order)
            <div class="card p-6 flex flex-col gap-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="text-sm text-on-surface-variant">{{ __('Commande') }}</span>
                        <h2 class="font-bold text-xl">#{{ $order->order_number }}</h2>
                    </div>
                    <x-order-status-badge :status="$order->status" />
                </div>

                <x-order-timeline :status="$order->status" />

                <div class="border-t border-outline-variant/70 pt-5 flex flex-col gap-2.5">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-on-surface-variant">{{ $item->quantity }}× {{ $item->product_name }}</span>
                            <span class="font-medium">{{ $order->money($item->line_total) }}</span>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between font-bold pt-3 border-t border-outline-variant/70">
                        <span>{{ __('Total') }}</span>
                        <span>{{ $order->money($order->total) }}</span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-storefront-layout>
