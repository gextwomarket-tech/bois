<?php if(config('app.prototype')): ?>
    
    <div aria-hidden="true" data-prototype-watermark class="pointer-events-none select-none fixed inset-0 z-[80] overflow-hidden opacity-[0.07]">
        <div class="absolute -inset-1/2 -rotate-[24deg] flex flex-col justify-around">
            <?php for($row = 0; $row < 9; $row++): ?>
                <p class="whitespace-nowrap font-display font-extrabold text-5xl md:text-7xl tracking-widest text-on-surface" style="<?php echo \Illuminate\Support\Arr::toCssStyles(['margin-left: '.($row % 2 * 8).'rem']) ?>">PROTOTYPE &nbsp; PROTOTYPE &nbsp; PROTOTYPE &nbsp; PROTOTYPE &nbsp; PROTOTYPE</p>
            <?php endfor; ?>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH /home/u652606923/domains/bois-berger.shop/public_html/resources/views/components/prototype-watermark.blade.php ENDPATH**/ ?>