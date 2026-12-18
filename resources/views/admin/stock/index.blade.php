<x-admin-layout>
    <x-slot name="title">Mouvements de stock</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-5 card p-6 flex flex-col gap-4">
            <span class="font-display font-semibold text-lg text-on-surface">Ajuster le stock</span>

            <form action="{{ route('admin.stock.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                <div>
                    <x-input-label for="product_id" value="Produit *" />
                    <select id="product_id" name="product_id" required class="field !py-2.5 !text-sm">
                        <option value="">— Sélectionner un produit —</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" {{ $preselected === $p->id ? 'selected' : '' }}>{{ $p->name }} (SKU {{ $p->sku }} · stock {{ $p->stock_quantity }})</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('product_id')" />
                </div>
                <div>
                    <x-input-label for="type" value="Type de mouvement *" />
                    <select id="type" name="type" required class="field !py-2.5 !text-sm">
                        <option value="in">Entrée (réapprovisionnement)</option>
                        <option value="out">Sortie (vente, casse, perte...)</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="quantity" value="Quantité *" />
                    <x-text-input id="quantity" name="quantity" type="number" min="1" class="w-full" required />
                    <x-input-error :messages="$errors->get('quantity')" />
                </div>
                <div>
                    <x-input-label for="reason" value="Raison / commentaire" />
                    <x-text-input id="reason" name="reason" type="text" class="w-full" />
                </div>
                <button type="submit" class="btn-primary btn-sm mt-2">
                    Enregistrer le mouvement
                </button>
            </form>
        </div>

        <div class="lg:col-span-7 card p-6 flex flex-col gap-4">
            <span class="font-display font-semibold text-lg text-on-surface">Historique des mouvements</span>
            <div class="overflow-x-auto rounded-xl">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Type</th>
                            <th>Quantité</th>
                            <th>Raison</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movements as $m)
                            <tr>
                                <td>
                                    <span class="text-on-surface block">{{ $m->product->name ?? '—' }}</span>
                                    <span class="text-xs text-on-surface-variant">SKU {{ $m->product->sku ?? '—' }}</span>
                                </td>
                                <td>
                                    @if($m->type === 'in')
                                        <span class="badge-success">
                                            <span aria-hidden="true" class="material-symbols-outlined text-[14px]">arrow_downward</span> Entrée
                                        </span>
                                    @else
                                        <span class="badge-danger">
                                            <span aria-hidden="true" class="material-symbols-outlined text-[14px]">arrow_upward</span> Sortie
                                        </span>
                                    @endif
                                </td>
                                <td class="text-on-surface font-semibold">{{ $m->quantity }}</td>
                                <td class="text-on-surface-variant">{{ $m->reason ?? '—' }}</td>
                                <td class="text-on-surface-variant">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td class="text-on-surface-variant" colspan="5">Aucun mouvement enregistré.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
