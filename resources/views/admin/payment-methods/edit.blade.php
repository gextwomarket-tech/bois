<x-admin-layout>
    <x-slot name="title">Modifier le moyen de paiement</x-slot>

    <div class="max-w-2xl card p-6">
        <span class="font-display font-bold text-2xl text-on-surface block mb-6">Modifier « {{ $method->name }} »</span>
        @include('admin.payment-methods._form')
    </div>
</x-admin-layout>
