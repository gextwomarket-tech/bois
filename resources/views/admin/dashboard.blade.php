<x-admin-layout>
    <x-slot name="title">Tableau de bord</x-slot>

    <div class="flex flex-col gap-6">
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach([
                ['inventory_2', 'Produits actifs', $activeProducts, $totalProducts.' produits au total', 'bg-primary-fixed text-primary', route('admin.products.index')],
                ['payments', 'Valeur du stock', money_base($stockValue), 'Prix × quantité en stock', 'bg-secondary-fixed text-secondary', route('admin.stock.index')],
                ['warning', 'Alertes de stock', $lowStockCount, 'Sous le seuil d\'alerte', 'bg-error-container text-on-error-container', route('admin.products.index', ['stock' => 'low'])],
                ['receipt_long', 'Commandes en cours', $pendingOrders, 'CA payé aujourd\'hui : '.money_base($revenueToday), 'bg-sun/20 text-[#7a4d00]', route('admin.orders.index')],
            ] as [$icon, $label, $value, $hint, $tint, $url])
                <a href="{{ $url }}" class="card p-5 hover:border-primary hover:shadow-pop transition">
                    <span class="flex items-center justify-between gap-3">
                        <span class="text-sm font-semibold text-on-surface-variant">{{ $label }}</span>
                        <span class="h-11 w-11 rounded-2xl flex items-center justify-center shrink-0 {{ $tint }}"><span aria-hidden="true" class="material-symbols-outlined">{{ $icon }}</span></span>
                    </span>
                    <span class="block font-display font-bold text-3xl mt-3 break-words">{{ $value }}</span>
                    <span class="block text-xs text-on-surface-variant mt-1">{{ $hint }}</span>
                </a>
            @endforeach
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-6 card p-6 flex flex-col gap-4">
                <h2 class="font-bold text-lg">Alertes de stock faible</h2>
                <div class="flex flex-col gap-3">
                    @forelse($lowStockProducts as $p)
                        <div class="flex items-center justify-between p-space-sm bg-surface-container rounded-xl">
                            <div class="flex flex-col min-w-0">
                                <span class="text-sm text-on-surface truncate">{{ $p->name }}</span>
                                <span class="text-xs text-on-surface-variant">SKU {{ $p->sku }}</span>
                            </div>
                            <span class="text-error font-semibold text-sm shrink-0">{{ $p->stock_quantity }} / {{ $p->low_stock_threshold }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-on-surface-variant">Aucune alerte, tout va bien.</p>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-6 card p-6 flex flex-col gap-4">
                <h2 class="font-bold text-lg">Activité récente</h2>
                <div class="flex flex-col gap-3">
                    @forelse($recentActivity as $log)
                        <div class="flex items-start gap-3 p-space-sm bg-surface-container rounded-xl">
                            <div class="w-7 h-7 rounded-full bg-primary/20 text-primary flex items-center justify-center shrink-0 mt-0.5">
                                <span aria-hidden="true" class="material-symbols-outlined text-[16px]">history</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-on-surface leading-snug">{{ $log->description }}</p>
                                <p class="text-xs text-on-surface-variant mt-0.5">{{ $log->user->name ?? 'Système' }} · {{ $log->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-on-surface-variant">Aucune activité récente.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="card p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-lg">Dernières commandes</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-primary hover:underline flex items-center gap-1">Voir tout <span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
            </div>
            <div class="overflow-x-auto rounded-xl">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Commande</th>
                            <th>Client</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="text-primary hover:underline font-medium">#{{ $order->order_number }}</a></td>
                                <td class="text-on-surface-variant">{{ $order->customer_name }}</td>
                                <td class="text-on-surface font-semibold">{{ money_base($order->total) }}</td>
                                <td><x-order-status-badge :status="$order->status" /></td>
                            </tr>
                        @empty
                            <tr><td class="text-on-surface-variant" colspan="4">Aucune commande pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-admin-layout>
