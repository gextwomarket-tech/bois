<?php if(config('app.prototype')): ?>
    <p role="note" <?php echo e($attributes->merge(['class' => 'flex items-start gap-3 rounded-2xl border-2 border-dashed border-ember bg-secondary-fixed px-4 py-3 text-sm font-semibold text-on-surface'])); ?>>
        <span aria-hidden="true" class="material-symbols-outlined text-ember">science</span>
        <span><?php echo e(__('Prototype de démonstration : aucune commande ne sera livrée et aucun paiement n\'est demandé.')); ?></span>
    </p>
<?php endif; ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/prototype-notice.blade.php ENDPATH**/ ?>