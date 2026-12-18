@if(prototype_mode())
    {{-- Filigrane diagonal : visible sur toute la page, sans bloquer les clics. --}}
    <div aria-hidden="true" data-prototype-watermark class="pointer-events-none select-none fixed inset-0 z-[80] overflow-hidden opacity-[0.07]">
        <div class="absolute -inset-1/2 -rotate-[24deg] flex flex-col justify-around">
            @for($row = 0; $row < 9; $row++)
                <p class="whitespace-nowrap font-display font-extrabold text-5xl md:text-7xl tracking-widest text-on-surface" @style(['margin-left: '.($row % 2 * 8).'rem'])>CHAUFFAGE &nbsp; BERGER &nbsp; CHAUFFAGE &nbsp; BERGER &nbsp; CHAUFFAGE</p>
            @endfor
        </div>
    </div>
@endif
