<?php
    $identity = array_filter([
        __('Raison sociale') => site('company_name'),
        __('Forme juridique') => site('legal_form'),
        'SIRET' => site('siret'),
        __('N° de TVA') => site('vat_number'),
        __('Adresse du siège') => site('company_address'),
        __('E-mail') => site('email'),
        __('Téléphone') => site('phone'),
    ]);
?>
<?php if($identity): ?>
    <dl class="card p-6 legal-id">
        <?php $__currentLoopData = $identity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <dt><?php echo e($label); ?></dt>
            <dd><?php echo e($value); ?></dd>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </dl>
<?php endif; ?>
<?php /**PATH C:\Users\Yotokod\Documents\bois\resources\views/legal/_identity.blade.php ENDPATH**/ ?>