<x-storefront-layout>
    <x-slot name="title">{{ __('Mentions légales') }} — {{ config('app.name') }}</x-slot>

    <x-page-hero :title="__('Mentions légales')" :eyebrow="__('Informations')" icon="gavel" :items="[['label' => __('Mentions légales')]]" />
    @include('legal._style')

    <div class="w-full max-w-3xl mx-auto px-margin-mobile md:px-gutter py-10">
        @include('legal._switch')
        @include('legal._identity')

        <div class="legal-doc">
            @if($notice = site('legal_notice'))
                <div class="mt-8">{!! nl2br(e($notice)) !!}</div>
            @else
                @include(view()->exists('legal.notice-'.app()->getLocale()) ? 'legal.notice-'.app()->getLocale() : 'legal.notice-fr')
            @endif
        </div>
    </div>
</x-storefront-layout>
