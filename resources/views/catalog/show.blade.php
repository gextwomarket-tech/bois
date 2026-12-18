<x-storefront-layout>
    <x-slot name="title">{{ $product->localized_name }} — {{ config('app.name') }}</x-slot>

    @php($gallery = $product->gallery_urls)
    {{-- La description est découpée en paragraphes ; un bloc « Titre\n• … » devient une liste. --}}
    @php($blocks = array_values(array_filter(array_map('trim', preg_split('/\R{2,}/u', (string) $product->localized_description)))))

    <div class="container-page py-6" x-data="{ current: 0, zoom: false, images: @js($gallery), step(d) { this.current = (this.current + d + this.images.length) % this.images.length } }"
        x-on:keydown.escape.window="zoom = false" x-on:keydown.arrow-right.window="zoom && step(1)" x-on:keydown.arrow-left.window="zoom && step(-1)">

        <nav aria-label="{{ __('Fil d\'ariane') }}" class="text-sm text-on-surface-variant mb-4">
            <ol class="flex items-center flex-wrap gap-1">
                <li><a class="hover:underline" href="{{ route('home') }}">{{ __('Accueil') }}</a></li>
                <li class="flex items-center"><span aria-hidden="true" class="material-symbols-outlined text-[16px] mx-0.5">chevron_right</span><a class="hover:underline" href="{{ route('catalog.index') }}">{{ __('Boutique') }}</a></li>
                @if($product->category)
                    <li class="flex items-center"><span aria-hidden="true" class="material-symbols-outlined text-[16px] mx-0.5">chevron_right</span><a class="hover:underline" href="{{ route('catalog.index', ['category' => $product->category->slug]) }}">{{ $product->category->localized_name }}</a></li>
                @endif
            </ol>
        </nav>

        <h1 class="page-title mb-3">{{ $product->localized_name }}</h1>
        <div class="flex flex-wrap items-center gap-2 mb-5">
            @if($product->stock_quantity > 0)
                <span class="badge-success"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ __('En stock') }}</span>
            @else
                <span class="badge-danger">{{ __('Rupture de stock') }}</span>
            @endif
            @if($product->is_on_sale)<span class="badge bg-ember text-white">{{ __('Promo') }}</span>@endif
            <span class="badge-neutral">{{ __('Réf.') }} {{ $product->sku }}</span>
        </div>

        {{-- Galerie : mosaïque sur grand écran, carrousel sur mobile --}}
        <section aria-label="{{ __('Galerie du produit') }}" class="relative mb-10">
            <div class="hidden md:grid gap-2 rounded-3xl overflow-hidden h-[460px] {{ count($gallery) >= 5 ? 'grid-cols-4 grid-rows-2' : (count($gallery) >= 3 ? 'grid-cols-3 grid-rows-2' : 'grid-cols-'.max(1, count($gallery))) }}">
                @foreach(array_slice($gallery, 0, count($gallery) >= 5 ? 5 : (count($gallery) >= 3 ? 3 : 2)) as $i => $url)
                    <button type="button" x-on:click="current = {{ $i }}; zoom = true" aria-label="{{ __('Agrandir la photo') }} {{ $i + 1 }}"
                        class="relative overflow-hidden bg-surface-container group {{ $i === 0 && count($gallery) >= 3 ? 'col-span-2 row-span-2' : '' }}">
                        <img src="{{ $url }}" alt="{{ $product->localized_name }} — {{ $i + 1 }}" class="absolute inset-0 w-full h-full object-cover group-hover:brightness-95 transition" @if($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                    </button>
                @endforeach
            </div>

            <div class="md:hidden relative rounded-3xl overflow-hidden bg-surface-container aspect-[4/3]">
                <img :src="images[current]" src="{{ $product->image_url }}" alt="{{ $product->localized_name }}" class="w-full h-full object-cover" x-on:click="zoom = true">
                @if(count($gallery) > 1)
                    <button type="button" x-on:click="step(-1)" class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/90 shadow-card flex items-center justify-center" aria-label="{{ __('Image précédente') }}"><span aria-hidden="true" class="material-symbols-outlined">chevron_left</span></button>
                    <button type="button" x-on:click="step(1)" class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/90 shadow-card flex items-center justify-center" aria-label="{{ __('Image suivante') }}"><span aria-hidden="true" class="material-symbols-outlined">chevron_right</span></button>
                    <div class="absolute bottom-3 right-3 bg-black/60 text-white text-xs font-semibold px-2.5 py-1 rounded-full" x-text="(current + 1) + ' / ' + images.length"></div>
                @endif
            </div>

            @if(count($gallery) > 1)
                <button type="button" x-on:click="current = 0; zoom = true" class="hidden md:inline-flex absolute bottom-4 right-4 btn-outline btn-sm shadow-pop">
                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">photo_library</span>{{ __('Voir les :count photos', ['count' => count($gallery)]) }}
                </button>
            @endif
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 mb-16">
            <div class="lg:col-span-7 min-w-0 order-2 lg:order-1">
                <h2 class="font-bold text-2xl mb-4">{{ __('Description du produit') }}</h2>

                @forelse($blocks as $block)
                    @php($lines = preg_split('/\R/u', $block))
                    @if(count($lines) > 1 && str_starts_with(trim($lines[1]), '•'))
                        <h3 class="font-bold text-lg mt-8 mb-3">{{ __($lines[0]) }}</h3>
                        <ul class="{{ $lines[0] === 'Caractéristiques' ? 'grid sm:grid-cols-2 gap-3' : 'flex flex-col gap-2.5' }}">
                            @foreach(array_slice($lines, 1) as $line)
                                @php($item = trim(ltrim(trim($line), '•')))
                                @if($lines[0] === 'Caractéristiques' && str_contains($item, ' : '))
                                    @php([$label, $value] = explode(' : ', $item, 2))
                                    <li class="rounded-2xl bg-surface-container-low px-4 py-3">
                                        <span class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant">{{ __($label) }}</span>
                                        <span class="block font-semibold mt-0.5">{{ $value }}</span>
                                    </li>
                                @else
                                    <li class="flex items-start gap-2.5 text-on-surface-variant"><span aria-hidden="true" class="material-symbols-outlined text-[20px] text-primary">check_circle</span><span>{{ $item }}</span></li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p class="text-base text-on-surface-variant leading-7 mt-3 whitespace-pre-line">{{ $block }}</p>
                    @endif
                @empty
                    <p class="text-on-surface-variant">{{ __('Aucune description disponible pour ce produit.') }}</p>
                @endforelse

                @if(preg_match('/^(CB|LBS)-/', $product->sku))
                    <p class="text-xs text-on-surface-variant mt-8">{{ __('Photos d\'illustration non contractuelles.') }}</p>
                @endif
            </div>

            {{-- Carte d'achat --}}
            <aside class="lg:col-span-5 order-1 lg:order-2">
                <div class="lg:sticky lg:top-44 card shadow-lift p-6" x-data="{ qty: 1, max: {{ max(1, min(20, $product->stock_quantity)) }} }">
                    <div class="flex items-baseline gap-3 flex-wrap">
                        <span class="font-display font-bold text-4xl text-primary">{{ money($product->display_price) }}</span>
                        @if($product->is_on_sale)<span class="text-lg text-outline line-through">{{ money($product->price) }}</span>@endif
                    </div>
                    @if($product->category)<p class="text-sm text-on-surface-variant mt-1 mb-5">{{ $product->category->localized_name }}</p>@endif

                    @if($product->stock_quantity > 0)
                        <div class="flex items-center justify-between rounded-2xl border border-outline-variant px-4 py-2 mb-4">
                            <label for="qty" class="text-sm font-bold">{{ __('Quantité') }}</label>
                            <div class="flex items-center gap-1">
                                <button type="button" x-on:click="qty = Math.max(1, qty - 1)" :disabled="qty <= 1" class="h-11 w-11 rounded-full hover:bg-surface-container flex items-center justify-center disabled:opacity-30" aria-label="{{ __('Diminuer la quantité') }}"><span aria-hidden="true" class="material-symbols-outlined">remove</span></button>
                                <input id="qty" type="number" min="1" :max="max" x-model.number="qty" x-on:change="qty = Math.min(max, Math.max(1, qty || 1))" class="w-14 border-0 p-0 text-center font-bold focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
                                <button type="button" x-on:click="qty = Math.min(max, qty + 1)" :disabled="qty >= max" class="h-11 w-11 rounded-full hover:bg-surface-container flex items-center justify-center disabled:opacity-30" aria-label="{{ __('Augmenter la quantité') }}"><span aria-hidden="true" class="material-symbols-outlined">add</span></button>
                            </div>
                        </div>
                        <button type="button" x-on:click="$store.cart.add({{ $product->id }}, qty)" :disabled="$store.cart.loading" class="btn-primary w-full !py-4 !text-base" data-add-to-cart>
                            <span aria-hidden="true" class="material-symbols-outlined">add_shopping_cart</span>{{ __('Ajouter au panier') }}
                        </button>
                        <a href="{{ route('cart.index') }}" class="btn-outline w-full mt-3">{{ __('Voir le panier complet') }}</a>
                    @else
                        <div class="rounded-2xl bg-surface-container p-4 text-center font-semibold">{{ __('Rupture de stock') }}</div>
                        <a href="{{ route('catalog.index', ['category' => $product->category?->slug]) }}" class="btn-brand w-full mt-3">{{ __('Voir des produits similaires') }}</a>
                    @endif

                    <ul class="mt-6 pt-5 border-t border-outline-variant flex flex-col gap-3 text-sm text-on-surface-variant">
                        <li class="flex items-center gap-3"><span aria-hidden="true" class="material-symbols-outlined text-primary">person</span>{{ __('Commande avec ou sans compte') }}</li>
                        <li class="flex items-center gap-3"><span aria-hidden="true" class="material-symbols-outlined text-primary">local_shipping</span>{{ __('Suivi de commande en ligne') }}</li>
                        @if($phone = site('phone'))<li class="flex items-center gap-3"><span aria-hidden="true" class="material-symbols-outlined text-primary">call</span><a class="font-semibold text-on-surface hover:underline" href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}">{{ $phone }}</a></li>@endif
                    </ul>
                </div>
            </aside>
        </div>

        @if($related->isNotEmpty())
            <section class="border-t border-outline-variant pt-12">
                <h2 class="section-title !mt-0 mb-8">{{ __('Produits complémentaires') }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-10">
                    @foreach($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Visionneuse --}}
        <div x-show="zoom" x-cloak x-transition.opacity class="fixed inset-0 z-[110] bg-night/95 flex flex-col" role="dialog" aria-modal="true" aria-label="{{ __('Galerie du produit') }}">
            <div class="flex items-center justify-between p-4 text-white">
                <span class="text-sm font-semibold" x-text="(current + 1) + ' / ' + images.length"></span>
                <button type="button" x-on:click="zoom = false" class="h-11 w-11 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center" aria-label="{{ __('Fermer') }}"><span aria-hidden="true" class="material-symbols-outlined">close</span></button>
            </div>
            <div class="relative flex-1 min-h-0 flex items-center justify-center px-4">
                <img :src="images[current]" alt="{{ $product->localized_name }}" class="max-h-full max-w-full object-contain rounded-2xl">
                <button type="button" x-show="images.length > 1" x-on:click="step(-1)" class="absolute left-3 h-12 w-12 rounded-full bg-white text-on-surface flex items-center justify-center" aria-label="{{ __('Image précédente') }}"><span aria-hidden="true" class="material-symbols-outlined">chevron_left</span></button>
                <button type="button" x-show="images.length > 1" x-on:click="step(1)" class="absolute right-3 h-12 w-12 rounded-full bg-white text-on-surface flex items-center justify-center" aria-label="{{ __('Image suivante') }}"><span aria-hidden="true" class="material-symbols-outlined">chevron_right</span></button>
            </div>
            <div class="flex gap-2 overflow-x-auto justify-start sm:justify-center p-4">
                @foreach($gallery as $i => $url)
                    <button type="button" x-on:click="current = {{ $i }}" :class="current === {{ $i }} ? 'ring-2 ring-sun' : 'opacity-60 hover:opacity-100'" class="shrink-0 w-20 h-16 rounded-xl overflow-hidden" aria-label="{{ __('Photo') }} {{ $i + 1 }}">
                        <img src="{{ $url }}" alt="" class="w-full h-full object-cover" loading="lazy">
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</x-storefront-layout>
