<?php if (isset($component)) { $__componentOriginal91fdd17964e43374ae18c674f95cdaa3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3 = $attributes; } ?>
<?php $component = App\View\Components\AdminLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> Commande #<?php echo e($order->order_number); ?> <?php $__env->endSlot(); ?>

    <a href="<?php echo e(route('admin.orders.index')); ?>" class="inline-flex items-center gap-1 text-sm text-on-surface-variant hover:text-primary transition-colors mb-4">
        <span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_back</span>
        Retour aux commandes
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 flex flex-col gap-6">
            <div class="card p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs text-on-surface-variant">Commande</span>
                        <h1 class="font-display font-bold text-xl text-on-surface">#<?php echo e($order->order_number); ?></h1>
                        <p class="text-xs text-on-surface-variant mt-0.5"><?php echo e($order->created_at->format('d/m/Y à H:i')); ?></p>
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

                <div class="border-t border-surface-container-highest/50 pt-space-md flex flex-col gap-3">
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-3">
                            <img src="<?php echo e($item->product->image_url ?? asset('images/placeholder-product.svg')); ?>" class="w-12 h-12 rounded-lg object-cover shrink-0">
                            <div class="flex-1 min-w-0">
                                <span class="text-sm text-on-surface block"><?php echo e($item->product_name); ?></span>
                                <span class="text-xs text-on-surface-variant">SKU <?php echo e($item->product_sku); ?> · <?php echo e($item->quantity); ?> × <?php echo e($order->money($item->price)); ?></span>
                            </div>
                            <span class="text-sm font-semibold text-on-surface shrink-0"><?php echo e($order->money($item->line_total)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="border-t border-surface-container-highest/50 pt-space-md flex flex-col gap-1.5 text-sm">
                    <div class="flex items-center justify-between text-on-surface-variant">
                        <span>Sous-total</span>
                        <span><?php echo e($order->money($order->subtotal)); ?></span>
                    </div>
                    <div class="flex items-center justify-between text-on-surface-variant">
                        <span>Livraison</span>
                        <span><?php echo e($order->shipping_cost > 0 ? $order->money($order->shipping_cost) : __('Gratuite')); ?></span>
                    </div>
                    <?php if($order->payment_fee > 0): ?>
                        <div class="flex items-center justify-between text-on-surface-variant">
                            <span>Frais de paiement</span>
                            <span><?php echo e($order->money($order->payment_fee)); ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="flex items-center justify-between text-on-surface-variant">
                        <span>Moyen de paiement</span>
                        <span><?php echo e($order->payment_method_label); ?></span>
                    </div>
                    <div class="flex items-center justify-between text-on-surface-variant">
                        <span>Devise</span>
                        <span><?php echo e($order->currency_code ?? 'EUR'); ?><?php if($order->exchange_rate && (float) $order->exchange_rate !== 1.0): ?> (1 € = <?php echo e(rtrim(rtrim(number_format($order->exchange_rate, 6, '.', ''), '0'), '.')); ?>)<?php endif; ?></span>
                    </div>
                    <div class="flex items-center justify-between font-semibold text-on-surface border-t border-surface-container-highest/50 pt-1.5">
                        <span>Total</span>
                        <span><?php echo e($order->money($order->total)); ?></span>
                    </div>
                </div>

                <?php if($order->notes): ?>
                    <div class="border-t border-surface-container-highest/50 pt-space-md">
                        <span class="text-xs uppercase tracking-wider text-outline font-semibold">Note client</span>
                        <p class="text-sm text-on-surface-variant mt-1"><?php echo e($order->notes); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <span class="text-xs uppercase tracking-wider text-outline font-semibold">Client</span>
                    <p class="text-sm text-on-surface mt-1"><?php echo e($order->customer_name); ?></p>
                    <p class="text-sm text-on-surface-variant"><?php echo e($order->customer_email); ?></p>
                    <?php if($order->customer_phone): ?>
                        <p class="text-sm text-on-surface-variant"><?php echo e($order->customer_phone); ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <span class="text-xs uppercase tracking-wider text-outline font-semibold">Livraison</span>
                    <p class="text-sm text-on-surface-variant mt-1"><?php echo e($order->shipping_address); ?><br><?php echo e($order->shipping_postal_code); ?> <?php echo e($order->shipping_city); ?></p>
                </div>
            </div>
        </div>

        <div class="card p-6 flex flex-col gap-4">
            <span class="font-semibold text-on-surface">Gestion de la commande</span>
            <form action="<?php echo e(route('admin.orders.update', $order)); ?>" method="POST" class="flex flex-col gap-4">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <div>
                    <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'status','value' => 'Statut de la commande']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'status','value' => 'Statut de la commande']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                    <select id="status" name="status" class="field !py-2.5 !text-sm">
                        <?php $__currentLoopData = \App\Models\Order::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>" <?php echo e($order->status === $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'payment_status','value' => 'Statut du paiement']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'payment_status','value' => 'Statut du paiement']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                    <select id="payment_status" name="payment_status" class="field !py-2.5 !text-sm">
                        <option value="pending" <?php echo e($order->payment_status === 'pending' ? 'selected' : ''); ?>>En attente</option>
                        <option value="paid" <?php echo e($order->payment_status === 'paid' ? 'selected' : ''); ?>>Payé</option>
                        <option value="failed" <?php echo e($order->payment_status === 'failed' ? 'selected' : ''); ?>>Échoué</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary btn-sm">
                    Mettre à jour
                </button>
            </form>

            <?php if($order->user): ?>
                <div class="border-t border-surface-container-highest/50 pt-space-md text-sm">
                    <span class="text-xs uppercase tracking-wider text-outline font-semibold">Compte client</span>
                    <p class="text-on-surface-variant mt-1"><?php echo e($order->user->name); ?> (<?php echo e($order->user->email); ?>)</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $attributes = $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $component = $__componentOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/orders/show.blade.php ENDPATH**/ ?>