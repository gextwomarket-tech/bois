<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#12503a">
    <title><?php echo e($title ?? __('Mon compte')); ?> — <?php echo e(config('app.name')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-surface-container-low text-on-surface font-sans antialiased min-h-screen">

    <header class="sticky top-0 z-40 bg-white border-b border-outline-variant">
        <div class="container-page h-[72px] flex items-center justify-between gap-3">
            <a href="<?php echo e(route('home')); ?>" aria-label="<?php echo e(config('app.name')); ?>"><?php if (isset($component)) { $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand','data' => ['compact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['compact' => true]); ?>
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
            <div class="flex items-center gap-2">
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
                <a href="<?php echo e(route('catalog.index')); ?>" class="btn-ghost btn-sm hidden sm:inline-flex"><?php echo e(__('Continuer mes achats')); ?></a>
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn-outline btn-sm">
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">logout</span>
                        <span class="hidden sm:inline"><?php echo e(__('Déconnexion')); ?></span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="bg-night text-white">
        <div class="container-page py-8 flex items-center gap-4">
            <span class="h-14 w-14 rounded-2xl bg-ember flex items-center justify-center font-display font-bold text-2xl shrink-0"><?php echo e(mb_strtoupper(mb_substr(auth()->user()->name, 0, 1))); ?></span>
            <div class="min-w-0">
                <p class="font-display font-bold text-2xl truncate"><?php echo e(__('Bonjour :name', ['name' => auth()->user()->name])); ?></p>
                <p class="text-sm text-white/70 truncate"><?php echo e(auth()->user()->email); ?></p>
            </div>
        </div>
    </div>

    <div class="container-page py-8">
        <div class="flex flex-col md:flex-row gap-6 lg:gap-10">
            <aside class="w-full md:w-60 shrink-0">
                <nav class="card p-2 flex md:flex-col gap-1 overflow-x-auto no-scrollbar md:sticky md:top-24" aria-label="<?php echo e(__('Mon compte')); ?>">
                    <?php $__currentLoopData = [['customer.dashboard', 'customer.*', 'receipt_long', 'Mes commandes'], ['profile.edit', 'profile.*', 'person', 'Mon profil']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $pattern, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($active = request()->routeIs($pattern)); ?>
                        <a href="<?php echo e(route($route)); ?>" <?php if($active): ?> aria-current="page" <?php endif; ?>
                            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold whitespace-nowrap transition-colors min-h-[44px] <?php echo e($active ? 'bg-primary text-white' : 'text-on-surface-variant hover:bg-surface-container'); ?>">
                            <span aria-hidden="true" class="material-symbols-outlined text-[22px]"><?php echo e($icon); ?></span>
                            <?php echo e(__($label)); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </nav>
            </aside>

            <main class="flex-1 min-w-0">
                <?php if (isset($component)) { $__componentOriginal5b09c79149dfb771c232996af5f9dae4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b09c79149dfb771c232996af5f9dae4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.flash-messages','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flash-messages'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5b09c79149dfb771c232996af5f9dae4)): ?>
<?php $attributes = $__attributesOriginal5b09c79149dfb771c232996af5f9dae4; ?>
<?php unset($__attributesOriginal5b09c79149dfb771c232996af5f9dae4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5b09c79149dfb771c232996af5f9dae4)): ?>
<?php $component = $__componentOriginal5b09c79149dfb771c232996af5f9dae4; ?>
<?php unset($__componentOriginal5b09c79149dfb771c232996af5f9dae4); ?>
<?php endif; ?>
                <?php echo e($slot); ?>

            </main>
        </div>
    </div>

</body>
</html>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/layouts/customer.blade.php ENDPATH**/ ?>