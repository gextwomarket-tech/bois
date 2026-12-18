<x-admin-layout>
    <x-slot name="title">Produits</x-slot>

    <div class="flex flex-col gap-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="font-display font-bold text-2xl text-on-surface">Catalogue produits</span>
                <p class="text-sm text-on-surface-variant">{{ $products->total() }} produit(s)</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn-primary btn-sm">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">add</span>
                Nouveau produit
            </a>
        </div>

        <form method="GET" class="flex flex-wrap items-center gap-3 card p-5">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par nom ou SKU..."
                class="field !py-2.5 !text-sm flex-1 min-w-[220px]">
            <select name="category" class="field !w-auto !pr-10 !py-2.5 !text-sm">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ (string) request('category') === (string) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <select name="status" class="field !w-auto !pr-10 !py-2.5 !text-sm">
                <option value="">Tous les statuts</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Actif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactif</option>
            </select>
            <select name="stock" class="field !w-auto !pr-10 !py-2.5 !text-sm">
                <option value="">Tous les stocks</option>
                <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Stock faible</option>
            </select>
            <button type="submit" class="btn-outline btn-sm">Filtrer</button>
            @if(request()->anyFilled(['q', 'category', 'status', 'stock']))
                <a href="{{ route('admin.products.index') }}" class="h-10 flex items-center px-4 text-on-surface-variant hover:text-on-surface transition-colors text-sm">Réinitialiser</a>
            @endif
        </form>

        <div class="card overflow-x-auto">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>SKU</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Statut</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $p->image_url }}" alt="" loading="lazy" class="w-11 h-11 rounded-xl object-cover shrink-0">
                                    <span class="text-on-surface font-semibold min-w-[220px]">{{ $p->name }}</span>
                                </div>
                            </td>
                            <td class="text-on-surface-variant">{{ $p->sku }}</td>
                            <td class="text-on-surface-variant">{{ $p->category->name ?? '—' }}</td>
                            <td class="text-on-surface font-semibold">
                                {{ money_base($p->display_price) }}
                                @if($p->is_on_sale)
                                    <span class="text-outline line-through text-xs ml-1">{{ money_base($p->price) }}</span>
                                @endif
                            </td>
                            <td class="{{ $p->is_low_stock ? 'text-error' : 'text-on-surface-variant' }}">{{ $p->stock_quantity }}</td>
                            <td>
                                @if($p->status === 'active')
                                    <span class="badge-success">Actif</span>
                                @else
                                    <span class="badge-neutral">Inactif</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.products.edit', $p) }}" class="p-1.5 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors" title="Modifier">
                                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">edit</span>
                                    </a>
                                    <a href="{{ route('admin.stock.index', ['product_id' => $p->id]) }}" class="p-1.5 rounded-lg text-on-surface-variant hover:text-secondary hover:bg-surface-container-high transition-colors" title="Ajuster le stock">
                                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">warehouse</span>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $p) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-on-surface-variant hover:text-error hover:bg-surface-container-high transition-colors" title="Supprimer">
                                            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-on-surface-variant" colspan="7">Aucun produit ne correspond à ces critères.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $products->links() }}</div>
    </div>
</x-admin-layout>
