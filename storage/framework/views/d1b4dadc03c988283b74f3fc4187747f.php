<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'Administration'); ?> — <?php echo e(config('app.name')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-surface-container-low text-on-surface font-sans antialiased min-h-screen" x-data="{ nav: false }" x-on:keydown.escape.window="nav = false">

    <?php ($routeIs = fn (...$patterns) => request()->routeIs(...$patterns)); ?>
    <?php ($items = [
        ['admin.dashboard', 'admin.dashboard', 'dashboard', 'Tableau de bord'],
        ['admin.products.index', 'admin.products.*', 'inventory_2', 'Produits'],
        ['admin.categories.index', 'admin.categories.*', 'folder_open', 'Catégories'],
        ['admin.stock.index', 'admin.stock.*', 'warehouse', 'Mouvements de stock'],
        ['admin.orders.index', 'admin.orders.*', 'receipt_long', 'Commandes'],
        ['admin.payment-methods.index', 'admin.payment-methods.*', 'credit_card', 'Moyens de paiement'],
        ['admin.currencies.index', 'admin.currencies.*', 'payments', 'Devises'],
        ['admin.site.edit', 'admin.site.*', 'tune', 'Paramètres du site'],
        ['admin.media.index', 'admin.media.*', 'perm_media', 'Médiathèque'],
        ['admin.languages.index', 'admin.languages.*', 'language', 'Langues'],
        ['admin.translations.index', 'admin.translations.*', 'translate', 'Traductions'],
    ]); ?>

    
    <div x-show="nav" x-cloak class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-on:click="nav = false" x-transition.opacity></div>

    <aside class="fixed left-0 top-0 h-full w-72 bg-night text-white z-50 flex flex-col p-4 transition-transform duration-200 -translate-x-full lg:translate-x-0"
        :class="nav ? '!translate-x-0' : ''" aria-label="Navigation administration">
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-3 py-3 mb-4"><?php if (isset($component)) { $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand','data' => ['light' => true,'subtitle' => 'Administration']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['light' => true,'subtitle' => 'Administration']); ?>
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

        <nav class="flex-1 flex flex-col gap-1 overflow-y-auto">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $pattern, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php ($active = $routeIs($pattern)); ?>
                <a href="<?php echo e(route($route)); ?>" <?php if($active): ?> aria-current="page" <?php endif; ?>
                    class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors min-h-[44px] <?php echo e($active ? 'bg-white text-primary font-bold' : 'text-white/75 font-medium hover:bg-white/10 hover:text-white'); ?>">
                    <span aria-hidden="true" class="material-symbols-outlined <?php echo e($active ? 'text-ember' : ''); ?>" <?php if($active): ?> style="font-variation-settings: 'FILL' 1;" <?php endif; ?>><?php echo e($icon); ?></span>
                    <span class="text-sm"><?php echo e($label); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <div class="mt-auto pt-4 border-t border-white/15 flex flex-col gap-2 shrink-0">
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 px-3 py-3 rounded-xl text-white/75 hover:bg-white/10 hover:text-white transition-colors text-sm font-medium min-h-[44px]">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">storefront</span>
                Voir la boutique
            </a>
            <div class="flex items-center gap-3 px-3 py-2">
                <span class="h-9 w-9 rounded-full bg-ember text-white flex items-center justify-center font-bold text-sm shrink-0"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></span>
                <span class="flex flex-col truncate">
                    <span class="text-sm font-semibold truncate"><?php echo e(auth()->user()->name); ?></span>
                    <span class="text-xs text-white/60 truncate">Administrateur</span>
                </span>
            </div>
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-3 rounded-full border border-white/25 text-sm font-semibold hover:bg-white/10 transition-colors min-h-[44px]">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px]">logout</span>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-72">
        <header class="sticky top-0 h-16 bg-white/95 backdrop-blur border-b border-outline-variant/70 z-30 flex items-center gap-3 px-4 lg:px-8">
            <button type="button" class="lg:hidden h-11 w-11 -ml-2 rounded-full hover:bg-surface-container flex items-center justify-center" x-on:click="nav = true" aria-label="Ouvrir le menu">
                <span aria-hidden="true" class="material-symbols-outlined">menu</span>
            </button>
            <h1 class="font-display font-bold text-lg text-on-surface truncate"><?php echo e($title ?? 'Administration'); ?></h1>
        </header>

        <main class="px-4 lg:px-8 py-6 lg:py-8 min-h-[calc(100vh-4rem)]">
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

</body>
</html>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/layouts/admin.blade.php ENDPATH**/ ?>