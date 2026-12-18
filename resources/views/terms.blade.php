<x-storefront-layout>
    <x-slot name="title">{{ __('Conditions générales') }} — {{ config('app.name') }}</x-slot>

    <x-page-hero :title="__('Conditions générales')" :eyebrow="__('Informations')" icon="gavel" :items="[['label' => __('Conditions générales')]]" />
    @include('legal._style')

    <div class="w-full max-w-3xl mx-auto px-margin-mobile md:px-gutter py-10">
        @include('legal._switch')
        @include('legal._identity')

        <div class="legal-doc">
            @if($text = site('terms_text'))
                <div class="mt-8">{!! nl2br(e($text)) !!}</div>
            @else
                @include(view()->exists('legal.terms-'.app()->getLocale()) ? 'legal.terms-'.app()->getLocale() : 'legal.terms-fr')
            @endif
        </div>
    </div>
</x-storefront-layout>
