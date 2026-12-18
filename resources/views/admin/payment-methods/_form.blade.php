@php
    $isEdit = isset($method) && $method->exists;
    $model = $isEdit ? $method : null;
    $input = 'field !py-2.5 !text-sm';
@endphp

<form action="{{ $isEdit ? route('admin.payment-methods.update', $method) : route('admin.payment-methods.store') }}" method="POST" class="flex flex-col gap-6">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="code" value="Code * (a-z, 0-9, _)" />
            <input id="code" name="code" class="{{ $input }}" value="{{ old('code', $method->code ?? '') }}" @if($isEdit) readonly @else required @endif>
            <x-input-error :messages="$errors->get('code')" />
        </div>
        <div>
            <x-input-label for="driver" value="Type *" />
            <select id="driver" name="driver" class="{{ $input }}">
                @foreach(\App\Models\PaymentMethod::DRIVERS as $key => $label)
                    <option value="{{ $key }}" @selected(old('driver', $method->driver ?? 'offline') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('driver')" />
        </div>
    </div>

    <div>
        <x-input-label for="name" value="Nom * (langue par défaut)" />
        <input id="name" name="name" class="{{ $input }}" required value="{{ old('name', $method->name ?? '') }}">
        <x-input-error :messages="$errors->get('name')" />
    </div>
    <div>
        <x-input-label for="description" value="Description courte" />
        <input id="description" name="description" class="{{ $input }}" value="{{ old('description', $method->description ?? '') }}">
        <x-input-error :messages="$errors->get('description')" />
    </div>
    <div>
        <x-input-label for="instructions" value="Instructions affichées après la commande (IBAN, etc.)" />
        <textarea id="instructions" name="instructions" rows="4" class="{{ $input }}">{{ old('instructions', $method->instructions ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('instructions')" />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        <div>
            <x-input-label for="fee" value="Frais (devise par défaut)" />
            <input id="fee" name="fee" type="number" step="0.01" min="0" class="{{ $input }}" value="{{ old('fee', $method->fee ?? 0) }}">
            <x-input-error :messages="$errors->get('fee')" />
        </div>
        <div>
            <x-input-label for="sort_order" value="Ordre" />
            <input id="sort_order" name="sort_order" type="number" min="0" class="{{ $input }}" value="{{ old('sort_order', $method->sort_order ?? 0) }}">
        </div>
        <label class="flex items-center gap-2 text-sm text-on-surface pb-2">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $method->is_active ?? true))> Actif
        </label>
    </div>

    @include('admin._translations', ['model' => $model, 'fields' => ['name' => 'Nom', 'description' => 'Description', 'instructions' => 'Instructions'], 'textareas' => ['instructions']])

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.payment-methods.index') }}" class="px-space-lg py-2.5 rounded-lg text-on-surface-variant hover:text-on-surface text-sm font-medium">Annuler</a>
        <button type="submit" class="btn-primary btn-sm">
            {{ $isEdit ? 'Mettre à jour' : 'Créer' }}
        </button>
    </div>
</form>
