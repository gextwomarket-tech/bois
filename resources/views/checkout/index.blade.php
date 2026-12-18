<x-storefront-layout :minimalHeader="true">
    <x-slot name="title">{{ __('Commande') }} — {{ config('app.name') }}</x-slot>

    @php($driverIcons = ['offline' => 'payments', 'card_demo' => 'credit_card', 'fedapay' => 'verified_user'])
    @php($codeIcons = ['bank_transfer' => 'account_balance', 'cash_on_delivery' => 'local_shipping'])

    <x-page-hero :title="__('Finaliser ma commande')" :eyebrow="__('Étape 2 sur 3')" icon="lock" :items="[['label' => __('Mon Panier'), 'url' => route('cart.index')], ['label' => __('Commande')]]" />

    <x-prototype-watermark />

    <div class="container-page py-8">
        <x-prototype-notice class="mb-6" />

        <form action="{{ route('checkout.store') }}" method="POST" class="flex flex-col lg:flex-row gap-8 lg:gap-12" novalidate
            x-data="checkoutForm({ methods: @js($methodsJson), selected: @js($methods->first()?->code) })" x-on:submit.prevent="submit($event)">
            @csrf

            <div class="flex-1 min-w-0 flex flex-col gap-5">

                {{-- 1. Contact --}}
                <section aria-labelledby="s-contact" class="card p-5 sm:p-7">
                    <h2 id="s-contact" class="font-bold text-xl mb-4 flex items-center gap-3"><span class="h-8 w-8 rounded-full bg-primary text-white text-sm flex items-center justify-center">1</span>{{ __('Informations de contact') }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="customer_name" :value="__('Nom complet').' *'" />
                            <x-text-input id="customer_name" name="customer_name" type="text" autocomplete="name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}" />
                            <x-ajax-field-error field="customer_name" />
                        </div>
                        <div>
                            <x-input-label for="customer_email" :value="__('Email').' *'" />
                            <x-text-input id="customer_email" name="customer_email" type="email" autocomplete="email" required value="{{ old('customer_email', auth()->user()->email ?? '') }}" />
                            <x-ajax-field-error field="customer_email" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="customer_phone" :value="__('Téléphone')" />
                            <x-text-input id="customer_phone" name="customer_phone" type="tel" autocomplete="tel" value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" />
                            <x-ajax-field-error field="customer_phone" />
                        </div>
                    </div>
                </section>

                {{-- 2. Livraison --}}
                <section aria-labelledby="s-ship" class="card p-5 sm:p-7">
                    <h2 id="s-ship" class="font-bold text-xl mb-4 flex items-center gap-3"><span class="h-8 w-8 rounded-full bg-primary text-white text-sm flex items-center justify-center">2</span>{{ __('Adresse de livraison') }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <x-input-label for="shipping_address" :value="__('Adresse').' *'" />
                            <x-text-input id="shipping_address" name="shipping_address" type="text" autocomplete="street-address" required value="{{ old('shipping_address', auth()->user()->address ?? '') }}" />
                            <x-ajax-field-error field="shipping_address" />
                        </div>
                        <div>
                            <x-input-label for="shipping_city" :value="__('Ville').' *'" />
                            <x-text-input id="shipping_city" name="shipping_city" type="text" autocomplete="address-level2" required value="{{ old('shipping_city') }}" />
                            <x-ajax-field-error field="shipping_city" />
                        </div>
                        <div>
                            <x-input-label for="shipping_postal_code" :value="__('Code postal').' *'" />
                            <x-text-input id="shipping_postal_code" name="shipping_postal_code" type="text" autocomplete="postal-code" required value="{{ old('shipping_postal_code') }}" />
                            <x-ajax-field-error field="shipping_postal_code" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="notes" :value="__('Note de commande (optionnel)')" />
                            <textarea id="notes" name="notes" rows="2" class="field">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- 3. Paiement --}}
                <section aria-labelledby="s-pay" class="card p-5 sm:p-7">
                    <h2 id="s-pay" class="font-bold text-xl mb-4 flex items-center gap-3"><span class="h-8 w-8 rounded-full bg-primary text-white text-sm flex items-center justify-center">3</span>{{ __('Moyen de paiement') }}</h2>

                    <fieldset class="flex flex-col gap-3">
                        <legend class="sr-only">{{ __('Moyen de paiement') }}</legend>
                        @foreach($methods as $method)
                            <label class="flex items-start gap-4 p-4 rounded-xl border border-outline-variant cursor-pointer hover:border-primary transition has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/40 has-[:checked]:ring-1 has-[:checked]:ring-primary has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-ember">
                                <span class="h-11 w-11 rounded-xl bg-surface-container flex items-center justify-center shrink-0">
                                    <span aria-hidden="true" class="material-symbols-outlined">{{ $codeIcons[$method->code] ?? ($driverIcons[$method->driver] ?? 'payments') }}</span>
                                </span>
                                <span class="flex-1 min-w-0">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="font-semibold text-base">{{ $method->localized_name }}</span>
                                        @if($method->fee > 0)<span class="text-sm text-on-surface-variant">+ {{ money($method->fee) }}</span>@endif
                                    </span>
                                    @if($method->localized_description)<span class="block text-sm text-on-surface-variant mt-0.5">{{ $method->localized_description }}</span>@endif
                                    @if($method->driver === 'fedapay')
                                        <span class="mt-2 flex flex-wrap items-center gap-2 text-[11px] font-bold">
                                            <span class="rounded bg-[#1a1f71] text-white px-2 py-0.5">VISA</span>
                                            <span class="rounded bg-[#eb001b] text-white px-2 py-0.5">Mastercard</span>
                                            <span class="rounded bg-amber-400 text-black px-2 py-0.5">MTN</span>
                                            <span class="rounded bg-sky-600 text-white px-2 py-0.5">Moov</span>
                                        </span>
                                    @endif
                                </span>
                                <input type="radio" name="payment_method" value="{{ $method->code }}" x-model="method" class="mt-1.5 h-5 w-5 text-primary focus:ring-primary" @checked($loop->first)>
                            </label>
                        @endforeach
                    </fieldset>
                    <x-ajax-field-error field="payment_method" />

                    {{-- Détails selon le moyen choisi --}}
                    <div class="mt-5" x-show="currentMethod && currentMethod.driver === 'card_demo'" x-cloak x-transition>
                        <x-card-form />
                    </div>
                    <div class="mt-5 rounded-xl bg-surface-container-low p-5 flex items-start gap-4" x-show="currentMethod && currentMethod.driver === 'fedapay'" x-cloak x-transition>
                        <span aria-hidden="true" class="material-symbols-outlined text-[28px] text-ember mt-0.5">lock</span>
                        <div class="text-sm">
                            <p class="font-semibold text-base">{{ __('Paiement sécurisé par FedaPay') }}</p>
                            <p class="text-on-surface-variant mt-1">{{ __('En cliquant sur « Payer », vous serez redirigé vers la page de paiement sécurisée FedaPay pour saisir votre carte ou votre numéro Mobile Money. Vos données bancaires ne transitent jamais par notre site.') }}</p>
                        </div>
                    </div>
                                        <p class="mt-5 text-sm text-on-surface-variant flex items-start gap-2" x-show="currentMethod && currentMethod.driver === 'offline'" x-cloak>
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">info</span>{{ __('Les instructions de paiement vous seront affichées après la validation de la commande.') }}
                    </p>
                </section>
            </div>

            {{-- Récapitulatif --}}
            <aside class="w-full lg:w-[400px] shrink-0">
                <div class="card shadow-lift p-6 lg:sticky lg:top-24">
                    <h2 class="font-bold text-xl mb-5">{{ __('Récapitulatif') }}</h2>
                    <ul class="flex flex-col gap-4 pb-5 border-b border-outline-variant/70">
                        @foreach($items as $item)
                            <li class="flex items-center gap-4">
                                <div class="relative shrink-0">
                                    <img src="{{ $item['product']->image_url }}" alt="" class="h-16 w-16 rounded-xl object-cover">
                                    <span class="absolute -top-2 -right-2 h-6 min-w-6 px-1 rounded-full bg-on-surface text-white text-xs font-bold flex items-center justify-center">{{ $item['quantity'] }}</span>
                                </div>
                                <span class="flex-1 min-w-0 text-sm font-medium line-clamp-2">{{ $item['product']->localized_name }}</span>
                                <span class="text-sm font-semibold shrink-0">{{ money($item['line_total']) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <dl class="flex flex-col gap-2.5 py-5 text-sm border-b border-outline-variant/70">
                        <div class="flex items-center justify-between"><dt class="text-on-surface-variant">{{ __('Sous-total') }}</dt><dd>{{ money($subtotal) }}</dd></div>
                        <div class="flex items-center justify-between"><dt class="text-on-surface-variant">{{ __('Livraison') }}</dt><dd>{{ $shipping > 0 ? money($shipping) : __('Gratuite') }}</dd></div>
                        <div class="flex items-center justify-between" x-show="currentMethod && currentMethod.fee > 0" x-cloak><dt class="text-on-surface-variant">{{ __('Frais de paiement') }}</dt><dd x-text="currentMethod ? currentMethod.fee_formatted : ''"></dd></div>
                    </dl>
                    <div class="flex items-center justify-between py-5">
                        <span class="font-bold text-base">{{ __('Total') }}</span>
                        <span class="font-extrabold text-2xl" x-text="currentMethod ? currentMethod.total_formatted : '{{ money($total) }}'">{{ money($total) }}</span>
                    </div>
                    <button type="submit" :disabled="submitting" class="btn-primary w-full !py-4 text-base">
                        <span aria-hidden="true" class="material-symbols-outlined text-[20px]" x-show="!submitting">lock</span>
                        <span aria-hidden="true" class="material-symbols-outlined text-[20px] animate-spin" x-show="submitting" x-cloak>progress_activity</span>
                        <span x-text="submitting ? window.__I18N__.sending : (currentMethod && currentMethod.driver === 'fedapay' ? @js(__('Payer en toute sécurité')) : (currentMethod && currentMethod.driver === 'card_demo' ? @js(__('Payer')) : @js(__('Confirmer la commande'))))">{{ __('Confirmer la commande') }}</span>
                    </button>
                    <p class="text-center text-xs text-on-surface-variant mt-4">{{ __('Vérifiez votre commande avant de confirmer.') }}</p>
                </div>
            </aside>
        </form>
    </div>
</x-storefront-layout>
