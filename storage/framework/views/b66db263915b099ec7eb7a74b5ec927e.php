<?php
    $__locales = app(\App\Services\LocaleManager::class)->active();
    $__currencies = app(\App\Services\CurrencyManager::class)->active();
    $__currentCurrency = app(\App\Services\CurrencyManager::class)->current();
?>

<?php if($__locales->count() > 1 || $__currencies->count() > 1): ?>
<div class="relative" x-data="{ open: false }" x-on:keydown.escape.window="open = false">
    <button type="button" x-on:click="open = !open" aria-haspopup="true" :aria-expanded="open"
        class="flex items-center gap-1.5 h-10 px-3 rounded-full hover:bg-surface-container transition-colors"
        title="<?php echo e(__('Langue et devise')); ?>">
        <span aria-hidden="true" class="material-symbols-outlined">language</span>
        <span class="hidden sm:inline text-sm font-semibold uppercase"><?php echo e(app()->getLocale()); ?> · <?php echo e($__currentCurrency->code); ?></span>
    </button>

    <div x-show="open" x-cloak x-on:click.outside="open = false"
        x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="absolute right-0 mt-2 w-64 bg-surface-container-lowest text-on-surface rounded-2xl shadow-pop border border-outline-variant/60 p-2 z-50">

        <?php if($__locales->count() > 1): ?>
            <p class="px-3 pt-2 pb-1 font-label-md text-[11px] uppercase tracking-wider text-outline"><?php echo e(__('Langue')); ?></p>
            <?php $__currentLoopData = $__locales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $__l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('locale.switch', $__l->code)); ?>"
                    class="flex items-center justify-between px-3 py-2 rounded-lg font-body-md text-body-md hover:bg-surface-container transition-colors <?php echo e(app()->getLocale() === $__l->code ? 'text-primary font-semibold bg-surface-container-low' : ''); ?>">
                    <span><?php echo e($__l->native_name); ?></span>
                    <?php if(app()->getLocale() === $__l->code): ?>
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px] text-ember">check</span>
                    <?php endif; ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

        <?php if($__currencies->count() > 1): ?>
            <p class="px-3 pt-3 pb-1 font-label-md text-[11px] uppercase tracking-wider text-outline"><?php echo e(__('Devise')); ?></p>
            <?php $__currentLoopData = $__currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $__c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('currency.switch', $__c->code)); ?>"
                    class="flex items-center justify-between px-3 py-2 rounded-lg font-body-md text-body-md hover:bg-surface-container transition-colors <?php echo e($__currentCurrency->code === $__c->code ? 'text-primary font-semibold bg-surface-container-low' : ''); ?>">
                    <span><?php echo e($__c->code); ?> <span class="text-on-surface-variant">(<?php echo e($__c->symbol); ?>)</span></span>
                    <?php if($__currentCurrency->code === $__c->code): ?>
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px] text-ember">check</span>
                    <?php endif; ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/preferences-dropdown.blade.php ENDPATH**/ ?>