{{-- Champs de traduction pour chaque langue active non par défaut.
     Variables : $model (ou null), $fields = ['name' => 'Nom', 'description' => 'Description', ...], $textareas = [champs en textarea] --}}
@php
    $defaultCode = app(\App\Services\LocaleManager::class)->default()->code;
    $otherLanguages = app(\App\Services\LocaleManager::class)->active()->where('code', '!=', $defaultCode);
    $textareas = $textareas ?? ['description'];
    $inputClass = 'w-full bg-surface-container text-on-surface text-sm px-4 py-2.5 rounded-lg outline-none focus:bg-surface-container-high focus:ring-1 focus:ring-primary transition-all';
@endphp

@foreach($otherLanguages as $lang)
    <fieldset class="border border-outline-variant/30 rounded-xl p-5 flex flex-col gap-3">
        <legend class="px-2 text-sm font-semibold text-on-surface-variant">Traduction — {{ $lang->native_name }} ({{ strtoupper($lang->code) }})</legend>
        @foreach($fields as $field => $label)
            @php($value = old("translations.{$lang->code}.{$field}", $model?->translations[$lang->code][$field] ?? ''))
            <div>
                <label for="tr_{{ $lang->code }}_{{ $field }}" class="block text-sm font-medium text-on-surface-variant mb-1">{{ $label }}</label>
                @if(in_array($field, $textareas))
                    <textarea id="tr_{{ $lang->code }}_{{ $field }}" name="translations[{{ $lang->code }}][{{ $field }}]" rows="3" class="{{ $inputClass }}">{{ $value }}</textarea>
                @else
                    <input id="tr_{{ $lang->code }}_{{ $field }}" type="text" name="translations[{{ $lang->code }}][{{ $field }}]" value="{{ $value }}" class="{{ $inputClass }}">
                @endif
            </div>
        @endforeach
        <p class="text-xs text-on-surface-variant">Laissez vide pour afficher le texte par défaut.</p>
    </fieldset>
@endforeach
