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
     <?php $__env->slot('title', null, []); ?> <?php echo e(__('Commande')); ?> #<?php echo e($order->order_number); ?> <?php $__env->endSlot(); ?>

    <a href="<?php echo e(route('customer.dashboard')); ?>" class="link-more mb-3">
        <span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_back</span>
        <?php echo e(__('Retour à mes commandes')); ?>

    </a>

    <div class="card p-5 sm:p-8 flex flex-col gap-6">
        <div class="flex items-center justify-between flex-wrap gap-2">
            <div>
                <span class="text-xs text-on-surface-variant"><?php echo e(__('Commande')); ?></span>
                <h1 class="page-title break-all">#<?php echo e($order->order_number); ?></h1>
                <p class="text-xs text-on-surface-variant mt-0.5"><?php echo e(__('Passée le :date', ['date' => $order->created_at->isoFormat('L LT')])); ?></p>
            </div>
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
        </div>

        <?php if (isset($component)) { $__componentOriginal1559e45aa3b06c08378a24b14c08207e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1559e45aa3b06c08378a24b14c08207e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.order-timeline','data' => ['status' => $order->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('order-timeline'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1559e45aa3b06c08378a24b14c08207e)): ?>
<?php $attributes = $__attributesOriginal1559e45aa3b06c08378a24b14c08207e; ?>
<?php unset($__attributesOriginal1559e45aa3b06c08378a24b14c08207e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1559e45aa3b06c08378a24b14c08207e)): ?>
<?php $component = $__componentOriginal1559e45aa3b06c08378a24b14c08207e; ?>
<?php unset($__componentOriginal1559e45aa3b06c08378a24b14c08207e); ?>
<?php endif; ?>

        <div class="border-t border-outline-variant pt-5">
            <h2 class="font-semibold text-sm text-on-surface mb-3"><?php echo e(__('Articles')); ?></h2>
            <div class="flex flex-col gap-2">
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-on-surface-variant"><?php echo e($item->quantity); ?>× <?php echo e($item->product_name); ?></span>
                        <span class="text-on-surface"><?php echo e($order->money($item->line_total)); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="border-t border-outline-variant pt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <h2 class="font-semibold text-on-surface mb-1"><?php echo e(__('Livraison')); ?></h2>
                <p class="text-on-surface-variant"><?php echo e($order->shipping_address); ?><br><?php echo e($order->shipping_postal_code); ?> <?php echo e($order->shipping_city); ?></p>
            </div>
            <div>
                <h2 class="font-semibold text-on-surface mb-1"><?php echo e(__('Paiement')); ?></h2>
                <p class="text-on-surface-variant">
                    <?php echo e($order->payment_method_label); ?><?php if($order->card_last4): ?> · <?php echo e(strtoupper($order->card_brand)); ?> •••• <?php echo e($order->card_last4); ?><?php endif; ?><br>
                    <?php echo e(__('Statut du paiement')); ?> : <?php echo e($order->payment_status === 'paid' ? __('Payé') : ($order->payment_status === 'failed' ? __('Échoué') : __('En attente'))); ?>

                </p>
                <?php if($order->payment_status !== 'paid' && $order->payment_method === 'fedapay' && $order->status !== 'cancelled'): ?>
                    <a href="<?php echo e(route('payment.fedapay.start', $order)); ?>" class="btn-primary mt-3 !py-2.5"><?php echo e($order->payment_status === 'failed' ? __('Réessayer le paiement') : __('Payer en toute sécurité')); ?></a>
                <?php endif; ?>
            </div>
        </div>

        <div class="border-t border-outline-variant pt-5 flex flex-col gap-1.5 text-sm">
            <div class="flex items-center justify-between text-on-surface-variant">
                <span><?php echo e(__('Sous-total')); ?></span>
                <span><?php echo e($order->money($order->subtotal)); ?></span>
            </div>
            <div class="flex items-center justify-between text-on-surface-variant">
                <span><?php echo e(__('Livraison')); ?></span>
                <span><?php echo e($order->shipping_cost > 0 ? $order->money($order->shipping_cost) : __('Gratuite')); ?></span>
            </div>
            <?php if($order->payment_fee > 0): ?>
            <div class="flex items-center justify-between text-on-surface-variant"><span><?php echo e(__('Frais de paiement')); ?></span><span><?php echo e($order->money($order->payment_fee)); ?></span></div>
            <?php endif; ?>
            <div class="flex items-center justify-between font-semibold text-on-surface border-t border-outline-variant pt-1.5">
                <span><?php echo e(__('Total')); ?></span>
                <span><?php echo e($order->money($order->total)); ?></span>
            </div>
        </div>
    </div>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/customer/order.blade.php ENDPATH**/ ?>