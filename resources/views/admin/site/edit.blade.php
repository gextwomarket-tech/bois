<x-admin-layout>
    <x-slot name="title">Paramètres du site</x-slot>

    @php
        $group = $groups[$current];
        $input = 'field !py-2.5 !text-sm';
    @endphp

    <div class="flex flex-col gap-4">
        <div>
            <span class="font-display font-bold text-2xl text-on-surface">Paramètres du site</span>
            <p class="text-sm text-on-surface-variant">Tout ce qui s'affiche sur la plateforme et qui est propre à votre entreprise se modifie ici.</p>
        </div>

        <nav class="flex flex-wrap gap-2" aria-label="Rubriques">
            @foreach($groups as $key => $g)
                <a href="{{ route('admin.site.edit', $key) }}" @if($key === $current) aria-current="page" @endif
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border {{ $key === $current ? 'bg-on-surface text-white border-on-surface' : 'bg-white text-on-surface-variant border-outline-variant hover:text-on-surface' }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">{{ $g['icon'] }}</span>{{ $g['label'] }}
                </a>
            @endforeach
            <a href="{{ route('admin.media.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border bg-white text-on-surface-variant border-outline-variant hover:text-on-surface">
                <span aria-hidden="true" class="material-symbols-outlined text-[18px]">perm_media</span>Médiathèque
            </a>
        </nav>

        @if($errors->any())
            <div class="bg-error-container text-on-error-container rounded-2xl px-4 py-3 text-sm font-semibold">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.site.update', $current) }}" method="POST" class="card p-5 flex flex-col gap-6">
            @csrf @method('PUT')
            <p class="text-sm text-on-surface-variant">{{ $group['description'] }}</p>

            @foreach($group['fields'] as $key => $field)
                @php
                    $label = $field['label'];
                    $translatable = $field['translatable'] ?? false;
                    $fieldId = 'f-'.$key;
                @endphp
                <div class="flex flex-col gap-2">
                    <label @if(! $translatable && $field['type'] !== 'media') for="{{ $fieldId }}" @endif class="text-sm font-semibold text-on-surface">{{ $label }}</label>

                    @if($field['type'] === 'media')
                        <x-media-picker :name="'s['.$key.']'" :value="old('s.'.$key, $settings->raw($key))" :kind="$field['media'] ?? 'image'"
                            :default-url="! empty($field['default_path']) ? media_url($field['default_path']) : null" />
                    @elseif($translatable)
                        <div class="grid grid-cols-1 {{ $languages->count() > 1 ? 'md:grid-cols-2' : '' }} gap-2">
                            @foreach($languages as $lang)
                                @php($val = old('s.'.$key.'.'.$lang->code, $settings->translations($key)[$lang->code] ?? ''))
                                <div class="flex items-start gap-2">
                                    <span class="mt-2 w-7 shrink-0 text-xs font-bold uppercase text-on-surface-variant">{{ $lang->code }}</span>
                                    @if($field['type'] === 'textarea')
                                        <textarea name="s[{{ $key }}][{{ $lang->code }}]" rows="3" maxlength="{{ $field['max'] ?? 255 }}" class="{{ $input }}" placeholder="{{ $lang->is_default && ! empty($field['default']) ? $field['default'] : '' }}">{{ $val }}</textarea>
                                    @else
                                        <input name="s[{{ $key }}][{{ $lang->code }}]" value="{{ $val }}" maxlength="{{ $field['max'] ?? 255 }}" class="{{ $input }}" placeholder="{{ $lang->is_default && ! empty($field['default']) ? $field['default'] : '' }}">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @elseif($field['type'] === 'toggle')
                        <label class="inline-flex items-center gap-3 cursor-pointer w-fit">
                            <input type="hidden" name="s[{{ $key }}]" value="0">
                            <input id="{{ $fieldId }}" type="checkbox" name="s[{{ $key }}]" value="1" @checked((string) old('s.'.$key, $settings->get($key)) === '1') class="h-5 w-5 rounded accent-ember">
                            <span class="text-sm text-on-surface-variant">Activé</span>
                        </label>
                    @elseif($field['type'] === 'range')
                        @php($rv = (int) old('s.'.$key, $settings->get($key)))
                        <div class="flex items-center gap-3" x-data="{ v: {{ $rv }} }">
                            <input id="{{ $fieldId }}" type="range" name="s[{{ $key }}]" min="{{ $field['min'] ?? 0 }}" max="{{ $field['max'] ?? 100 }}" x-model.number="v" class="flex-1 accent-ember">
                            <span class="w-12 text-sm font-semibold text-right" x-text="v + ' %'"></span>
                        </div>
                    @elseif($field['type'] === 'textarea')
                        <textarea id="{{ $fieldId }}" name="s[{{ $key }}]" rows="5" maxlength="{{ $field['max'] ?? 255 }}" class="{{ $input }}">{{ old('s.'.$key, $settings->raw($key)) }}</textarea>
                    @else
                        <input id="{{ $fieldId }}" type="{{ in_array($field['type'], ['email', 'url']) ? $field['type'] : 'text' }}" name="s[{{ $key }}]" value="{{ old('s.'.$key, $settings->raw($key)) }}"
                            maxlength="{{ $field['max'] ?? 255 }}" class="{{ $input }}" placeholder="{{ $field['default'] ?? '' }}">
                    @endif

                    @isset($field['help'])<p class="text-xs text-on-surface-variant">{{ $field['help'] }}</p>@endisset
                    @error('s.'.$key)<p class="text-xs text-error">{{ $message }}</p>@enderror
                </div>
            @endforeach

            <div class="flex items-center justify-end gap-3 border-t border-outline-variant/70 pt-space-md">
                <a href="{{ route('home') }}" target="_blank" class="text-sm font-semibold underline underline-offset-4">Voir la boutique</a>
                <button class="btn-primary btn-sm">Enregistrer</button>
            </div>
        </form>
    </div>
</x-admin-layout>
