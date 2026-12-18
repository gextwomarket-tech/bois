<x-admin-layout>
    <x-slot name="title">Catégories</x-slot>

    <div class="flex flex-col gap-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="font-display font-bold text-2xl text-on-surface">Catégories de produits</span>
                <p class="text-sm text-on-surface-variant">{{ $categories->count() }} catégorie(s)</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn-primary btn-sm">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">add</span>
                Nouvelle catégorie
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($categories as $c)
                <div class="card p-5 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-on-surface">{{ $c->name }}</span>
                        <span class="text-primary text-xs bg-primary/10 px-2 py-0.5 rounded-full">{{ $c->products_count }} produit(s)</span>
                    </div>
                    @if($c->description)
                        <p class="text-sm text-on-surface-variant">{{ $c->description }}</p>
                    @endif
                    <div class="flex items-center gap-2 mt-auto pt-space-xs">
                        <a href="{{ route('admin.categories.edit', $c) }}" class="btn-outline btn-sm">
                            <span aria-hidden="true" class="material-symbols-outlined text-[16px]">edit</span> Modifier
                        </a>
                        <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-outline btn-sm hover:!text-error hover:!border-error">
                                <span aria-hidden="true" class="material-symbols-outlined text-[16px]">delete</span> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-on-surface-variant col-span-full">Aucune catégorie pour le moment.</p>
            @endforelse
        </div>
    </div>
</x-admin-layout>
