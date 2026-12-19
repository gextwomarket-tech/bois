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
     <?php $__env->slot('title', null, []); ?> Commandes <?php $__env->endSlot(); ?>

    <div class="flex flex-col gap-4">
        <div>
            <span class="font-display font-bold text-2xl text-on-surface">Commandes clients</span>
            <p class="text-sm text-on-surface-variant"><?php echo e($orders->total()); ?> commande(s)</p>
        </div>

        <form method="GET" class="flex flex-wrap items-center gap-3 card p-5">
            <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Rechercher par n°, client, email..."
                class="field !py-2.5 !text-sm flex-1 min-w-[220px]">
            <select name="status" class="field !w-auto !pr-10 !py-2.5 !text-sm">
                <option value="">Tous les statuts</option>
                <?php $__currentLoopData = \App\Models\Order::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php echo e(request('status') === $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="btn-outline btn-sm">Filtrer</button>
        </form>

        <div class="card overflow-x-auto">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Articles</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="text-primary font-semibold">#<?php echo e($order->order_number); ?></span></td>
                            <td>
                                <span class="text-on-surface block"><?php echo e($order->customer_name); ?></span>
                                <span class="text-xs text-on-surface-variant"><?php echo e($order->customer_email); ?></span>
                            </td>
                            <td class="text-on-surface-variant"><?php echo e($order->created_at->format('d/m/Y H:i')); ?></td>
                            <td class="text-on-surface-variant"><?php echo e($order->items_count); ?> article(s)</td>
                            <td class="text-on-surface font-semibold"><?php echo e($order->money($order->total)); ?></td>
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
                            <td class="text-right">
                                <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="p-1.5 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors inline-flex" title="Détails">
                                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">visibility</span>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td class="text-center text-on-surface-variant" colspan="7">Aucune commande pour le moment.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div><?php echo e($orders->links()); ?></div>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/orders/index.blade.php ENDPATH**/ ?>