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
     <?php $__env->slot('title', null, []); ?> Paramètres du site <?php $__env->endSlot(); ?>

    <?php
        $group = $groups[$current];
        $input = 'field !py-2.5 !text-sm';
    ?>

    <div class="flex flex-col gap-4">
        <div>
            <span class="font-display font-bold text-2xl text-on-surface">Paramètres du site</span>
            <p class="text-sm text-on-surface-variant">Tout ce qui s'affiche sur la plateforme et qui est propre à votre entreprise se modifie ici.</p>
        </div>

        <nav class="flex flex-wrap gap-2" aria-label="Rubriques">
            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('admin.site.edit', $key)); ?>" <?php if($key === $current): ?> aria-current="page" <?php endif; ?>
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border <?php echo e($key === $current ? 'bg-on-surface text-white border-on-surface' : 'bg-white text-on-surface-variant border-outline-variant hover:text-on-surface'); ?>">
                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]"><?php echo e($g['icon']); ?></span><?php echo e($g['label']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('admin.media.index')); ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border bg-white text-on-surface-variant border-outline-variant hover:text-on-surface">
                <span aria-hidden="true" class="material-symbols-outlined text-[18px]">perm_media</span>Médiathèque
            </a>
        </nav>

        <?php if($errors->any()): ?>
            <div class="bg-error-container text-on-error-container rounded-2xl px-4 py-3 text-sm font-semibold"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.site.update', $current)); ?>" method="POST" class="card p-5 flex flex-col gap-6">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <p class="text-sm text-on-surface-variant"><?php echo e($group['description']); ?></p>

            <?php $__currentLoopData = $group['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $label = $field['label'];
                    $translatable = $field['translatable'] ?? false;
                    $fieldId = 'f-'.$key;
                ?>
                <div class="flex flex-col gap-2">
                    <label <?php if(! $translatable && $field['type'] !== 'media'): ?> for="<?php echo e($fieldId); ?>" <?php endif; ?> class="text-sm font-semibold text-on-surface"><?php echo e($label); ?></label>

                    <?php if($field['type'] === 'media'): ?>
                        <?php if (isset($component)) { $__componentOriginal17241dfc9b38bca5242bfc2326a1a5c9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal17241dfc9b38bca5242bfc2326a1a5c9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.media-picker','data' => ['name' => 's['.$key.']','value' => old('s.'.$key, $settings->raw($key)),'kind' => $field['media'] ?? 'image','defaultUrl' => ! empty($field['default_path']) ? media_url($field['default_path']) : null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('media-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('s['.$key.']'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('s.'.$key, $settings->raw($key))),'kind' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field['media'] ?? 'image'),'default-url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(! empty($field['default_path']) ? media_url($field['default_path']) : null)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal17241dfc9b38bca5242bfc2326a1a5c9)): ?>
<?php $attributes = $__attributesOriginal17241dfc9b38bca5242bfc2326a1a5c9; ?>
<?php unset($__attributesOriginal17241dfc9b38bca5242bfc2326a1a5c9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal17241dfc9b38bca5242bfc2326a1a5c9)): ?>
<?php $component = $__componentOriginal17241dfc9b38bca5242bfc2326a1a5c9; ?>
<?php unset($__componentOriginal17241dfc9b38bca5242bfc2326a1a5c9); ?>
<?php endif; ?>
                    <?php elseif($translatable): ?>
                        <div class="grid grid-cols-1 <?php echo e($languages->count() > 1 ? 'md:grid-cols-2' : ''); ?> gap-2">
                            <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php ($val = old('s.'.$key.'.'.$lang->code, $settings->translations($key)[$lang->code] ?? '')); ?>
                                <div class="flex items-start gap-2">
                                    <span class="mt-2 w-7 shrink-0 text-xs font-bold uppercase text-on-surface-variant"><?php echo e($lang->code); ?></span>
                                    <?php if($field['type'] === 'textarea'): ?>
                                        <textarea name="s[<?php echo e($key); ?>][<?php echo e($lang->code); ?>]" rows="3" maxlength="<?php echo e($field['max'] ?? 255); ?>" class="<?php echo e($input); ?>" placeholder="<?php echo e($lang->is_default && ! empty($field['default']) ? $field['default'] : ''); ?>"><?php echo e($val); ?></textarea>
                                    <?php else: ?>
                                        <input name="s[<?php echo e($key); ?>][<?php echo e($lang->code); ?>]" value="<?php echo e($val); ?>" maxlength="<?php echo e($field['max'] ?? 255); ?>" class="<?php echo e($input); ?>" placeholder="<?php echo e($lang->is_default && ! empty($field['default']) ? $field['default'] : ''); ?>">
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php elseif($field['type'] === 'range'): ?>
                        <?php ($rv = (int) old('s.'.$key, $settings->get($key))); ?>
                        <div class="flex items-center gap-3" x-data="{ v: <?php echo e($rv); ?> }">
                            <input id="<?php echo e($fieldId); ?>" type="range" name="s[<?php echo e($key); ?>]" min="<?php echo e($field['min'] ?? 0); ?>" max="<?php echo e($field['max'] ?? 100); ?>" x-model.number="v" class="flex-1 accent-ember">
                            <span class="w-12 text-sm font-semibold text-right" x-text="v + ' %'"></span>
                        </div>
                    <?php elseif($field['type'] === 'textarea'): ?>
                        <textarea id="<?php echo e($fieldId); ?>" name="s[<?php echo e($key); ?>]" rows="5" maxlength="<?php echo e($field['max'] ?? 255); ?>" class="<?php echo e($input); ?>"><?php echo e(old('s.'.$key, $settings->raw($key))); ?></textarea>
                    <?php else: ?>
                        <input id="<?php echo e($fieldId); ?>" type="<?php echo e(in_array($field['type'], ['email', 'url']) ? $field['type'] : 'text'); ?>" name="s[<?php echo e($key); ?>]" value="<?php echo e(old('s.'.$key, $settings->raw($key))); ?>"
                            maxlength="<?php echo e($field['max'] ?? 255); ?>" class="<?php echo e($input); ?>" placeholder="<?php echo e($field['default'] ?? ''); ?>">
                    <?php endif; ?>

                    <?php if(isset($field['help'])): ?><p class="text-xs text-on-surface-variant"><?php echo e($field['help']); ?></p><?php endif; ?>
                    <?php $__errorArgs = ['s.'.$key];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <div class="flex items-center justify-end gap-3 border-t border-outline-variant/70 pt-space-md">
                <a href="<?php echo e(route('home')); ?>" target="_blank" class="text-sm font-semibold underline underline-offset-4">Voir la boutique</a>
                <button class="btn-primary btn-sm">Enregistrer</button>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/site/edit.blade.php ENDPATH**/ ?>