@php $isEdit = isset($product) && $product->exists; @endphp

<form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <x-input-label for="name" value="Nom du produit *" />
            <x-text-input id="name" name="name" type="text" class="w-full" required value="{{ old('name', $product->name ?? '') }}" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="md:col-span-2">
            <x-input-label for="description" value="Description" />
            <textarea id="description" name="description" rows="4"
                class="field !py-2.5 !text-sm">{{ old('description', $product->description ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('description')" />
        </div>

        <div class="md:col-span-2 flex flex-col gap-4">
            @include('admin._translations', ['model' => $isEdit ? $product : null, 'fields' => ['name' => 'Nom', 'description' => 'Description']])
        </div>

        <div>
            <x-input-label for="sku" value="SKU (référence unique) *" />
            <x-text-input id="sku" name="sku" type="text" class="w-full" required value="{{ old('sku', $product->sku ?? '') }}" />
            <x-input-error :messages="$errors->get('sku')" />
        </div>

        <div>
            <x-input-label for="category_id" value="Catégorie" />
            <select id="category_id" name="category_id" class="field !py-2.5 !text-sm">
                <option value="">— Aucune —</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ (string) old('category_id', $product->category_id ?? '') === (string) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('category_id')" />
        </div>

        <div>
            <x-input-label for="price" value="Prix (€) *" />
            <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="w-full" required value="{{ old('price', $product->price ?? '') }}" />
            <x-input-error :messages="$errors->get('price')" />
        </div>

        <div>
            <x-input-label for="sale_price" value="Prix promotionnel (€)" />
            <x-text-input id="sale_price" name="sale_price" type="number" step="0.01" min="0" class="w-full" value="{{ old('sale_price', $product->sale_price ?? '') }}" />
            <x-input-error :messages="$errors->get('sale_price')" />
        </div>

        <div>
            <x-input-label for="stock_quantity" value="Quantité en stock *" />
            <x-text-input id="stock_quantity" name="stock_quantity" type="number" min="0" class="w-full" required value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" />
            <x-input-error :messages="$errors->get('stock_quantity')" />
        </div>

        <div>
            <x-input-label for="low_stock_threshold" value="Seuil d'alerte stock faible" />
            <x-text-input id="low_stock_threshold" name="low_stock_threshold" type="number" min="0" class="w-full" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" />
            <x-input-error :messages="$errors->get('low_stock_threshold')" />
        </div>

        <div>
            <x-input-label for="status" value="Statut" />
            <select id="status" name="status" class="field !py-2.5 !text-sm">
                <option value="active" {{ old('status', $product->status ?? 'active') === 'active' ? 'selected' : '' }}>Actif</option>
                <option value="inactive" {{ old('status', $product->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactif</option>
            </select>
        </div>

        <div class="flex items-center gap-2 pt-space-lg">
            <input type="checkbox" id="is_featured" name="is_featured" value="1" class="accent-primary rounded" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
            <label for="is_featured" class="text-sm text-on-surface">Mettre en avant sur la page d'accueil</label>
        </div>

        <div class="md:col-span-2">
            <x-input-label for="image" value="Image du produit (JPG, PNG, WEBP — 3 Mo max)" />
            @if(!empty($product->image ?? null))
                <div class="flex items-center gap-3 mb-2">
                    <img src="{{ $product->image_url }}" class="w-14 h-14 rounded-lg object-cover">
                    <span class="text-xs text-on-surface-variant">Image actuelle (remplacée si vous en choisissez une nouvelle)</span>
                </div>
            @endif
            <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp"
                class="field !py-2.5 !text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-primary-container file:text-on-primary-container">
            <x-input-error :messages="$errors->get('image')" />
        </div>

        <div class="md:col-span-2">
            <x-input-label for="gallery" value="Galerie : photos supplémentaires (JPG, PNG, WEBP — 3 Mo max chacune)" />
            @if(!empty($product->id ?? null) && $product->images->isNotEmpty())
                <div class="flex flex-wrap gap-3 mb-2">
                    @foreach($product->images as $galleryImage)
                        <label class="relative cursor-pointer" title="Cocher pour supprimer cette photo">
                            <img src="{{ $galleryImage->url }}" alt="" class="w-16 h-16 rounded-lg object-cover">
                            <input type="checkbox" name="remove_images[]" value="{{ $galleryImage->id }}" class="absolute top-1 right-1 rounded">
                        </label>
                    @endforeach
                </div>
                <p class="text-xs text-on-surface-variant mb-2">Cochez une photo pour la supprimer à l'enregistrement.</p>
            @endif
            <input id="gallery" name="gallery[]" type="file" multiple accept="image/png,image/jpeg,image/webp"
                class="field !py-2.5 !text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-primary-container file:text-on-primary-container">
            <x-input-error :messages="$errors->get('gallery.*')" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.products.index') }}" class="px-space-lg py-2.5 rounded-lg text-on-surface-variant hover:text-on-surface transition-colors text-sm font-medium">Annuler</a>
        <button type="submit" class="btn-primary btn-sm">
            {{ $isEdit ? 'Mettre à jour le produit' : 'Créer le produit' }}
        </button>
    </div>
</form>
