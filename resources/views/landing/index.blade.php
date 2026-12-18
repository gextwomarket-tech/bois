<x-storefront-layout :minimalHeader="true">
    <x-slot name="title">{{ __('Offres bois de chauffage & pellets') }} — {{ config('app.name') }}</x-slot>

    @php
        $filterKeys = ['category', 'min_price', 'max_price', 'in_stock'];
        $activeCount = collect($filterKeys)->filter(fn ($k) => request()->filled($k))->count();
        $activeCategory = $categories->firstWhere('slug', request('category'));
        $anchor = route('landing').'#catalogue';
        $steps = [
            ['icon' => 'search', 'title' => __('Choisissez'), 'text' => __('Votre bois dans le catalogue')],
            ['icon' => 'shopping_cart_checkout', 'title' => __('Commandez'), 'text' => __('Paiement à l\'étape de commande')],
            ['icon' => 'local_shipping', 'title' => __('Recevez'), 'text' => __('Livré chez vous')],
        ];
        $faqs = [
            ['q' => __('Comment passer commande ?'), 'a' => __('Ajoutez vos produits au panier, validez la commande puis choisissez votre moyen de paiement. Vous recevez une confirmation avec votre numéro de commande.')],
            ['q' => __('Quels sont les moyens de paiement ?'), 'a' => __('Les moyens de paiement disponibles s\'affichent à l\'étape de commande, avec leurs éventuels frais.')],
            ['q' => __('Où livrez-vous ?'), 'a' => __('Indiquez votre adresse lors de la commande. Pour confirmer la desserte de votre secteur et les délais, contactez-nous avant de commander.')],
            ['q' => __('Votre bois est-il sec ?'), 'a' => __('Le bois séché au four est annoncé à moins de 20 % d\'humidité, prêt à brûler. Le détail figure sur chaque fiche produit.')],
            ['q' => __('Qu\'est-ce qu\'un stère ?'), 'a' => __('Un stère correspond à 1 m³ de bûches empilées (volume apparent). Les produits vendus au stère l\'indiquent dans leur nom.')],
            ['q' => __('Comment suivre ma commande ?'), 'a' => __('Rendez-vous sur la page de suivi et saisissez votre numéro de commande et votre adresse e-mail.')],
        ];
    @endphp

    {{-- 1. En-tête de l'offre --}}
    <section class="relative overflow-hidden bg-night text-white" aria-labelledby="lp-title">
        @if($landingMedia = site_media('landing_hero_media'))
            <x-site-media :media="$landingMedia" />
            <div class="absolute inset-0 bg-night/80"></div>
        @endif
        <div class="absolute -right-16 -top-20 h-72 w-72 rounded-full bg-ember/40 blur-3xl" aria-hidden="true"></div>
        <div class="relative container-page py-14 md:py-20 text-center">
            <span class="eyebrow !bg-white/10 !text-sun">{{ __('Offres de saison') }}</span>
            <h1 id="lp-title" class="font-display font-extrabold text-3xl md:text-5xl mt-5">{{ __('Votre bois de chauffage, livré chez vous') }}</h1>
            <p class="text-white/80 text-lg mt-4 max-w-xl mx-auto">{{ __('Bois sec, pellets et allume-feu : commandez en quelques clics.') }}</p>
            <a href="#catalogue" class="btn-primary mt-8">{{ __('Voir les offres') }}<span aria-hidden="true" class="material-symbols-outlined text-[20px]">arrow_downward</span></a>
        </div>
    </section>

    <div class="container-page">

        {{-- 2. Trois étapes --}}
        <section class="relative -mt-7" aria-label="{{ __('Comment commander') }}">
            <ol class="grid sm:grid-cols-3 gap-3">
                @foreach($steps as $i => $step)
                    <li class="card shadow-lift flex items-center gap-4 p-4">
                        <span class="shrink-0 h-12 w-12 rounded-2xl bg-primary-fixed text-primary flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined">{{ $step['icon'] }}</span></span>
                        <span class="min-w-0">
                            <span class="block font-bold leading-tight">{{ $i + 1 }}. {{ $step['title'] }}</span>
                            <span class="block text-sm text-on-surface-variant">{{ $step['text'] }}</span>
                        </span>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- 3. Catalogue complet + filtres en fenêtre --}}
        <section id="catalogue" class="mt-16 scroll-mt-24" x-data="{ filters: false }" x-on:keydown.escape.window="filters = false">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-5">
                <div class="min-w-0">
                    <h2 class="font-display font-bold text-3xl text-on-surface">{{ $activeCategory?->localized_name ?? __('Catalogue complet') }}</h2>
                    <p class="text-on-surface-variant mt-1" aria-live="polite">{{ __(':count produit(s) trouvé(s)', ['count' => $products->total()]) }}</p>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" x-on:click="filters = true" class="btn-outline btn-sm" aria-haspopup="dialog">
                        <span aria-hidden="true" class="material-symbols-outlined text-[20px]">tune</span> {{ __('Filtres') }}
                        @if($activeCount)<span class="h-5 w-5 rounded-full bg-on-surface text-white text-xs flex items-center justify-center">{{ $activeCount }}</span>@endif
                    </button>

                    <form action="{{ $anchor }}" method="GET" class="flex items-center">
                        @foreach(request()->except(['sort', 'page']) as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <label class="sr-only" for="lp-sort">{{ __('Trier par :') }}</label>
                        <select name="sort" id="lp-sort" onchange="this.form.submit()" class="rounded-full border border-on-surface/80 bg-white py-2.5 pl-4 pr-9 text-sm font-semibold focus:ring-2 focus:ring-ember/30 focus:border-on-surface">
                            <option value="" @selected(! request('sort'))>{{ __('Plus récents') }}</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>{{ __('Prix : Croissant') }}</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>{{ __('Prix : Décroissant') }}</option>
                            <option value="name" @selected(request('sort') === 'name')>{{ __('Nom (A-Z)') }}</option>
                        </select>
                    </form>
                </div>
            </div>

            @if($activeCount)
                <div class="flex flex-wrap items-center gap-2 mb-6">
                    @foreach(['category' => $activeCategory?->localized_name, 'min_price' => request('min_price') ? 'Min '.request('min_price').' '.current_currency()->symbol : null, 'max_price' => request('max_price') ? 'Max '.request('max_price').' '.current_currency()->symbol : null, 'in_stock' => request('in_stock') ? __('En stock uniquement') : null] as $key => $label)
                        @if(request()->filled($key))
                            <a href="{{ route('landing', request()->except([$key, 'page'])) }}#catalogue" class="chip chip-active" aria-label="{{ __('Retirer') }}">
                                {{ $label ?? request($key) }} <span aria-hidden="true" class="material-symbols-outlined text-[16px]">close</span>
                            </a>
                        @endif
                    @endforeach
                    <a href="{{ $anchor }}" class="text-sm font-semibold underline underline-offset-4 ml-1">{{ __('Réinitialiser') }}</a>
                </div>
            @endif

            @if($products->isEmpty())
                <div class="card p-12 text-center">
                    <span aria-hidden="true" class="material-symbols-outlined text-5xl text-outline">search_off</span>
                    <p class="text-lg font-semibold mt-2">{{ __('Aucun produit ne correspond à ces filtres.') }}</p>
                    <a href="{{ $anchor }}" class="btn-brand mt-5">{{ __('Réinitialiser') }}</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-10">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-12 flex justify-center">
                    {{ $products->onEachSide(1)->links() }}
                </div>
            @endif

            {{-- Fenêtre des filtres --}}
            <div x-show="filters" x-cloak class="fixed inset-0 z-[90] flex items-end sm:items-center justify-center p-0 sm:p-6" role="dialog" aria-modal="true" aria-label="{{ __('Filtres') }}">
                <div class="absolute inset-0 bg-black/50" x-on:click="filters = false" x-transition.opacity></div>
                <form action="{{ $anchor }}" method="GET"
                    x-show="filters" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                    class="relative bg-white w-full sm:max-w-lg rounded-t-2xl sm:rounded-2xl shadow-pop max-h-[90vh] flex flex-col">
                    @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif

                    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/70">
                        <button type="button" x-on:click="filters = false" class="h-9 w-9 -ml-2 rounded-full hover:bg-surface-container flex items-center justify-center" aria-label="{{ __('Fermer') }}"><span aria-hidden="true" class="material-symbols-outlined">close</span></button>
                        <h2 class="font-bold text-base">{{ __('Filtres') }}</h2>
                        <span class="w-9"></span>
                    </div>

                    <div class="overflow-y-auto px-6 py-5 flex flex-col gap-7">
                        <fieldset>
                            <legend class="font-bold text-lg mb-3">{{ __('Catégorie') }}</legend>
                            <div class="flex flex-wrap gap-2">
                                <label class="cursor-pointer"><input class="peer sr-only" type="radio" name="category" value="" @checked(! request('category'))><span class="chip peer-checked:chip-active peer-focus-visible:ring-2 peer-focus-visible:ring-ember">{{ __('Toutes les catégories') }}</span></label>
                                @foreach($categories as $cat)
                                    <label class="cursor-pointer"><input class="peer sr-only" type="radio" name="category" value="{{ $cat->slug }}" @checked(request('category') === $cat->slug)><span class="chip peer-checked:chip-active peer-focus-visible:ring-2 peer-focus-visible:ring-ember">{{ $cat->localized_name }}</span></label>
                                @endforeach
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend class="font-bold text-lg mb-3">{{ __('Prix') }} ({{ current_currency()->symbol }})</legend>
                            <div class="flex items-center gap-3">
                                <div class="flex-1"><label for="lp-min" class="text-xs text-on-surface-variant">{{ __('Min') }}</label><input class="field" id="lp-min" type="number" inputmode="decimal" name="min_price" value="{{ request('min_price') }}" min="0" placeholder="0"></div>
                                <span class="pt-5 text-outline">—</span>
                                <div class="flex-1"><label for="lp-max" class="text-xs text-on-surface-variant">{{ __('Max') }}</label><input class="field" id="lp-max" type="number" inputmode="decimal" name="max_price" value="{{ request('max_price') }}" min="0" placeholder="∞"></div>
                            </div>
                        </fieldset>

                        <label class="flex items-center justify-between gap-4 cursor-pointer">
                            <span class="font-semibold">{{ __('En stock uniquement') }}</span>
                            <input type="checkbox" name="in_stock" value="1" @checked(request('in_stock')) class="h-6 w-6 rounded-md border-outline text-primary focus:ring-primary">
                        </label>
                    </div>

                    <div class="flex items-center justify-between px-6 py-4 border-t border-outline-variant/70">
                        <a href="{{ $anchor }}" class="text-sm font-semibold underline underline-offset-4">{{ __('Réinitialiser') }}</a>
                        <button type="submit" class="btn-brand">{{ __('Appliquer') }}</button>
                    </div>
                </form>
            </div>
        </section>

        {{-- 4. Questions fréquentes --}}
        <section class="mt-20 max-w-3xl mx-auto" aria-labelledby="lp-faq-title" x-data="{ open: 0 }">
            <div class="text-center mb-8">
                <span class="eyebrow eyebrow-ember">{{ __('FAQ') }}</span>
                <h2 id="lp-faq-title" class="section-title">{{ __('Les questions qu\'on nous pose au coin du feu') }}</h2>
            </div>
            <ul class="flex flex-col gap-3">
                @foreach($faqs as $i => $faq)
                    <li class="card transition-colors" :class="open === {{ $i }} ? '!border-primary' : ''">
                        <button type="button" class="w-full flex items-center justify-between gap-4 p-5 text-left font-bold min-h-[56px]"
                            x-on:click="open = open === {{ $i }} ? null : {{ $i }}" :aria-expanded="open === {{ $i }}" aria-controls="lp-faq-{{ $i }}" id="lp-faq-btn-{{ $i }}">
                            <span>{{ $faq['q'] }}</span>
                            <span aria-hidden="true" class="material-symbols-outlined shrink-0 text-primary transition-transform duration-300" :class="open === {{ $i }} ? 'rotate-45' : ''">add</span>
                        </button>
                        <div id="lp-faq-{{ $i }}" role="region" aria-labelledby="lp-faq-btn-{{ $i }}" x-show="open === {{ $i }}" x-transition.opacity @if($i) x-cloak @endif>
                            <p class="px-5 pb-5 text-on-surface-variant leading-7">
                                {{ $faq['a'] }}
                                @if($i === 5)<a href="{{ route('tracking.index') }}" class="underline underline-offset-4 font-semibold text-primary">{{ __('Suivre ma commande') }}</a>@endif
                            </p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</x-storefront-layout>
