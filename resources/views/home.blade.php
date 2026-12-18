<x-storefront-layout>
    <x-slot name="title">{{ __('Accueil') }} — {{ config('app.name') }}</x-slot>

    @php($heroTitle = trim((string) site('home_hero_title')))
    @php($heroParts = preg_split('/(?<=[!.?])\s+/u', $heroTitle, 2))
    @php($filledCategories = $categories->where('products_count', '>', 0)->sortByDesc('products_count')->values())
    @php($heroMedia = site_media('home_hero_media'))
    @php($productTotal = $categories->sum('products_count'))

    {{-- 1. Hero --}}
    <section class="glow overflow-hidden">
        <div class="container-page grid lg:grid-cols-12 gap-10 lg:gap-12 items-center pt-10 pb-14 lg:pt-14 lg:pb-20">
            <div class="lg:col-span-6 min-w-0">
                @if($badge = site('home_hero_badge'))
                    <span class="eyebrow eyebrow-ember"><span aria-hidden="true" class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>{{ $badge }}</span>
                @endif
                <h1 class="font-display font-extrabold text-[36px] leading-[42px] md:text-[52px] md:leading-[58px] text-on-surface mt-5">
                    {{ $heroParts[0] }}
                    @isset($heroParts[1])<span class="block text-primary mt-1"><span class="marker">{{ $heroParts[1] }}</span></span>@endisset
                </h1>
                <p class="text-lg text-on-surface-variant mt-5 max-w-xl leading-8">{{ site('home_hero_subtitle') }}</p>

                <form action="{{ route('catalog.index') }}" method="GET" role="search" class="mt-8 bg-white rounded-3xl sm:rounded-full border border-outline-variant shadow-lift p-2 flex flex-col sm:flex-row sm:items-center gap-1 max-w-xl">
                    <label class="flex-1 min-w-0 px-4 py-1.5 rounded-full hover:bg-surface-container-low">
                        <span class="block text-[11px] font-bold uppercase tracking-wider">{{ __('Recherche') }}</span>
                        <input type="search" name="q" placeholder="{{ __('Chêne, hêtre…') }}" class="w-full border-0 p-0 bg-transparent text-sm focus:ring-0 placeholder:text-on-surface-variant">
                    </label>
                    <span class="hidden sm:block h-9 w-px bg-outline-variant"></span>
                    <label class="sm:w-52 px-4 py-1.5 rounded-full hover:bg-surface-container-low">
                        <span class="block text-[11px] font-bold uppercase tracking-wider">{{ __('Catégorie') }}</span>
                        <select name="category" class="w-full border-0 py-0 pl-0 pr-8 bg-transparent text-sm focus:ring-0 cursor-pointer">
                            <option value="">{{ __('Toutes') }}</option>
                            @foreach($filledCategories as $cat)<option value="{{ $cat->slug }}">{{ $cat->localized_name }}</option>@endforeach
                        </select>
                    </label>
                    <button type="submit" class="btn-primary sm:!h-12 sm:!w-12 sm:!p-0 shrink-0">
                        <span aria-hidden="true" class="material-symbols-outlined">search</span><span class="sm:sr-only">{{ __('Rechercher') }}</span>
                    </button>
                </form>

                <ul class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium text-on-surface-variant">
                    <li class="flex items-center gap-1.5"><span aria-hidden="true" class="material-symbols-outlined text-[18px] text-primary">inventory_2</span>{{ __(':count produits', ['count' => $productTotal]) }}</li>
                    <li class="flex items-center gap-1.5"><span aria-hidden="true" class="material-symbols-outlined text-[18px] text-primary">person</span>{{ __('Commande avec ou sans compte') }}</li>
                    <li class="flex items-center gap-1.5"><span aria-hidden="true" class="material-symbols-outlined text-[18px] text-primary">local_shipping</span>{{ __('Suivi de commande en ligne') }}</li>
                </ul>
            </div>

            <div class="lg:col-span-6 relative min-w-0">
                <div class="absolute -top-5 -left-5 h-24 w-24 rounded-full border-[10px] border-ember/80 hidden lg:block" aria-hidden="true"></div>
                <div class="relative rounded-[2rem] overflow-hidden aspect-[4/3] lg:aspect-square max-h-[540px] w-full bg-night shadow-lift">
                    <img src="{{ media_url('products/buches-charme.png') }}" alt="" class="absolute inset-0 w-full h-full object-cover" fetchpriority="high">
                    <x-site-media :media="$heroMedia" />
                    <div class="absolute inset-0 bg-night" style="opacity: {{ min(0.6, (int) site('home_hero_overlay') / 200) }}"></div>
                </div>
                @if($pick = $featured->first())
                    <a href="{{ route('catalog.show', $pick) }}" class="absolute left-3 right-3 sm:right-auto sm:-left-6 -bottom-6 flex items-center gap-3 bg-white rounded-2xl shadow-pop p-3 pr-5 sm:max-w-xs hover:shadow-lift transition-shadow">
                        <img src="{{ $pick->image_url }}" alt="" class="h-14 w-14 rounded-xl object-cover shrink-0">
                        <span class="min-w-0">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-ember">{{ __('Sélection') }}</span>
                            <span class="block text-sm font-semibold truncate">{{ $pick->localized_name }}</span>
                            <span class="block font-display font-bold text-primary">{{ money($pick->display_price) }}</span>
                        </span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <div class="container-page">

        {{-- 2. Catégories en mosaïque --}}
        <section class="mt-12">
            <div class="flex flex-wrap items-end justify-between gap-3 mb-8">
                <div>
                    <span class="eyebrow"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">grid_view</span>{{ __('Rayons') }}</span>
                    <h2 class="section-title">{{ __('Explorez par catégorie') }}</h2>
                </div>
                <a href="{{ route('catalog.index') }}" class="link-more">{{ __('Voir tout le catalogue') }}<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
            </div>

            {{-- La première tuile occupe 2×2 ; avec 9 rayons la grille est complète. --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($filledCategories as $i => $cat)
                    <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}" class="group card !rounded-3xl overflow-hidden flex flex-col hover:shadow-lift hover:border-primary transition {{ $i === 0 ? 'col-span-2 row-span-2' : '' }}">
                        <span class="relative flex-1 block aspect-[4/3] m-2 rounded-2xl overflow-hidden">
                            <img src="{{ $cat->image_url }}" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                        </span>
                        <span class="flex items-center justify-between gap-2 px-4 py-3 {{ $i === 0 ? 'bg-night text-white md:px-6 md:py-5' : 'bg-surface-container-low' }}">
                            <span class="min-w-0">
                                <span class="block font-display font-bold leading-tight {{ $i === 0 ? 'text-2xl md:text-3xl' : 'text-sm md:text-base' }}">{{ $cat->localized_name }}</span>
                                <span class="block text-xs mt-0.5 {{ $i === 0 ? 'text-white/75' : 'text-on-surface-variant' }}">{{ __(':count produits', ['count' => $cat->products_count]) }}</span>
                            </span>
                            <span class="h-9 w-9 rounded-full hidden sm:flex items-center justify-center shrink-0 group-hover:bg-ember group-hover:text-white transition-colors {{ $i === 0 ? 'bg-white/15' : 'bg-white text-primary' }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">arrow_forward</span></span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 3. Nouveautés --}}
        <section class="mt-20">
            <div class="flex flex-wrap items-end justify-between gap-3 mb-8">
                <div>
                    <span class="eyebrow eyebrow-ember"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">star</span>{{ __('Nouveautés') }}</span>
                    <h2 class="section-title">{{ __('Fraîchement arrivés') }}</h2>
                </div>
                <a href="{{ route('catalog.index') }}" class="link-more">{{ __('Voir tout') }}<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-10">
                @foreach($newArrivals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    </div>

    {{-- 4. Comment ça marche --}}
    <section class="mt-20 bg-surface-container-low py-16">
        <div class="container-page">
            <span class="eyebrow"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">route</span>{{ __('Comment ça marche') }}</span>
            <h2 class="section-title mb-8">{{ __('Commander en quatre étapes') }}</h2>
            <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach([['search', 'Choisissez', 'Filtrez par essence, format ou budget.'], ['add_shopping_cart', 'Ajoutez au panier', 'Ajustez les quantités, avec ou sans compte.'], ['payments', 'Réglez', 'Sélectionnez le moyen de paiement qui vous convient.'], ['local_shipping', 'Suivez', 'Consultez l\'avancement avec votre numéro de commande.']] as $n => [$icon, $title, $text])
                    <li class="card p-6">
                        <div class="flex items-center justify-between">
                            <span class="h-12 w-12 rounded-2xl bg-primary-fixed text-primary flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined">{{ $icon }}</span></span>
                            <span class="font-display font-extrabold text-4xl text-surface-dim" aria-hidden="true">{{ $n + 1 }}</span>
                        </div>
                        <h3 class="font-bold text-lg mt-5">{{ __($title) }}</h3>
                        <p class="text-sm text-on-surface-variant mt-1.5 leading-6">{{ __($text) }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <div class="container-page">
        {{-- 5. Promotions --}}
        @if($promotions->isNotEmpty())
        <section class="mt-20">
            <span class="eyebrow eyebrow-ember"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">sell</span>{{ __('Bons plans') }}</span>
            <h2 class="section-title mb-8">{{ __('Promotions du moment') }}</h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                @foreach($promotions as $promo)
                    <a href="{{ route('catalog.show', $promo) }}" class="group card p-3 flex gap-4 sm:gap-5 items-center hover:shadow-lift transition-shadow">
                        <img src="{{ $promo->image_url }}" alt="" loading="lazy" class="w-28 h-28 sm:w-44 sm:h-44 rounded-xl object-cover shrink-0">
                        <div class="min-w-0">
                            <span class="badge bg-ember text-white">-{{ round(100 - ($promo->sale_price / $promo->price) * 100) }}%</span>
                            <h3 class="font-bold text-base sm:text-lg mt-2 line-clamp-2 group-hover:text-primary">{{ $promo->localized_name }}</h3>
                            <p class="mt-3 flex items-baseline gap-3 flex-wrap">
                                <span class="font-display font-bold text-2xl text-primary">{{ money($promo->sale_price) }}</span>
                                <span class="line-through text-outline">{{ money($promo->price) }}</span>
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- 6. Catégorie à la une --}}
        @if($featuredCategory && $featured->isNotEmpty())
        <section class="mt-20 rounded-3xl bg-night text-white overflow-hidden">
            <div class="grid lg:grid-cols-2">
                <div class="p-8 md:p-12 flex flex-col justify-center">
                    <span class="eyebrow !bg-white/10 !text-sun self-start">{{ __('À la une') }}</span>
                    <h2 class="font-display font-bold text-3xl md:text-4xl mt-4">{{ $featuredCategory->localized_name }}</h2>
                    <p class="text-white/75 mt-4 leading-7 max-w-md">{{ $featuredCategory->localized_description }}</p>
                    <a href="{{ route('catalog.index', ['category' => $featuredCategory->slug]) }}" class="btn-primary self-start mt-8">{{ __('Voir la gamme') }}<span aria-hidden="true" class="material-symbols-outlined text-[20px]">arrow_forward</span></a>
                </div>
                <div class="grid grid-cols-2 gap-3 p-3">
                    @foreach($featured->take(4) as $item)
                        <a href="{{ route('catalog.show', $item) }}" class="group relative rounded-2xl overflow-hidden aspect-square bg-white">
                            <img src="{{ $item->image_url }}" alt="{{ $item->localized_name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute left-2 bottom-2 badge bg-white text-on-surface shadow-card">{{ money($item->display_price) }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- 7. Conseils --}}
        <section class="mt-20">
            <span class="eyebrow"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">menu_book</span>{{ __('Conseils') }}</span>
            <h2 class="section-title">{{ __('Bien se chauffer au bois') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                @foreach([['buches-hetre.jpg', 'Choisir son bois', 'Préférez un bois sec, à moins de 20 % d\'humidité : il chauffe mieux et encrasse moins le conduit.'], ['granules-sac.png', 'Conserver ses granulés', 'Gardez les sacs fermés, au sec et sans contact direct avec le sol.'], ['range-buches-acier.png', 'Stocker ses bûches', 'Sous abri, surélevées et aérées : le bois reste sec jusqu\'à la flambée.']] as $ti => [$img, $t, $d])
                    <article class="group card overflow-hidden">
                        <div class="aspect-[16/10] overflow-hidden bg-surface-container">
                            <img src="{{ site_media('home_tip_'.($ti + 1).'_image')['src'] ?? media_url('products/'.$img) }}" alt="" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-5">
                            <h3 class="font-bold text-lg">{{ __($t) }}</h3>
                            <p class="text-sm text-on-surface-variant mt-1.5 leading-6">{{ __($d) }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- 8. Contact --}}
        <section class="mt-20 rounded-3xl bg-secondary-fixed p-8 md:p-14 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="max-w-xl">
                <h2 class="font-display font-bold text-3xl">{{ __('Une question avant de commander ?') }}</h2>
                <p class="text-on-surface-variant mt-3">{{ __('Essence, quantité, format : contactez-nous, nous vous aidons à choisir.') }}</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                @if($phone = site('phone'))<a href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}" class="btn-brand"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">call</span>{{ $phone }}</a>@endif
                @if($email = site('email'))<a href="mailto:{{ $email }}" class="btn-outline"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">mail</span>{{ __('Nous écrire') }}</a>@endif
            </div>
        </section>
    </div>
</x-storefront-layout>
