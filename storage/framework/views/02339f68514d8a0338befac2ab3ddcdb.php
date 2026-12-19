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
    $steps = [
        'pending' => ['label' => 'Commande reçue', 'icon' => 'receipt_long'],
        'processing' => ['label' => 'En préparation', 'icon' => 'inventory_2'],
        'shipped' => ['label' => 'Expédiée', 'icon' => 'local_shipping'],
        'delivered' => ['label' => 'Livrée', 'icon' => 'home'],
    ];
    $order = array_keys($steps);
    $currentIndex = $status === 'cancelled' ? -1 : array_search($status, $order);
?>

<?php if($status === 'cancelled'): ?>
    <div class="flex items-center gap-space-sm p-space-md rounded-xl bg-error-container/30 text-error">
        <span aria-hidden="true" class="material-symbols-outlined">cancel</span>
        <span class="text-sm font-medium"><?php echo e(__('Cette commande a été annulée.')); ?></span>
    </div>
<?php else: ?>
    <div class="isolate flex items-start">
        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $isDone = array_search($key, $order) <= $currentIndex; ?>
            <div class="flex-1 flex flex-col items-center gap-1.5 relative">
                <?php if(!$loop->first): ?>
                    <div class="absolute right-1/2 top-[17px] w-full h-0.5 -z-10 <?php echo e($isDone ? 'bg-primary' : 'bg-surface-container-highest'); ?>"></div>
                <?php endif; ?>
                <div class="w-9 h-9 rounded-full flex items-center justify-center <?php echo e($isDone ? 'bg-primary text-white ring-4 ring-primary-fixed' : 'bg-surface-container-highest text-outline'); ?>">
                    <span aria-hidden="true" class="material-symbols-outlined text-[16px]"><?php echo e($step['icon']); ?></span>
                </div>
                <span class="text-[11px] text-center <?php echo e($isDone ? 'text-on-surface font-medium' : 'text-outline'); ?>"><?php echo e(__($step['label'])); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/order-timeline.blade.php ENDPATH**/ ?>