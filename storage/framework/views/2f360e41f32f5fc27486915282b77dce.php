<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#12503a">
    <?php if(prototype_mode()): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
    <title><?php echo e($title ?? config('app.name')); ?></title>
    <?php if (isset($component)) { $__componentOriginald050fa5b98cbeaa936fc20542bf4c0d7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald050fa5b98cbeaa936fc20542bf4c0d7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.head-icons','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('head-icons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald050fa5b98cbeaa936fc20542bf4c0d7)): ?>
<?php $attributes = $__attributesOriginald050fa5b98cbeaa936fc20542bf4c0d7; ?>
<?php unset($__attributesOriginald050fa5b98cbeaa936fc20542bf4c0d7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald050fa5b98cbeaa936fc20542bf4c0d7)): ?>
<?php $component = $__componentOriginald050fa5b98cbeaa936fc20542bf4c0d7; ?>
<?php unset($__componentOriginald050fa5b98cbeaa936fc20542bf4c0d7); ?>
<?php endif; ?>
    <script>
        window.__CART__ = <?php echo json_encode(\App\Services\Cart::summary()); ?>;
        window.__I18N__ = <?php echo json_encode([
            'add_error' => __("Impossible d'ajouter ce produit au panier."),
            'update_error' => __('Impossible de mettre à jour le panier.'),
            'remove_error' => __('Impossible de retirer ce produit.'),
            'form_errors' => __('Veuillez corriger les erreurs du formulaire.'),
            'generic_error' => __('Une erreur est survenue, merci de réessayer.'),
            'sending' => __('Envoi en cours…'),
            'items_count' => __('Sous-total (:count article(s))'),
            'per_unit' => __('/ unité'),
            'card_invalid' => __('Vérifiez les informations de votre carte.'),
            'card_number_invalid' => __('Numéro de carte invalide.'),
            'card_expiry_invalid' => __("Date d'expiration invalide ou dépassée."),
            'card_cvc_invalid' => __('Code de sécurité invalide.'),
            'card_holder_required' => __('Nom du titulaire requis.'),
        ]); ?>;
    </script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-white text-on-surface font-sans text-body-md antialiased min-h-screen flex flex-col selection:bg-sun selection:text-on-surface">

    <?php if (isset($component)) { $__componentOriginal7cfab914afdd05940201ca0b2cbc009b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7cfab914afdd05940201ca0b2cbc009b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.toast','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7cfab914afdd05940201ca0b2cbc009b)): ?>
<?php $attributes = $__attributesOriginal7cfab914afdd05940201ca0b2cbc009b; ?>
<?php unset($__attributesOriginal7cfab914afdd05940201ca0b2cbc009b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7cfab914afdd05940201ca0b2cbc009b)): ?>
<?php $component = $__componentOriginal7cfab914afdd05940201ca0b2cbc009b; ?>
<?php unset($__componentOriginal7cfab914afdd05940201ca0b2cbc009b); ?>
<?php endif; ?>

    <?php ($catNav = \App\Models\Category::withCount(['products' => fn ($q) => $q->active()])->orderBy('name')->get()->where('products_count', '>', 0)); ?>
    <?php ($catIcons = [
        'bois-de-chauffage' => 'forest', 'bois-de-feu-dans-les-filets' => 'shopping_basket', 'briquettes-de-bois' => 'view_module',
        'granules-de-bois' => 'grain', 'allume-feu' => 'local_fire_department', 'stockage-du-bois' => 'warehouse',
        'charbon-de-bois' => 'outdoor_grill', 'bois-de-fumage' => 'air', 'cheminee-de-jardin' => 'fireplace',
    ]); ?>
    <?php ($accountUrl = auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard')) : route('login')); ?>

    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[200] focus:bg-white focus:px-4 focus:py-2 focus:rounded-lg focus:shadow-pop"><?php echo e(__('Aller au contenu')); ?></a>

    <header class="bg-white w-full sticky top-0 z-50 border-b border-outline-variant transition-shadow" x-data="{ scrolled: false, menu: false }" x-on:scroll.window="scrolled = window.scrollY > 4" x-on:keydown.escape.window="menu = false" :class="scrolled ? 'shadow-bar' : ''">
        <div class="container-page h-[72px] flex items-center justify-between gap-3">
            <a href="<?php echo e(route('home')); ?>" class="shrink-0" aria-label="<?php echo e(config('app.name')); ?>"><?php if (isset($component)) { $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925 = $component; } ?>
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

            <?php if (! ($minimalHeader)): ?>
                <nav class="hidden xl:flex items-center gap-1 text-sm font-semibold whitespace-nowrap" aria-label="<?php echo e(__('Navigation principale')); ?>">
                    <?php $__currentLoopData = [['catalog.index', 'Boutique'], ['landing', 'Offres'], ['tracking.index', 'Suivi']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$r, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route($r)); ?>" <?php if(request()->routeIs($r)): ?> aria-current="page" <?php endif; ?> class="px-3.5 py-2 rounded-full transition-colors <?php echo e(request()->routeIs($r) ? 'bg-primary-fixed text-primary' : 'hover:bg-surface-container'); ?>"><?php echo e(__($label)); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </nav>

                <form action="<?php echo e(route('catalog.index')); ?>" method="GET" role="search" class="hidden md:flex flex-1 max-w-sm">
                    <label for="header-search" class="sr-only"><?php echo e(__('Rechercher')); ?></label>
                    <div class="flex items-center w-full rounded-full border border-outline-variant bg-white shadow-card focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/10 transition pl-5 pr-1.5 py-1.5 gap-2">
                        <input id="header-search" name="q" value="<?php echo e(request('q')); ?>" type="search" placeholder="<?php echo e(__('Chêne, granulés, briquettes…')); ?>"
                            class="flex-1 min-w-0 bg-transparent border-0 p-0 focus:ring-0 text-sm font-medium placeholder:text-on-surface-variant">
                        <button type="submit" class="h-9 w-9 rounded-full bg-ember text-white flex items-center justify-center shrink-0 hover:bg-secondary" aria-label="<?php echo e(__('Rechercher')); ?>">
                            <span aria-hidden="true" class="material-symbols-outlined text-[20px]">search</span>
                        </button>
                    </div>
                </form>
            <?php endif; ?>

            <div class="flex items-center gap-1 shrink-0">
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
                <a href="<?php echo e($accountUrl); ?>" class="flex items-center justify-center h-11 w-11 rounded-full hover:bg-surface-container transition-colors" title="<?php echo e(__('Mon compte')); ?>" aria-label="<?php echo e(__('Mon compte')); ?>">
                    <?php if(auth()->guard()->check()): ?>
                        <span class="h-8 w-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-bold"><?php echo e(mb_strtoupper(mb_substr(auth()->user()->name, 0, 1))); ?></span>
                    <?php else: ?>
                        <span aria-hidden="true" class="material-symbols-outlined">person</span>
                    <?php endif; ?>
                </a>
                <?php if (isset($component)) { $__componentOriginala32627060d5b3186f4e04da2f7943d9c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala32627060d5b3186f4e04da2f7943d9c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cart-dropdown','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cart-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala32627060d5b3186f4e04da2f7943d9c)): ?>
<?php $attributes = $__attributesOriginala32627060d5b3186f4e04da2f7943d9c; ?>
<?php unset($__attributesOriginala32627060d5b3186f4e04da2f7943d9c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala32627060d5b3186f4e04da2f7943d9c)): ?>
<?php $component = $__componentOriginala32627060d5b3186f4e04da2f7943d9c; ?>
<?php unset($__componentOriginala32627060d5b3186f4e04da2f7943d9c); ?>
<?php endif; ?>
                <?php if (! ($minimalHeader)): ?>
                    <button type="button" x-on:click="menu = !menu" :aria-expanded="menu" class="xl:hidden h-11 w-11 rounded-full hover:bg-surface-container flex items-center justify-center" aria-label="<?php echo e(__('Menu')); ?>">
                        <span aria-hidden="true" class="material-symbols-outlined" x-text="menu ? 'close' : 'menu'">menu</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <?php if (! ($minimalHeader)): ?>
            <nav x-show="menu" x-cloak x-transition class="xl:hidden container-page pb-3 flex flex-col gap-1 text-base font-semibold" aria-label="<?php echo e(__('Menu')); ?>">
                <?php $__currentLoopData = [['home', 'Accueil', 'home'], ['catalog.index', 'Boutique', 'storefront'], ['landing', 'Offres', 'sell'], ['tracking.index', 'Suivi de commande', 'local_shipping']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$r, $label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route($r)); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo e(request()->routeIs($r) ? 'bg-primary-fixed text-primary' : 'hover:bg-surface-container'); ?>"><span aria-hidden="true" class="material-symbols-outlined"><?php echo e($icon); ?></span><?php echo e(__($label)); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>

            <form action="<?php echo e(route('catalog.index')); ?>" method="GET" role="search" class="md:hidden container-page pb-3">
                <div class="flex items-center rounded-full border border-outline-variant shadow-card pl-4 pr-1.5 py-1.5 gap-2">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-on-surface-variant">search</span>
                    <input name="q" value="<?php echo e(request('q')); ?>" type="search" aria-label="<?php echo e(__('Rechercher')); ?>" placeholder="<?php echo e(__('Chêne, granulés, briquettes…')); ?>" class="flex-1 min-w-0 bg-transparent border-0 p-0 focus:ring-0 text-base font-medium">
                </div>
            </form>

            <?php if(request()->routeIs('home', 'catalog.*')): ?>
                <nav aria-label="<?php echo e(__('Catégories')); ?>" class="container-page">
                    <ul class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-3 pr-10 [mask-image:linear-gradient(to_right,#000_92%,transparent)]">
                        <?php ($allActive = request()->routeIs('catalog.index') && ! request('category')); ?>
                        <li><a href="<?php echo e(route('catalog.index')); ?>" class="chip whitespace-nowrap !py-1.5 !px-3 !text-[13px] <?php echo e($allActive ? 'chip-active' : ''); ?>"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">apps</span><?php echo e(__('Tout')); ?></a></li>
                        <?php $__currentLoopData = $catNav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $navCat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e(route('catalog.index', ['category' => $navCat->slug])); ?>" class="chip whitespace-nowrap !py-1.5 !px-3 !text-[13px] <?php echo e(request('category') === $navCat->slug ? 'chip-active' : ''); ?>"><span aria-hidden="true" class="material-symbols-outlined text-[18px]"><?php echo e($catIcons[$navCat->slug] ?? 'category'); ?></span><?php echo e($navCat->localized_name); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </header>

    <div class="container-page pt-4 empty:hidden">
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
    </div>

    <main id="contenu" class="flex-grow w-full">
        <?php echo e($slot); ?>

    </main>

    <footer class="relative overflow-hidden bg-night text-white w-full mt-20">
        <?php if(prototype_mode()): ?>
            <p aria-hidden="true" class="pointer-events-none select-none absolute inset-x-0 top-1/2 -translate-y-1/2 -rotate-12 text-center font-display font-extrabold text-[17vw] leading-none tracking-widest text-white/[0.05]"><?php echo e(mb_strtoupper(site('prototype_label'))); ?></p>
            <p role="note" class="relative bg-sun text-night text-center text-sm font-bold px-4 py-2.5"><?php echo e(__(':label de démonstration : aucune commande ne sera livrée et aucun paiement n\'est demandé.', ['label' => site('prototype_label')])); ?></p>
        <?php endif; ?>
        <div class="relative container-page py-14">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-4 flex flex-col gap-4">
                    <?php if (isset($component)) { $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand','data' => ['light' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['light' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $attributes = $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $component = $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?>
                    <p class="text-sm text-white/70 max-w-xs leading-6"><?php echo e(site('footer_about')); ?></p>
                    <?php ($socials = array_filter(['facebook' => 'Facebook', 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'], fn ($label, $k) => site($k), ARRAY_FILTER_USE_BOTH)); ?>
                    <?php if($socials): ?>
                        <div class="flex flex-wrap gap-2">
                            <?php $__currentLoopData = $socials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(site($k)); ?>" target="_blank" rel="noopener noreferrer" class="rounded-full border border-white/25 px-3 py-1.5 text-xs font-semibold hover:bg-white/10"><?php echo e($label); ?></a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-sun"><?php echo e(__('Catégories')); ?></h2>
                    <nav class="flex flex-col gap-2 text-sm text-white/75">
                        <?php $__currentLoopData = $catNav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $navCat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('catalog.index', ['category' => $navCat->slug])); ?>" class="hover:text-white hover:underline"><?php echo e($navCat->localized_name); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </nav>
                </div>

                <div class="lg:col-span-2 flex flex-col gap-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-sun"><?php echo e(__('Liens utiles')); ?></h2>
                    <nav class="flex flex-col gap-2 text-sm text-white/75">
                        <a href="<?php echo e(route('landing')); ?>" class="hover:text-white hover:underline"><?php echo e(__('Offres')); ?></a>
                        <a href="<?php echo e(route('tracking.index')); ?>" class="hover:text-white hover:underline"><?php echo e(__('Suivi de commande')); ?></a>
                        <a href="<?php echo e(route('cart.index')); ?>" class="hover:text-white hover:underline"><?php echo e(__('Mon panier')); ?></a>
                        <a href="<?php echo e(route('legal')); ?>" class="hover:text-white hover:underline"><?php echo e(__('Mentions légales')); ?></a>
                        <a href="<?php echo e(route('terms')); ?>" class="hover:text-white hover:underline"><?php echo e(__('Conditions générales de vente')); ?></a>
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-white hover:underline"><?php echo e(__('Mon espace')); ?></a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="hover:text-white hover:underline"><?php echo e(__('Connexion')); ?></a>
                            <a href="<?php echo e(route('register')); ?>" class="hover:text-white hover:underline"><?php echo e(__('Créer un compte')); ?></a>
                        <?php endif; ?>
                    </nav>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-sun"><?php echo e(__('Contact')); ?></h2>
                    <div class="flex flex-col gap-3 text-sm text-white/75">
                        <?php if($phone = site('phone')): ?><a href="tel:<?php echo e(preg_replace('/[^+\d]/', '', $phone)); ?>" class="flex items-center gap-2 hover:text-white"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">call</span><?php echo e($phone); ?></a><?php endif; ?>
                        <?php if($email = site('email')): ?><a href="mailto:<?php echo e($email); ?>" class="flex items-center gap-2 hover:text-white break-all"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">mail</span><?php echo e($email); ?></a><?php endif; ?>
                        <?php if($address = site('address')): ?><span class="flex items-start gap-2"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">location_on</span><?php echo e($address); ?></span><?php endif; ?>
                        <?php if($hours = site('hours')): ?><span class="flex items-center gap-2"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">schedule</span><?php echo e($hours); ?></span><?php endif; ?>
                        <?php if($whatsapp = site('whatsapp')): ?><a href="https://wa.me/<?php echo e(preg_replace('/\D/', '', $whatsapp)); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 hover:text-white"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">chat</span>WhatsApp</a><?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-white/15 flex flex-col md:flex-row justify-between items-center gap-3 text-xs text-white/60">
                <p class="text-center md:text-left">
                    &copy; <?php echo e(date('Y')); ?> <?php echo e(site('company_name') ?: config('app.name')); ?>. <?php echo e(site('copyright')); ?>

                    <?php if(site('siret')): ?>· SIRET <?php echo e(site('siret')); ?><?php endif; ?>
                    <?php if(site('vat_number')): ?>· <?php echo e(__('TVA')); ?> <?php echo e(site('vat_number')); ?><?php endif; ?>
                </p>
                <nav class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2" aria-label="<?php echo e(__('Informations légales')); ?>">
                    <a href="<?php echo e(route('legal')); ?>" class="underline underline-offset-2 hover:text-white"><?php echo e(__('Mentions légales')); ?></a>
                    <a href="<?php echo e(route('terms')); ?>" class="underline underline-offset-2 hover:text-white"><?php echo e(__('Conditions générales de vente')); ?></a>
                </nav>
            </div>
        </div>
    </footer>

</body>
</html>
<?php /**PATH C:\Users\Yotokod\Documents\bois\resources\views/layouts/storefront.blade.php ENDPATH**/ ?>