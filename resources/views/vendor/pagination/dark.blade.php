@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex flex-col items-center sm:flex-row sm:justify-between gap-3 w-full">
        <span class="text-sm text-on-surface-variant order-2 sm:order-1">
            {{ __('Affichage de :from à :to sur :total résultats', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()]) }}
        </span>

        <div class="flex flex-wrap items-center justify-center gap-1 order-1 sm:order-2">
            @if ($paginator->onFirstPage())
                <span class="h-10 w-10 flex items-center justify-center rounded-full text-outline cursor-not-allowed" aria-disabled="true">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('Page précédente') }}" class="h-10 w-10 flex items-center justify-center rounded-full hover:bg-surface-container transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-on-surface-variant text-sm">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="h-10 w-10 flex items-center justify-center rounded-full bg-on-surface text-white font-semibold text-sm">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="{{ __('Page :page', ['page' => $page]) }}" class="h-10 w-10 flex items-center justify-center rounded-full hover:bg-surface-container transition-colors text-sm font-medium">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('Page suivante') }}" class="h-10 w-10 flex items-center justify-center rounded-full hover:bg-surface-container transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                </a>
            @else
                <span class="h-10 w-10 flex items-center justify-center rounded-full text-outline cursor-not-allowed" aria-disabled="true">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                </span>
            @endif
        </div>
    </nav>
@endif
