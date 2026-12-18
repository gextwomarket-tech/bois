<x-customer-layout>
    <x-slot name="title">{{ __('Mon profil') }}</x-slot>

    <h1 class="page-title mb-6">{{ __('Mon profil') }}</h1>

    <div class="flex flex-col gap-5 max-w-2xl">
        <div class="card p-6 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card p-6 sm:p-8 !border-error/30">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-customer-layout>
