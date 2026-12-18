<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#12503a">
    <title>{{ $title ?? __('Mon compte') }} — {{ config('app.name') }}</title>
    <x-head-icons />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-container-low text-on-surface font-sans antialiased min-h-screen">

    <header class="sticky top-0 z-40 bg-white border-b border-outline-variant">
        <div class="container-page h-[72px] flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" aria-label="{{ config('app.name') }}"><x-brand compact /></a>
            <div class="flex items-center gap-2">
                <x-preferences-dropdown />
                <a href="{{ route('catalog.index') }}" class="btn-ghost btn-sm hidden sm:inline-flex">{{ __('Continuer mes achats') }}</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-outline btn-sm">
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">logout</span>
                        <span class="hidden sm:inline">{{ __('Déconnexion') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="bg-night text-white">
        <div class="container-page py-8 flex items-center gap-4">
            <span class="h-14 w-14 rounded-2xl bg-ember flex items-center justify-center font-display font-bold text-2xl shrink-0">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <div class="min-w-0">
                <p class="font-display font-bold text-2xl truncate">{{ __('Bonjour :name', ['name' => auth()->user()->name]) }}</p>
                <p class="text-sm text-white/70 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>

    <div class="container-page py-8">
        <div class="flex flex-col md:flex-row gap-6 lg:gap-10">
            <aside class="w-full md:w-60 shrink-0">
                <nav class="card p-2 flex md:flex-col gap-1 overflow-x-auto no-scrollbar md:sticky md:top-24" aria-label="{{ __('Mon compte') }}">
                    @foreach([['customer.dashboard', 'customer.*', 'receipt_long', 'Mes commandes'], ['profile.edit', 'profile.*', 'person', 'Mon profil']] as [$route, $pattern, $icon, $label])
                        @php($active = request()->routeIs($pattern))
                        <a href="{{ route($route) }}" @if($active) aria-current="page" @endif
                            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold whitespace-nowrap transition-colors min-h-[44px] {{ $active ? 'bg-primary text-white' : 'text-on-surface-variant hover:bg-surface-container' }}">
                            <span aria-hidden="true" class="material-symbols-outlined text-[22px]">{{ $icon }}</span>
                            {{ __($label) }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <main class="flex-1 min-w-0">
                <x-flash-messages />
                {{ $slot }}
            </main>
        </div>
    </div>

</body>
</html>
