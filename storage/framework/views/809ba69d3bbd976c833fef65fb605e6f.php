<?php if (isset($component)) { $__componentOriginal2f1a0b43b0f4913ab52eb9d7d7a32462 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2f1a0b43b0f4913ab52eb9d7d7a32462 = $attributes; } ?>
<?php $component = App\View\Components\StorefrontLayout::resolve(['minimalHeader' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('storefront-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\StorefrontLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> <?php echo e(__('Commande confirmée')); ?> — <?php echo e(config('app.name')); ?> <?php $__env->endSlot(); ?>

    <?php ($failed = $order->payment_status === 'failed'); ?>
    <?php ($awaitingGateway = ($method?->driver ?? $order->payment_method) === 'fedapay' && $order->payment_status !== 'paid'); ?>

    <?php if (isset($component)) { $__componentOriginal40f4ae6e2bf7a0af259c6c83b1c4b783 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal40f4ae6e2bf7a0af259c6c83b1c4b783 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.prototype-watermark','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('prototype-watermark'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal40f4ae6e2bf7a0af259c6c83b1c4b783)): ?>
<?php $attributes = $__attributesOriginal40f4ae6e2bf7a0af259c6c83b1c4b783; ?>
<?php unset($__attributesOriginal40f4ae6e2bf7a0af259c6c83b1c4b783); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal40f4ae6e2bf7a0af259c6c83b1c4b783)): ?>
<?php $component = $__componentOriginal40f4ae6e2bf7a0af259c6c83b1c4b783; ?>
<?php unset($__componentOriginal40f4ae6e2bf7a0af259c6c83b1c4b783); ?>
<?php endif; ?>

    <div class="glow">
    <div class="max-w-2xl mx-auto px-margin-mobile md:px-0 py-12">
        <?php if (isset($component)) { $__componentOriginal6f03f839ec48aee6874b45a6d24e1465 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6f03f839ec48aee6874b45a6d24e1465 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.prototype-notice','data' => ['class' => 'mb-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('prototype-notice'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-8']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6f03f839ec48aee6874b45a6d24e1465)): ?>
<?php $attributes = $__attributesOriginal6f03f839ec48aee6874b45a6d24e1465; ?>
<?php unset($__attributesOriginal6f03f839ec48aee6874b45a6d24e1465); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6f03f839ec48aee6874b45a6d24e1465)): ?>
<?php $component = $__componentOriginal6f03f839ec48aee6874b45a6d24e1465; ?>
<?php unset($__componentOriginal6f03f839ec48aee6874b45a6d24e1465); ?>
<?php endif; ?>
        <div class="flex flex-col items-center text-center gap-3 mb-8">
            <div class="h-20 w-20 rounded-full shadow-pop flex items-center justify-center <?php echo e($failed ? 'bg-error-container text-error' : 'bg-primary text-sun'); ?>">
                <span aria-hidden="true" class="material-symbols-outlined text-[36px]" style="font-variation-settings: 'FILL' 1;"><?php echo e($failed ? 'error' : 'check_circle'); ?></span>
            </div>
            <h1 class="page-title"><?php echo e($failed ? __('Paiement non abouti') : __('Merci, votre commande est confirmée !')); ?></h1>
            <p class="text-on-surface-variant max-w-md">
                <?php if($failed): ?>
                    <?php echo e(__('Le paiement n\'a pas abouti. Votre commande est conservée, vous pouvez réessayer.')); ?>

                <?php else: ?>
                    <?php echo e(__('Commande')); ?> <span class="text-on-surface font-semibold">#<?php echo e($order->order_number); ?></span> —
                    <?php echo e(__('un récapitulatif a été enregistré, vous pouvez suivre son statut à tout moment.')); ?>

                <?php endif; ?>
            </p>
        </div>

        <div class="card shadow-lift divide-y divide-outline-variant">
            <div class="p-6 flex flex-col gap-3">
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-on-surface-variant"><?php echo e($item->quantity); ?>× <?php echo e($item->product_name); ?></span>
                        <span class="font-medium"><?php echo e($order->money($item->line_total)); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="pt-3 border-t border-outline-variant/70 flex flex-col gap-1.5 text-sm text-on-surface-variant">
                    <div class="flex items-center justify-between"><span><?php echo e(__('Livraison')); ?></span><span><?php echo e($order->shipping_cost > 0 ? $order->money($order->shipping_cost) : __('Gratuite')); ?></span></div>
                    <?php if($order->payment_fee > 0): ?>
                        <div class="flex items-center justify-between"><span><?php echo e(__('Frais de paiement')); ?></span><span><?php echo e($order->money($order->payment_fee)); ?></span></div>
                    <?php endif; ?>
                </div>
                <div class="pt-3 border-t border-outline-variant/70 flex items-center justify-between font-bold text-lg">
                    <span><?php echo e(__('Total')); ?> (<?php echo e($order->currency_code); ?>)</span>
                    <span><?php echo e($order->money($order->total)); ?></span>
                </div>
            </div>

            <dl class="p-6 text-sm flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <dt class="text-on-surface-variant"><?php echo e(__('Moyen de paiement')); ?></dt>
                    <dd class="font-semibold"><?php echo e($order->payment_method_label); ?><?php if($order->card_last4): ?> · <?php echo e(strtoupper($order->card_brand)); ?> •••• <?php echo e($order->card_last4); ?><?php endif; ?></dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="text-on-surface-variant"><?php echo e(__('Statut du paiement')); ?></dt>
                    <dd class="font-semibold flex items-center gap-1.5 <?php echo e($order->payment_status === 'paid' ? 'text-green-700' : ($failed ? 'text-error' : 'text-secondary')); ?>">
                        <span class="h-2 w-2 rounded-full bg-current"></span>
                        <?php echo e($order->payment_status === 'paid' ? __('Payé') : ($failed ? __('Échoué') : __('En attente'))); ?>

                    </dd>
                </div>
            </dl>

            <?php if($method && $method->localized_instructions && $order->payment_status !== 'paid'): ?>
                <div class="p-6 text-sm bg-secondary-fixed/40 rounded-b-2xl">
                    <p class="font-semibold mb-1 flex items-center gap-2"><span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary">info</span><?php echo e(__('Instructions de paiement')); ?></p>
                    <p class="text-on-surface-variant whitespace-pre-line"><?php echo e($method->localized_instructions); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-8">
            <?php if($awaitingGateway): ?>
                <a href="<?php echo e(route('payment.fedapay.start', $order)); ?>" class="btn-primary">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px]">lock</span><?php echo e($failed ? __('Réessayer le paiement') : __('Payer en toute sécurité')); ?>

                </a>
            <?php endif; ?>
            <a href="<?php echo e(route('tracking.index')); ?>?order_number=<?php echo e($order->order_number); ?>&customer_email=<?php echo e(urlencode($order->customer_email)); ?>" class="<?php echo e($awaitingGateway ? 'btn-outline' : 'btn-primary'); ?>">
                <?php echo e(__('Suivre ma commande')); ?>

            </a>
            <a href="<?php echo e(route('catalog.index')); ?>" class="btn-ghost"><?php echo e(__('Continuer mes achats')); ?></a>
        </div>
    </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2f1a0b43b0f4913ab52eb9d7d7a32462)): ?>
<?php $attributes = $__attributesOriginal2f1a0b43b0f4913ab52eb9d7d7a32462; ?>
<?php unset($__attributesOriginal2f1a0b43b0f4913ab52eb9d7d7a32462); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2f1a0b43b0f4913ab52eb9d7d7a32462)): ?>
<?php $component = $__componentOriginal2f1a0b43b0f4913ab52eb9d7d7a32462; ?>
<?php unset($__componentOriginal2f1a0b43b0f4913ab52eb9d7d7a32462); ?>
<?php endif; ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/checkout/confirmation.blade.php ENDPATH**/ ?>