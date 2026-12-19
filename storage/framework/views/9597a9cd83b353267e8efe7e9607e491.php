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
     <?php $__env->slot('title', null, []); ?> Traductions <?php $__env->endSlot(); ?>

    <?php ($input = 'field !py-2.5 !text-sm'); ?>

    <div class="flex flex-col gap-4">
        <div>
            <span class="font-display font-bold text-2xl text-on-surface">Traductions</span>
            <p class="text-sm text-on-surface-variant">Éditeur des textes de l'interface : il modifie directement <code>lang/<?php echo e($code); ?>.json</code>. Une sauvegarde est créée avant chaque enregistrement.</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="bg-error-container text-on-error-container rounded-2xl px-4 py-3 text-sm font-semibold"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <div class="flex flex-wrap items-center gap-2">
            <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('admin.translations.index', ['lang' => $l->code])); ?>" class="chip <?php echo e($l->code === $code ? 'chip-active' : ''); ?>"><?php echo e(strtoupper($l->code)); ?> · <?php echo e($l->native_name); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <form method="GET" action="<?php echo e(route('admin.translations.index')); ?>" class="card p-space-sm flex flex-wrap items-center gap-2">
            <input type="hidden" name="lang" value="<?php echo e($code); ?>">
            <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Rechercher un texte ou une traduction" class="<?php echo e($input); ?> !w-auto flex-1 min-w-[200px]" aria-label="Rechercher">
            <select name="filter" class="<?php echo e($input); ?> !w-auto" aria-label="Filtre">
                <option value="all" <?php if($filter === 'all'): echo 'selected'; endif; ?>>Tous les textes (<?php echo e($total); ?>)</option>
                <?php if (! ($isDefault)): ?><option value="missing" <?php if($filter === 'missing'): echo 'selected'; endif; ?>>À traduire (<?php echo e($missing); ?>)</option><?php endif; ?>
                <option value="custom" <?php if($filter === 'custom'): echo 'selected'; endif; ?>>Personnalisés</option>
                <option value="unused" <?php if($filter === 'unused'): echo 'selected'; endif; ?>>Absents des pages</option>
            </select>
            <button class="btn-dark btn-sm">Filtrer</button>
        </form>

        <form action="<?php echo e(route('admin.translations.update', $code)); ?>" method="POST" class="card overflow-hidden">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="hidden md:grid grid-cols-2 gap-4 px-space-md py-2 text-xs font-bold uppercase tracking-wide text-on-surface-variant bg-surface-container-low">
                <span>Texte d'origine</span><span>Traduction <?php echo e(strtoupper($code)); ?></span>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 md:gap-4 px-space-md py-3 border-t border-outline-variant/50 items-start">
                    <div class="text-sm text-on-surface break-words">
                        <?php echo e($row['key']); ?>

                        <?php if (! ($row['used'])): ?><span class="ml-1 text-xs text-on-surface-variant">(absent des pages)</span><?php endif; ?>
                    </div>
                    <div class="flex items-start gap-2">
                        <input type="hidden" name="rows[<?php echo e($i); ?>][key]" value="<?php echo e($row['key']); ?>">
                        <textarea name="rows[<?php echo e($i); ?>][value]" rows="<?php echo e(mb_strlen($row['key']) > 90 ? 3 : 1); ?>" class="<?php echo e($input); ?>"
                            placeholder="<?php echo e($isDefault ? 'Identique au texte d\'origine' : 'Non traduit'); ?>"><?php echo e($row['value'] ?? ''); ?></textarea>
                        <?php if($row['value'] !== null): ?>
                            <button type="submit" form="del-key-<?php echo e($i); ?>" class="shrink-0 h-9 w-9 rounded-lg bg-surface-container text-on-surface-variant hover:text-error flex items-center justify-center" title="Supprimer cette clé du fichier" aria-label="Supprimer cette clé" onclick="return confirm('Supprimer cette clé du fichier ?')">
                                <span aria-hidden="true" class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="px-space-md py-10 text-center text-on-surface-variant">Aucun texte ne correspond.</p>
            <?php endif; ?>

            <div class="flex items-center justify-between gap-3 px-space-md py-3 border-t border-outline-variant/70 bg-surface-container-low">
                <span class="text-xs text-on-surface-variant">Une cellule vide supprime la clé : le texte d'origine est alors utilisé.</span>
                <button class="btn-primary btn-sm">Enregistrer cette page</button>
            </div>
        </form>

        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($row['value'] !== null): ?>
                <form id="del-key-<?php echo e($i); ?>" action="<?php echo e(route('admin.translations.destroy', $code)); ?>" method="POST" class="hidden"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><input type="hidden" name="key" value="<?php echo e($row['key']); ?>"></form>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div><?php echo e($rows->links()); ?></div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
            <form action="<?php echo e(route('admin.translations.store', $code)); ?>" method="POST" class="card p-5 flex flex-col gap-2">
                <?php echo csrf_field(); ?>
                <h2 class="font-semibold">Ajouter une clé</h2>
                <input name="key" required maxlength="500" placeholder="Texte d'origine (clé)" class="<?php echo e($input); ?>">
                <textarea name="value" required rows="2" maxlength="5000" placeholder="Traduction" class="<?php echo e($input); ?>"></textarea>
                <button class="btn-dark btn-sm self-start">Ajouter</button>
            </form>

            <div class="card p-5 flex flex-col gap-2">
                <h2 class="font-semibold">Sauvegardes de lang/<?php echo e($code); ?>.json</h2>
                <?php $__empty_1 = true; $__currentLoopData = array_slice($backups, 0, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <form action="<?php echo e(route('admin.translations.restore', $code)); ?>" method="POST" class="flex items-center justify-between gap-2 text-sm">
                        <?php echo csrf_field(); ?> <input type="hidden" name="backup" value="<?php echo e($b['name']); ?>">
                        <span><?php echo e($b['at']); ?> <span class="text-on-surface-variant">· <?php echo e(number_format($b['size'] / 1024, 1, ',', ' ')); ?> Ko</span></span>
                        <button class="btn-outline btn-sm" onclick="return confirm('Restaurer cette sauvegarde ? L\'état actuel sera sauvegardé avant.')">Restaurer</button>
                    </form>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-on-surface-variant">Aucune sauvegarde : elles apparaissent après le premier enregistrement.</p>
                <?php endif; ?>
            </div>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/translations/index.blade.php ENDPATH**/ ?>