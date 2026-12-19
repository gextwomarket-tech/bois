<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['light' => false, 'compact' => false, 'subtitle' => null]));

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

foreach (array_filter((['light' => false, 'compact' => false, 'subtitle' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<span <?php echo e($attributes->merge(['class' => 'inline-flex items-center gap-2.5'])); ?>>
    <?php if($siteLogo = site_media('logo')): ?>
        <img src="<?php echo e($siteLogo['src']); ?>" alt="<?php echo e(config('app.name')); ?>" class="h-10 w-auto max-w-[170px] object-contain">
    <?php else: ?>
        <span class="relative h-10 w-10 rounded-[14px] bg-primary text-sun flex items-center justify-center shrink-0 shadow-card">
            <span aria-hidden="true" class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>
            <span class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full bg-ember ring-2 <?php echo e($light ? 'ring-night' : 'ring-white'); ?>"></span>
        </span>
        <span class="<?php echo e($compact ? 'hidden sm:flex' : 'flex'); ?> flex-col leading-none">
            <span class="font-display font-bold text-[19px] tracking-tight whitespace-nowrap <?php echo e($light ? 'text-white' : 'text-on-surface'); ?>">Chauffage <span class="<?php echo e($light ? 'text-sun' : 'text-primary'); ?>">Berger</span></span>
            <?php if($subtitle): ?><span class="text-[11px] font-semibold uppercase tracking-wider mt-1 <?php echo e($light ? 'text-white/70' : 'text-on-surface-variant'); ?>"><?php echo e($subtitle); ?></span><?php endif; ?>
        </span>
    <?php endif; ?>
</span>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/brand.blade.php ENDPATH**/ ?>