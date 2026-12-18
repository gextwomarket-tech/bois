@php
    $__locales = app(\App\Services\LocaleManager::class)->active();
    $__currencies = app(\App\Services\CurrencyManager::class)->active();
    $__currentCurrency = app(\App\Services\CurrencyManager::class)->current();
@endphp

@if($__locales->count() > 1 || $__currencies->count() > 1)
<div class="relative" x-data="{ open: false }" x-on:keydown.escape.window="open = false">
    <button type="button" x-on:click="open = !open" aria-haspopup="true" :aria-expanded="open"
        class="flex items-center gap-1.5 h-10 px-3 rounded-full hover:bg-surface-container transition-colors"
        title="{{ __('Langue et devise') }}">
        <span aria-hidden="true" class="material-symbols-outlined">language</span>
        <span class="hidden sm:inline text-sm font-semibold uppercase">{{ app()->getLocale() }} · {{ $__currentCurrency->code }}</span>
    </button>

    <div x-show="open" x-cloak x-on:click.outside="open = false"
        x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="absolute right-0 mt-2 w-64 bg-surface-container-lowest text-on-surface rounded-2xl shadow-pop border border-outline-variant/60 p-2 z-50">

        @if($__locales->count() > 1)
            <p class="px-3 pt-2 pb-1 font-label-md text-[11px] uppercase tracking-wider text-outline">{{ __('Langue') }}</p>
            @foreach($__locales as $__l)
                <a href="{{ route('locale.switch', $__l->code) }}"
                    class="flex items-center justify-between px-3 py-2 rounded-lg font-body-md text-body-md hover:bg-surface-container transition-colors {{ app()->getLocale() === $__l->code ? 'text-primary font-semibold bg-surface-container-low' : '' }}">
                    <span>{{ $__l->native_name }}</span>
                    @if(app()->getLocale() === $__l->code)
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px] text-ember">check</span>
                    @endif
                </a>
            @endforeach
        @endif

        @if($__currencies->count() > 1)
            <p class="px-3 pt-3 pb-1 font-label-md text-[11px] uppercase tracking-wider text-outline">{{ __('Devise') }}</p>
            @foreach($__currencies as $__c)
                <a href="{{ route('currency.switch', $__c->code) }}"
                    class="flex items-center justify-between px-3 py-2 rounded-lg font-body-md text-body-md hover:bg-surface-container transition-colors {{ $__currentCurrency->code === $__c->code ? 'text-primary font-semibold bg-surface-container-low' : '' }}">
                    <span>{{ $__c->code }} <span class="text-on-surface-variant">({{ $__c->symbol }})</span></span>
                    @if($__currentCurrency->code === $__c->code)
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px] text-ember">check</span>
                    @endif
                </a>
            @endforeach
        @endif
    </div>
</div>
@endif
