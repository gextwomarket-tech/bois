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
     <?php $__env->slot('title', null, []); ?> <?php echo e(__('Boutique')); ?> — <?php echo e(config('app.name')); ?> <?php $__env->endSlot(); ?>

    <?php ($activeCount = collect(['category', 'min_price', 'max_price', 'in_stock'])->filter(fn ($k) => request()->filled($k))->count()); ?>
    <?php ($activeCategory = $categories->firstWhere('slug', request('category'))); ?>

    <div x-data="{ filters: false }" x-on:keydown.escape.window="filters = false">

        <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => $activeCategory?->localized_name ?? __('Boutique'),'subtitle' => __(':count produit(s) trouvé(s)', ['count' => $products->total()]).(request('q') ? ' — « '.request('q').' »' : ''),'eyebrow' => __('Catalogue'),'icon' => 'storefront','items' => $activeCategory ? [['label' => __('Boutique'), 'url' => route('catalog.index')], ['label' => $activeCategory->localized_name]] : [['label' => __('Boutique')]]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($activeCategory?->localized_name ?? __('Boutique')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__(':count produit(s) trouvé(s)', ['count' => $products->total()]).(request('q') ? ' — « '.request('q').' »' : '')),'eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Catalogue')),'icon' => 'storefront','items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($activeCategory ? [['label' => __('Boutique'), 'url' => route('catalog.index')], ['label' => $activeCategory->localized_name]] : [['label' => __('Boutique')]])]); ?>
            <button type="button" x-on:click="filters = true" class="btn-outline btn-sm">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">tune</span> <?php echo e(__('Filtres')); ?>

                <?php if($activeCount): ?><span class="h-5 w-5 rounded-full bg-primary text-white text-xs flex items-center justify-center"><?php echo e($activeCount); ?></span><?php endif; ?>
            </button>
            <form action="<?php echo e(route('catalog.index')); ?>" method="GET" class="flex items-center">
                <?php $__currentLoopData = request()->except(['sort', 'page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(is_scalar($value)): ?><input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($value); ?>"><?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <label class="sr-only" for="sort"><?php echo e(__('Trier par :')); ?></label>
                <select name="sort" id="sort" onchange="this.form.submit()" class="rounded-full border border-outline-variant bg-white min-h-[40px] py-2 pl-4 pr-9 text-[13px] font-bold focus:ring-4 focus:ring-primary/10 focus:border-primary cursor-pointer">
                    <option value="" <?php if(! request('sort')): echo 'selected'; endif; ?>><?php echo e(__('Plus récents')); ?></option>
                    <option value="price_asc" <?php if(request('sort') === 'price_asc'): echo 'selected'; endif; ?>><?php echo e(__('Prix : Croissant')); ?></option>
                    <option value="price_desc" <?php if(request('sort') === 'price_desc'): echo 'selected'; endif; ?>><?php echo e(__('Prix : Décroissant')); ?></option>
                    <option value="name" <?php if(request('sort') === 'name'): echo 'selected'; endif; ?>><?php echo e(__('Nom (A-Z)')); ?></option>
                </select>
            </form>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $attributes = $__attributesOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $component = $__componentOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__componentOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>

        <div class="container-page py-8">
        <?php if(request()->anyFilled(['q', 'category', 'min_price', 'max_price', 'in_stock'])): ?>
            <div class="flex flex-wrap items-center gap-2 mb-6">
                <?php $__currentLoopData = ['q' => null, 'category' => $activeCategory?->localized_name, 'min_price' => request('min_price') ? 'Min '.request('min_price').' '.current_currency()->symbol : null, 'max_price' => request('max_price') ? 'Max '.request('max_price').' '.current_currency()->symbol : null, 'in_stock' => request('in_stock') ? __('En stock uniquement') : null]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(request()->filled($key)): ?>
                        <a href="<?php echo e(route('catalog.index', request()->except([$key, 'page']))); ?>" class="chip chip-active" aria-label="<?php echo e(__('Retirer')); ?>">
                            <?php echo e($label ?? request($key)); ?> <span aria-hidden="true" class="material-symbols-outlined text-[16px]">close</span>
                        </a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('catalog.index')); ?>" class="text-sm font-semibold underline underline-offset-4 ml-1"><?php echo e(__('Réinitialiser')); ?></a>
            </div>
        <?php endif; ?>

        <?php if($products->isEmpty()): ?>
            <div class="card p-12 text-center">
                <span aria-hidden="true" class="material-symbols-outlined text-5xl text-outline">search_off</span>
                <p class="text-lg font-semibold mt-2"><?php echo e(__('Aucun produit ne correspond à ces filtres.')); ?></p>
                <a href="<?php echo e(route('catalog.index')); ?>" class="btn-brand mt-5"><?php echo e(__('Réinitialiser')); ?></a>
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
            <form action="<?php echo e(route('catalog.index')); ?>" method="GET"
                x-show="filters" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                class="relative bg-white w-full sm:max-w-lg rounded-t-2xl sm:rounded-2xl shadow-pop max-h-[90vh] flex flex-col">
                <?php if(request('sort')): ?><input type="hidden" name="sort" value="<?php echo e(request('sort')); ?>"><?php endif; ?>
                <?php if(request('q')): ?><input type="hidden" name="q" value="<?php echo e(request('q')); ?>"><?php endif; ?>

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
                            <div class="flex-1"><label for="min_price" class="text-xs text-on-surface-variant"><?php echo e(__('Min')); ?></label><input class="field" id="min_price" type="number" inputmode="decimal" name="min_price" value="<?php echo e(request('min_price')); ?>" min="0" placeholder="0"></div>
                            <span class="pt-5 text-outline">—</span>
                            <div class="flex-1"><label for="max_price" class="text-xs text-on-surface-variant"><?php echo e(__('Max')); ?></label><input class="field" id="max_price" type="number" inputmode="decimal" name="max_price" value="<?php echo e(request('max_price')); ?>" min="0" placeholder="∞"></div>
                        </div>
                    </fieldset>

                    <label class="flex items-center justify-between gap-4 cursor-pointer">
                        <span class="font-semibold"><?php echo e(__('En stock uniquement')); ?></span>
                        <input type="checkbox" name="in_stock" value="1" <?php if(request('in_stock')): echo 'checked'; endif; ?> class="h-6 w-6 rounded-md border-outline text-primary focus:ring-primary">
                    </label>
                </div>

                <div class="flex items-center justify-between px-6 py-4 border-t border-outline-variant/70">
                    <a href="<?php echo e(route('catalog.index', request()->only('q'))); ?>" class="text-sm font-semibold underline underline-offset-4"><?php echo e(__('Réinitialiser')); ?></a>
                    <button type="submit" class="btn-brand"><?php echo e(__('Appliquer')); ?></button>
                </div>
            </form>
        </div>
        </div>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/catalog/index.blade.php ENDPATH**/ ?>