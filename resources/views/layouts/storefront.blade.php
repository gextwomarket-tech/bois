<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#12503a">
    @if(prototype_mode())<meta name="robots" content="noindex, nofollow">@endif
    <title>{{ $title ?? config('app.name') }}</title>
    <x-head-icons />
    <script>
        window.__CART__ = {!! json_encode(\App\Services\Cart::summary()) !!};
        window.__I18N__ = {!! json_encode([
            'add_error' => __("Impossible d'ajouter ce produit au panier."),
            'update_error' => __('Impossible de mettre à jour le panier.'),
            'remove_error' => __('Impossible de retirer ce produit.'),
            'form_errors' => __('Veuillez corriger les erreurs du formulaire.'),
            'generic_error' => __('Une erreur est survenue, merci de réessayer.'),
            'sending' => __('Envoi en cours…'),
            'items_count' => __('Sous-total (:count article(s))'),
            'per_unit' => __('/ unité'),
            'card_invalid' => __('Vérifiez les informations de votre carte.'),
            'card_number_invalid' => __('Numéro de carte invalide.'),
            'card_expiry_invalid' => __("Date d'expiration invalide ou dépassée."),
            'card_cvc_invalid' => __('Code de sécurité invalide.'),
            'card_holder_required' => __('Nom du titulaire requis.'),
        ]) !!};
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-on-surface font-sans text-body-md antialiased min-h-screen flex flex-col selection:bg-sun selection:text-on-surface">

    <x-toast />

    @php($catNav = \App\Models\Category::withCount(['products' => fn ($q) => $q->active()])->orderBy('name')->get()->where('products_count', '>', 0))
    @php($catIcons = [
        'bois-de-chauffage' => 'forest', 'bois-de-feu-dans-les-filets' => 'shopping_basket', 'briquettes-de-bois' => 'view_module',
        'granules-de-bois' => 'grain', 'allume-feu' => 'local_fire_department', 'stockage-du-bois' => 'warehouse',
        'charbon-de-bois' => 'outdoor_grill', 'bois-de-fumage' => 'air', 'cheminee-de-jardin' => 'fireplace',
    ])
    @php($accountUrl = auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard')) : route('login'))

    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[200] focus:bg-white focus:px-4 focus:py-2 focus:rounded-lg focus:shadow-pop">{{ __('Aller au contenu') }}</a>

    <header class="bg-white w-full sticky top-0 z-50 border-b border-outline-variant transition-shadow" x-data="{ scrolled: false, menu: false }" x-on:scroll.window="scrolled = window.scrollY > 4" x-on:keydown.escape.window="menu = false" :class="scrolled ? 'shadow-bar' : ''">
        <div class="container-page h-[72px] flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ config('app.name') }}"><x-brand compact /></a>

            @unless($minimalHeader)
                <nav class="hidden xl:flex items-center gap-1 text-sm font-semibold whitespace-nowrap" aria-label="{{ __('Navigation principale') }}">
                    @foreach([['catalog.index', 'Boutique'], ['landing', 'Offres'], ['tracking.index', 'Suivi']] as [$r, $label])
                        <a href="{{ route($r) }}" @if(request()->routeIs($r)) aria-current="page" @endif class="px-3.5 py-2 rounded-full transition-colors {{ request()->routeIs($r) ? 'bg-primary-fixed text-primary' : 'hover:bg-surface-container' }}">{{ __($label) }}</a>
                    @endforeach
                </nav>

                <form action="{{ route('catalog.index') }}" method="GET" role="search" class="hidden md:flex flex-1 max-w-sm">
                    <label for="header-search" class="sr-only">{{ __('Rechercher') }}</label>
                    <div class="flex items-center w-full rounded-full border border-outline-variant bg-white shadow-card focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/10 transition pl-5 pr-1.5 py-1.5 gap-2">
                        <input id="header-search" name="q" value="{{ request('q') }}" type="search" placeholder="{{ __('Chêne, granulés, briquettes…') }}"
                            class="flex-1 min-w-0 bg-transparent border-0 p-0 focus:ring-0 text-sm font-medium placeholder:text-on-surface-variant">
                        <button type="submit" class="h-9 w-9 rounded-full bg-ember text-white flex items-center justify-center shrink-0 hover:bg-secondary" aria-label="{{ __('Rechercher') }}">
                            <span aria-hidden="true" class="material-symbols-outlined text-[20px]">search</span>
                        </button>
                    </div>
                </form>
            @endunless

            <div class="flex items-center gap-1 shrink-0">
                <x-preferences-dropdown />
                <a href="{{ $accountUrl }}" class="flex items-center justify-center h-11 w-11 rounded-full hover:bg-surface-container transition-colors" title="{{ __('Mon compte') }}" aria-label="{{ __('Mon compte') }}">
                    @auth
                        <span class="h-8 w-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-bold">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    @else
                        <span aria-hidden="true" class="material-symbols-outlined">person</span>
                    @endauth
                </a>
                <x-cart-dropdown />
                @unless($minimalHeader)
                    <button type="button" x-on:click="menu = !menu" :aria-expanded="menu" class="xl:hidden h-11 w-11 rounded-full hover:bg-surface-container flex items-center justify-center" aria-label="{{ __('Menu') }}">
                        <span aria-hidden="true" class="material-symbols-outlined" x-text="menu ? 'close' : 'menu'">menu</span>
                    </button>
                @endunless
            </div>
        </div>

        @unless($minimalHeader)
            <nav x-show="menu" x-cloak x-transition class="xl:hidden container-page pb-3 flex flex-col gap-1 text-base font-semibold" aria-label="{{ __('Menu') }}">
                @foreach([['home', 'Accueil', 'home'], ['catalog.index', 'Boutique', 'storefront'], ['landing', 'Offres', 'sell'], ['tracking.index', 'Suivi de commande', 'local_shipping']] as [$r, $label, $icon])
                    <a href="{{ route($r) }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs($r) ? 'bg-primary-fixed text-primary' : 'hover:bg-surface-container' }}"><span aria-hidden="true" class="material-symbols-outlined">{{ $icon }}</span>{{ __($label) }}</a>
                @endforeach
            </nav>

            <form action="{{ route('catalog.index') }}" method="GET" role="search" class="md:hidden container-page pb-3">
                <div class="flex items-center rounded-full border border-outline-variant shadow-card pl-4 pr-1.5 py-1.5 gap-2">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-on-surface-variant">search</span>
                    <input name="q" value="{{ request('q') }}" type="search" aria-label="{{ __('Rechercher') }}" placeholder="{{ __('Chêne, granulés, briquettes…') }}" class="flex-1 min-w-0 bg-transparent border-0 p-0 focus:ring-0 text-base font-medium">
                </div>
            </form>

            @if(request()->routeIs('home', 'catalog.*'))
                <nav aria-label="{{ __('Catégories') }}" class="container-page">
                    <ul class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-3 pr-10 [mask-image:linear-gradient(to_right,#000_92%,transparent)]">
                        @php($allActive = request()->routeIs('catalog.index') && ! request('category'))
                        <li><a href="{{ route('catalog.index') }}" class="chip whitespace-nowrap !py-1.5 !px-3 !text-[13px] {{ $allActive ? 'chip-active' : '' }}"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">apps</span>{{ __('Tout') }}</a></li>
                        @foreach($catNav as $navCat)
                            <li><a href="{{ route('catalog.index', ['category' => $navCat->slug]) }}" class="chip whitespace-nowrap !py-1.5 !px-3 !text-[13px] {{ request('category') === $navCat->slug ? 'chip-active' : '' }}"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">{{ $catIcons[$navCat->slug] ?? 'category' }}</span>{{ $navCat->localized_name }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        @endunless
    </header>

    <div class="container-page pt-4 empty:hidden">
        <x-flash-messages />
    </div>

    <main id="contenu" class="flex-grow w-full">
        {{ $slot }}
    </main>

    <footer class="relative overflow-hidden bg-night text-white w-full mt-20">
        @if(prototype_mode())
            <p aria-hidden="true" class="pointer-events-none select-none absolute inset-x-0 top-1/2 -translate-y-1/2 -rotate-12 text-center font-display font-extrabold text-[17vw] leading-none tracking-widest text-white/[0.05]">{{ mb_strtoupper(site('prototype_label')) }}</p>
            <p role="note" class="relative bg-sun text-night text-center text-sm font-bold px-4 py-2.5">{{ __(':label de démonstration : aucune commande ne sera livrée et aucun paiement n\'est demandé.', ['label' => site('prototype_label')]) }}</p>
        @endif
        <div class="relative container-page py-14">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-4 flex flex-col gap-4">
                    <x-brand light />
                    <p class="text-sm text-white/70 max-w-xs leading-6">{{ site('footer_about') }}</p>
                    @php($socials = array_filter(['facebook' => 'Facebook', 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'], fn ($label, $k) => site($k), ARRAY_FILTER_USE_BOTH))
                    @if($socials)
                        <div class="flex flex-wrap gap-2">
                            @foreach($socials as $k => $label)
                                <a href="{{ site($k) }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-white/25 px-3 py-1.5 text-xs font-semibold hover:bg-white/10">{{ $label }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-3 flex flex-col gap-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-sun">{{ __('Catégories') }}</h2>
                    <nav class="flex flex-col gap-2 text-sm text-white/75">
                        @foreach($catNav as $navCat)
                            <a href="{{ route('catalog.index', ['category' => $navCat->slug]) }}" class="hover:text-white hover:underline">{{ $navCat->localized_name }}</a>
                        @endforeach
                    </nav>
                </div>

                <div class="lg:col-span-2 flex flex-col gap-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-sun">{{ __('Liens utiles') }}</h2>
                    <nav class="flex flex-col gap-2 text-sm text-white/75">
                        <a href="{{ route('landing') }}" class="hover:text-white hover:underline">{{ __('Offres') }}</a>
                        <a href="{{ route('tracking.index') }}" class="hover:text-white hover:underline">{{ __('Suivi de commande') }}</a>
                        <a href="{{ route('cart.index') }}" class="hover:text-white hover:underline">{{ __('Mon panier') }}</a>
                        <a href="{{ route('legal') }}" class="hover:text-white hover:underline">{{ __('Mentions légales') }}</a>
                        <a href="{{ route('terms') }}" class="hover:text-white hover:underline">{{ __('Conditions générales de vente') }}</a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="hover:text-white hover:underline">{{ __('Mon espace') }}</a>
                        @else
                            <a href="{{ route('login') }}" class="hover:text-white hover:underline">{{ __('Connexion') }}</a>
                            <a href="{{ route('register') }}" class="hover:text-white hover:underline">{{ __('Créer un compte') }}</a>
                        @endauth
                    </nav>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-sun">{{ __('Contact') }}</h2>
                    <div class="flex flex-col gap-3 text-sm text-white/75">
                        @if($phone = site('phone'))<a href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}" class="flex items-center gap-2 hover:text-white"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">call</span>{{ $phone }}</a>@endif
                        @if($email = site('email'))<a href="mailto:{{ $email }}" class="flex items-center gap-2 hover:text-white break-all"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">mail</span>{{ $email }}</a>@endif
                        @if($address = site('address'))<span class="flex items-start gap-2"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">location_on</span>{{ $address }}</span>@endif
                        @if($hours = site('hours'))<span class="flex items-center gap-2"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">schedule</span>{{ $hours }}</span>@endif
                        @if($whatsapp = site('whatsapp'))<a href="https://wa.me/{{ preg_replace('/\D/', '', $whatsapp) }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 hover:text-white"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">chat</span>WhatsApp</a>@endif
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-white/15 flex flex-col md:flex-row justify-between items-center gap-3 text-xs text-white/60">
                <p class="text-center md:text-left">
                    &copy; {{ date('Y') }} {{ site('company_name') ?: config('app.name') }}. {{ site('copyright') }}
                    @if(site('siret'))· SIRET {{ site('siret') }}@endif
                    @if(site('vat_number'))· {{ __('TVA') }} {{ site('vat_number') }}@endif
                </p>
                <nav class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2" aria-label="{{ __('Informations légales') }}">
                    <a href="{{ route('legal') }}" class="underline underline-offset-2 hover:text-white">{{ __('Mentions légales') }}</a>
                    <a href="{{ route('terms') }}" class="underline underline-offset-2 hover:text-white">{{ __('Conditions générales de vente') }}</a>
                </nav>
            </div>
        </div>
    </footer>

</body>
</html>
