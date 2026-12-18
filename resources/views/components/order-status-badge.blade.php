@props(['status'])

@php
    $styles = [
        'pending' => 'bg-sun/20 text-[#7a4d00]',
        'processing' => 'bg-secondary-fixed text-secondary',
        'shipped' => 'bg-sky-100 text-sky-800',
        'delivered' => 'bg-primary-fixed text-primary',
        'cancelled' => 'bg-error-container text-on-error-container',
    ];
    $labels = \App\Models\Order::STATUSES;
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold ' . ($styles[$status] ?? $styles['pending'])]) }}>
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    {{ __($labels[$status] ?? $status) }}
</span>
