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
     <?php $__env->slot('title', null, []); ?> Produits <?php $__env->endSlot(); ?>

    <div class="flex flex-col gap-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="font-display font-bold text-2xl text-on-surface">Catalogue produits</span>
                <p class="text-sm text-on-surface-variant"><?php echo e($products->total()); ?> produit(s)</p>
            </div>
            <a href="<?php echo e(route('admin.products.create')); ?>" class="btn-primary btn-sm">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">add</span>
                Nouveau produit
            </a>
        </div>

        <form method="GET" class="flex flex-wrap items-center gap-3 card p-5">
            <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Rechercher par nom ou SKU..."
                class="field !py-2.5 !text-sm flex-1 min-w-[220px]">
            <select name="category" class="field !w-auto !pr-10 !py-2.5 !text-sm">
                <option value="">Toutes les catégories</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php echo e((string) request('category') === (string) $c->id ? 'selected' : ''); ?>><?php echo e($c->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="status" class="field !w-auto !pr-10 !py-2.5 !text-sm">
                <option value="">Tous les statuts</option>
                <option value="active" <?php echo e(request('status') === 'active' ? 'selected' : ''); ?>>Actif</option>
                <option value="inactive" <?php echo e(request('status') === 'inactive' ? 'selected' : ''); ?>>Inactif</option>
            </select>
            <select name="stock" class="field !w-auto !pr-10 !py-2.5 !text-sm">
                <option value="">Tous les stocks</option>
                <option value="low" <?php echo e(request('stock') === 'low' ? 'selected' : ''); ?>>Stock faible</option>
            </select>
            <button type="submit" class="btn-outline btn-sm">Filtrer</button>
            <?php if(request()->anyFilled(['q', 'category', 'status', 'stock'])): ?>
                <a href="<?php echo e(route('admin.products.index')); ?>" class="h-10 flex items-center px-4 text-on-surface-variant hover:text-on-surface transition-colors text-sm">Réinitialiser</a>
            <?php endif; ?>
        </form>

        <div class="card overflow-x-auto">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>SKU</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Statut</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <img src="<?php echo e($p->image_url); ?>" alt="" loading="lazy" class="w-11 h-11 rounded-xl object-cover shrink-0">
                                    <span class="text-on-surface font-semibold min-w-[220px]"><?php echo e($p->name); ?></span>
                                </div>
                            </td>
                            <td class="text-on-surface-variant"><?php echo e($p->sku); ?></td>
                            <td class="text-on-surface-variant"><?php echo e($p->category->name ?? '—'); ?></td>
                            <td class="text-on-surface font-semibold">
                                <?php echo e(money_base($p->display_price)); ?>

                                <?php if($p->is_on_sale): ?>
                                    <span class="text-outline line-through text-xs ml-1"><?php echo e(money_base($p->price)); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="<?php echo e($p->is_low_stock ? 'text-error' : 'text-on-surface-variant'); ?>"><?php echo e($p->stock_quantity); ?></td>
                            <td>
                                <?php if($p->status === 'active'): ?>
                                    <span class="badge-success">Actif</span>
                                <?php else: ?>
                                    <span class="badge-neutral">Inactif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="<?php echo e(route('admin.products.edit', $p)); ?>" class="p-1.5 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors" title="Modifier">
                                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">edit</span>
                                    </a>
                                    <a href="<?php echo e(route('admin.stock.index', ['product_id' => $p->id])); ?>" class="p-1.5 rounded-lg text-on-surface-variant hover:text-secondary hover:bg-surface-container-high transition-colors" title="Ajuster le stock">
                                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">warehouse</span>
                                    </a>
                                    <form action="<?php echo e(route('admin.products.destroy', $p)); ?>" method="POST" onsubmit="return confirm('Supprimer ce produit ?');">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="p-1.5 rounded-lg text-on-surface-variant hover:text-error hover:bg-surface-container-high transition-colors" title="Supprimer">
                                            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td class="text-center text-on-surface-variant" colspan="7">Aucun produit ne correspond à ces critères.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div><?php echo e($products->links()); ?></div>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/products/index.blade.php ENDPATH**/ ?>