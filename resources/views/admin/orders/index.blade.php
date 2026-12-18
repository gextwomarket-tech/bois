<x-admin-layout>
    <x-slot name="title">Commandes</x-slot>

    <div class="flex flex-col gap-4">
        <div>
            <span class="font-display font-bold text-2xl text-on-surface">Commandes clients</span>
            <p class="text-sm text-on-surface-variant">{{ $orders->total() }} commande(s)</p>
        </div>

        <form method="GET" class="flex flex-wrap items-center gap-3 card p-5">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par n°, client, email..."
                class="field !py-2.5 !text-sm flex-1 min-w-[220px]">
            <select name="status" class="field !w-auto !pr-10 !py-2.5 !text-sm">
                <option value="">Tous les statuts</option>
                @foreach(\App\Models\Order::STATUSES as $key => $label)
                    <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-outline btn-sm">Filtrer</button>
        </form>

        <div class="card overflow-x-auto">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Articles</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><span class="text-primary font-semibold">#{{ $order->order_number }}</span></td>
                            <td>
                                <span class="text-on-surface block">{{ $order->customer_name }}</span>
                                <span class="text-xs text-on-surface-variant">{{ $order->customer_email }}</span>
                            </td>
                            <td class="text-on-surface-variant">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-on-surface-variant">{{ $order->items_count }} article(s)</td>
                            <td class="text-on-surface font-semibold">{{ $order->money($order->total) }}</td>
                            <td><x-order-status-badge :status="$order->status" /></td>
                            <td class="text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="p-1.5 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors inline-flex" title="Détails">
                                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">visibility</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-on-surface-variant" colspan="7">Aucune commande pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $orders->links() }}</div>
    </div>
</x-admin-layout>
