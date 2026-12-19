<div class="relative" x-data x-on:keydown.escape.window="$store.cart.close()">
    <button
        type="button"
        x-on:click="$store.cart.toggle()"
        class="relative h-11 w-11 flex items-center justify-center rounded-full hover:bg-surface-container transition-colors"
        title="<?php echo e(__('Panier')); ?>"
        aria-haspopup="true"
        :aria-expanded="$store.cart.open"
    >
        <span aria-hidden="true" class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">shopping_cart</span>
        <span
            x-show="$store.cart.count > 0"
            x-text="$store.cart.count"
            x-cloak
            class="absolute -top-0.5 -right-0.5 bg-ember text-white text-[10px] font-bold h-[18px] min-w-[18px] px-1 ring-2 ring-white rounded-full flex items-center justify-center"
        ></span>
    </button>

    <div
        x-show="$store.cart.open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        x-on:click.outside="$store.cart.close()"
        class="absolute right-0 mt-2 w-[22rem] max-w-[90vw] bg-surface-container-lowest text-on-surface rounded-2xl shadow-pop border border-outline-variant/60 overflow-hidden z-50"
    >
        <div class="flex items-center justify-between px-4 py-3 border-b border-outline-variant/20">
            <span class="font-bold text-base text-on-surface"><?php echo e(__('Mon panier')); ?></span>
            <button type="button" x-on:click="$store.cart.close()" class="text-on-surface-variant hover:text-on-surface">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div class="max-h-80 overflow-y-auto divide-y divide-outline-variant/10">
            <template x-if="$store.cart.items.length === 0">
                <div class="px-4 py-8 text-center">
                    <span aria-hidden="true" class="material-symbols-outlined text-4xl text-outline">shopping_bag</span>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-2"><?php echo e(__('Votre panier est vide.')); ?></p>
                </div>
            </template>
            <template x-for="item in $store.cart.items" :key="item.id">
                <div class="flex items-center gap-3 px-4 py-3">
                    <img :src="item.image_url" :alt="item.name" class="w-16 h-16 rounded-xl object-cover shrink-0">
                    <div class="flex-1 min-w-0">
                        <a :href="item.url" x-text="item.name" class="font-body-md text-body-md text-on-surface hover:text-primary line-clamp-1 block"></a>
                        <span class="font-label-md text-label-md text-on-surface-variant" x-text="item.quantity + ' × ' + item.unit_price_formatted"></span>
                    </div>
                    <div class="flex flex-col items-end gap-1 shrink-0">
                        <span class="font-semibold text-sm text-on-surface" x-text="item.line_total_formatted"></span>
                        <button type="button" x-on:click="$store.cart.remove(item.id)" class="text-error text-[11px] hover:underline flex items-center gap-0.5">
                            <span aria-hidden="true" class="material-symbols-outlined text-[14px]">delete</span> <?php echo e(__('Retirer')); ?>

                        </button>
                    </div>
                </div>
            </template>
        </div>

        <div class="px-4 py-3 border-t border-outline-variant/20" x-show="$store.cart.items.length > 0">
            <div class="flex items-center justify-between mb-3">
                <span class="font-label-md text-label-md text-on-surface"><?php echo e(__('Sous-total')); ?></span>
                <span class="font-bold text-lg text-on-surface" x-text="$store.cart.subtotalFormatted"></span>
            </div>
            <div class="flex flex-col gap-2">
                <a href="<?php echo e(route('checkout.index')); ?>" class="btn-primary w-full"><?php echo e(__('Passer à la caisse')); ?></a>
                <a href="<?php echo e(route('cart.index')); ?>" class="w-full text-center text-sm font-semibold text-on-surface underline underline-offset-4 py-1"><?php echo e(__('Voir le panier complet')); ?></a>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/cart-dropdown.blade.php ENDPATH**/ ?>