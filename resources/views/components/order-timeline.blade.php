@props(['status'])

@php
    $steps = [
        'pending' => ['label' => 'Commande reçue', 'icon' => 'receipt_long'],
        'processing' => ['label' => 'En préparation', 'icon' => 'inventory_2'],
        'shipped' => ['label' => 'Expédiée', 'icon' => 'local_shipping'],
        'delivered' => ['label' => 'Livrée', 'icon' => 'home'],
    ];
    $order = array_keys($steps);
    $currentIndex = $status === 'cancelled' ? -1 : array_search($status, $order);
@endphp

@if($status === 'cancelled')
    <div class="flex items-center gap-space-sm p-space-md rounded-xl bg-error-container/30 text-error">
        <span aria-hidden="true" class="material-symbols-outlined">cancel</span>
        <span class="text-sm font-medium">{{ __('Cette commande a été annulée.') }}</span>
    </div>
@else
    <div class="isolate flex items-start">
        @foreach($steps as $key => $step)
            @php $isDone = array_search($key, $order) <= $currentIndex; @endphp
            <div class="flex-1 flex flex-col items-center gap-1.5 relative">
                @if(!$loop->first)
                    <div class="absolute right-1/2 top-[17px] w-full h-0.5 -z-10 {{ $isDone ? 'bg-primary' : 'bg-surface-container-highest' }}"></div>
                @endif
                <div class="w-9 h-9 rounded-full flex items-center justify-center {{ $isDone ? 'bg-primary text-white ring-4 ring-primary-fixed' : 'bg-surface-container-highest text-outline' }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-[16px]">{{ $step['icon'] }}</span>
                </div>
                <span class="text-[11px] text-center {{ $isDone ? 'text-on-surface font-medium' : 'text-outline' }}">{{ __($step['label']) }}</span>
            </div>
        @endforeach
    </div>
@endif
