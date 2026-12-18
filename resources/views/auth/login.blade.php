<x-guest-layout>
    <div>
        <h1 class="font-display font-extrabold text-3xl text-on-surface">{{ __('Connexion') }}</h1>
        <p class="text-on-surface-variant mt-1">{{ __('Accédez à votre espace client ou administration.') }}</p>
    </div>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div x-data="{ show: false }">
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="text-sm font-semibold underline underline-offset-4 mb-1.5" href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
                @endif
            </div>
            <div class="relative">
                <x-text-input id="password" ::type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" class="pr-12" />
                <button type="button" x-on:click="show = !show" class="absolute right-2 top-1/2 -translate-y-1/2 h-9 w-9 rounded-full hover:bg-surface-container flex items-center justify-center" :aria-label="show ? '{{ __('Masquer le mot de passe') }}' : '{{ __('Afficher le mot de passe') }}'">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px]" x-text="show ? 'visibility_off' : 'visibility'">visibility</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
            <input id="remember_me" type="checkbox" class="h-5 w-5 rounded border-outline text-primary focus:ring-primary" name="remember">
            <span class="text-sm text-on-surface-variant">{{ __('Remember me') }}</span>
        </label>

        <x-primary-button>{{ __('Log in') }}</x-primary-button>
    </form>

    <p class="text-center text-sm text-on-surface-variant">
        {{ __('Pas encore de compte ?') }} <a href="{{ route('register') }}" class="font-semibold text-on-surface underline underline-offset-4">{{ __('Créer un compte') }}</a>
    </p>
</x-guest-layout>
