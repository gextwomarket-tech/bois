<x-storefront-layout>
    <x-slot name="title">{{ __('Erreur serveur') }} — {{ config('app.name') }}</x-slot>

    <section class="glow">
        <div class="container-page py-20 md:py-28 text-center flex flex-col items-center">
            <p class="font-display font-extrabold text-[96px] md:text-[150px] leading-none text-primary" aria-hidden="true">5<span aria-hidden="true" class="material-symbols-outlined text-ember align-baseline !text-[0.8em]" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>0</p>
            <h1 class="page-title mt-4">{{ __('Une erreur inattendue est survenue.') }}</h1>
            <p class="text-on-surface-variant mt-3 max-w-md">{{ __('Notre équipe a été notifiée. Merci de réessayer dans quelques instants.') }}</p>
            <div class="flex flex-col sm:flex-row gap-3 mt-8">
                <a href="{{ route('home') }}" class="btn-primary">{{ __('Retour à l\'accueil') }}</a>
                <a href="{{ route('catalog.index') }}" class="btn-outline">{{ __('Voir la boutique') }}</a>
            </div>
        </div>
    </section>
</x-storefront-layout>
