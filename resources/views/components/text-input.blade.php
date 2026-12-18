@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'field disabled:bg-surface-container disabled:text-on-surface-variant']) }}>
