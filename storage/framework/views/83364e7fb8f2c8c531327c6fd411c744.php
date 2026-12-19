<div class="legal-switch">
    <a href="<?php echo e(route('legal')); ?>" class="chip <?php echo e(request()->routeIs('legal') ? 'chip-active' : ''); ?>"><?php echo e(__('Mentions légales')); ?></a>
    <a href="<?php echo e(route('terms')); ?>" class="chip <?php echo e(request()->routeIs('terms') ? 'chip-active' : ''); ?>"><?php echo e(__('Conditions générales')); ?></a>
</div>
<?php /**PATH C:\Users\Yotokod\Documents\bois\resources\views/legal/_switch.blade.php ENDPATH**/ ?>