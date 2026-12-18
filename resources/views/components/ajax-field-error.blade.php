@props(['field'])

<p x-show="errors.{{ $field }}" x-cloak x-text="errors.{{ $field }} ? errors.{{ $field }}[0] : ''" class="text-sm text-error space-y-1 mt-1.5"></p>
