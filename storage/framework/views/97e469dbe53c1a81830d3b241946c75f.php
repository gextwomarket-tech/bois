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
     <?php $__env->slot('title', null, []); ?> <?php echo e(__('Commande')); ?> — <?php echo e(config('app.name')); ?> <?php $__env->endSlot(); ?>

    <?php ($driverIcons = ['offline' => 'payments', 'card_demo' => 'credit_card', 'fedapay' => 'verified_user']); ?>
    <?php ($codeIcons = ['bank_transfer' => 'account_balance', 'cash_on_delivery' => 'local_shipping']); ?>

    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['title' => __('Finaliser ma commande'),'eyebrow' => __('Étape 2 sur 3'),'icon' => 'lock','items' => [['label' => __('Mon Panier'), 'url' => route('cart.index')], ['label' => __('Commande')]]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Finaliser ma commande')),'eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Étape 2 sur 3')),'icon' => 'lock','items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => __('Mon Panier'), 'url' => route('cart.index')], ['label' => __('Commande')]])]); ?>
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

    <?php if (isset($component)) { $__componentOriginal40f4ae6e2bf7a0af259c6c83b1c4b783 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal40f4ae6e2bf7a0af259c6c83b1c4b783 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.prototype-watermark','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('prototype-watermark'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal40f4ae6e2bf7a0af259c6c83b1c4b783)): ?>
<?php $attributes = $__attributesOriginal40f4ae6e2bf7a0af259c6c83b1c4b783; ?>
<?php unset($__attributesOriginal40f4ae6e2bf7a0af259c6c83b1c4b783); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal40f4ae6e2bf7a0af259c6c83b1c4b783)): ?>
<?php $component = $__componentOriginal40f4ae6e2bf7a0af259c6c83b1c4b783; ?>
<?php unset($__componentOriginal40f4ae6e2bf7a0af259c6c83b1c4b783); ?>
<?php endif; ?>

    <div class="container-page py-8">
        <?php if (isset($component)) { $__componentOriginal6f03f839ec48aee6874b45a6d24e1465 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6f03f839ec48aee6874b45a6d24e1465 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.prototype-notice','data' => ['class' => 'mb-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('prototype-notice'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6f03f839ec48aee6874b45a6d24e1465)): ?>
<?php $attributes = $__attributesOriginal6f03f839ec48aee6874b45a6d24e1465; ?>
<?php unset($__attributesOriginal6f03f839ec48aee6874b45a6d24e1465); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6f03f839ec48aee6874b45a6d24e1465)): ?>
<?php $component = $__componentOriginal6f03f839ec48aee6874b45a6d24e1465; ?>
<?php unset($__componentOriginal6f03f839ec48aee6874b45a6d24e1465); ?>
<?php endif; ?>

        <form action="<?php echo e(route('checkout.store')); ?>" method="POST" class="flex flex-col lg:flex-row gap-8 lg:gap-12" novalidate
            x-data="checkoutForm({ methods: <?php echo \Illuminate\Support\Js::from($methodsJson)->toHtml() ?>, selected: <?php echo \Illuminate\Support\Js::from($methods->first()?->code)->toHtml() ?> })" x-on:submit.prevent="submit($event)">
            <?php echo csrf_field(); ?>

            <div class="flex-1 min-w-0 flex flex-col gap-5">

                
                <section aria-labelledby="s-contact" class="card p-5 sm:p-7">
                    <h2 id="s-contact" class="font-bold text-xl mb-4 flex items-center gap-3"><span class="h-8 w-8 rounded-full bg-primary text-white text-sm flex items-center justify-center">1</span><?php echo e(__('Informations de contact')); ?></h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'customer_name','value' => __('Nom complet').' *']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'customer_name','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Nom complet').' *')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal18c21970322f9e5c938bc954620c12bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal18c21970322f9e5c938bc954620c12bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.text-input','data' => ['id' => 'customer_name','name' => 'customer_name','type' => 'text','autocomplete' => 'name','required' => true,'value' => ''.e(old('customer_name', auth()->user()->name ?? '')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('text-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'customer_name','name' => 'customer_name','type' => 'text','autocomplete' => 'name','required' => true,'value' => ''.e(old('customer_name', auth()->user()->name ?? '')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $attributes = $__attributesOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__attributesOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $component = $__componentOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__componentOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal074e07202ac33473cda8e9f7fe81af3d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ajax-field-error','data' => ['field' => 'customer_name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ajax-field-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => 'customer_name']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $attributes = $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $component = $__componentOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
                        </div>
                        <div>
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'customer_email','value' => __('Email').' *']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'customer_email','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Email').' *')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal18c21970322f9e5c938bc954620c12bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal18c21970322f9e5c938bc954620c12bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.text-input','data' => ['id' => 'customer_email','name' => 'customer_email','type' => 'email','autocomplete' => 'email','required' => true,'value' => ''.e(old('customer_email', auth()->user()->email ?? '')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('text-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'customer_email','name' => 'customer_email','type' => 'email','autocomplete' => 'email','required' => true,'value' => ''.e(old('customer_email', auth()->user()->email ?? '')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $attributes = $__attributesOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__attributesOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $component = $__componentOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__componentOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal074e07202ac33473cda8e9f7fe81af3d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ajax-field-error','data' => ['field' => 'customer_email']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ajax-field-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => 'customer_email']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $attributes = $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $component = $__componentOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
                        </div>
                        <div class="sm:col-span-2">
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'customer_phone','value' => __('Téléphone')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'customer_phone','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Téléphone'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal18c21970322f9e5c938bc954620c12bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal18c21970322f9e5c938bc954620c12bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.text-input','data' => ['id' => 'customer_phone','name' => 'customer_phone','type' => 'tel','autocomplete' => 'tel','value' => ''.e(old('customer_phone', auth()->user()->phone ?? '')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('text-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'customer_phone','name' => 'customer_phone','type' => 'tel','autocomplete' => 'tel','value' => ''.e(old('customer_phone', auth()->user()->phone ?? '')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $attributes = $__attributesOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__attributesOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $component = $__componentOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__componentOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal074e07202ac33473cda8e9f7fe81af3d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ajax-field-error','data' => ['field' => 'customer_phone']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ajax-field-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => 'customer_phone']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $attributes = $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $component = $__componentOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
                        </div>
                    </div>
                </section>

                
                <section aria-labelledby="s-ship" class="card p-5 sm:p-7">
                    <h2 id="s-ship" class="font-bold text-xl mb-4 flex items-center gap-3"><span class="h-8 w-8 rounded-full bg-primary text-white text-sm flex items-center justify-center">2</span><?php echo e(__('Adresse de livraison')); ?></h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'shipping_address','value' => __('Adresse').' *']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'shipping_address','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Adresse').' *')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal18c21970322f9e5c938bc954620c12bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal18c21970322f9e5c938bc954620c12bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.text-input','data' => ['id' => 'shipping_address','name' => 'shipping_address','type' => 'text','autocomplete' => 'street-address','required' => true,'value' => ''.e(old('shipping_address', auth()->user()->address ?? '')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('text-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'shipping_address','name' => 'shipping_address','type' => 'text','autocomplete' => 'street-address','required' => true,'value' => ''.e(old('shipping_address', auth()->user()->address ?? '')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $attributes = $__attributesOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__attributesOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $component = $__componentOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__componentOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal074e07202ac33473cda8e9f7fe81af3d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ajax-field-error','data' => ['field' => 'shipping_address']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ajax-field-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => 'shipping_address']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $attributes = $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $component = $__componentOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
                        </div>
                        <div>
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'shipping_city','value' => __('Ville').' *']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'shipping_city','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Ville').' *')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal18c21970322f9e5c938bc954620c12bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal18c21970322f9e5c938bc954620c12bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.text-input','data' => ['id' => 'shipping_city','name' => 'shipping_city','type' => 'text','autocomplete' => 'address-level2','required' => true,'value' => ''.e(old('shipping_city')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('text-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'shipping_city','name' => 'shipping_city','type' => 'text','autocomplete' => 'address-level2','required' => true,'value' => ''.e(old('shipping_city')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $attributes = $__attributesOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__attributesOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $component = $__componentOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__componentOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal074e07202ac33473cda8e9f7fe81af3d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ajax-field-error','data' => ['field' => 'shipping_city']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ajax-field-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => 'shipping_city']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $attributes = $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $component = $__componentOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
                        </div>
                        <div>
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'shipping_postal_code','value' => __('Code postal').' *']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'shipping_postal_code','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Code postal').' *')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal18c21970322f9e5c938bc954620c12bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal18c21970322f9e5c938bc954620c12bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.text-input','data' => ['id' => 'shipping_postal_code','name' => 'shipping_postal_code','type' => 'text','autocomplete' => 'postal-code','required' => true,'value' => ''.e(old('shipping_postal_code')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('text-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'shipping_postal_code','name' => 'shipping_postal_code','type' => 'text','autocomplete' => 'postal-code','required' => true,'value' => ''.e(old('shipping_postal_code')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $attributes = $__attributesOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__attributesOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal18c21970322f9e5c938bc954620c12bb)): ?>
<?php $component = $__componentOriginal18c21970322f9e5c938bc954620c12bb; ?>
<?php unset($__componentOriginal18c21970322f9e5c938bc954620c12bb); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal074e07202ac33473cda8e9f7fe81af3d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ajax-field-error','data' => ['field' => 'shipping_postal_code']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ajax-field-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => 'shipping_postal_code']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $attributes = $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $component = $__componentOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
                        </div>
                        <div class="sm:col-span-2">
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => ['for' => 'notes','value' => __('Note de commande (optionnel)')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'notes','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Note de commande (optionnel)'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <textarea id="notes" name="notes" rows="2" class="field"><?php echo e(old('notes')); ?></textarea>
                        </div>
                    </div>
                </section>

                
                <section aria-labelledby="s-pay" class="card p-5 sm:p-7">
                    <h2 id="s-pay" class="font-bold text-xl mb-4 flex items-center gap-3"><span class="h-8 w-8 rounded-full bg-primary text-white text-sm flex items-center justify-center">3</span><?php echo e(__('Moyen de paiement')); ?></h2>

                    <fieldset class="flex flex-col gap-3">
                        <legend class="sr-only"><?php echo e(__('Moyen de paiement')); ?></legend>
                        <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-start gap-4 p-4 rounded-xl border border-outline-variant cursor-pointer hover:border-primary transition has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/40 has-[:checked]:ring-1 has-[:checked]:ring-primary has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-ember">
                                <span class="h-11 w-11 rounded-xl bg-surface-container flex items-center justify-center shrink-0">
                                    <span aria-hidden="true" class="material-symbols-outlined"><?php echo e($codeIcons[$method->code] ?? ($driverIcons[$method->driver] ?? 'payments')); ?></span>
                                </span>
                                <span class="flex-1 min-w-0">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="font-semibold text-base"><?php echo e($method->localized_name); ?></span>
                                        <?php if($method->fee > 0): ?><span class="text-sm text-on-surface-variant">+ <?php echo e(money($method->fee)); ?></span><?php endif; ?>
                                    </span>
                                    <?php if($method->localized_description): ?><span class="block text-sm text-on-surface-variant mt-0.5"><?php echo e($method->localized_description); ?></span><?php endif; ?>
                                    <?php if($method->driver === 'fedapay'): ?>
                                        <span class="mt-2 flex flex-wrap items-center gap-2 text-[11px] font-bold">
                                            <span class="rounded bg-[#1a1f71] text-white px-2 py-0.5">VISA</span>
                                            <span class="rounded bg-[#eb001b] text-white px-2 py-0.5">Mastercard</span>
                                            <span class="rounded bg-amber-400 text-black px-2 py-0.5">MTN</span>
                                            <span class="rounded bg-sky-600 text-white px-2 py-0.5">Moov</span>
                                        </span>
                                    <?php endif; ?>
                                </span>
                                <input type="radio" name="payment_method" value="<?php echo e($method->code); ?>" x-model="method" class="mt-1.5 h-5 w-5 text-primary focus:ring-primary" <?php if($loop->first): echo 'checked'; endif; ?>>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </fieldset>
                    <?php if (isset($component)) { $__componentOriginal074e07202ac33473cda8e9f7fe81af3d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ajax-field-error','data' => ['field' => 'payment_method']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ajax-field-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => 'payment_method']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $attributes = $__attributesOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__attributesOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d)): ?>
<?php $component = $__componentOriginal074e07202ac33473cda8e9f7fe81af3d; ?>
<?php unset($__componentOriginal074e07202ac33473cda8e9f7fe81af3d); ?>
<?php endif; ?>

                    
                    <div class="mt-5" x-show="currentMethod && currentMethod.driver === 'card_demo'" x-cloak x-transition>
                        <?php if (isset($component)) { $__componentOriginal823c2b2d41636c8cd81fafdf2f41f61a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal823c2b2d41636c8cd81fafdf2f41f61a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card-form','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal823c2b2d41636c8cd81fafdf2f41f61a)): ?>
<?php $attributes = $__attributesOriginal823c2b2d41636c8cd81fafdf2f41f61a; ?>
<?php unset($__attributesOriginal823c2b2d41636c8cd81fafdf2f41f61a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal823c2b2d41636c8cd81fafdf2f41f61a)): ?>
<?php $component = $__componentOriginal823c2b2d41636c8cd81fafdf2f41f61a; ?>
<?php unset($__componentOriginal823c2b2d41636c8cd81fafdf2f41f61a); ?>
<?php endif; ?>
                    </div>
                    <div class="mt-5 rounded-xl bg-surface-container-low p-5 flex items-start gap-4" x-show="currentMethod && currentMethod.driver === 'fedapay'" x-cloak x-transition>
                        <span aria-hidden="true" class="material-symbols-outlined text-[28px] text-ember mt-0.5">lock</span>
                        <div class="text-sm">
                            <p class="font-semibold text-base"><?php echo e(__('Paiement sécurisé par FedaPay')); ?></p>
                            <p class="text-on-surface-variant mt-1"><?php echo e(__('En cliquant sur « Payer », vous serez redirigé vers la page de paiement sécurisée FedaPay pour saisir votre carte ou votre numéro Mobile Money. Vos données bancaires ne transitent jamais par notre site.')); ?></p>
                        </div>
                    </div>
                    <?php if (! (config('app.prototype'))): ?>
                    <p class="mt-5 text-sm text-on-surface-variant flex items-start gap-2" x-show="currentMethod && currentMethod.driver === 'offline'" x-cloak>
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">info</span><?php echo e(__('Les instructions de paiement vous seront affichées après la validation de la commande.')); ?>

                    </p>
                    <?php endif; ?>
                </section>
            </div>

            
            <aside class="w-full lg:w-[400px] shrink-0">
                <div class="card shadow-lift p-6 lg:sticky lg:top-24">
                    <h2 class="font-bold text-xl mb-5"><?php echo e(__('Récapitulatif')); ?></h2>
                    <ul class="flex flex-col gap-4 pb-5 border-b border-outline-variant/70">
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-center gap-4">
                                <div class="relative shrink-0">
                                    <img src="<?php echo e($item['product']->image_url); ?>" alt="" class="h-16 w-16 rounded-xl object-cover">
                                    <span class="absolute -top-2 -right-2 h-6 min-w-6 px-1 rounded-full bg-on-surface text-white text-xs font-bold flex items-center justify-center"><?php echo e($item['quantity']); ?></span>
                                </div>
                                <span class="flex-1 min-w-0 text-sm font-medium line-clamp-2"><?php echo e($item['product']->localized_name); ?></span>
                                <span class="text-sm font-semibold shrink-0"><?php echo e(money($item['line_total'])); ?></span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <dl class="flex flex-col gap-2.5 py-5 text-sm border-b border-outline-variant/70">
                        <div class="flex items-center justify-between"><dt class="text-on-surface-variant"><?php echo e(__('Sous-total')); ?></dt><dd><?php echo e(money($subtotal)); ?></dd></div>
                        <div class="flex items-center justify-between"><dt class="text-on-surface-variant"><?php echo e(__('Livraison')); ?></dt><dd><?php echo e($shipping > 0 ? money($shipping) : __('Gratuite')); ?></dd></div>
                        <div class="flex items-center justify-between" x-show="currentMethod && currentMethod.fee > 0" x-cloak><dt class="text-on-surface-variant"><?php echo e(__('Frais de paiement')); ?></dt><dd x-text="currentMethod ? currentMethod.fee_formatted : ''"></dd></div>
                    </dl>
                    <div class="flex items-center justify-between py-5">
                        <span class="font-bold text-base"><?php echo e(__('Total')); ?></span>
                        <span class="font-extrabold text-2xl" x-text="currentMethod ? currentMethod.total_formatted : '<?php echo e(money($total)); ?>'"><?php echo e(money($total)); ?></span>
                    </div>
                    <button type="submit" :disabled="submitting" class="btn-primary w-full !py-4 text-base">
                        <span aria-hidden="true" class="material-symbols-outlined text-[20px]" x-show="!submitting">lock</span>
                        <span aria-hidden="true" class="material-symbols-outlined text-[20px] animate-spin" x-show="submitting" x-cloak>progress_activity</span>
                        <span x-text="submitting ? window.__I18N__.sending : (currentMethod && currentMethod.driver === 'fedapay' ? <?php echo \Illuminate\Support\Js::from(__('Payer en toute sécurité'))->toHtml() ?> : (currentMethod && currentMethod.driver === 'card_demo' ? <?php echo \Illuminate\Support\Js::from(__('Payer'))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(__('Confirmer la commande'))->toHtml() ?>))"><?php echo e(__('Confirmer la commande')); ?></span>
                    </button>
                    <p class="text-center text-xs text-on-surface-variant mt-4"><?php echo e(__('Vérifiez votre commande avant de confirmer.')); ?></p>
                </div>
            </aside>
        </form>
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
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/checkout/index.blade.php ENDPATH**/ ?>