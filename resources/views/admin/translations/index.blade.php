<x-admin-layout>
    <x-slot name="title">Traductions</x-slot>

    @php($input = 'field !py-2.5 !text-sm')

    <div class="flex flex-col gap-4">
        <div>
            <span class="font-display font-bold text-2xl text-on-surface">Traductions</span>
            <p class="text-sm text-on-surface-variant">Éditeur des textes de l'interface : il modifie directement <code>lang/{{ $code }}.json</code>. Une sauvegarde est créée avant chaque enregistrement.</p>
        </div>

        @if($errors->any())
            <div class="bg-error-container text-on-error-container rounded-2xl px-4 py-3 text-sm font-semibold">{{ $errors->first() }}</div>
        @endif

        <div class="flex flex-wrap items-center gap-2">
            @foreach($languages as $l)
                <a href="{{ route('admin.translations.index', ['lang' => $l->code]) }}" class="chip {{ $l->code === $code ? 'chip-active' : '' }}">{{ strtoupper($l->code) }} · {{ $l->native_name }}</a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.translations.index') }}" class="card p-space-sm flex flex-wrap items-center gap-2">
            <input type="hidden" name="lang" value="{{ $code }}">
            <input type="search" name="q" value="{{ $q }}" placeholder="Rechercher un texte ou une traduction" class="{{ $input }} !w-auto flex-1 min-w-[200px]" aria-label="Rechercher">
            <select name="filter" class="{{ $input }} !w-auto" aria-label="Filtre">
                <option value="all" @selected($filter === 'all')>Tous les textes ({{ $total }})</option>
                @unless($isDefault)<option value="missing" @selected($filter === 'missing')>À traduire ({{ $missing }})</option>@endunless
                <option value="custom" @selected($filter === 'custom')>Personnalisés</option>
                <option value="unused" @selected($filter === 'unused')>Absents des pages</option>
            </select>
            <button class="btn-dark btn-sm">Filtrer</button>
        </form>

        <form action="{{ route('admin.translations.update', $code) }}" method="POST" class="card overflow-hidden">
            @csrf @method('PUT')
            <div class="hidden md:grid grid-cols-2 gap-4 px-space-md py-2 text-xs font-bold uppercase tracking-wide text-on-surface-variant bg-surface-container-low">
                <span>Texte d'origine</span><span>Traduction {{ strtoupper($code) }}</span>
            </div>

            @forelse($rows as $i => $row)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 md:gap-4 px-space-md py-3 border-t border-outline-variant/50 items-start">
                    <div class="text-sm text-on-surface break-words">
                        {{ $row['key'] }}
                        @unless($row['used'])<span class="ml-1 text-xs text-on-surface-variant">(absent des pages)</span>@endunless
                    </div>
                    <div class="flex items-start gap-2">
                        <input type="hidden" name="rows[{{ $i }}][key]" value="{{ $row['key'] }}">
                        <textarea name="rows[{{ $i }}][value]" rows="{{ mb_strlen($row['key']) > 90 ? 3 : 1 }}" class="{{ $input }}"
                            placeholder="{{ $isDefault ? 'Identique au texte d\'origine' : 'Non traduit' }}">{{ $row['value'] ?? '' }}</textarea>
                        @if($row['value'] !== null)
                            <button type="submit" form="del-key-{{ $i }}" class="shrink-0 h-9 w-9 rounded-lg bg-surface-container text-on-surface-variant hover:text-error flex items-center justify-center" title="Supprimer cette clé du fichier" aria-label="Supprimer cette clé" onclick="return confirm('Supprimer cette clé du fichier ?')">
                                <span aria-hidden="true" class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <p class="px-space-md py-10 text-center text-on-surface-variant">Aucun texte ne correspond.</p>
            @endforelse

            <div class="flex items-center justify-between gap-3 px-space-md py-3 border-t border-outline-variant/70 bg-surface-container-low">
                <span class="text-xs text-on-surface-variant">Une cellule vide supprime la clé : le texte d'origine est alors utilisé.</span>
                <button class="btn-primary btn-sm">Enregistrer cette page</button>
            </div>
        </form>

        @foreach($rows as $i => $row)
            @if($row['value'] !== null)
                <form id="del-key-{{ $i }}" action="{{ route('admin.translations.destroy', $code) }}" method="POST" class="hidden">@csrf @method('DELETE')<input type="hidden" name="key" value="{{ $row['key'] }}"></form>
            @endif
        @endforeach

        <div>{{ $rows->links() }}</div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
            <form action="{{ route('admin.translations.store', $code) }}" method="POST" class="card p-5 flex flex-col gap-2">
                @csrf
                <h2 class="font-semibold">Ajouter une clé</h2>
                <input name="key" required maxlength="500" placeholder="Texte d'origine (clé)" class="{{ $input }}">
                <textarea name="value" required rows="2" maxlength="5000" placeholder="Traduction" class="{{ $input }}"></textarea>
                <button class="btn-dark btn-sm self-start">Ajouter</button>
            </form>

            <div class="card p-5 flex flex-col gap-2">
                <h2 class="font-semibold">Sauvegardes de lang/{{ $code }}.json</h2>
                @forelse(array_slice($backups, 0, 6) as $b)
                    <form action="{{ route('admin.translations.restore', $code) }}" method="POST" class="flex items-center justify-between gap-2 text-sm">
                        @csrf <input type="hidden" name="backup" value="{{ $b['name'] }}">
                        <span>{{ $b['at'] }} <span class="text-on-surface-variant">· {{ number_format($b['size'] / 1024, 1, ',', ' ') }} Ko</span></span>
                        <button class="btn-outline btn-sm" onclick="return confirm('Restaurer cette sauvegarde ? L\'état actuel sera sauvegardé avant.')">Restaurer</button>
                    </form>
                @empty
                    <p class="text-sm text-on-surface-variant">Aucune sauvegarde : elles apparaissent après le premier enregistrement.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-admin-layout>
