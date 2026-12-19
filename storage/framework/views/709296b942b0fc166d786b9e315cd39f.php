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
     <?php $__env->slot('title', null, []); ?> Moyens de paiement <?php $__env->endSlot(); ?>

    <div class="flex flex-col gap-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="font-display font-bold text-2xl text-on-surface">Moyens de paiement</span>
                <p class="text-sm text-on-surface-variant">Proposés au client lors du checkout (dans l'ordre ci-dessous).</p>
            </div>
            <a href="<?php echo e(route('admin.payment-methods.create')); ?>" class="btn-primary btn-sm">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">add</span> Nouveau moyen
            </a>
        </div>

        <?php if(config('app.prototype')): ?>
            <p class="rounded-2xl bg-secondary-fixed text-secondary px-4 py-3 text-sm font-semibold">Mode prototype actif : la boutique ne propose qu'un paiement simulé. Les moyens ci-dessous seront utilisés après validation.</p>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card p-5 flex flex-col gap-2 <?php echo e($m->is_active ? '' : 'opacity-60'); ?>">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-on-surface"><?php echo e($m->name); ?> <span class="text-xs text-on-surface-variant">(<?php echo e($m->code); ?>)</span></span>
                        <span class="text-xs px-2 py-0.5 rounded-full <?php echo e($m->is_active ? 'bg-primary/10 text-primary' : 'bg-surface-container text-on-surface-variant'); ?>"><?php echo e($m->is_active ? 'Actif' : 'Inactif'); ?></span>
                    </div>
                    <?php if($m->description): ?><p class="text-sm text-on-surface-variant"><?php echo e($m->description); ?></p><?php endif; ?>
                    <p class="text-xs text-on-surface-variant"><?php echo e(\App\Models\PaymentMethod::DRIVERS[$m->driver] ?? $m->driver); ?> · Frais : <?php echo e(money_base($m->fee)); ?></p>
                    <?php if(isset(\App\Models\PaymentMethod::GATEWAY_ENV[$m->driver])): ?>
                        <?php if($m->gatewayConfigured()): ?>
                            <p class="text-xs font-semibold text-green-700 flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">check_circle</span>Clés API configurées</p>
                        <?php else: ?>
                            <p class="text-xs font-semibold text-error flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">warning</span>Variables .env manquantes : <?php echo e(implode(', ', \App\Models\PaymentMethod::GATEWAY_ENV[$m->driver])); ?>. Masqué au checkout.</p>
                        <?php endif; ?>
                        <?php if (! (in_array($m->driver, \App\Models\PaymentMethod::IMPLEMENTED_DRIVERS, true))): ?>
                            <p class="text-xs text-on-surface-variant flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">construction</span>Configuration prête ; le tunnel de paiement reste à brancher.</p>
                        <?php endif; ?>
                    <?php endif; ?>
                    <div class="flex flex-wrap items-center gap-2 pt-2">
                        <a href="<?php echo e(route('admin.payment-methods.edit', $m)); ?>" class="btn-outline btn-sm"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">edit</span> Modifier</a>
                        <form action="<?php echo e(route('admin.payment-methods.toggle', $m)); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <button class="btn-outline btn-sm"><?php echo e($m->is_active ? 'Désactiver' : 'Activer'); ?></button>
                        </form>
                        <form action="<?php echo e(route('admin.payment-methods.destroy', $m)); ?>" method="POST" onsubmit="return confirm('Supprimer ce moyen de paiement ?');"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn-outline btn-sm hover:!text-error hover:!border-error">Supprimer</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/payment-methods/index.blade.php ENDPATH**/ ?>