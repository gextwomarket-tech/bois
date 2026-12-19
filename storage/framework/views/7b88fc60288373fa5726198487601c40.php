<?php if (isset($component)) { $__componentOriginalb1cfbe1e9d23a21913b92721c7c5480f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb1cfbe1e9d23a21913b92721c7c5480f = $attributes; } ?>
<?php $component = App\View\Components\CustomerLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('customer-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\CustomerLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> <?php echo e(__('Mes commandes')); ?> <?php $__env->endSlot(); ?>

    <h1 class="page-title mb-6"><?php echo e(__('Mes commandes')); ?></h1>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <?php $__currentLoopData = [['receipt_long', __('Total commandes'), $stats['total_orders'], 'bg-primary-fixed text-primary'], ['schedule', __('En cours'), $stats['in_progress'], 'bg-sun/20 text-[#7a4d00]'], ['payments', __('Total dépensé'), money($stats['total_spent']), 'bg-secondary-fixed text-secondary']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value, $tint]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card p-5 flex items-center gap-4">
                <span class="h-12 w-12 rounded-2xl flex items-center justify-center shrink-0 <?php echo e($tint); ?>"><span aria-hidden="true" class="material-symbols-outlined"><?php echo e($icon); ?></span></span>
                <div class="min-w-0">
                    <span class="text-xs font-semibold text-on-surface-variant"><?php echo e($label); ?></span>
                    <p class="font-display font-bold text-2xl"><?php echo e($value); ?></p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if($orders->isEmpty()): ?>
        <div class="card p-12 text-center flex flex-col items-center gap-3">
            <span aria-hidden="true" class="material-symbols-outlined text-5xl text-outline">shopping_bag</span>
            <p class="font-semibold"><?php echo e(__('Vous n\'avez pas encore passé de commande.')); ?></p>
            <a href="<?php echo e(route('catalog.index')); ?>" class="btn-primary mt-2"><?php echo e(__('Découvrir le catalogue')); ?></a>
        </div>
    <?php else: ?>
        <div class="flex flex-col gap-3">
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('customer.order.show', $order)); ?>" class="card flex flex-wrap items-center justify-between gap-3 p-5 hover:border-primary hover:shadow-pop transition">
                    <div>
                        <span class="font-bold">#<?php echo e($order->order_number); ?></span>
                        <p class="text-sm text-on-surface-variant mt-0.5"><?php echo e($order->created_at->isoFormat('L LT')); ?> · <?php echo e(__(':count article(s)', ['count' => $order->items_count])); ?></p>
                    </div>
                    <div class="flex items-center gap-3 sm:gap-5">
                        <?php if (isset($component)) { $__componentOriginalf1c27fc0f5533a4a12499a75bd1c2dc5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf1c27fc0f5533a4a12499a75bd1c2dc5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.order-status-badge','data' => ['status' => $order->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('order-status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf1c27fc0f5533a4a12499a75bd1c2dc5)): ?>
<?php $attributes = $__attributesOriginalf1c27fc0f5533a4a12499a75bd1c2dc5; ?>
<?php unset($__attributesOriginalf1c27fc0f5533a4a12499a75bd1c2dc5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf1c27fc0f5533a4a12499a75bd1c2dc5)): ?>
<?php $component = $__componentOriginalf1c27fc0f5533a4a12499a75bd1c2dc5; ?>
<?php unset($__componentOriginalf1c27fc0f5533a4a12499a75bd1c2dc5); ?>
<?php endif; ?>
                        <span class="font-display font-bold text-lg"><?php echo e($order->money($order->total)); ?></span>
                        <span aria-hidden="true" class="material-symbols-outlined text-outline">chevron_right</span>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-6">
            <?php echo e($orders->links()); ?>

        </div>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb1cfbe1e9d23a21913b92721c7c5480f)): ?>
<?php $attributes = $__attributesOriginalb1cfbe1e9d23a21913b92721c7c5480f; ?>
<?php unset($__attributesOriginalb1cfbe1e9d23a21913b92721c7c5480f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb1cfbe1e9d23a21913b92721c7c5480f)): ?>
<?php $component = $__componentOriginalb1cfbe1e9d23a21913b92721c7c5480f; ?>
<?php unset($__componentOriginalb1cfbe1e9d23a21913b92721c7c5480f); ?>
<?php endif; ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/customer/dashboard.blade.php ENDPATH**/ ?>