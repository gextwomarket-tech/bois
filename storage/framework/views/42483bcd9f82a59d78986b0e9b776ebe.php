<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status']));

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

foreach (array_filter((['status']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $styles = [
        'pending' => 'bg-sun/20 text-[#7a4d00]',
        'processing' => 'bg-secondary-fixed text-secondary',
        'shipped' => 'bg-sky-100 text-sky-800',
        'delivered' => 'bg-primary-fixed text-primary',
        'cancelled' => 'bg-error-container text-on-error-container',
    ];
    $labels = \App\Models\Order::STATUSES;
?>

<span <?php echo e($attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold ' . ($styles[$status] ?? $styles['pending'])])); ?>>
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    <?php echo e(__($labels[$status] ?? $status)); ?>

</span>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/order-status-badge.blade.php ENDPATH**/ ?>