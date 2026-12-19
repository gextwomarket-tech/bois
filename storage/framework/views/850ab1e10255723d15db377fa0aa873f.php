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
     <?php $__env->slot('title', null, []); ?> <?php echo e(__('Mon Panier')); ?> — <?php echo e(config('app.name')); ?> <?php $__env->endSlot(); ?>

    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => __('Mon Panier'),'eyebrow' => __('Étape 1 sur 3'),'icon' => 'shopping_cart','items' => [['label' => __('Mon Panier')]]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Mon Panier')),'eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Étape 1 sur 3')),'icon' => 'shopping_cart','items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => __('Mon Panier')]])]); ?>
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

    <div class="container-page py-8" x-data x-cloak>

        <template x-if="$store.cart.items.length === 0">
            <div class="card p-12 text-center flex flex-col items-center gap-3">
                <span aria-hidden="true" class="material-symbols-outlined text-6xl text-outline">shopping_bag</span>
                <p class="text-lg font-semibold"><?php echo e(__('Votre panier est vide.')); ?></p>
                <a href="<?php echo e(route('catalog.index')); ?>" class="btn-primary mt-2"><?php echo e(__('Découvrir la boutique')); ?></a>
            </div>
        </template>

        <template x-if="$store.cart.items.length > 0">
            <div class="flex flex-col lg:flex-row gap-10 lg:gap-16">
                
                <div class="flex-1 min-w-0">
                    <ul class="flex flex-col gap-4">
                        <template x-for="item in $store.cart.items" :key="item.id">
                            <li class="card p-4 flex gap-4 sm:gap-5">
                                <a :href="item.url" class="shrink-0"><img class="w-24 h-24 sm:w-32 sm:h-32 object-cover rounded-xl" :src="item.image_url" :alt="item.name"></a>
                                <div class="flex-1 min-w-0 flex flex-col">
                                    <div class="flex justify-between items-start gap-3">
                                        <div class="min-w-0">
                                            <a :href="item.url" x-text="item.name" class="font-semibold text-base text-on-surface hover:underline line-clamp-2"></a>
                                            <p class="text-sm text-on-surface-variant mt-0.5" x-text="item.unit_price_formatted + ' ' + window.__I18N__.per_unit"></p>
                                        </div>
                                        <span class="font-bold text-base whitespace-nowrap" x-text="item.line_total_formatted"></span>
                                    </div>
                                    <div class="flex items-center justify-between mt-auto pt-4 gap-4">
                                        <div class="flex items-center rounded-full border border-outline-variant">
                                            <button type="button" x-on:click="$store.cart.updateQuantity(item.id, item.quantity - 1)" :disabled="$store.cart.loading" aria-label="<?php echo e(__('Diminuer la quantité')); ?>" class="h-10 w-10 rounded-full flex items-center justify-center hover:bg-surface-container disabled:opacity-40">
                                                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">remove</span>
                                            </button>
                                            <span class="font-semibold text-sm w-8 text-center" x-text="item.quantity" aria-live="polite"></span>
                                            <button type="button" x-on:click="$store.cart.updateQuantity(item.id, item.quantity + 1)" :disabled="$store.cart.loading" aria-label="<?php echo e(__('Augmenter la quantité')); ?>" class="h-10 w-10 rounded-full flex items-center justify-center hover:bg-surface-container disabled:opacity-40">
                                                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">add</span>
                                            </button>
                                        </div>
                                        <button type="button" x-on:click="$store.cart.remove(item.id)" :disabled="$store.cart.loading" class="text-sm font-semibold underline underline-offset-4 hover:text-error disabled:opacity-50">
                                            <?php echo e(__('Supprimer')); ?>

                                        </button>
                                    </div>
                                </div>
                            </li>
                        </template>
                    </ul>

                    <a href="<?php echo e(route('catalog.index')); ?>" class="inline-flex items-center gap-2 text-sm font-semibold underline underline-offset-4 mt-6">
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_back</span> <?php echo e(__('Continuer mes achats')); ?>

                    </a>
                </div>

                
                <aside class="w-full lg:w-[400px] shrink-0">
                    <div class="card shadow-lift p-6 lg:sticky lg:top-28">
                        <h2 class="font-bold text-xl mb-5"><?php echo e(__('Résumé de la commande')); ?></h2>
                        <div class="space-y-3 pb-5 border-b border-outline-variant/70">
                            <div class="flex justify-between">
                                <span x-text="window.__I18N__.items_count.replace(':count', $store.cart.count)"></span>
                                <span x-text="$store.cart.subtotalFormatted"></span>
                            </div>
                            <div class="flex justify-between text-sm text-on-surface-variant">
                                <span><?php echo e(__('Livraison')); ?></span>
                                <span><?php echo e(__('Calculée à l\'étape suivante')); ?></span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center py-5">
                            <span class="font-bold text-base"><?php echo e(__('Sous-total TTC')); ?></span>
                            <span class="font-extrabold text-xl" x-text="$store.cart.subtotalFormatted"></span>
                        </div>
                        <a href="<?php echo e(route('checkout.index')); ?>" class="btn-primary w-full !py-4 text-base">
                            <span aria-hidden="true" class="material-symbols-outlined text-[20px]">lock</span>
                            <?php echo e(__('Passer à la caisse')); ?>

                        </a>
                    </div>
                </aside>
            </div>
        </template>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/cart/index.blade.php ENDPATH**/ ?>