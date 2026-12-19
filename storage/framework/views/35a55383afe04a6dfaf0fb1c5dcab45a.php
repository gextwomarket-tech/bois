<div
    x-data="{ toasts: [] }"
    x-on:toast.window="
        const id = Date.now() + Math.random();
        toasts.push({ id, message: $event.detail.message, type: $event.detail.type });
        setTimeout(() => { toasts = toasts.filter(t => t.id !== id); }, 3500);
    "
    role="status" aria-live="polite"
    class="fixed top-20 right-4 z-[100] flex flex-col gap-2 w-[calc(100%-2rem)] max-w-sm"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="true"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-x-4"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="flex items-center gap-2 px-4 py-3 rounded-2xl shadow-pop text-sm font-semibold text-white"
            :class="toast.type === 'error' ? 'bg-error' : 'bg-primary'"
        >
            <span aria-hidden="true" class="material-symbols-outlined text-[20px]" x-text="toast.type === 'error' ? 'error' : 'check_circle'"></span>
            <span x-text="toast.message"></span>
        </div>
    </template>
</div>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/toast.blade.php ENDPATH**/ ?>