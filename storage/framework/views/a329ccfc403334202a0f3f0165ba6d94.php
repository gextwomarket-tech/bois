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
     <?php $__env->slot('title', null, []); ?> Tableau de bord <?php $__env->endSlot(); ?>

    <div class="flex flex-col gap-6">
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <?php $__currentLoopData = [
                ['inventory_2', 'Produits actifs', $activeProducts, $totalProducts.' produits au total', 'bg-primary-fixed text-primary', route('admin.products.index')],
                ['payments', 'Valeur du stock', money_base($stockValue), 'Prix × quantité en stock', 'bg-secondary-fixed text-secondary', route('admin.stock.index')],
                ['warning', 'Alertes de stock', $lowStockCount, 'Sous le seuil d\'alerte', 'bg-error-container text-on-error-container', route('admin.products.index', ['stock' => 'low'])],
                ['receipt_long', 'Commandes en cours', $pendingOrders, 'CA payé aujourd\'hui : '.money_base($revenueToday), 'bg-sun/20 text-[#7a4d00]', route('admin.orders.index')],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value, $hint, $tint, $url]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($url); ?>" class="card p-5 hover:border-primary hover:shadow-pop transition">
                    <span class="flex items-center justify-between gap-3">
                        <span class="text-sm font-semibold text-on-surface-variant"><?php echo e($label); ?></span>
                        <span class="h-11 w-11 rounded-2xl flex items-center justify-center shrink-0 <?php echo e($tint); ?>"><span aria-hidden="true" class="material-symbols-outlined"><?php echo e($icon); ?></span></span>
                    </span>
                    <span class="block font-display font-bold text-3xl mt-3 break-words"><?php echo e($value); ?></span>
                    <span class="block text-xs text-on-surface-variant mt-1"><?php echo e($hint); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-6 card p-6 flex flex-col gap-4">
                <h2 class="font-bold text-lg">Alertes de stock faible</h2>
                <div class="flex flex-col gap-3">
                    <?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between p-space-sm bg-surface-container rounded-xl">
                            <div class="flex flex-col min-w-0">
                                <span class="text-sm text-on-surface truncate"><?php echo e($p->name); ?></span>
                                <span class="text-xs text-on-surface-variant">SKU <?php echo e($p->sku); ?></span>
                            </div>
                            <span class="text-error font-semibold text-sm shrink-0"><?php echo e($p->stock_quantity); ?> / <?php echo e($p->low_stock_threshold); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-on-surface-variant">Aucune alerte, tout va bien.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="lg:col-span-6 card p-6 flex flex-col gap-4">
                <h2 class="font-bold text-lg">Activité récente</h2>
                <div class="flex flex-col gap-3">
                    <?php $__empty_1 = true; $__currentLoopData = $recentActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-start gap-3 p-space-sm bg-surface-container rounded-xl">
                            <div class="w-7 h-7 rounded-full bg-primary/20 text-primary flex items-center justify-center shrink-0 mt-0.5">
                                <span aria-hidden="true" class="material-symbols-outlined text-[16px]">history</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-on-surface leading-snug"><?php echo e($log->description); ?></p>
                                <p class="text-xs text-on-surface-variant mt-0.5"><?php echo e($log->user->name ?? 'Système'); ?> · <?php echo e($log->created_at->format('d/m/Y H:i')); ?></p>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-on-surface-variant">Aucune activité récente.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="card p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-lg">Dernières commandes</h2>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="text-sm text-primary hover:underline flex items-center gap-1">Voir tout <span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
            </div>
            <div class="overflow-x-auto rounded-xl">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Commande</th>
                            <th>Client</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="text-primary hover:underline font-medium">#<?php echo e($order->order_number); ?></a></td>
                                <td class="text-on-surface-variant"><?php echo e($order->customer_name); ?></td>
                                <td class="text-on-surface font-semibold"><?php echo e(money_base($order->total)); ?></td>
                                <td><?php if (isset($component)) { $__componentOriginalf1c27fc0f5533a4a12499a75bd1c2dc5 = $component; } ?>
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
<?php endif; ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td class="text-on-surface-variant" colspan="4">Aucune commande pour le moment.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>