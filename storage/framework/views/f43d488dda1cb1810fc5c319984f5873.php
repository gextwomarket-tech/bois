<?php if($paginator->hasPages()): ?>
    <nav role="navigation" aria-label="Pagination" class="flex flex-col items-center sm:flex-row sm:justify-between gap-3 w-full">
        <span class="text-sm text-on-surface-variant order-2 sm:order-1">
            <?php echo e(__('Affichage de :from à :to sur :total résultats', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()])); ?>

        </span>

        <div class="flex flex-wrap items-center justify-center gap-1 order-1 sm:order-2">
            <?php if($paginator->onFirstPage()): ?>
                <span class="h-10 w-10 flex items-center justify-center rounded-full text-outline cursor-not-allowed" aria-disabled="true">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                </span>
            <?php else: ?>
                <a href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev" aria-label="<?php echo e(__('Page précédente')); ?>" class="h-10 w-10 flex items-center justify-center rounded-full hover:bg-surface-container transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                </a>
            <?php endif; ?>

            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_string($element)): ?>
                    <span class="px-2 text-on-surface-variant text-sm"><?php echo e($element); ?></span>
                <?php endif; ?>

                <?php if(is_array($element)): ?>
                    <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $paginator->currentPage()): ?>
                            <span aria-current="page" class="h-10 w-10 flex items-center justify-center rounded-full bg-on-surface text-white font-semibold text-sm"><?php echo e($page); ?></span>
                        <?php else: ?>
                            <a href="<?php echo e($url); ?>" aria-label="<?php echo e(__('Page :page', ['page' => $page])); ?>" class="h-10 w-10 flex items-center justify-center rounded-full hover:bg-surface-container transition-colors text-sm font-medium"><?php echo e($page); ?></a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($paginator->hasMorePages()): ?>
                <a href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next" aria-label="<?php echo e(__('Page suivante')); ?>" class="h-10 w-10 flex items-center justify-center rounded-full hover:bg-surface-container transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                </a>
            <?php else: ?>
                <span class="h-10 w-10 flex items-center justify-center rounded-full text-outline cursor-not-allowed" aria-disabled="true">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                </span>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/vendor/pagination/dark.blade.php ENDPATH**/ ?>