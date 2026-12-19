<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'subtitle' => null, 'eyebrow' => null, 'icon' => null, 'items' => []]));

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

foreach (array_filter((['title', 'subtitle' => null, 'eyebrow' => null, 'icon' => null, 'items' => []]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<section class="glow border-b border-outline-variant">
    <div class="container-page py-8 md:py-10">
        <nav aria-label="<?php echo e(__('Fil d\'ariane')); ?>" class="text-sm text-on-surface-variant mb-4">
            <ol class="flex items-center flex-wrap gap-1">
                <li><a class="hover:underline" href="<?php echo e(route('home')); ?>"><?php echo e(__('Accueil')); ?></a></li>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="flex items-center gap-1">
                        <span aria-hidden="true" class="material-symbols-outlined text-[16px]">chevron_right</span>
                        <?php if(! empty($item['url'])): ?><a class="hover:underline" href="<?php echo e($item['url']); ?>"><?php echo e($item['label']); ?></a>
                        <?php else: ?><span class="font-semibold text-on-surface" aria-current="page"><?php echo e($item['label']); ?></span><?php endif; ?>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
        </nav>
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div class="min-w-0">
                <?php if($eyebrow): ?>
                    <span class="eyebrow mb-3"><?php if($icon): ?><span aria-hidden="true" class="material-symbols-outlined text-[16px]"><?php echo e($icon); ?></span><?php endif; ?><?php echo e($eyebrow); ?></span>
                <?php endif; ?>
                <h1 class="page-title"><?php echo e($title); ?></h1>
                <?php if($subtitle): ?><p class="text-on-surface-variant mt-2 max-w-2xl" aria-live="polite"><?php echo e($subtitle); ?></p><?php endif; ?>
            </div>
            <?php if(trim($slot) !== ''): ?><div class="flex flex-wrap items-center gap-3"><?php echo e($slot); ?></div><?php endif; ?>
        </div>
    </div>
</section>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/page-hero.blade.php ENDPATH**/ ?>