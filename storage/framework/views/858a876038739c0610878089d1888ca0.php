<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        <meta name="theme-color" content="#12503a">
        <title><?php echo e(config('app.name')); ?></title>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="bg-white text-on-surface font-sans antialiased">
        <div class="min-h-screen grid lg:grid-cols-2">

            
            <div class="hidden lg:block p-4">
                <div class="relative h-full rounded-3xl overflow-hidden bg-night">
                    <img src="<?php echo e(media_url('products/poele-fonte-tradition.png')); ?>" alt="" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-night via-night/60 to-night/10"></div>
                    <div class="absolute bottom-0 p-12 text-white">
                        <span class="eyebrow !bg-white/15 !text-sun"><?php echo e(__('Espace Chauffage Berger')); ?></span>
                        <h2 class="font-display font-bold text-4xl leading-tight mt-4 mb-6"><?php echo e(__('Votre chaleur naturelle, livrée chez vous.')); ?></h2>
                        <ul class="flex flex-col gap-3 text-white/85">
                            <?php $__currentLoopData = ['Suivez vos commandes en temps réel', 'Retrouvez votre historique d\'achats', 'Commandez plus vite la prochaine fois']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $benefit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex items-center gap-3"><span aria-hidden="true" class="material-symbols-outlined text-sun">check_circle</span><?php echo e(__($benefit)); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            </div>

            
            <div class="glow flex flex-col px-margin-mobile md:px-12 py-6">
                <div class="flex items-center justify-between">
                    <a href="<?php echo e(route('home')); ?>" aria-label="<?php echo e(config('app.name')); ?>"><?php if (isset($component)) { $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $attributes = $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $component = $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?></a>
                    <?php if (isset($component)) { $__componentOriginalde2d2fddfe32af39c552a2683dcafac4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalde2d2fddfe32af39c552a2683dcafac4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.preferences-dropdown','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('preferences-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalde2d2fddfe32af39c552a2683dcafac4)): ?>
<?php $attributes = $__attributesOriginalde2d2fddfe32af39c552a2683dcafac4; ?>
<?php unset($__attributesOriginalde2d2fddfe32af39c552a2683dcafac4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalde2d2fddfe32af39c552a2683dcafac4)): ?>
<?php $component = $__componentOriginalde2d2fddfe32af39c552a2683dcafac4; ?>
<?php unset($__componentOriginalde2d2fddfe32af39c552a2683dcafac4); ?>
<?php endif; ?>
                </div>

                <main class="flex-1 flex items-center justify-center py-10">
                    <div class="card shadow-lift w-full max-w-md p-6 sm:p-8 flex flex-col gap-5
                        [&_h1]:font-display [&_h1]:font-bold [&_h1]:text-3xl
                        [&_button[type=submit]]:w-full [&_button[type=submit]]:!ms-0 [&_button[type=submit]]:!py-3.5">
                        <?php echo e($slot); ?>

                    </div>
                </main>

                <a href="<?php echo e(route('home')); ?>" class="self-start link-more">
                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_back</span><?php echo e(__('Retour à la boutique')); ?>

                </a>
            </div>
        </div>
    </body>
</html>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/layouts/guest.blade.php ENDPATH**/ ?>