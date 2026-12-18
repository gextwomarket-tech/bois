<x-admin-layout>
    <x-slot name="title">Langues</x-slot>

    @php($input = 'field !py-2.5 !text-sm')
    <div class="flex flex-col gap-4">
        <div>
            <span class="font-display font-bold text-2xl text-on-surface">Langues</span>
            <p class="text-sm text-on-surface-variant">Les langues actives apparaissent dans le sélecteur de la boutique. Le texte de l'interface vient de <code>lang/xx.json</code> ; les produits et catégories se traduisent dans leurs formulaires.</p>
        </div>

        @if($errors->any())
            <div class="bg-error-container text-on-error-container rounded-2xl px-4 py-3 text-sm font-semibold">{{ $errors->first() }}</div>
        @endif

        <div class="flex flex-col gap-3">
            @foreach($languages as $l)
                <form action="{{ route('admin.languages.update', $l) }}" method="POST" class="card p-5 grid grid-cols-2 md:grid-cols-[60px_1fr_1fr_80px_auto_auto_auto] gap-3 items-center">
                    @csrf @method('PUT')
                    <span class="font-semibold uppercase text-on-surface">{{ $l->code }}</span>
                    <input name="name" value="{{ $l->name }}" class="{{ $input }}" aria-label="Nom" required>
                    <input name="native_name" value="{{ $l->native_name }}" class="{{ $input }}" aria-label="Nom natif" required>
                    <input name="sort_order" type="number" min="0" value="{{ $l->sort_order }}" class="{{ $input }}" aria-label="Ordre">
                    <label class="flex items-center gap-1 text-sm text-on-surface-variant"><input type="checkbox" name="is_active" value="1" @checked($l->is_active) @disabled($l->is_default)> Active</label>
                    <label class="flex items-center gap-1 text-sm text-on-surface-variant"><input type="checkbox" name="is_default" value="1" @checked($l->is_default)> Par défaut</label>
                    <div class="col-span-2 md:col-span-1 flex flex-wrap gap-2">
                        <button class="btn-primary btn-sm">Enregistrer</button>
                        @unless($l->is_default)
                            <button type="submit" form="del-lang-{{ $l->id }}" class="btn-outline btn-sm hover:!text-error hover:!border-error">Supprimer</button>
                        @endunless
                    </div>
                </form>
                @unless($l->is_default)
                    <form id="del-lang-{{ $l->id }}" action="{{ route('admin.languages.destroy', $l) }}" method="POST" onsubmit="return confirm('Supprimer cette langue ?');">@csrf @method('DELETE')</form>
                @endunless
            @endforeach
        </div>

        <form action="{{ route('admin.languages.store') }}" method="POST" class="card p-5 flex flex-col gap-3">
            @csrf
            <span class="font-semibold text-on-surface">Ajouter une langue</span>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <input name="code" maxlength="2" placeholder="Code (es)" value="{{ old('code') }}" class="{{ $input }}" required>
                <input name="name" placeholder="Nom (Spanish)" value="{{ old('name') }}" class="{{ $input }}" required>
                <input name="native_name" placeholder="Nom natif (Español)" value="{{ old('native_name') }}" class="{{ $input }}" required>
                <button class="btn-primary btn-sm">Ajouter</button>
            </div>
        </form>
    </div>
</x-admin-layout>
