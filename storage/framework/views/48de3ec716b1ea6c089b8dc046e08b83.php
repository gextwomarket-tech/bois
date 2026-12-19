<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['media', 'alt' => '', 'fetchpriority' => null]));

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

foreach (array_filter((['media', 'alt' => '', 'fetchpriority' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>


<?php if($media): ?>
    <?php if($media['kind'] === 'video'): ?>
        <video src="<?php echo e($media['src']); ?>" autoplay muted loop playsinline preload="metadata" aria-hidden="true" <?php echo e($attributes->merge(['class' => 'absolute inset-0 w-full h-full object-cover'])); ?>></video>
    <?php elseif($media['kind'] === 'embed'): ?>
        <div aria-hidden="true" <?php echo e($attributes->merge(['class' => 'absolute inset-0 overflow-hidden pointer-events-none'])); ?> style="container-type: size;">
            <iframe src="<?php echo e($media['src']); ?>" title="" tabindex="-1" loading="lazy" allow="autoplay; encrypted-media" referrerpolicy="strict-origin-when-cross-origin"
                style="position:absolute;left:50%;top:50%;border:0;width:max(100cqw,177.78cqh);height:max(100cqh,56.25cqw);transform:translate(-50%,-50%);"></iframe>
        </div>
    <?php else: ?>
        <img src="<?php echo e($media['src']); ?>" alt="<?php echo e($alt ?: $media['alt']); ?>" <?php if($fetchpriority): ?> fetchpriority="<?php echo e($fetchpriority); ?>" <?php endif; ?> <?php echo e($attributes->merge(['class' => 'absolute inset-0 w-full h-full object-cover'])); ?>>
    <?php endif; ?>
<?php endif; ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/site-media.blade.php ENDPATH**/ ?>