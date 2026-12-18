<div class="legal-switch">
    <a href="{{ route('legal') }}" class="chip {{ request()->routeIs('legal') ? 'chip-active' : '' }}">{{ __('Mentions légales') }}</a>
    <a href="{{ route('terms') }}" class="chip {{ request()->routeIs('terms') ? 'chip-active' : '' }}">{{ __('Conditions générales') }}</a>
</div>
