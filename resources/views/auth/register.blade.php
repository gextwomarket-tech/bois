<x-guest-layout>
    <div>
        <h1 class="font-display font-extrabold text-3xl text-on-surface">{{ __('Créer un compte') }}</h1>
        <p class="text-on-surface-variant mt-1">{{ __('Suivez vos commandes et gagnez du temps à chaque achat.') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button>{{ __('Register') }}</x-primary-button>
    </form>

    <p class="text-center text-sm text-on-surface-variant">
        {{ __('Already registered?') }} <a href="{{ route('login') }}" class="font-semibold text-on-surface underline underline-offset-4">{{ __('Log in') }}</a>
    </p>
</x-guest-layout>
