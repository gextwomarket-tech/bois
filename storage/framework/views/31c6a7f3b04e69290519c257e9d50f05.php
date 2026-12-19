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
     <?php $__env->slot('title', null, []); ?> <?php echo e(__('Accueil')); ?> — <?php echo e(config('app.name')); ?> <?php $__env->endSlot(); ?>

    <?php ($heroTitle = trim((string) site('home_hero_title'))); ?>
    <?php ($heroParts = preg_split('/(?<=[!.?])\s+/u', $heroTitle, 2)); ?>
    <?php ($filledCategories = $categories->where('products_count', '>', 0)->sortByDesc('products_count')->values()); ?>
    <?php ($heroMedia = site_media('home_hero_media')); ?>
    <?php ($productTotal = $categories->sum('products_count')); ?>

    
    <section class="glow overflow-hidden">
        <div class="container-page grid lg:grid-cols-12 gap-10 lg:gap-12 items-center pt-10 pb-14 lg:pt-14 lg:pb-20">
            <div class="lg:col-span-6 min-w-0">
                <?php if($badge = site('home_hero_badge')): ?>
                    <span class="eyebrow eyebrow-ember"><span aria-hidden="true" class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">local_fire_department</span><?php echo e($badge); ?></span>
                <?php endif; ?>
                <h1 class="font-display font-extrabold text-[36px] leading-[42px] md:text-[52px] md:leading-[58px] text-on-surface mt-5">
                    <?php echo e($heroParts[0]); ?>

                    <?php if(isset($heroParts[1])): ?><span class="block text-primary mt-1"><span class="marker"><?php echo e($heroParts[1]); ?></span></span><?php endif; ?>
                </h1>
                <p class="text-lg text-on-surface-variant mt-5 max-w-xl leading-8"><?php echo e(site('home_hero_subtitle')); ?></p>

                <form action="<?php echo e(route('catalog.index')); ?>" method="GET" role="search" class="mt-8 bg-white rounded-3xl sm:rounded-full border border-outline-variant shadow-lift p-2 flex flex-col sm:flex-row sm:items-center gap-1 max-w-xl">
                    <label class="flex-1 min-w-0 px-4 py-1.5 rounded-full hover:bg-surface-container-low">
                        <span class="block text-[11px] font-bold uppercase tracking-wider"><?php echo e(__('Recherche')); ?></span>
                        <input type="search" name="q" placeholder="<?php echo e(__('Chêne, hêtre…')); ?>" class="w-full border-0 p-0 bg-transparent text-sm focus:ring-0 placeholder:text-on-surface-variant">
                    </label>
                    <span class="hidden sm:block h-9 w-px bg-outline-variant"></span>
                    <label class="sm:w-52 px-4 py-1.5 rounded-full hover:bg-surface-container-low">
                        <span class="block text-[11px] font-bold uppercase tracking-wider"><?php echo e(__('Catégorie')); ?></span>
                        <select name="category" class="w-full border-0 py-0 pl-0 pr-8 bg-transparent text-sm focus:ring-0 cursor-pointer">
                            <option value=""><?php echo e(__('Toutes')); ?></option>
                            <?php $__currentLoopData = $filledCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($cat->slug); ?>"><?php echo e($cat->localized_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </label>
                    <button type="submit" class="btn-primary sm:!h-12 sm:!w-12 sm:!p-0 shrink-0">
                        <span aria-hidden="true" class="material-symbols-outlined">search</span><span class="sm:sr-only"><?php echo e(__('Rechercher')); ?></span>
                    </button>
                </form>

                <ul class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium text-on-surface-variant">
                    <li class="flex items-center gap-1.5"><span aria-hidden="true" class="material-symbols-outlined text-[18px] text-primary">inventory_2</span><?php echo e(__(':count produits', ['count' => $productTotal])); ?></li>
                    <li class="flex items-center gap-1.5"><span aria-hidden="true" class="material-symbols-outlined text-[18px] text-primary">person</span><?php echo e(__('Commande avec ou sans compte')); ?></li>
                    <li class="flex items-center gap-1.5"><span aria-hidden="true" class="material-symbols-outlined text-[18px] text-primary">local_shipping</span><?php echo e(__('Suivi de commande en ligne')); ?></li>
                </ul>
            </div>

            <div class="lg:col-span-6 relative min-w-0">
                <div class="absolute -top-5 -left-5 h-24 w-24 rounded-full border-[10px] border-ember/80 hidden lg:block" aria-hidden="true"></div>
                <div class="relative rounded-[2rem] overflow-hidden aspect-[4/3] lg:aspect-square max-h-[540px] w-full bg-night shadow-lift">
                    <img src="<?php echo e(media_url('products/buches-charme.png')); ?>" alt="" class="absolute inset-0 w-full h-full object-cover" fetchpriority="high">
                    <?php if (isset($component)) { $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-media','data' => ['media' => $heroMedia]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($heroMedia)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $attributes = $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b)): ?>
<?php $component = $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b; ?>
<?php unset($__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b); ?>
<?php endif; ?>
                    <div class="absolute inset-0 bg-night" style="opacity: <?php echo e(min(0.6, (int) site('home_hero_overlay') / 200)); ?>"></div>
                </div>
                <?php if($pick = $featured->first()): ?>
                    <a href="<?php echo e(route('catalog.show', $pick)); ?>" class="absolute left-3 right-3 sm:right-auto sm:-left-6 -bottom-6 flex items-center gap-3 bg-white rounded-2xl shadow-pop p-3 pr-5 sm:max-w-xs hover:shadow-lift transition-shadow">
                        <img src="<?php echo e($pick->image_url); ?>" alt="" class="h-14 w-14 rounded-xl object-cover shrink-0">
                        <span class="min-w-0">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-ember"><?php echo e(__('Sélection')); ?></span>
                            <span class="block text-sm font-semibold truncate"><?php echo e($pick->localized_name); ?></span>
                            <span class="block font-display font-bold text-primary"><?php echo e(money($pick->display_price)); ?></span>
                        </span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <div class="container-page">

        
        <section class="mt-12">
            <div class="flex flex-wrap items-end justify-between gap-3 mb-8">
                <div>
                    <span class="eyebrow"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">grid_view</span><?php echo e(__('Rayons')); ?></span>
                    <h2 class="section-title"><?php echo e(__('Explorez par catégorie')); ?></h2>
                </div>
                <a href="<?php echo e(route('catalog.index')); ?>" class="link-more"><?php echo e(__('Voir tout le catalogue')); ?><span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
            </div>

            
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <?php $__currentLoopData = $filledCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('catalog.index', ['category' => $cat->slug])); ?>" class="group card !rounded-3xl overflow-hidden flex flex-col hover:shadow-lift hover:border-primary transition <?php echo e($i === 0 ? 'col-span-2 row-span-2' : ''); ?>">
                        <span class="relative flex-1 block aspect-[4/3] m-2 rounded-2xl overflow-hidden">
                            <img src="<?php echo e($cat->image_url); ?>" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                        </span>
                        <span class="flex items-center justify-between gap-2 px-4 py-3 <?php echo e($i === 0 ? 'bg-night text-white md:px-6 md:py-5' : 'bg-surface-container-low'); ?>">
                            <span class="min-w-0">
                                <span class="block font-display font-bold leading-tight <?php echo e($i === 0 ? 'text-2xl md:text-3xl' : 'text-sm md:text-base'); ?>"><?php echo e($cat->localized_name); ?></span>
                                <span class="block text-xs mt-0.5 <?php echo e($i === 0 ? 'text-white/75' : 'text-on-surface-variant'); ?>"><?php echo e(__(':count produits', ['count' => $cat->products_count])); ?></span>
                            </span>
                            <span class="h-9 w-9 rounded-full hidden sm:flex items-center justify-center shrink-0 group-hover:bg-ember group-hover:text-white transition-colors <?php echo e($i === 0 ? 'bg-white/15' : 'bg-white text-primary'); ?>"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">arrow_forward</span></span>
                        </span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        
        <section class="mt-20">
            <div class="flex flex-wrap items-end justify-between gap-3 mb-8">
                <div>
                    <span class="eyebrow eyebrow-ember"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">star</span><?php echo e(__('Nouveautés')); ?></span>
                    <h2 class="section-title"><?php echo e(__('Fraîchement arrivés')); ?></h2>
                </div>
                <a href="<?php echo e(route('catalog.index')); ?>" class="link-more"><?php echo e(__('Voir tout')); ?><span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-10">
                <?php $__currentLoopData = $newArrivals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    </div>

    
    <section class="mt-20 bg-surface-container-low py-16">
        <div class="container-page">
            <span class="eyebrow"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">route</span><?php echo e(__('Comment ça marche')); ?></span>
            <h2 class="section-title mb-8"><?php echo e(__('Commander en quatre étapes')); ?></h2>
            <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <?php $__currentLoopData = [['search', 'Choisissez', 'Filtrez par essence, format ou budget.'], ['add_shopping_cart', 'Ajoutez au panier', 'Ajustez les quantités, avec ou sans compte.'], ['payments', 'Réglez', 'Sélectionnez le moyen de paiement qui vous convient.'], ['local_shipping', 'Suivez', 'Consultez l\'avancement avec votre numéro de commande.']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => [$icon, $title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="card p-6">
                        <div class="flex items-center justify-between">
                            <span class="h-12 w-12 rounded-2xl bg-primary-fixed text-primary flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined"><?php echo e($icon); ?></span></span>
                            <span class="font-display font-extrabold text-4xl text-surface-dim" aria-hidden="true"><?php echo e($n + 1); ?></span>
                        </div>
                        <h3 class="font-bold text-lg mt-5"><?php echo e(__($title)); ?></h3>
                        <p class="text-sm text-on-surface-variant mt-1.5 leading-6"><?php echo e(__($text)); ?></p>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
        </div>
    </section>

    <div class="container-page">
        
        <?php if($promotions->isNotEmpty()): ?>
        <section class="mt-20">
            <span class="eyebrow eyebrow-ember"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">sell</span><?php echo e(__('Bons plans')); ?></span>
            <h2 class="section-title mb-8"><?php echo e(__('Promotions du moment')); ?></h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <?php $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('catalog.show', $promo)); ?>" class="group card p-3 flex gap-4 sm:gap-5 items-center hover:shadow-lift transition-shadow">
                        <img src="<?php echo e($promo->image_url); ?>" alt="" loading="lazy" class="w-28 h-28 sm:w-44 sm:h-44 rounded-xl object-cover shrink-0">
                        <div class="min-w-0">
                            <span class="badge bg-ember text-white">-<?php echo e(round(100 - ($promo->sale_price / $promo->price) * 100)); ?>%</span>
                            <h3 class="font-bold text-base sm:text-lg mt-2 line-clamp-2 group-hover:text-primary"><?php echo e($promo->localized_name); ?></h3>
                            <p class="mt-3 flex items-baseline gap-3 flex-wrap">
                                <span class="font-display font-bold text-2xl text-primary"><?php echo e(money($promo->sale_price)); ?></span>
                                <span class="line-through text-outline"><?php echo e(money($promo->price)); ?></span>
                            </p>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
        <?php endif; ?>

        
        <?php if($featuredCategory && $featured->isNotEmpty()): ?>
        <section class="mt-20 rounded-3xl bg-night text-white overflow-hidden">
            <div class="grid lg:grid-cols-2">
                <div class="p-8 md:p-12 flex flex-col justify-center">
                    <span class="eyebrow !bg-white/10 !text-sun self-start"><?php echo e(__('À la une')); ?></span>
                    <h2 class="font-display font-bold text-3xl md:text-4xl mt-4"><?php echo e($featuredCategory->localized_name); ?></h2>
                    <p class="text-white/75 mt-4 leading-7 max-w-md"><?php echo e($featuredCategory->localized_description); ?></p>
                    <a href="<?php echo e(route('catalog.index', ['category' => $featuredCategory->slug])); ?>" class="btn-primary self-start mt-8"><?php echo e(__('Voir la gamme')); ?><span aria-hidden="true" class="material-symbols-outlined text-[20px]">arrow_forward</span></a>
                </div>
                <div class="grid grid-cols-2 gap-3 p-3">
                    <?php $__currentLoopData = $featured->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('catalog.show', $item)); ?>" class="group relative rounded-2xl overflow-hidden aspect-square bg-white">
                            <img src="<?php echo e($item->image_url); ?>" alt="<?php echo e($item->localized_name); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute left-2 bottom-2 badge bg-white text-on-surface shadow-card"><?php echo e(money($item->display_price)); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        
        <section class="mt-20">
            <span class="eyebrow"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">menu_book</span><?php echo e(__('Conseils')); ?></span>
            <h2 class="section-title"><?php echo e(__('Bien se chauffer au bois')); ?></h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <?php $__currentLoopData = [['buches-hetre.jpg', 'Choisir son bois', 'Préférez un bois sec, à moins de 20 % d\'humidité : il chauffe mieux et encrasse moins le conduit.'], ['granules-sac.png', 'Conserver ses granulés', 'Gardez les sacs fermés, au sec et sans contact direct avec le sol.'], ['range-buches-acier.png', 'Stocker ses bûches', 'Sous abri, surélevées et aérées : le bois reste sec jusqu\'à la flambée.']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ti => [$img, $t, $d]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="group card overflow-hidden">
                        <div class="aspect-[16/10] overflow-hidden bg-surface-container">
                            <img src="<?php echo e(site_media('home_tip_'.($ti + 1).'_image')['src'] ?? media_url('products/'.$img)); ?>" alt="" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-5">
                            <h3 class="font-bold text-lg"><?php echo e(__($t)); ?></h3>
                            <p class="text-sm text-on-surface-variant mt-1.5 leading-6"><?php echo e(__($d)); ?></p>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        
        <section class="mt-20 rounded-3xl bg-secondary-fixed p-8 md:p-14 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="max-w-xl">
                <h2 class="font-display font-bold text-3xl"><?php echo e(__('Une question avant de commander ?')); ?></h2>
                <p class="text-on-surface-variant mt-3"><?php echo e(__('Essence, quantité, format : contactez-nous, nous vous aidons à choisir.')); ?></p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <?php if($phone = site('phone')): ?><a href="tel:<?php echo e(preg_replace('/[^+\d]/', '', $phone)); ?>" class="btn-brand"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">call</span><?php echo e($phone); ?></a><?php endif; ?>
                <?php if($email = site('email')): ?><a href="mailto:<?php echo e($email); ?>" class="btn-outline"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">mail</span><?php echo e(__('Nous écrire')); ?></a><?php endif; ?>
            </div>
        </section>
    </div>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/home.blade.php ENDPATH**/ ?>