import Alpine from 'alpinejs';

function i18n(key) {
    return window.__I18N__?.[key] ?? key;
}

function showToast(message, type = 'success') {
    window.dispatchEvent(new CustomEvent('toast', { detail: { message, type } }));
}

function initCartStore() {
    Alpine.store('cart', {
        open: false,
        loading: false,
        count: window.__CART__?.count ?? 0,
        subtotalFormatted: window.__CART__?.subtotal_formatted ?? '0,00 €',
        items: window.__CART__?.items ?? [],

        toggle() {
            this.open = !this.open;
        },

        close() {
            this.open = false;
        },

        applySummary(summary) {
            this.count = summary.count;
            this.subtotalFormatted = summary.subtotal_formatted;
            this.items = summary.items;
        },

        async add(productId, quantity = 1) {
            this.loading = true;
            try {
                const { data } = await window.axios.post(`/panier/ajouter/${productId}`, { quantity });
                this.applySummary(data);
                showToast(data.message, 'success');
                this.open = true;
                window.dispatchEvent(new CustomEvent('cart-updated', { detail: data }));
                return data;
            } catch (e) {
                showToast(e.response?.data?.message ?? i18n('add_error'), 'error');
                throw e;
            } finally {
                this.loading = false;
            }
        },

        async updateQuantity(productId, quantity) {
            this.loading = true;
            try {
                const { data } = await window.axios.patch(`/panier/${productId}`, { quantity });
                this.applySummary(data);
                window.dispatchEvent(new CustomEvent('cart-updated', { detail: data }));
                return data;
            } catch (e) {
                showToast(e.response?.data?.message ?? i18n('update_error'), 'error');
                throw e;
            } finally {
                this.loading = false;
            }
        },

        async remove(productId) {
            this.loading = true;
            try {
                const { data } = await window.axios.delete(`/panier/${productId}`);
                this.applySummary(data);
                showToast(data.message, 'success');
                window.dispatchEvent(new CustomEvent('cart-updated', { detail: data }));
                return data;
            } catch (e) {
                showToast(e.response?.data?.message ?? i18n('remove_error'), 'error');
                throw e;
            } finally {
                this.loading = false;
            }
        },
    });
}

function checkoutForm(config = {}) {
    return {
        submitting: false,
        errors: {},
        methods: config.methods ?? [],
        method: config.selected ?? null,

        get currentMethod() {
            return this.methods.find((m) => m.code === this.method) ?? null;
        },

        async submit(event) {
            if (this.currentMethod?.driver === 'card_demo' && !event.target.querySelector('[data-card-valid]')?.value) {
                window.dispatchEvent(new CustomEvent('card-touch-all'));
                showToast(i18n('card_invalid'), 'error');
                return;
            }

            this.submitting = true;
            this.errors = {};

            const formData = new FormData(event.target);

            try {
                const { data } = await window.axios.post(event.target.action, formData);
                if (data.message) showToast(data.message, 'success');
                window.location.href = data.redirect;
                return; // garde le bouton bloqué pendant la redirection
            } catch (e) {
                if (e.response?.status === 422) {
                    this.errors = e.response.data.errors ?? {};
                    showToast(e.response.data.message ?? i18n('form_errors'), 'error');
                } else {
                    showToast(i18n('generic_error'), 'error');
                }
            }
            this.submitting = false;
        },
    };
}

function luhn(digits) {
    let sum = 0;
    let alt = false;
    for (let i = digits.length - 1; i >= 0; i--) {
        let n = parseInt(digits[i], 10);
        if (alt) {
            n *= 2;
            if (n > 9) n -= 9;
        }
        sum += n;
        alt = !alt;
    }
    return digits.length > 0 && sum % 10 === 0;
}

function cardForm() {
    return {
        number: '',
        expiry: '',
        cvc: '',
        holder: '',
        touched: { number: false, expiry: false, cvc: false, holder: false },

        init() {
            window.addEventListener('card-touch-all', () => {
                this.touched = { number: true, expiry: true, cvc: true, holder: true };
            });
        },

        get digits() {
            return this.number.replace(/\D/g, '');
        },

        get brand() {
            const d = this.digits;
            if (/^4/.test(d)) return 'visa';
            if (/^(5[1-5]|2[2-7])/.test(d)) return 'mastercard';
            if (/^3[47]/.test(d)) return 'amex';
            return 'other';
        },

        get brandLabel() {
            return { visa: 'Visa', mastercard: 'Mastercard', amex: 'Amex', other: '' }[this.brand];
        },

        get preview() {
            const groups = this.brand === 'amex' ? [4, 6, 5] : [4, 4, 4, 4];
            const total = groups.reduce((a, b) => a + b, 0);
            const padded = this.digits.padEnd(total, '•').slice(0, total);
            let i = 0;
            return groups.map((g) => { const part = padded.slice(i, i + g); i += g; return part; }).join(' ');
        },

        formatNumber() {
            const d = this.digits.slice(0, this.brand === 'amex' ? 15 : 16);
            const groups = this.brand === 'amex' ? [4, 6, 5] : [4, 4, 4, 4];
            let i = 0;
            const out = [];
            for (const g of groups) {
                if (i >= d.length) break;
                out.push(d.slice(i, i + g));
                i += g;
            }
            this.number = out.join(' ');
        },

        formatExpiry() {
            let d = this.expiry.replace(/\D/g, '').slice(0, 4);
            if (d.length === 1 && parseInt(d, 10) > 1) d = '0' + d;
            this.expiry = d.length > 2 ? d.slice(0, 2) + '/' + d.slice(2) : d;
        },

        get errors() {
            const e = {};
            const d = this.digits;
            const len = this.brand === 'amex' ? 15 : 16;
            if (d.length !== len || !luhn(d)) e.number = i18n('card_number_invalid');

            const m = /^(\d{2})\/(\d{2})$/.exec(this.expiry);
            const now = new Date();
            const month = m ? parseInt(m[1], 10) : 0;
            const year = m ? 2000 + parseInt(m[2], 10) : 0;
            const expired = year < now.getFullYear() || (year === now.getFullYear() && month < now.getMonth() + 1);
            if (!m || month < 1 || month > 12 || expired) e.expiry = i18n('card_expiry_invalid');

            if (!(this.brand === 'amex' ? /^\d{4}$/ : /^\d{3}$/).test(this.cvc)) e.cvc = i18n('card_cvc_invalid');
            if (this.holder.trim().length < 2) e.holder = i18n('card_holder_required');
            return e;
        },

        get visibleErrors() {
            return Object.entries(this.errors).filter(([k]) => this.touched[k]).map(([, v]) => v);
        },

        get valid() {
            return Object.keys(this.errors).length === 0;
        },
    };
}

document.addEventListener('alpine:init', () => {
    initCartStore();
    Alpine.data('checkoutForm', checkoutForm);
    Alpine.data('cardForm', cardForm);
});
