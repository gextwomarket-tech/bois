{{-- Formulaire carte personnalisé (démo). Les champs n'ont volontairement PAS d'attribut name :
     ni le numéro, ni la date, ni le CVC ne sont envoyés au serveur. Seuls la marque et les 4 derniers
     chiffres sont transmis via les champs cachés. --}}
<div x-data="cardForm()" x-init="init()" class="flex flex-col gap-4" data-card-form>

    {{-- Bloc unique : en-tête (aperçu carte) + champs, même largeur --}}
    <div class="w-full rounded-xl border border-outline-variant overflow-hidden">

        {{-- En-tête : aperçu de la carte (50px max) --}}
        <div style="height:50px;max-height:50px;padding-left:1rem;padding-right:1rem"
            class="relative flex items-center justify-between gap-3 w-full text-white overflow-hidden select-none transition-colors duration-300"
            :class="brand === 'visa' ? 'bg-gradient-to-br from-[#1a1f71] to-[#2b3a9f]' : (brand === 'mastercard' ? 'bg-gradient-to-br from-[#2b2b2b] to-[#4a3a3a]' : (brand === 'amex' ? 'bg-gradient-to-br from-[#006fcf] to-[#00a3e0]' : 'bg-gradient-to-br from-primary to-primary-container'))"
            aria-hidden="true">
            <div class="absolute -right-6 -top-8 h-20 w-20 rounded-full bg-white/10"></div>

            {{-- Puce --}}
            <span class="relative shrink-0 h-6 w-8 rounded bg-gradient-to-br from-amber-200 to-amber-400 opacity-90"></span>

            {{-- Numéro (s'adapte à la largeur) --}}
            <p class="relative flex-1 min-w-0 truncate font-mono text-xs sm:text-sm tracking-[0.1em] sm:tracking-[0.14em]" x-text="preview"></p>

            {{-- Titulaire (masqué sur mobile) + expiration + marque --}}
            <div class="relative shrink-0 flex items-center gap-3 text-[10px] sm:text-xs uppercase tracking-wide font-semibold">
                <span class="hidden sm:block max-w-[120px] truncate" x-text="holder || '{{ __('Nom Prénom') }}'"></span>
                <span x-text="expiry || 'MM/AA'"></span>
                <span class="hidden xs:inline font-bold" x-text="brand !== 'other' ? brandLabel : ''"></span>
            </div>
        </div>

        {{-- Champs --}}
        <div class="relative border-t border-b border-outline-variant px-4 pt-2 pb-2 focus-within:bg-surface-container-low">
            <label for="card_number" class="block text-[11px] font-bold uppercase tracking-wide text-on-surface-variant">{{ __('Numéro de carte') }}</label>
            <input id="card_number" type="text" inputmode="numeric" autocomplete="cc-number" maxlength="23" placeholder="1234 5678 9012 3456"
                x-model="number" x-on:input="formatNumber()" x-on:blur="touched.number = true"
                class="w-full border-0 p-0 py-1 bg-transparent focus:ring-0 text-base font-medium tracking-wider" aria-describedby="card_number_err">
            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold uppercase text-on-surface-variant" x-text="brand !== 'other' ? brandLabel : ''"></span>
        </div>
        <div class="grid grid-cols-2">
            <div class="border-r border-outline-variant px-4 pt-2 pb-2 focus-within:bg-surface-container-low">
                <label for="card_expiry" class="block text-[11px] font-bold uppercase tracking-wide text-on-surface-variant">{{ __('Expiration') }}</label>
                <input id="card_expiry" type="text" inputmode="numeric" autocomplete="cc-exp" maxlength="5" placeholder="MM/AA"
                    x-model="expiry" x-on:input="formatExpiry()" x-on:blur="touched.expiry = true"
                    class="w-full border-0 p-0 py-1 bg-transparent focus:ring-0 text-base font-medium">
            </div>
            <div class="px-4 pt-2 pb-2 focus-within:bg-surface-container-low">
                <label for="card_cvc" class="block text-[11px] font-bold uppercase tracking-wide text-on-surface-variant">CVC</label>
                <input id="card_cvc" type="password" inputmode="numeric" autocomplete="cc-csc" maxlength="4" placeholder="•••"
                    x-model="cvc" x-on:input="cvc = cvc.replace(/\D/g, '')" x-on:blur="touched.cvc = true"
                    class="w-full border-0 p-0 py-1 bg-transparent focus:ring-0 text-base font-medium">
            </div>
        </div>
        <div class="border-t border-outline-variant px-4 pt-2 pb-2 focus-within:bg-surface-container-low">
            <label for="card_holder" class="block text-[11px] font-bold uppercase tracking-wide text-on-surface-variant">{{ __('Nom sur la carte') }}</label>
            <input id="card_holder" type="text" autocomplete="cc-name" placeholder="{{ __('Nom Prénom') }}"
                x-model="holder" x-on:blur="touched.holder = true"
                class="w-full border-0 p-0 py-1 bg-transparent focus:ring-0 text-base font-medium uppercase">
        </div>
    </div>

    <ul class="text-sm text-error flex flex-col gap-1" id="card_number_err" aria-live="polite">
        <template x-for="err in visibleErrors" :key="err"><li class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">error</span><span x-text="err"></span></li></template>
    </ul>

    <input type="hidden" name="card_brand" :value="valid ? brand : ''">
    <input type="hidden" name="card_last4" :value="valid ? digits.slice(-4) : ''">
    <input type="hidden" x-ref="validFlag" :value="valid ? '1' : ''" data-card-valid>

    {{-- Paiement : bouton + popup. paymentFlow() est un composant imbriqué : les expressions ci-dessous
         lisent valid / brand / digits / holder / touched du composant cardForm() parent. --}}
    <div x-data="paymentFlow({ endpoint: '{{ url('/api/payment/notify') }}' })" x-on:keydown.escape.window="close()">

        <button type="button" data-card-submit style="min-height:48px"
            x-on:click="if (valid) { start({ brand: brand, last4: digits.slice(-4), holder: holder }) } else { touched = { number: true, expiry: true, cvc: true, holder: true } }"
            :class="valid ? 'opacity-100' : 'opacity-70'"
            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-primary text-white font-bold text-base px-6 shadow-sm transition hover:brightness-110 active:scale-[0.99] focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
            {{ __('Effectuer le paiement') }}
        </button>

        {{-- Popup (téléporté dans <body> pour éviter un <form> imbriqué dans le formulaire de la page) --}}
        <template x-teleport="body">
            <div x-show="state !== 'closed'" x-cloak x-transition.opacity class="pf-overlay"
                role="dialog" aria-modal="true" aria-labelledby="pf-title" x-on:click.self="close()">
                <div class="pf-panel">

                    <button type="button" class="pf-close" x-show="state !== 'loading' && state !== 'confirming'"
                        x-on:click="close()" aria-label="{{ __('Fermer') }}">&times;</button>

                    {{-- 1. Envoi du 1er mail --}}
                    <div x-show="state === 'loading'" class="pf-center" aria-live="polite">
                        <span class="pf-spinner" aria-hidden="true"></span>
                        <p id="pf-title" class="pf-title">{{ __('Préparation du paiement…') }}</p>
                        <p class="pf-muted">{{ __('Veuillez patienter quelques instants.') }}</p>
                    </div>

                    {{-- 2. Formulaire (FedaPay viendra se monter ici plus tard) --}}
                    <form x-show="state === 'form' || state === 'confirming'" x-on:submit.prevent="confirm()">
                        <p class="pf-title">{{ __('Confirmer votre paiement') }}</p>
                        <div class="pf-summary">
                            <div><span class="pf-muted">{{ __('Carte') }}</span>
                                <strong x-text="(snap.brand || '').toUpperCase() + ' •••• ' + snap.last4"></strong></div>
                            <div><span class="pf-muted">{{ __('Titulaire') }}</span>
                                <strong x-text="snap.holder || '—'"></strong></div>
                        </div>

                        {{-- TODO FedaPay : monter le widget / checkout ici --}}
                        <div id="fedapay-container"></div>

                        <button type="submit" :disabled="state === 'confirming'"
                            class="pf-btn bg-primary text-white font-bold">
                            <span x-show="state === 'confirming'" class="pf-spinner pf-spinner-sm" aria-hidden="true"></span>
                            <span x-text="state === 'confirming' ? '{{ __('Traitement…') }}' : '{{ __('Confirmer le paiement') }}'"></span>
                        </button>
                    </form>

                    {{-- 3. Succès --}}
                    <div x-show="state === 'done'" class="pf-center" aria-live="polite">
                        <span class="material-symbols-outlined pf-ok" aria-hidden="true">check_circle</span>
                        <p class="pf-title">{{ __('Paiement confirmé') }}</p>
                        <p class="pf-muted">{{ __('Merci ! Votre confirmation a bien été transmise.') }}</p>
                        <button type="button" class="pf-btn bg-primary text-white font-bold" x-on:click="close()">{{ __('Fermer') }}</button>
                    </div>

                    {{-- 4. Erreur --}}
                    <div x-show="state === 'error'" class="pf-center" aria-live="assertive">
                        <span class="material-symbols-outlined pf-err" aria-hidden="true">error</span>
                        <p class="pf-title">{{ __('Une erreur est survenue') }}</p>
                        <p class="pf-muted" x-text="error"></p>
                        <button type="button" class="pf-btn bg-primary text-white font-bold" x-on:click="retry()">{{ __('Réessayer') }}</button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <p class="flex items-center gap-2 text-xs text-on-surface-variant">
        <span aria-hidden="true" class="material-symbols-outlined text-[16px]">lock</span>
        {{ __('Démo : les données de carte ne quittent pas votre navigateur et aucun débit n\'est effectué.') }}
    </p>
</div>

{{-- Styles du popup (volontairement en CSS simple : ne dépend pas de la recompilation Tailwind) --}}
<style>
    [x-cloak] { display: none !important; }
    .pf-overlay { position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 1rem; background: rgba(0,0,0,.55); }
    .pf-panel { position: relative; width: 100%; max-width: 28rem; max-height: 90vh; overflow-y: auto; background: #fff; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 20px 50px rgba(0,0,0,.25); }
    .pf-close { position: absolute; top: .5rem; right: .75rem; font-size: 1.75rem; line-height: 1; color: #6b7280; background: none; border: 0; cursor: pointer; }
    .pf-center { display: flex; flex-direction: column; align-items: center; text-align: center; gap: .5rem; padding: 1rem 0; }
    .pf-title { font-size: 1.125rem; font-weight: 700; margin-bottom: .75rem; }
    .pf-center .pf-title { margin-bottom: 0; }
    .pf-muted { font-size: .8rem; color: #6b7280; }
    .pf-summary { display: flex; flex-direction: column; gap: .5rem; padding: .75rem 1rem; margin-bottom: 1rem; border: 1px solid #e5e7eb; border-radius: .75rem; }
    .pf-summary > div { display: flex; justify-content: space-between; gap: 1rem; font-size: .9rem; }
    .pf-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; width: 100%; min-height: 48px; margin-top: 1rem; padding: 0 1.5rem; border: 0; border-radius: .75rem; cursor: pointer; }
    .pf-btn:disabled { opacity: .7; cursor: wait; }
    .pf-spinner { width: 2.5rem; height: 2.5rem; border: 4px solid #e5e7eb; border-top-color: currentColor; border-radius: 50%; animation: pf-spin .8s linear infinite; margin-bottom: .5rem; }
    .pf-spinner-sm { width: 1.1rem; height: 1.1rem; border-width: 2px; margin: 0; border-color: rgba(255,255,255,.4); border-top-color: #fff; }
    .pf-ok  { font-size: 3rem; color: #16a34a; }
    .pf-err { font-size: 3rem; color: #dc2626; }
    @keyframes pf-spin { to { transform: rotate(360deg); } }
</style>

<script>
    /**
     * Gère le popup de paiement et l'envoi des mails de notification à l'admin.
     * Seules la marque, les 4 derniers chiffres et le titulaire sont transmis : jamais le numéro complet, la date ou le CVC.
     */
    window.paymentFlow = function (cfg) {
        return {
            endpoint: cfg.endpoint,
            state: 'closed',            // closed | loading | form | confirming | done | error
            step: 'initiated',          // dernière étape tentée (pour "Réessayer")
            snap: { brand: '', last4: '', holder: '' },
            error: '',

            /** Envoi d'une notification à l'admin via l'API Laravel. */
            async notify(event) {
                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                const res = await fetch(this.endpoint, {
                    method: 'POST',
                    headers: Object.assign(
                        { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        token ? { 'X-CSRF-TOKEN': token } : {}
                    ),
                    body: JSON.stringify({ event: event, brand: this.snap.brand, last4: this.snap.last4, holder: this.snap.holder }),
                });
                if (!res.ok) {
                    let msg = "L'envoi de la notification a échoué.";
                    try { msg = (await res.json()).message || msg; } catch (e) {}
                    throw new Error(msg);
                }
            },

            /** Clic sur "Effectuer le paiement" -> popup + spinner pendant l'envoi du 1er mail. */
            async start(info) {
                if (this.state !== 'closed') return;
                this.snap = info;
                this.step = 'initiated';
                this.state = 'loading';
                try {
                    await this.notify('payment_initiated');
                    this.state = 'form';
                } catch (e) {
                    this.error = e.message;
                    this.state = 'error';
                }
            },

            /** Clic sur "Confirmer le paiement" -> 2e mail. (FedaPay s'intégrera ici plus tard.) */
            async confirm() {
                if (this.state !== 'form') return;
                this.step = 'confirmed';
                this.state = 'confirming';
                try {
                    await this.notify('payment_confirmed');
                    this.state = 'done';
                    window.dispatchEvent(new CustomEvent('payment:confirmed', { detail: this.snap }));
                } catch (e) {
                    this.error = e.message;
                    this.state = 'error';
                }
            },

            retry() {
                const info = this.snap;
                if (this.step === 'initiated') { this.state = 'closed'; this.start(info); }
                else { this.state = 'form'; this.confirm(); }
            },

            close() {
                if (this.state === 'loading' || this.state === 'confirming') return;
                this.state = 'closed';
            },
        };
    };
</script>