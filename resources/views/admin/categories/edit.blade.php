<x-admin-layout>
    <x-slot name="title">Modifier {{ $category->name }}</x-slot>

    <div class="max-w-2xl card p-6">
        <span class="font-display font-bold text-2xl text-on-surface block mb-6">Modifier la catégorie</span>
        @include('admin.categories._form')
    </div>
</x-admin-layout>
