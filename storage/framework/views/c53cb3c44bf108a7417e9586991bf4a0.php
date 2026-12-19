
<?php
    $defaultCode = app(\App\Services\LocaleManager::class)->default()->code;
    $otherLanguages = app(\App\Services\LocaleManager::class)->active()->where('code', '!=', $defaultCode);
    $textareas = $textareas ?? ['description'];
    $inputClass = 'w-full bg-surface-container text-on-surface text-sm px-4 py-2.5 rounded-lg outline-none focus:bg-surface-container-high focus:ring-1 focus:ring-primary transition-all';
?>

<?php $__currentLoopData = $otherLanguages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <fieldset class="border border-outline-variant/30 rounded-xl p-5 flex flex-col gap-3">
        <legend class="px-2 text-sm font-semibold text-on-surface-variant">Traduction — <?php echo e($lang->native_name); ?> (<?php echo e(strtoupper($lang->code)); ?>)</legend>
        <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php ($value = old("translations.{$lang->code}.{$field}", $model?->translations[$lang->code][$field] ?? '')); ?>
            <div>
                <label for="tr_<?php echo e($lang->code); ?>_<?php echo e($field); ?>" class="block text-sm font-medium text-on-surface-variant mb-1"><?php echo e($label); ?></label>
                <?php if(in_array($field, $textareas)): ?>
                    <textarea id="tr_<?php echo e($lang->code); ?>_<?php echo e($field); ?>" name="translations[<?php echo e($lang->code); ?>][<?php echo e($field); ?>]" rows="3" class="<?php echo e($inputClass); ?>"><?php echo e($value); ?></textarea>
                <?php else: ?>
                    <input id="tr_<?php echo e($lang->code); ?>_<?php echo e($field); ?>" type="text" name="translations[<?php echo e($lang->code); ?>][<?php echo e($field); ?>]" value="<?php echo e($value); ?>" class="<?php echo e($inputClass); ?>">
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <p class="text-xs text-on-surface-variant">Laissez vide pour afficher le texte par défaut.</p>
    </fieldset>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/admin/_translations.blade.php ENDPATH**/ ?>