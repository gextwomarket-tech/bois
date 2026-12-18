@php $isEdit = isset($category) && $category->exists; @endphp

<form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div>
        <x-input-label for="name" value="Nom de la catégorie *" />
        <x-text-input id="name" name="name" type="text" class="w-full" required value="{{ old('name', $category->name ?? '') }}" />
        <x-input-error :messages="$errors->get('name')" />
    </div>

    <div>
        <x-input-label for="description" value="Description" />
        <textarea id="description" name="description" rows="3"
            class="field !py-2.5 !text-sm">{{ old('description', $category->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" />
    </div>

    <div>
        <x-input-label for="image" value="Image de la catégorie (JPG, PNG, WEBP — 3 Mo max)" />
        @if($isEdit && $category->image)
            <div class="flex items-center gap-3 mb-2">
                <img src="{{ $category->image_url }}" alt="" class="w-14 h-14 rounded-lg object-cover">
                <span class="text-xs text-on-surface-variant">Image actuelle (remplacée si vous en choisissez une nouvelle)</span>
            </div>
        @endif
        <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp"
            class="field !py-2.5 !text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-primary-container file:text-on-primary-container">
        <x-input-error :messages="$errors->get('image')" />
    </div>

    @include('admin._translations', ['model' => $isEdit ? $category : null, 'fields' => ['name' => 'Nom', 'description' => 'Description']])

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.categories.index') }}" class="px-space-lg py-2.5 rounded-lg text-on-surface-variant hover:text-on-surface transition-colors text-sm font-medium">Annuler</a>
        <button type="submit" class="btn-primary btn-sm">
            {{ $isEdit ? 'Mettre à jour' : 'Créer la catégorie' }}
        </button>
    </div>
</form>
