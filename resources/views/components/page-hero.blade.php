@props(['title', 'subtitle' => null, 'eyebrow' => null, 'icon' => null, 'items' => []])

<section class="glow border-b border-outline-variant">
    <div class="container-page py-8 md:py-10">
        <nav aria-label="{{ __('Fil d\'ariane') }}" class="text-sm text-on-surface-variant mb-4">
            <ol class="flex items-center flex-wrap gap-1">
                <li><a class="hover:underline" href="{{ route('home') }}">{{ __('Accueil') }}</a></li>
                @foreach($items as $item)
                    <li class="flex items-center gap-1">
                        <span aria-hidden="true" class="material-symbols-outlined text-[16px]">chevron_right</span>
                        @if(! empty($item['url']))<a class="hover:underline" href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                        @else<span class="font-semibold text-on-surface" aria-current="page">{{ $item['label'] }}</span>@endif
                    </li>
                @endforeach
            </ol>
        </nav>
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div class="min-w-0">
                @if($eyebrow)
                    <span class="eyebrow mb-3">@if($icon)<span aria-hidden="true" class="material-symbols-outlined text-[16px]">{{ $icon }}</span>@endif{{ $eyebrow }}</span>
                @endif
                <h1 class="page-title">{{ $title }}</h1>
                @if($subtitle)<p class="text-on-surface-variant mt-2 max-w-2xl" aria-live="polite">{{ $subtitle }}</p>@endif
            </div>
            @if(trim($slot) !== '')<div class="flex flex-wrap items-center gap-3">{{ $slot }}</div>@endif
        </div>
    </div>
</section>
