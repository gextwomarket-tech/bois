<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Administration' }} — {{ config('app.name') }}</title>
    <x-head-icons />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-container-low text-on-surface font-sans antialiased min-h-screen" x-data="{ nav: false }" x-on:keydown.escape.window="nav = false">

    @php($routeIs = fn (...$patterns) => request()->routeIs(...$patterns))
    @php($items = [
        ['admin.dashboard', 'admin.dashboard', 'dashboard', 'Tableau de bord'],
        ['admin.products.index', 'admin.products.*', 'inventory_2', 'Produits'],
        ['admin.categories.index', 'admin.categories.*', 'folder_open', 'Catégories'],
        ['admin.stock.index', 'admin.stock.*', 'warehouse', 'Mouvements de stock'],
        ['admin.orders.index', 'admin.orders.*', 'receipt_long', 'Commandes'],
        ['admin.payment-methods.index', 'admin.payment-methods.*', 'credit_card', 'Moyens de paiement'],
        ['admin.currencies.index', 'admin.currencies.*', 'payments', 'Devises'],
        ['admin.site.edit', 'admin.site.*', 'tune', 'Paramètres du site'],
        ['admin.media.index', 'admin.media.*', 'perm_media', 'Médiathèque'],
        ['admin.languages.index', 'admin.languages.*', 'language', 'Langues'],
        ['admin.translations.index', 'admin.translations.*', 'translate', 'Traductions'],
    ])

    {{-- Fond mobile --}}
    <div x-show="nav" x-cloak class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-on:click="nav = false" x-transition.opacity></div>

    <aside class="fixed left-0 top-0 h-full w-72 bg-night text-white z-50 flex flex-col p-4 transition-transform duration-200 -translate-x-full lg:translate-x-0"
        :class="nav ? '!translate-x-0' : ''" aria-label="Navigation administration">
        <a href="{{ route('admin.dashboard') }}" class="px-3 py-3 mb-4"><x-brand light subtitle="Administration" /></a>

        <nav class="flex-1 flex flex-col gap-1 overflow-y-auto">
            @foreach($items as [$route, $pattern, $icon, $label])
                @php($active = $routeIs($pattern))
                <a href="{{ route($route) }}" @if($active) aria-current="page" @endif
                    class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors min-h-[44px] {{ $active ? 'bg-white text-primary font-bold' : 'text-white/75 font-medium hover:bg-white/10 hover:text-white' }}">
                    <span aria-hidden="true" class="material-symbols-outlined {{ $active ? 'text-ember' : '' }}" @if($active) style="font-variation-settings: 'FILL' 1;" @endif>{{ $icon }}</span>
                    <span class="text-sm">{{ $label }}</span>
                </a>
            @endforeach
        </nav>

        <div class="mt-auto pt-4 border-t border-white/15 flex flex-col gap-2 shrink-0">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-white/75 hover:bg-white/10 hover:text-white transition-colors text-sm font-medium min-h-[44px]">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">storefront</span>
                Voir la boutique
            </a>
            <div class="flex items-center gap-3 px-3 py-2">
                <span class="h-9 w-9 rounded-full bg-ember text-white flex items-center justify-center font-bold text-sm shrink-0">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="flex flex-col truncate">
                    <span class="text-sm font-semibold truncate">{{ auth()->user()->name }}</span>
                    <span class="text-xs text-white/60 truncate">Administrateur</span>
                </span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-3 rounded-full border border-white/25 text-sm font-semibold hover:bg-white/10 transition-colors min-h-[44px]">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px]">logout</span>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-72">
        <header class="sticky top-0 h-16 bg-white/95 backdrop-blur border-b border-outline-variant/70 z-30 flex items-center gap-3 px-4 lg:px-8">
            <button type="button" class="lg:hidden h-11 w-11 -ml-2 rounded-full hover:bg-surface-container flex items-center justify-center" x-on:click="nav = true" aria-label="Ouvrir le menu">
                <span aria-hidden="true" class="material-symbols-outlined">menu</span>
            </button>
            <h1 class="font-display font-bold text-lg text-on-surface truncate">{{ $title ?? 'Administration' }}</h1>
        </header>

        <main class="px-4 lg:px-8 py-6 lg:py-8 min-h-[calc(100vh-4rem)]">
            <x-flash-messages />
            {{ $slot }}
        </main>
    </div>

</body>
</html>
