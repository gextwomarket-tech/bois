@props(['product'])

<article class="group relative flex flex-col">
    <div class="relative aspect-[4/3] w-full rounded-2xl bg-surface-container overflow-hidden ring-1 ring-outline-variant group-hover:shadow-lift transition-shadow duration-300">
        <a href="{{ route('catalog.show', $product) }}" class="block h-full w-full" tabindex="-1" aria-hidden="true">
            <img src="{{ $product->image_url }}" alt="{{ $product->localized_name }}" loading="lazy" width="640" height="480"
                class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500 ease-out">
        </a>

        <div class="absolute top-3 left-3 flex flex-col items-start gap-1.5 pointer-events-none">
            @if($product->is_on_sale)
                <span class="badge bg-ember text-white shadow-card">-{{ round(100 - ($product->sale_price / $product->price) * 100) }}%</span>
            @endif
            @if($product->stock_quantity > 0 && $product->stock_quantity <= $product->low_stock_threshold)
                <span class="badge bg-white text-on-surface shadow-card">{{ __('Dernières pièces') }}</span>
            @endif
        </div>

        @if($product->stock_quantity > 0)
            <button type="button" x-data x-on:click="$store.cart.add({{ $product->id }})" :disabled="$store.cart.loading"
                aria-label="{{ __('Ajouter au panier') }} : {{ $product->localized_name }}"
                class="absolute bottom-3 right-3 h-11 w-11 rounded-full bg-white text-primary shadow-pop flex items-center justify-center hover:bg-primary hover:text-white transition active:scale-90 disabled:opacity-60">
                <span aria-hidden="true" class="material-symbols-outlined">add_shopping_cart</span>
            </button>
        @else
            <span class="absolute inset-0 bg-white/70 flex items-center justify-center pointer-events-none"><span class="badge-neutral !text-sm !px-4 !py-2">{{ __('Rupture de stock') }}</span></span>
        @endif
    </div>

    <div class="pt-3 flex flex-col gap-1 flex-1">
        @if($product->category)
            <span class="text-xs font-bold uppercase tracking-wider text-primary">{{ $product->category->localized_name }}</span>
        @endif
        <a href="{{ route('catalog.show', $product) }}" class="font-semibold text-[15px] text-on-surface leading-snug line-clamp-2 min-h-[42px] hover:text-primary">{{ $product->localized_name }}</a>
        <div class="mt-auto pt-1 flex items-baseline justify-between gap-2">
            <p class="flex items-baseline gap-2">
                <span class="font-display font-bold text-lg text-on-surface">{{ money($product->display_price) }}</span>
                @if($product->is_on_sale)<span class="text-sm text-outline line-through">{{ money($product->price) }}</span>@endif
            </p>
            @if($product->stock_quantity > 0)
                <span class="flex items-center gap-1.5 text-xs font-medium text-on-surface-variant shrink-0"><span class="h-2 w-2 rounded-full bg-green-600"></span>{{ __('En stock') }}</span>
            @endif
        </div>
    </div>
</article>
