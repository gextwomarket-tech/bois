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
     <?php $__env->slot('title', null, []); ?> Langues <?php $__env->endSlot(); ?>

    <?php ($input = 'field !py-2.5 !text-sm'); ?>
    <div class="flex flex-col gap-4">
        <div>
            <span class="font-display font-bold text-2xl text-on-surface">Langues</span>
            <p class="text-sm text-on-surface-variant">Les langues actives apparaissent dans le sélecteur de la boutique. Le texte de l'interface vient de <code>lang/xx.json</code> ; les produits et catégories se traduisent dans leurs formulaires.</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="bg-error-container text-on-error-container rounded-2xl px-4 py-3 text-sm font-semibold"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <div class="flex flex-col gap-3">
            <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <form action="<?php echo e(route('admin.languages.update', $l)); ?>" method="POST" class="card p-5 grid grid-cols-2 md:grid-cols-[60px_1fr_1fr_80px_auto_auto_auto] gap-3 items-center">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <span class="font-semibold uppercase text-on-surface"><?php echo e($l->code); ?></span>
                    <input name="name" value="<?php echo e($l->name); ?>" class="<?php echo e($input); ?>" aria-label="Nom" required>
                    <input name="native_name" value="<?php echo e($l->native_name); ?>" class="<?php echo e($input); ?>" aria-label="Nom natif" required>
                    <input name="sort_order" type="number" min="0" value="<?php echo e($l->sort_order); ?>" class="<?php echo e($input); ?>" aria-label="Ordre">
                    <label class="flex items-center gap-1 text-sm text-on-surface-variant"><input type="checkbox" name="is_active" value="1" <?php if($l->is_active): echo 'checked'; endif; ?> <?php if($l->is_default): echo 'disabled'; endif; ?>> Active</label>
                    <label class="flex items-center gap-1 text-sm text-on-surface-variant"><input type="checkbox" name="is_default" value="1" <?php if($l->is_default): echo 'checked'; endif; ?>> Par défaut</label>
                    <div class="col-span-2 md:col-span-1 flex flex-wrap gap-2">
                        <button class="btn-primary btn-sm">Enregistrer</button>
                        <?php if (! ($l->is_default)): ?>
                            <button type="submit" form="del-lang-<?php echo e($l->id); ?>" class="btn-outline btn-sm hover:!text-error hover:!border-error">Supprimer</button>
                        <?php endif; ?>
                    </div>
                </form>
                <?php if (! ($l->is_default)): ?>
                    <form id="del-lang-<?php echo e($l->id); ?>" action="<?php echo e(route('admin.languages.destroy', $l)); ?>" method="POST" onsubmit="return confirm('Supprimer cette langue ?');"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?></form>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <form action="<?php echo e(route('admin.languages.store')); ?>" method="POST" class="card p-5 flex flex-col gap-3">
            <?php echo csrf_field(); ?>
            <span class="font-semibold text-on-surface">Ajouter une langue</span>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <input name="code" maxlength="2" placeholder="Code (es)" value="<?php echo e(old('code')); ?>" class="<?php echo e($input); ?>" required>
                <input name="name" placeholder="Nom (Spanish)" value="<?php echo e(old('name')); ?>" class="<?php echo e($input); ?>" required>
                <input name="native_name" placeholder="Nom natif (Español)" value="<?php echo e(old('native_name')); ?>" class="<?php echo e($input); ?>" required>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/languages/index.blade.php ENDPATH**/ ?>