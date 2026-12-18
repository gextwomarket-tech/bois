<x-admin-layout>
    <x-slot name="title">Moyens de paiement</x-slot>

    <div class="flex flex-col gap-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="font-display font-bold text-2xl text-on-surface">Moyens de paiement</span>
                <p class="text-sm text-on-surface-variant">Proposés au client lors du checkout (dans l'ordre ci-dessous).</p>
            </div>
            <a href="{{ route('admin.payment-methods.create') }}" class="btn-primary btn-sm">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]">add</span> Nouveau moyen
            </a>
        </div>

        @if(\App\Models\PaymentMethod::forCheckout()->contains('code', \App\Models\PaymentMethod::FALLBACK_CODE))
            <p class="rounded-2xl bg-secondary-fixed text-secondary px-4 py-3 text-sm font-semibold">Aucun moyen de paiement n'est actif ou configuré : la boutique propose « Paiement à la confirmation ». Les commandes arrivent dans le tableau de bord et par e-mail au support ; l'équipe contacte le client pour le règlement. Activez un moyen ci-dessous pour l'afficher au paiement.</p>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($methods as $m)
                <div class="card p-5 flex flex-col gap-2 {{ $m->is_active ? '' : 'opacity-60' }}">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-on-surface">{{ $m->name }} <span class="text-xs text-on-surface-variant">({{ $m->code }})</span></span>
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $m->is_active ? 'bg-primary/10 text-primary' : 'bg-surface-container text-on-surface-variant' }}">{{ $m->is_active ? 'Actif' : 'Inactif' }}</span>
                    </div>
                    @if($m->description)<p class="text-sm text-on-surface-variant">{{ $m->description }}</p>@endif
                    <p class="text-xs text-on-surface-variant">{{ \App\Models\PaymentMethod::DRIVERS[$m->driver] ?? $m->driver }} · Frais : {{ money_base($m->fee) }}</p>
                    @if(isset(\App\Models\PaymentMethod::GATEWAY_ENV[$m->driver]))
                        @if($m->gatewayConfigured())
                            <p class="text-xs font-semibold text-green-700 flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">check_circle</span>Clés API configurées</p>
                        @else
                            <p class="text-xs font-semibold text-error flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">warning</span>Variables .env manquantes : {{ implode(', ', \App\Models\PaymentMethod::GATEWAY_ENV[$m->driver]) }}. Masqué au checkout.</p>
                        @endif
                        @unless(in_array($m->driver, \App\Models\PaymentMethod::IMPLEMENTED_DRIVERS, true))
                            <p class="text-xs text-on-surface-variant flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">construction</span>Configuration prête ; le tunnel de paiement reste à brancher.</p>
                        @endunless
                    @endif
                    <div class="flex flex-wrap items-center gap-2 pt-2">
                        <a href="{{ route('admin.payment-methods.edit', $m) }}" class="btn-outline btn-sm"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">edit</span> Modifier</a>
                        <form action="{{ route('admin.payment-methods.toggle', $m) }}" method="POST">@csrf @method('PATCH')
                            <button class="btn-outline btn-sm">{{ $m->is_active ? 'Désactiver' : 'Activer' }}</button>
                        </form>
                        <form action="{{ route('admin.payment-methods.destroy', $m) }}" method="POST" onsubmit="return confirm('Supprimer ce moyen de paiement ?');">@csrf @method('DELETE')
                            <button class="btn-outline btn-sm hover:!text-error hover:!border-error">Supprimer</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-admin-layout>
