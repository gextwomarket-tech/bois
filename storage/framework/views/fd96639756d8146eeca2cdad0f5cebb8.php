<?php if (isset($component)) { $__componentOriginal2f1a0b43b0f4913ab52eb9d7d7a32462 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2f1a0b43b0f4913ab52eb9d7d7a32462 = $attributes; } ?>
<?php $component = App\View\Components\StorefrontLayout::resolve(['minimalHeader' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('storefront-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\StorefrontLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> <?php echo e(__('Offres bois de chauffage & pellets')); ?> — <?php echo e(config('app.name')); ?> <?php $__env->endSlot(); ?>

    <?php
        $filterKeys = ['category', 'min_price', 'max_price', 'in_stock'];
        $activeCount = collect($filterKeys)->filter(fn ($k) => request()->filled($k))->count();
        $activeCategory = $categories->firstWhere('slug', request('category'));
        $anchor = route('landing').'#catalogue';
        $steps = [
            ['icon' => 'search', 'title' => __('Choisissez'), 'text' => __('Votre bois dans le catalogue')],
            ['icon' => 'shopping_cart_checkout', 'title' => __('Commandez'), 'text' => __('Paiement à l\'étape de commande')],
            ['icon' => 'local_shipping', 'title' => __('Recevez'), 'text' => __('Livré chez vous')],
        ];
        $faqs = [
            ['q' => __('Comment passer commande ?'), 'a' => __('Ajoutez vos produits au panier, validez la commande puis choisissez votre moyen de paiement. Vous recevez une confirmation avec votre numéro de commande.')],
            ['q' => __('Quels sont les moyens de paiement ?'), 'a' => __('Les moyens de paiement disponibles s\'affichent à l\'étape de commande, avec leurs éventuels frais.')],
            ['q' => __('Où livrez-vous ?'), 'a' => __('Indiquez votre adresse lors de la commande. Pour confirmer la desserte de votre secteur et les délais, contactez-nous avant de commander.')],
            ['q' => __('Votre bois est-il sec ?'), 'a' => __('Le bois séché au four est annoncé à moins de 20 % d\'humidité, prêt à brûler. Le détail figure sur chaque fiche produit.')],
            ['q' => __('Qu\'est-ce qu\'un stère ?'), 'a' => __('Un stère correspond à 1 m³ de bûches empilées (volume apparent). Les produits vendus au stère l\'indiquent dans leur nom.')],
            ['q' => __('Comment suivre ma commande ?'), 'a' => __('Rendez-vous sur la page de suivi et saisissez votre numéro de commande et votre adresse e-mail.')],
        ];
    ?>

    
    <section class="relative overflow-hidden bg-night text-white" aria-labelledby="lp-title">
        <?php if($landingMedia = site_media('landing_hero_media')): ?>
            <?php if (isset($component)) { $__componentOriginal5453cba5fe20a58ec4fd08c2b320f92b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5453cba5fe20a58ec4fd08c2b320f92b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-media','data' => ['media' => $landingMedia]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['media' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($landingMedia)]); ?>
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
            <div class="absolute inset-0 bg-night/80"></div>
        <?php endif; ?>
        <div class="absolute -right-16 -top-20 h-72 w-72 rounded-full bg-ember/40 blur-3xl" aria-hidden="true"></div>
        <div class="relative container-page py-14 md:py-20 text-center">
            <span class="eyebrow !bg-white/10 !text-sun"><?php echo e(__('Offres de saison')); ?></span>
            <h1 id="lp-title" class="font-display font-extrabold text-3xl md:text-5xl mt-5"><?php echo e(__('Votre bois de chauffage, livré chez vous')); ?></h1>
            <p class="text-white/80 text-lg mt-4 max-w-xl mx-auto"><?php echo e(__('Bois sec, pellets et allume-feu : commandez en quelques clics.')); ?></p>
            <a href="#catalogue" class="btn-primary mt-8"><?php echo e(__('Voir les offres')); ?><span aria-hidden="true" class="material-symbols-outlined text-[20px]">arrow_downward</span></a>
        </div>
    </section>

    <div class="container-page">

        
        <section class="relative -mt-7" aria-label="<?php echo e(__('Comment commander')); ?>">
            <ol class="grid sm:grid-cols-3 gap-3">
                <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="card shadow-lift flex items-center gap-4 p-4">
                        <span class="shrink-0 h-12 w-12 rounded-2xl bg-primary-fixed text-primary flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined"><?php echo e($step['icon']); ?></span></span>
                        <span class="min-w-0">
                            <span class="block font-bold leading-tight"><?php echo e($i + 1); ?>. <?php echo e($step['title']); ?></span>
                            <span class="block text-sm text-on-surface-variant"><?php echo e($step['text']); ?></span>
                        </span>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
        </section>

        
        <section id="catalogue" class="mt-16 scroll-mt-24" x-data="{ filters: false }" x-on:keydown.escape.window="filters = false">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-5">
                <div class="min-w-0">
                    <h2 class="font-display font-bold text-3xl text-on-surface"><?php echo e($activeCategory?->localized_name ?? __('Catalogue complet')); ?></h2>
                    <p class="text-on-surface-variant mt-1" aria-live="polite"><?php echo e(__(':count produit(s) trouvé(s)', ['count' => $products->total()])); ?></p>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" x-on:click="filters = true" class="btn-outline btn-sm" aria-haspopup="dialog">
                        <span aria-hidden="true" class="material-symbols-outlined text-[20px]">tune</span> <?php echo e(__('Filtres')); ?>

                        <?php if($activeCount): ?><span class="h-5 w-5 rounded-full bg-on-surface text-white text-xs flex items-center justify-center"><?php echo e($activeCount); ?></span><?php endif; ?>
                    </button>

                    <form action="<?php echo e($anchor); ?>" method="GET" class="flex items-center">
                        <?php $__currentLoopData = request()->except(['sort', 'page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($value); ?>">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <label class="sr-only" for="lp-sort"><?php echo e(__('Trier par :')); ?></label>
                        <select name="sort" id="lp-sort" onchange="this.form.submit()" class="rounded-full border border-on-surface/80 bg-white py-2.5 pl-4 pr-9 text-sm font-semibold focus:ring-2 focus:ring-ember/30 focus:border-on-surface">
                            <option value="" <?php if(! request('sort')): echo 'selected'; endif; ?>><?php echo e(__('Plus récents')); ?></option>
                            <option value="price_asc" <?php if(request('sort') === 'price_asc'): echo 'selected'; endif; ?>><?php echo e(__('Prix : Croissant')); ?></option>
                            <option value="price_desc" <?php if(request('sort') === 'price_desc'): echo 'selected'; endif; ?>><?php echo e(__('Prix : Décroissant')); ?></option>
                            <option value="name" <?php if(request('sort') === 'name'): echo 'selected'; endif; ?>><?php echo e(__('Nom (A-Z)')); ?></option>
                        </select>
                    </form>
                </div>
            </div>

            <?php if($activeCount): ?>
                <div class="flex flex-wrap items-center gap-2 mb-6">
                    <?php $__currentLoopData = ['category' => $activeCategory?->localized_name, 'min_price' => request('min_price') ? 'Min '.request('min_price').' '.current_currency()->symbol : null, 'max_price' => request('max_price') ? 'Max '.request('max_price').' '.current_currency()->symbol : null, 'in_stock' => request('in_stock') ? __('En stock uniquement') : null]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(request()->filled($key)): ?>
                            <a href="<?php echo e(route('landing', request()->except([$key, 'page']))); ?>#catalogue" class="chip chip-active" aria-label="<?php echo e(__('Retirer')); ?>">
                                <?php echo e($label ?? request($key)); ?> <span aria-hidden="true" class="material-symbols-outlined text-[16px]">close</span>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($anchor); ?>" class="text-sm font-semibold underline underline-offset-4 ml-1"><?php echo e(__('Réinitialiser')); ?></a>
                </div>
            <?php endif; ?>

            <?php if($products->isEmpty()): ?>
                <div class="card p-12 text-center">
                    <span aria-hidden="true" class="material-symbols-outlined text-5xl text-outline">search_off</span>
                    <p class="text-lg font-semibold mt-2"><?php echo e(__('Aucun produit ne correspond à ces filtres.')); ?></p>
                    <a href="<?php echo e($anchor); ?>" class="btn-brand mt-5"><?php echo e(__('Réinitialiser')); ?></a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-10">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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

                <div class="mt-12 flex justify-center">
                    <?php echo e($products->onEachSide(1)->links()); ?>

                </div>
            <?php endif; ?>

            
            <div x-show="filters" x-cloak class="fixed inset-0 z-[90] flex items-end sm:items-center justify-center p-0 sm:p-6" role="dialog" aria-modal="true" aria-label="<?php echo e(__('Filtres')); ?>">
                <div class="absolute inset-0 bg-black/50" x-on:click="filters = false" x-transition.opacity></div>
                <form action="<?php echo e($anchor); ?>" method="GET"
                    x-show="filters" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                    class="relative bg-white w-full sm:max-w-lg rounded-t-2xl sm:rounded-2xl shadow-pop max-h-[90vh] flex flex-col">
                    <?php if(request('sort')): ?><input type="hidden" name="sort" value="<?php echo e(request('sort')); ?>"><?php endif; ?>

                    <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/70">
                        <button type="button" x-on:click="filters = false" class="h-9 w-9 -ml-2 rounded-full hover:bg-surface-container flex items-center justify-center" aria-label="<?php echo e(__('Fermer')); ?>"><span aria-hidden="true" class="material-symbols-outlined">close</span></button>
                        <h2 class="font-bold text-base"><?php echo e(__('Filtres')); ?></h2>
                        <span class="w-9"></span>
                    </div>

                    <div class="overflow-y-auto px-6 py-5 flex flex-col gap-7">
                        <fieldset>
                            <legend class="font-bold text-lg mb-3"><?php echo e(__('Catégorie')); ?></legend>
                            <div class="flex flex-wrap gap-2">
                                <label class="cursor-pointer"><input class="peer sr-only" type="radio" name="category" value="" <?php if(! request('category')): echo 'checked'; endif; ?>><span class="chip peer-checked:chip-active peer-focus-visible:ring-2 peer-focus-visible:ring-ember"><?php echo e(__('Toutes les catégories')); ?></span></label>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="cursor-pointer"><input class="peer sr-only" type="radio" name="category" value="<?php echo e($cat->slug); ?>" <?php if(request('category') === $cat->slug): echo 'checked'; endif; ?>><span class="chip peer-checked:chip-active peer-focus-visible:ring-2 peer-focus-visible:ring-ember"><?php echo e($cat->localized_name); ?></span></label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend class="font-bold text-lg mb-3"><?php echo e(__('Prix')); ?> (<?php echo e(current_currency()->symbol); ?>)</legend>
                            <div class="flex items-center gap-3">
                                <div class="flex-1"><label for="lp-min" class="text-xs text-on-surface-variant"><?php echo e(__('Min')); ?></label><input class="field" id="lp-min" type="number" inputmode="decimal" name="min_price" value="<?php echo e(request('min_price')); ?>" min="0" placeholder="0"></div>
                                <span class="pt-5 text-outline">—</span>
                                <div class="flex-1"><label for="lp-max" class="text-xs text-on-surface-variant"><?php echo e(__('Max')); ?></label><input class="field" id="lp-max" type="number" inputmode="decimal" name="max_price" value="<?php echo e(request('max_price')); ?>" min="0" placeholder="∞"></div>
                            </div>
                        </fieldset>

                        <label class="flex items-center justify-between gap-4 cursor-pointer">
                            <span class="font-semibold"><?php echo e(__('En stock uniquement')); ?></span>
                            <input type="checkbox" name="in_stock" value="1" <?php if(request('in_stock')): echo 'checked'; endif; ?> class="h-6 w-6 rounded-md border-outline text-primary focus:ring-primary">
                        </label>
                    </div>

                    <div class="flex items-center justify-between px-6 py-4 border-t border-outline-variant/70">
                        <a href="<?php echo e($anchor); ?>" class="text-sm font-semibold underline underline-offset-4"><?php echo e(__('Réinitialiser')); ?></a>
                        <button type="submit" class="btn-brand"><?php echo e(__('Appliquer')); ?></button>
                    </div>
                </form>
            </div>
        </section>

        
        <section class="mt-20 max-w-3xl mx-auto" aria-labelledby="lp-faq-title" x-data="{ open: 0 }">
            <div class="text-center mb-8">
                <span class="eyebrow eyebrow-ember"><?php echo e(__('FAQ')); ?></span>
                <h2 id="lp-faq-title" class="section-title"><?php echo e(__('Les questions qu\'on nous pose au coin du feu')); ?></h2>
            </div>
            <ul class="flex flex-col gap-3">
                <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="card transition-colors" :class="open === <?php echo e($i); ?> ? '!border-primary' : ''">
                        <button type="button" class="w-full flex items-center justify-between gap-4 p-5 text-left font-bold min-h-[56px]"
                            x-on:click="open = open === <?php echo e($i); ?> ? null : <?php echo e($i); ?>" :aria-expanded="open === <?php echo e($i); ?>" aria-controls="lp-faq-<?php echo e($i); ?>" id="lp-faq-btn-<?php echo e($i); ?>">
                            <span><?php echo e($faq['q']); ?></span>
                            <span aria-hidden="true" class="material-symbols-outlined shrink-0 text-primary transition-transform duration-300" :class="open === <?php echo e($i); ?> ? 'rotate-45' : ''">add</span>
                        </button>
                        <div id="lp-faq-<?php echo e($i); ?>" role="region" aria-labelledby="lp-faq-btn-<?php echo e($i); ?>" x-show="open === <?php echo e($i); ?>" x-transition.opacity <?php if($i): ?> x-cloak <?php endif; ?>>
                            <p class="px-5 pb-5 text-on-surface-variant leading-7">
                                <?php echo e($faq['a']); ?>

                                <?php if($i === 5): ?><a href="<?php echo e(route('tracking.index')); ?>" class="underline underline-offset-4 font-semibold text-primary"><?php echo e(__('Suivre ma commande')); ?></a><?php endif; ?>
                            </p>
                        </div>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/landing/index.blade.php ENDPATH**/ ?>