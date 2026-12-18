@props(['light' => false, 'compact' => false, 'subtitle' => null])

@php
    $brandWords = preg_split('/\s+/', trim((string) config('app.name')));
    $brandTail = count($brandWords) > 1 ? array_pop($brandWords) : '';
    $brandHead = implode(' ', $brandWords);
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    @if($siteLogo = site_media('logo'))
        <img src="{{ $siteLogo['src'] }}" alt="{{ config('app.name') }}" class="h-10 w-auto max-w-[170px] object-contain">
    @else
        <svg class="h-10 w-10 shrink-0 shadow-card rounded-[14px]" viewBox="0 0 64 64" aria-hidden="true" focusable="false"><rect width="64" height="64" rx="16" fill="#12503A"/><path fill="#FFB020" d="M32 8C34 19 47 24 47 38C47 47 40.5 54 32 54C23.5 54 17 47 17 38C17 31 21 27 24.5 22.5C25.5 27.5 27.5 30 30 31C29 24 29.5 15 32 8Z"/><path fill="#E8590C" d="M32 31C33 36.5 40 38.5 40 45C40 49 36.5 51.5 32 51.5C27.5 51.5 24 49 24 45C24 40.5 28.5 37.5 32 31Z"/><path fill="#FFE08A" d="M32 41C32.8 43.5 35.5 44.5 35.5 47C35.5 49 34 50.2 32 50.2C30 50.2 28.5 49 28.5 47C28.5 44.8 30.8 43.5 32 41Z"/></svg>
        <span class="{{ $compact ? 'hidden sm:flex' : 'flex' }} flex-col leading-none">
            <span class="font-display font-bold text-[19px] tracking-tight whitespace-nowrap {{ $light ? 'text-white' : 'text-on-surface' }}">{{ $brandHead }} <span class="{{ $light ? 'text-sun' : 'text-primary' }}">{{ $brandTail }}</span></span>
            @if($subtitle)<span class="text-[11px] font-semibold uppercase tracking-wider mt-1 {{ $light ? 'text-white/70' : 'text-on-surface-variant' }}">{{ $subtitle }}</span>@endif
        </span>
    @endif
</span>
