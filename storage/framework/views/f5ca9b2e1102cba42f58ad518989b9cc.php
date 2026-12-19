<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['product']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['product']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<article class="group relative flex flex-col">
    <div class="relative aspect-[4/3] w-full rounded-2xl bg-surface-container overflow-hidden ring-1 ring-outline-variant group-hover:shadow-lift transition-shadow duration-300">
        <a href="<?php echo e(route('catalog.show', $product)); ?>" class="block h-full w-full" tabindex="-1" aria-hidden="true">
            <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->localized_name); ?>" loading="lazy" width="640" height="480"
                class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500 ease-out">
        </a>

        <div class="absolute top-3 left-3 flex flex-col items-start gap-1.5 pointer-events-none">
            <?php if($product->is_on_sale): ?>
                <span class="badge bg-ember text-white shadow-card">-<?php echo e(round(100 - ($product->sale_price / $product->price) * 100)); ?>%</span>
            <?php endif; ?>
            <?php if($product->stock_quantity > 0 && $product->stock_quantity <= $product->low_stock_threshold): ?>
                <span class="badge bg-white text-on-surface shadow-card"><?php echo e(__('Dernières pièces')); ?></span>
            <?php endif; ?>
        </div>

        <?php if($product->stock_quantity > 0): ?>
            <button type="button" x-data x-on:click="$store.cart.add(<?php echo e($product->id); ?>)" :disabled="$store.cart.loading"
                aria-label="<?php echo e(__('Ajouter au panier')); ?> : <?php echo e($product->localized_name); ?>"
                class="absolute bottom-3 right-3 h-11 w-11 rounded-full bg-white text-primary shadow-pop flex items-center justify-center hover:bg-primary hover:text-white transition active:scale-90 disabled:opacity-60">
                <span aria-hidden="true" class="material-symbols-outlined">add_shopping_cart</span>
            </button>
        <?php else: ?>
            <span class="absolute inset-0 bg-white/70 flex items-center justify-center pointer-events-none"><span class="badge-neutral !text-sm !px-4 !py-2"><?php echo e(__('Rupture de stock')); ?></span></span>
        <?php endif; ?>
    </div>

    <div class="pt-3 flex flex-col gap-1 flex-1">
        <?php if($product->category): ?>
            <span class="text-xs font-bold uppercase tracking-wider text-primary"><?php echo e($product->category->localized_name); ?></span>
        <?php endif; ?>
        <a href="<?php echo e(route('catalog.show', $product)); ?>" class="font-semibold text-[15px] text-on-surface leading-snug line-clamp-2 min-h-[42px] hover:text-primary"><?php echo e($product->localized_name); ?></a>
        <div class="mt-auto pt-1 flex items-baseline justify-between gap-2">
            <p class="flex items-baseline gap-2">
                <span class="font-display font-bold text-lg text-on-surface"><?php echo e(money($product->display_price)); ?></span>
                <?php if($product->is_on_sale): ?><span class="text-sm text-outline line-through"><?php echo e(money($product->price)); ?></span><?php endif; ?>
            </p>
            <?php if($product->stock_quantity > 0): ?>
                <span class="flex items-center gap-1.5 text-xs font-medium text-on-surface-variant shrink-0"><span class="h-2 w-2 rounded-full bg-green-600"></span><?php echo e(__('En stock')); ?></span>
            <?php endif; ?>
        </div>
    </div>
</article>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/product-card.blade.php ENDPATH**/ ?>