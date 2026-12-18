@if (session('success') || session('error') || session('status'))
    <div class="flex flex-col gap-2 mb-5">
        @foreach (['success' => ['check_circle', 'bg-primary-fixed text-primary'], 'error' => ['error', 'bg-error-container text-on-error-container'], 'status' => ['info', 'bg-secondary-fixed text-secondary']] as $key => [$icon, $style])
            @if (session($key))
                <div role="{{ $key === 'error' ? 'alert' : 'status' }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold {{ $style }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px]">{{ $icon }}</span>
                    {{-- Les statuts techniques (Breeze) sont traduits par les vues concernées. --}}
                    <span>{{ in_array(session($key), ['profile-updated', 'password-updated', 'verification-link-sent'], true) ? __('Modifications enregistrées.') : session($key) }}</span>
                </div>
            @endif
        @endforeach
    </div>
@endif
