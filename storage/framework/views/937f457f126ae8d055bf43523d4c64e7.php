<?php if (isset($component)) { $__componentOriginal2f1a0b43b0f4913ab52eb9d7d7a32462 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2f1a0b43b0f4913ab52eb9d7d7a32462 = $attributes; } ?>
<?php $component = App\View\Components\StorefrontLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('storefront-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\StorefrontLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> <?php echo e(__('Erreur serveur')); ?> — <?php echo e(config('app.name')); ?> <?php $__env->endSlot(); ?>

    <section class="glow">
        <div class="container-page py-20 md:py-28 text-center flex flex-col items-center">
            <p class="font-display font-extrabold text-[96px] md:text-[150px] leading-none text-primary" aria-hidden="true">5<span aria-hidden="true" class="material-symbols-outlined text-ember align-baseline !text-[0.8em]" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>0</p>
            <h1 class="page-title mt-4"><?php echo e(__('Une erreur inattendue est survenue.')); ?></h1>
            <p class="text-on-surface-variant mt-3 max-w-md"><?php echo e(__('Notre équipe a été notifiée. Merci de réessayer dans quelques instants.')); ?></p>
            <div class="flex flex-col sm:flex-row gap-3 mt-8">
                <a href="<?php echo e(route('home')); ?>" class="btn-primary"><?php echo e(__('Retour à l\'accueil')); ?></a>
                <a href="<?php echo e(route('catalog.index')); ?>" class="btn-outline"><?php echo e(__('Voir la boutique')); ?></a>
            </div>
        </div>
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2f1a0b43b0f4913ab52eb9d7d7a32462)): ?>
<?php $attributes = $__attributesOriginal2f1a0b43b0f4913ab52eb9d7d7a32462; ?>
<?php unset($__attributesOriginal2f1a0b43b0f4913ab52eb9d7d7a32462); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2f1a0b43b0f4913ab52eb9d7d7a32462)): ?>
<?php $component = $__componentOriginal2f1a0b43b0f4913ab52eb9d7d7a32462; ?>
<?php unset($__componentOriginal2f1a0b43b0f4913ab52eb9d7d7a32462); ?>
<?php endif; ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/errors/500.blade.php ENDPATH**/ ?>