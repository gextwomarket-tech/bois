@if(prototype_mode())
    <p role="note" {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-2xl border-2 border-dashed border-ember bg-secondary-fixed px-4 py-3 text-sm font-semibold text-on-surface']) }}>
        <span aria-hidden="true" class="material-symbols-outlined text-ember">info</span>
        <span>{{ __(':label de démonstration : aucune commande ne sera livrée et aucun paiement n\'est demandé.', ['label' => site('prototype_label')]) }}</span>
    </p>
@endif
