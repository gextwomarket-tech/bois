@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-tertiary bg-tertiary-container/20 rounded-lg px-4 py-2.5']) }}>
        {{ $status }}
    </div>
@endif
