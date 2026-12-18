<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#12503a">
        <title>{{ config('app.name') }}</title>
        <x-head-icons />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-on-surface font-sans antialiased">
        <div class="min-h-screen grid lg:grid-cols-2">

            {{-- Visuel --}}
            <div class="hidden lg:block p-4">
                <div class="relative h-full rounded-3xl overflow-hidden bg-night">
                    <img src="{{ media_url('products/poele-fonte-tradition.png') }}" alt="" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-night via-night/60 to-night/10"></div>
                    <div class="absolute bottom-0 p-12 text-white">
                        <span class="eyebrow !bg-white/15 !text-sun">{{ __('Espace Chauffage Berger') }}</span>
                        <h2 class="font-display font-bold text-4xl leading-tight mt-4 mb-6">{{ __('Votre chaleur naturelle, livrée chez vous.') }}</h2>
                        <ul class="flex flex-col gap-3 text-white/85">
                            @foreach(['Suivez vos commandes en temps réel', 'Retrouvez votre historique d\'achats', 'Commandez plus vite la prochaine fois'] as $benefit)
                                <li class="flex items-center gap-3"><span aria-hidden="true" class="material-symbols-outlined text-sun">check_circle</span>{{ __($benefit) }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Formulaire --}}
            <div class="glow flex flex-col px-margin-mobile md:px-12 py-6">
                <div class="flex items-center justify-between">
                    <a href="{{ route('home') }}" aria-label="{{ config('app.name') }}"><x-brand /></a>
                    <x-preferences-dropdown />
                </div>

                <main class="flex-1 flex items-center justify-center py-10">
                    <div class="card shadow-lift w-full max-w-md p-6 sm:p-8 flex flex-col gap-5
                        [&_h1]:font-display [&_h1]:font-bold [&_h1]:text-3xl
                        [&_button[type=submit]]:w-full [&_button[type=submit]]:!ms-0 [&_button[type=submit]]:!py-3.5">
                        {{ $slot }}
                    </div>
                </main>

                <a href="{{ route('home') }}" class="self-start link-more">
                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_back</span>{{ __('Retour à la boutique') }}
                </a>
            </div>
        </div>
    </body>
</html>
