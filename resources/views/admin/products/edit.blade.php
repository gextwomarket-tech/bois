<x-admin-layout>
    <x-slot name="title">Modifier {{ $product->name }}</x-slot>

    <div class="max-w-4xl card p-6">
        <span class="font-display font-bold text-2xl text-on-surface block mb-6">Modifier le produit</span>
        @include('admin.products._form')
    </div>
</x-admin-layout>
