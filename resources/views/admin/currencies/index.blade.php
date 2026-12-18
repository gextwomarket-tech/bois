<x-admin-layout>
    <x-slot name="title">Devises</x-slot>

    @php($input = 'field !py-2.5 !text-sm')
    <div class="flex flex-col gap-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div>
                <span class="font-display font-bold text-2xl text-on-surface">Devises</span>
                <p class="text-sm text-on-surface-variant">Les prix sont saisis dans la devise par défaut ; le taux indique combien vaut 1 unité de la devise par défaut.</p>
            </div>
            <form action="{{ route('admin.currencies.refresh') }}" method="POST">
                @csrf
                <button class="btn-outline btn-sm">
                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">sync</span> Actualiser les taux
                </button>
            </form>
        </div>

        @if($errors->any())
            <div class="bg-error-container text-on-error-container rounded-2xl px-4 py-3 text-sm font-semibold">{{ $errors->first() }}</div>
        @endif

        <div class="flex flex-col gap-3">
            @foreach($currencies as $c)
                <form action="{{ route('admin.currencies.update', $c) }}" method="POST" class="card p-5 grid grid-cols-2 md:grid-cols-[60px_1fr_70px_110px_70px_70px_auto_auto] gap-3 items-center">
                    @csrf @method('PUT')
                    <span class="font-semibold text-on-surface">{{ $c->code }}</span>
                    <input name="name" value="{{ $c->name }}" class="{{ $input }}" aria-label="Nom" required>
                    <input name="symbol" value="{{ $c->symbol }}" class="{{ $input }}" aria-label="Symbole" required>
                    <input name="rate" type="number" step="0.000001" min="0.000001" value="{{ rtrim(rtrim(number_format($c->rate, 6, '.', ''), '0'), '.') }}" class="{{ $input }}" aria-label="Taux" @readonly($c->is_default) required>
                    <input name="decimals" type="number" min="0" max="4" value="{{ $c->decimals }}" class="{{ $input }}" aria-label="Décimales" required>
                    <input name="sort_order" type="number" min="0" value="{{ $c->sort_order }}" class="{{ $input }}" aria-label="Ordre">
                    <label class="flex items-center gap-1 text-sm text-on-surface-variant"><input type="checkbox" name="is_active" value="1" @checked($c->is_active) @disabled($c->is_default)> Active @if($c->is_default)<span class="text-xs text-primary">(défaut)</span>@endif</label>
                    <div class="col-span-2 md:col-span-1 flex flex-wrap gap-2">
                        <button class="btn-primary btn-sm">Enregistrer</button>
                        @unless($c->is_default)
                            <button type="submit" form="del-cur-{{ $c->id }}" class="btn-outline btn-sm hover:!text-error hover:!border-error">Supprimer</button>
                        @endunless
                    </div>
                </form>
                @unless($c->is_default)
                    <form id="del-cur-{{ $c->id }}" action="{{ route('admin.currencies.destroy', $c) }}" method="POST" onsubmit="return confirm('Supprimer cette devise ?');">@csrf @method('DELETE')</form>
                @endunless
            @endforeach
        </div>

        <form action="{{ route('admin.currencies.store') }}" method="POST" class="card p-5 flex flex-col gap-3">
            @csrf
            <span class="font-semibold text-on-surface">Ajouter une devise</span>
            <div class="grid grid-cols-2 md:grid-cols-6 gap-3">
                <input name="code" maxlength="3" placeholder="Code (CAD)" value="{{ old('code') }}" class="{{ $input }}" required>
                <input name="name" placeholder="Nom" value="{{ old('name') }}" class="{{ $input }}" required>
                <input name="symbol" placeholder="Symbole" value="{{ old('symbol') }}" class="{{ $input }}" required>
                <input name="rate" type="number" step="0.000001" min="0.000001" placeholder="Taux" value="{{ old('rate') }}" class="{{ $input }}" required>
                <input name="decimals" type="number" min="0" max="4" value="{{ old('decimals', 2) }}" class="{{ $input }}" required>
                <button class="btn-primary btn-sm">Ajouter</button>
            </div>
        </form>
    </div>
</x-admin-layout>
