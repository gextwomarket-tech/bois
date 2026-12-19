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
     <?php $__env->slot('title', null, []); ?> Médiathèque <?php $__env->endSlot(); ?>

    <?php ($input = 'field !py-2.5 !text-sm'); ?>

    <div class="flex flex-col gap-4">
        <div>
            <span class="font-display font-bold text-2xl text-on-surface">Médiathèque</span>
            <p class="text-sm text-on-surface-variant">Images et vidéos réutilisables dans les zones du site (<a class="underline underline-offset-4" href="<?php echo e(route('admin.site.edit', 'sections')); ?>">Paramètres &gt; Accueil et médias</a>).</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="bg-error-container text-on-error-container rounded-2xl px-4 py-3 text-sm font-semibold"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
            <form action="<?php echo e(route('admin.media.store')); ?>" method="POST" enctype="multipart/form-data" class="card p-5 flex flex-col gap-3">
                <?php echo csrf_field(); ?>
                <h2 class="font-semibold">Envoyer des fichiers</h2>
                <input type="file" name="files[]" multiple required accept="image/png,image/jpeg,image/webp,image/gif,video/mp4,video/webm" class="<?php echo e($input); ?> file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-primary-container file:text-on-primary-container">
                <p class="text-xs text-on-surface-variant">Images JPG, PNG, WEBP, GIF (5 Mo max) ; vidéos MP4 ou WEBM (40 Mo max, courtes et silencieuses de préférence).</p>
                <button class="btn-primary btn-sm self-start">Envoyer</button>
            </form>

            <form action="<?php echo e(route('admin.media.embed')); ?>" method="POST" class="card p-5 flex flex-col gap-3">
                <?php echo csrf_field(); ?>
                <h2 class="font-semibold">Ajouter une vidéo YouTube ou Vimeo</h2>
                <input type="url" name="url" value="<?php echo e(old('url')); ?>" required placeholder="https://www.youtube.com/watch?v=…" class="<?php echo e($input); ?>">
                <input name="title" value="<?php echo e(old('title')); ?>" maxlength="160" placeholder="Titre (facultatif)" class="<?php echo e($input); ?>">
                <button class="btn-dark btn-sm self-start">Ajouter le lien</button>
            </form>
        </div>

        <div class="flex flex-wrap gap-2">
            <?php $__currentLoopData = [''=>'Tous', 'image'=>'Images', 'video'=>'Vidéos', 'embed'=>'Liens en ligne']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('admin.media.index', $k ? ['type' => $k] : [])); ?>" class="chip <?php echo e($type === $k ? 'chip-active' : ''); ?>"><?php echo e($l); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if($media->isEmpty()): ?>
            <div class="bg-white border border-outline-variant/70 rounded-2xl p-12 text-center text-on-surface-variant">Aucun média pour le moment.</div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                <?php $__currentLoopData = $media; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="card overflow-hidden flex flex-col">
                        <div class="aspect-[16/9] bg-surface-container flex items-center justify-center">
                            <?php if($m->type === 'image'): ?>
                                <img src="<?php echo e($m->file_url); ?>" alt="<?php echo e($m->alt); ?>" loading="lazy" class="h-full w-full object-cover">
                            <?php elseif($m->type === 'video'): ?>
                                <video src="<?php echo e($m->file_url); ?>" class="h-full w-full object-cover" muted preload="metadata" controls></video>
                            <?php else: ?>
                                <span aria-hidden="true" class="material-symbols-outlined text-[48px] text-on-surface-variant">smart_display</span>
                            <?php endif; ?>
                        </div>
                        <form action="<?php echo e(route('admin.media.update', $m)); ?>" method="POST" class="p-space-sm flex flex-col gap-2">
                            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                            <input name="title" value="<?php echo e($m->title); ?>" maxlength="160" class="<?php echo e($input); ?>" aria-label="Titre" placeholder="Titre">
                            <?php if($m->type === 'image'): ?><input name="alt" value="<?php echo e($m->alt); ?>" maxlength="255" class="<?php echo e($input); ?>" aria-label="Texte alternatif" placeholder="Texte alternatif (accessibilité)"><?php endif; ?>
                            <?php ($meta = array_filter([strtoupper($m->type), $m->size ? number_format($m->size / 1024 / 1024, 2, ',', ' ').' Mo' : null, $m->url])); ?>
                            <p class="text-xs text-on-surface-variant truncate"><?php echo e(implode(' · ', $meta)); ?></p>
                            <?php if(isset($usage[$m->id])): ?><p class="text-xs font-semibold text-ember">Utilisé : <?php echo e(implode(', ', $usage[$m->id])); ?></p><?php endif; ?>
                            <div class="flex gap-2">
                                <button class="btn-primary btn-sm">Enregistrer</button>
                                <button type="submit" form="del-media-<?php echo e($m->id); ?>" class="btn-outline btn-sm hover:!text-error hover:!border-error" onclick="return confirm('Supprimer ce média ?')">Supprimer</button>
                            </div>
                        </form>
                        <form id="del-media-<?php echo e($m->id); ?>" action="<?php echo e(route('admin.media.destroy', $m)); ?>" method="POST" class="hidden"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?></form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div><?php echo e($media->links()); ?></div>
        <?php endif; ?>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/media/index.blade.php ENDPATH**/ ?>