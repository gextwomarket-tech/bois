<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'value' => null, 'kind' => 'image', 'defaultUrl' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['name', 'value' => null, 'kind' => 'image', 'defaultUrl' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $current = $value ? \App\Models\Media::find($value) : null;
    $initial = [
        'id' => $current?->id,
        'type' => $current?->type,
        'thumb' => $current && $current->type === 'image' ? $current->file_url : null,
        'label' => $current ? ($current->title ?: ($current->type === 'embed' ? $current->url : basename((string) $current->path))) : '',
    ];
?>

<div x-data="{
        id: <?php echo \Illuminate\Support\Js::from($initial['id'])->toHtml() ?>, type: <?php echo \Illuminate\Support\Js::from($initial['type'])->toHtml() ?>, thumb: <?php echo \Illuminate\Support\Js::from($initial['thumb'])->toHtml() ?>, label: <?php echo \Illuminate\Support\Js::from($initial['label'])->toHtml() ?>,
        open: false, items: [], loading: false, error: '',
        async load() {
            this.loading = true; this.error = '';
            try {
                const r = await fetch('<?php echo e(route('admin.media.list')); ?>?kind=<?php echo e($kind); ?>', { headers: { Accept: 'application/json' } });
                this.items = await r.json();
            } catch (e) { this.error = 'Chargement impossible.'; }
            this.loading = false;
        },
        show() { this.open = true; this.load(); },
        choose(m) { this.id = m.id; this.type = m.type; this.thumb = m.thumb; this.label = m.title; this.open = false; },
        clear() { this.id = null; this.type = null; this.thumb = null; this.label = ''; },
        async upload(ev) {
            const fd = new FormData();
            [...ev.target.files].forEach(f => fd.append('files[]', f));
            fd.append('_token', document.querySelector('meta[name=csrf-token]').content);
            this.error = '';
            const r = await fetch('<?php echo e(route('admin.media.store')); ?>', { method: 'POST', body: fd, headers: { Accept: 'application/json' } });
            if (!r.ok) { const j = await r.json().catch(() => null); this.error = (j && (j.errors ? Object.values(j.errors)[0][0] : j.message)) || 'Envoi impossible.'; return; }
            ev.target.value = '';
            await this.load();
            if (this.items.length) { this.choose(this.items[0]); }
        }
    }" x-on:keydown.escape.window="open = false">

    <input type="hidden" name="<?php echo e($name); ?>" :value="id ?? ''">

    <div class="flex items-center gap-3">
        <div class="h-20 w-32 rounded-xl bg-surface-container overflow-hidden flex items-center justify-center shrink-0 border border-outline-variant/70">
            <template x-if="thumb"><img :src="thumb" alt="" class="h-full w-full object-cover"></template>
            <template x-if="!thumb && id"><span aria-hidden="true" class="material-symbols-outlined text-[32px] text-on-surface-variant" x-text="type === 'video' ? 'movie' : 'smart_display'"></span></template>
            <template x-if="!thumb && !id">
                <?php if($defaultUrl): ?>
                    <img src="<?php echo e($defaultUrl); ?>" alt="" class="h-full w-full object-cover opacity-60">
                <?php else: ?>
                    <span aria-hidden="true" class="material-symbols-outlined text-[32px] text-outline">image</span>
                <?php endif; ?>
            </template>
        </div>
        <div class="min-w-0 flex flex-col gap-2">
            <p class="text-sm text-on-surface-variant truncate" x-text="id ? label : <?php echo \Illuminate\Support\Js::from($defaultUrl ? 'Visuel d’origine' : 'Aucun média')->toHtml() ?>"></p>
            <div class="flex flex-wrap gap-2">
                <button type="button" x-on:click="show()" class="btn-dark btn-sm">Choisir</button>
                <button type="button" x-show="id" x-cloak x-on:click="clear()" class="btn-outline btn-sm hover:!text-error hover:!border-error">Retirer</button>
            </div>
        </div>
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-[90] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Médiathèque">
        <div class="absolute inset-0 bg-black/50" x-on:click="open = false"></div>
        <div class="relative bg-white rounded-2xl shadow-pop w-full max-w-3xl max-h-[85vh] flex flex-col">
            <div class="flex items-center justify-between px-5 py-3 border-b border-outline-variant/70">
                <h3 class="font-bold">Médiathèque</h3>
                <button type="button" x-on:click="open = false" class="h-9 w-9 rounded-full hover:bg-surface-container flex items-center justify-center" aria-label="Fermer"><span aria-hidden="true" class="material-symbols-outlined">close</span></button>
            </div>
            <div class="px-5 py-3 border-b border-outline-variant/70 flex flex-wrap items-center gap-3">
                <label class="px-3 py-1.5 rounded-lg bg-ember text-white text-sm font-semibold cursor-pointer">
                    Envoyer des fichiers
                    <input type="file" multiple class="sr-only" accept="<?php echo e($kind === 'image' ? 'image/png,image/jpeg,image/webp,image/gif' : 'image/png,image/jpeg,image/webp,image/gif,video/mp4,video/webm'); ?>" x-on:change="upload($event)">
                </label>
                <a href="<?php echo e(route('admin.media.index')); ?>" target="_blank" class="text-sm underline underline-offset-4">Gérer la médiathèque (liens YouTube / Vimeo)</a>
                <span x-show="error" x-text="error" class="text-sm text-error"></span>
            </div>
            <div class="p-5 overflow-y-auto">
                <p x-show="loading" class="text-sm text-on-surface-variant">Chargement…</p>
                <p x-show="!loading && !items.length" class="text-sm text-on-surface-variant">La médiathèque est vide : envoyez un fichier.</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <template x-for="m in items" :key="m.id">
                        <button type="button" x-on:click="choose(m)" class="group text-left rounded-xl border border-outline-variant/70 overflow-hidden hover:ring-2 hover:ring-ember" :class="id === m.id ? 'ring-2 ring-ember' : ''">
                            <div class="aspect-[4/3] bg-surface-container flex items-center justify-center">
                                <template x-if="m.thumb"><img :src="m.thumb" alt="" loading="lazy" class="h-full w-full object-cover"></template>
                                <template x-if="!m.thumb"><span aria-hidden="true" class="material-symbols-outlined text-[36px] text-on-surface-variant" x-text="m.type === 'video' ? 'movie' : 'smart_display'"></span></template>
                            </div>
                            <p class="px-2 py-1.5 text-xs truncate" x-text="m.title"></p>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/media-picker.blade.php ENDPATH**/ ?>