<?php if($favicon = site_media('favicon')): ?>
    <link rel="icon" href="<?php echo e($favicon['src']); ?>">
<?php else: ?>
    <link rel="icon" href="<?php echo e(asset('favicon.svg')); ?>" type="image/svg+xml">
    <link rel="icon" href="<?php echo e(asset('favicon.ico')); ?>" sizes="any">
    <link rel="apple-touch-icon" href="<?php echo e(asset('apple-touch-icon.png')); ?>">
<?php endif; ?>
<?php /**PATH C:\Users\Yotokod\Documents\bois\resources\views/components/head-icons.blade.php ENDPATH**/ ?>