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
     <?php $__env->slot('title', null, []); ?> Devises <?php $__env->endSlot(); ?>

    <?php ($input = 'field !py-2.5 !text-sm'); ?>
    <div class="flex flex-col gap-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div>
                <span class="font-display font-bold text-2xl text-on-surface">Devises</span>
                <p class="text-sm text-on-surface-variant">Les prix sont saisis dans la devise par défaut ; le taux indique combien vaut 1 unité de la devise par défaut.</p>
            </div>
            <form action="<?php echo e(route('admin.currencies.refresh')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button class="btn-outline btn-sm">
                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">sync</span> Actualiser les taux
                </button>
            </form>
        </div>

        <?php if($errors->any()): ?>
            <div class="bg-error-container text-on-error-container rounded-2xl px-4 py-3 text-sm font-semibold"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <div class="flex flex-col gap-3">
            <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <form action="<?php echo e(route('admin.currencies.update', $c)); ?>" method="POST" class="card p-5 grid grid-cols-2 md:grid-cols-[60px_1fr_70px_110px_70px_70px_auto_auto] gap-3 items-center">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <span class="font-semibold text-on-surface"><?php echo e($c->code); ?></span>
                    <input name="name" value="<?php echo e($c->name); ?>" class="<?php echo e($input); ?>" aria-label="Nom" required>
                    <input name="symbol" value="<?php echo e($c->symbol); ?>" class="<?php echo e($input); ?>" aria-label="Symbole" required>
                    <input name="rate" type="number" step="0.000001" min="0.000001" value="<?php echo e(rtrim(rtrim(number_format($c->rate, 6, '.', ''), '0'), '.')); ?>" class="<?php echo e($input); ?>" aria-label="Taux" <?php if($c->is_default): echo 'readonly'; endif; ?> required>
                    <input name="decimals" type="number" min="0" max="4" value="<?php echo e($c->decimals); ?>" class="<?php echo e($input); ?>" aria-label="Décimales" required>
                    <input name="sort_order" type="number" min="0" value="<?php echo e($c->sort_order); ?>" class="<?php echo e($input); ?>" aria-label="Ordre">
                    <label class="flex items-center gap-1 text-sm text-on-surface-variant"><input type="checkbox" name="is_active" value="1" <?php if($c->is_active): echo 'checked'; endif; ?> <?php if($c->is_default): echo 'disabled'; endif; ?>> Active <?php if($c->is_default): ?><span class="text-xs text-primary">(défaut)</span><?php endif; ?></label>
                    <div class="col-span-2 md:col-span-1 flex flex-wrap gap-2">
                        <button class="btn-primary btn-sm">Enregistrer</button>
                        <?php if (! ($c->is_default)): ?>
                            <button type="submit" form="del-cur-<?php echo e($c->id); ?>" class="btn-outline btn-sm hover:!text-error hover:!border-error">Supprimer</button>
                        <?php endif; ?>
                    </div>
                </form>
                <?php if (! ($c->is_default)): ?>
                    <form id="del-cur-<?php echo e($c->id); ?>" action="<?php echo e(route('admin.currencies.destroy', $c)); ?>" method="POST" onsubmit="return confirm('Supprimer cette devise ?');"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?></form>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <form action="<?php echo e(route('admin.currencies.store')); ?>" method="POST" class="card p-5 flex flex-col gap-3">
            <?php echo csrf_field(); ?>
            <span class="font-semibold text-on-surface">Ajouter une devise</span>
            <div class="grid grid-cols-2 md:grid-cols-6 gap-3">
                <input name="code" maxlength="3" placeholder="Code (CAD)" value="<?php echo e(old('code')); ?>" class="<?php echo e($input); ?>" required>
                <input name="name" placeholder="Nom" value="<?php echo e(old('name')); ?>" class="<?php echo e($input); ?>" required>
                <input name="symbol" placeholder="Symbole" value="<?php echo e(old('symbol')); ?>" class="<?php echo e($input); ?>" required>
                <input name="rate" type="number" step="0.000001" min="0.000001" placeholder="Taux" value="<?php echo e(old('rate')); ?>" class="<?php echo e($input); ?>" required>
                <input name="decimals" type="number" min="0" max="4" value="<?php echo e(old('decimals', 2)); ?>" class="<?php echo e($input); ?>" required>
                <button class="btn-primary btn-sm">Ajouter</button>
            </div>
        </form>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/currencies/index.blade.php ENDPATH**/ ?>