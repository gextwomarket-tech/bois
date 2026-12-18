@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-on-surface mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>
