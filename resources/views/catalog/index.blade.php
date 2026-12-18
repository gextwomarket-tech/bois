<x-storefront-layout>
    <x-slot name="title">{{ __('Boutique') }} — {{ config('app.name') }}</x-slot>

    @php($activeCount = collect(['category', 'min_price', 'max_price', 'in_stock'])->filter(fn ($k) => request()->filled($k))->count())
    @php($activeCategory = $categories->firstWhere('slug', request('category')))

    <div x-data="{ filters: false }" x-on:keydown.escape.window="filters = false">

        <x-page-hero :title="$activeCategory?->localized_name ?? __('Boutique')"
            :subtitle="__(':count produit(s) trouvé(s)', ['count' => $products->total()]).(request('q') ? ' — « '.request('q').' »' : '')"
            :eyebrow="__('Catalogue')" icon="storefront"
            :items="$activeCategory ? [['label' => __('Boutique'), 'url' => route('catalog.index')], ['label' => $activeCategory->localized_name]] : [['label' => __('Boutique')]]">
            <button type="button" x-on:click="filters = true" class="btn-outline btn-sm">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">tune</span> {{ __('Filtres') }}
                @if($activeCount)<span class="h-5 w-5 rounded-full bg-primary text-white text-xs flex items-center justify-center">{{ $activeCount }}</span>@endif
            </button>
            <form action="{{ route('catalog.index') }}" method="GET" class="flex items-center">
                @foreach(request()->except(['sort', 'page']) as $key => $value)
                    @if(is_scalar($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
                @endforeach
                <label class="sr-only" for="sort">{{ __('Trier par :') }}</label>
                <select name="sort" id="sort" onchange="this.form.submit()" class="rounded-full border border-outline-variant bg-white min-h-[40px] py-2 pl-4 pr-9 text-[13px] font-bold focus:ring-4 focus:ring-primary/10 focus:border-primary cursor-pointer">
                    <option value="" @selected(! request('sort'))>{{ __('Plus récents') }}</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>{{ __('Prix : Croissant') }}</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>{{ __('Prix : Décroissant') }}</option>
                    <option value="name" @selected(request('sort') === 'name')>{{ __('Nom (A-Z)') }}</option>
                </select>
            </form>
        </x-page-hero>

        <div class="container-page py-8">
        @if(request()->anyFilled(['q', 'category', 'min_price', 'max_price', 'in_stock']))
            <div class="flex flex-wrap items-center gap-2 mb-6">
                @foreach(['q' => null, 'category' => $activeCategory?->localized_name, 'min_price' => request('min_price') ? 'Min '.request('min_price').' '.current_currency()->symbol : null, 'max_price' => request('max_price') ? 'Max '.request('max_price').' '.current_currency()->symbol : null, 'in_stock' => request('in_stock') ? __('En stock uniquement') : null] as $key => $label)
                    @if(request()->filled($key))
                        <a href="{{ route('catalog.index', request()->except([$key, 'page'])) }}" class="chip chip-active" aria-label="{{ __('Retirer') }}">
                            {{ $label ?? request($key) }} <span aria-hidden="true" class="material-symbols-outlined text-[16px]">close</span>
                        </a>
                    @endif
                @endforeach
                <a href="{{ route('catalog.index') }}" class="text-sm font-semibold underline underline-offset-4 ml-1">{{ __('Réinitialiser') }}</a>
            </div>
        @endif

        @if($products->isEmpty())
            <div class="card p-12 text-center">
                <span aria-hidden="true" class="material-symbols-outlined text-5xl text-outline">search_off</span>
                <p class="text-lg font-semibold mt-2">{{ __('Aucun produit ne correspond à ces filtres.') }}</p>
                <a href="{{ route('catalog.index') }}" class="btn-brand mt-5">{{ __('Réinitialiser') }}</a>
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

        {{-- Filtres (modale) --}}
        <div x-show="filters" x-cloak class="fixed inset-0 z-[90] flex items-end sm:items-center justify-center p-0 sm:p-6" role="dialog" aria-modal="true" aria-label="{{ __('Filtres') }}">
            <div class="absolute inset-0 bg-black/50" x-on:click="filters = false" x-transition.opacity></div>
            <form action="{{ route('catalog.index') }}" method="GET"
                x-show="filters" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                class="relative bg-white w-full sm:max-w-lg rounded-t-2xl sm:rounded-2xl shadow-pop max-h-[90vh] flex flex-col">
                @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif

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
                            <div class="flex-1"><label for="min_price" class="text-xs text-on-surface-variant">{{ __('Min') }}</label><input class="field" id="min_price" type="number" inputmode="decimal" name="min_price" value="{{ request('min_price') }}" min="0" placeholder="0"></div>
                            <span class="pt-5 text-outline">—</span>
                            <div class="flex-1"><label for="max_price" class="text-xs text-on-surface-variant">{{ __('Max') }}</label><input class="field" id="max_price" type="number" inputmode="decimal" name="max_price" value="{{ request('max_price') }}" min="0" placeholder="∞"></div>
                        </div>
                    </fieldset>

                    <label class="flex items-center justify-between gap-4 cursor-pointer">
                        <span class="font-semibold">{{ __('En stock uniquement') }}</span>
                        <input type="checkbox" name="in_stock" value="1" @checked(request('in_stock')) class="h-6 w-6 rounded-md border-outline text-primary focus:ring-primary">
                    </label>
                </div>

                <div class="flex items-center justify-between px-6 py-4 border-t border-outline-variant/70">
                    <a href="{{ route('catalog.index', request()->only('q')) }}" class="text-sm font-semibold underline underline-offset-4">{{ __('Réinitialiser') }}</a>
                    <button type="submit" class="btn-brand">{{ __('Appliquer') }}</button>
                </div>
            </form>
        </div>
        </div>
    </div>
</x-storefront-layout>
