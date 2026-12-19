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
     <?php $__env->slot('title', null, []); ?> Catégories <?php $__env->endSlot(); ?>

    <div class="flex flex-col gap-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="font-display font-bold text-2xl text-on-surface">Catégories de produits</span>
                <p class="text-sm text-on-surface-variant"><?php echo e($categories->count()); ?> catégorie(s)</p>
            </div>
            <a href="<?php echo e(route('admin.categories.create')); ?>" class="btn-primary btn-sm">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">add</span>
                Nouvelle catégorie
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card p-5 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-on-surface"><?php echo e($c->name); ?></span>
                        <span class="text-primary text-xs bg-primary/10 px-2 py-0.5 rounded-full"><?php echo e($c->products_count); ?> produit(s)</span>
                    </div>
                    <?php if($c->description): ?>
                        <p class="text-sm text-on-surface-variant"><?php echo e($c->description); ?></p>
                    <?php endif; ?>
                    <div class="flex items-center gap-2 mt-auto pt-space-xs">
                        <a href="<?php echo e(route('admin.categories.edit', $c)); ?>" class="btn-outline btn-sm">
                            <span aria-hidden="true" class="material-symbols-outlined text-[16px]">edit</span> Modifier
                        </a>
                        <form action="<?php echo e(route('admin.categories.destroy', $c)); ?>" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?');">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn-outline btn-sm hover:!text-error hover:!border-error">
                                <span aria-hidden="true" class="material-symbols-outlined text-[16px]">delete</span> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-on-surface-variant col-span-full">Aucune catégorie pour le moment.</p>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/categories/index.blade.php ENDPATH**/ ?>