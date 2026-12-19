<?php if(session('success') || session('error') || session('status')): ?>
    <div class="flex flex-col gap-2 mb-5">
        <?php $__currentLoopData = ['success' => ['check_circle', 'bg-primary-fixed text-primary'], 'error' => ['error', 'bg-error-container text-on-error-container'], 'status' => ['info', 'bg-secondary-fixed text-secondary']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => [$icon, $style]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(session($key)): ?>
                <div role="<?php echo e($key === 'error' ? 'alert' : 'status'); ?>" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold <?php echo e($style); ?>">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px]"><?php echo e($icon); ?></span>
                    
                    <span><?php echo e(in_array(session($key), ['profile-updated', 'password-updated', 'verification-link-sent'], true) ? __('Modifications enregistrées.') : session($key)); ?></span>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/flash-messages.blade.php ENDPATH**/ ?>