<x-customer-layout>
    <x-slot name="title">{{ __('Mes commandes') }}</x-slot>

    <h1 class="page-title mb-6">{{ __('Mes commandes') }}</h1>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        @foreach([['receipt_long', __('Total commandes'), $stats['total_orders'], 'bg-primary-fixed text-primary'], ['schedule', __('En cours'), $stats['in_progress'], 'bg-sun/20 text-[#7a4d00]'], ['payments', __('Total dépensé'), money($stats['total_spent']), 'bg-secondary-fixed text-secondary']] as [$icon, $label, $value, $tint])
            <div class="card p-5 flex items-center gap-4">
                <span class="h-12 w-12 rounded-2xl flex items-center justify-center shrink-0 {{ $tint }}"><span aria-hidden="true" class="material-symbols-outlined">{{ $icon }}</span></span>
                <div class="min-w-0">
                    <span class="text-xs font-semibold text-on-surface-variant">{{ $label }}</span>
                    <p class="font-display font-bold text-2xl">{{ $value }}</p>
                </div>
            </div>
        @endforeach
    </div>

    @if($orders->isEmpty())
        <div class="card p-12 text-center flex flex-col items-center gap-3">
            <span aria-hidden="true" class="material-symbols-outlined text-5xl text-outline">shopping_bag</span>
            <p class="font-semibold">{{ __('Vous n\'avez pas encore passé de commande.') }}</p>
            <a href="{{ route('catalog.index') }}" class="btn-primary mt-2">{{ __('Découvrir le catalogue') }}</a>
        </div>
    @else
        <div class="flex flex-col gap-3">
            @foreach($orders as $order)
                <a href="{{ route('customer.order.show', $order) }}" class="card flex flex-wrap items-center justify-between gap-3 p-5 hover:border-primary hover:shadow-pop transition">
                    <div>
                        <span class="font-bold">#{{ $order->order_number }}</span>
                        <p class="text-sm text-on-surface-variant mt-0.5">{{ $order->created_at->isoFormat('L LT') }} · {{ __(':count article(s)', ['count' => $order->items_count]) }}</p>
                    </div>
                    <div class="flex items-center gap-3 sm:gap-5">
                        <x-order-status-badge :status="$order->status" />
                        <span class="font-display font-bold text-lg">{{ $order->money($order->total) }}</span>
                        <span aria-hidden="true" class="material-symbols-outlined text-outline">chevron_right</span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</x-customer-layout>
