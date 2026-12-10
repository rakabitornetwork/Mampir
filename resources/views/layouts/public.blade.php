@php($normal = $settings->isNormalMode())
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') — @endif{{ $settings->site_name }}</title>
    <meta name="description" content="{{ $normal ? $settings->normal_hero_subtitle : $settings->hero_subtitle }}">
    @include('partials.head-assets')
    <script>
        window.mampirConfig = @js(['soundEnabled' => $settings->playsSoundEffects()]);
    </script>
    <script src="{{ asset('js/mampir.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body @class([
    'min-h-screen flex flex-col antialiased',
    'theme-chaos bg-tulang text-black font-mono' => ! $normal,
    'theme-normal bg-slate-50 text-slate-800 font-sans' => $normal,
])>
    <header @class([
        'sticky top-0 z-30',
        'border-b-2 border-black bg-stabilo' => ! $normal,
        'border-b border-slate-200 bg-white/90 backdrop-blur' => $normal,
    ])>
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-xl font-black tracking-tight">
                <span @class([
                    'grid size-9 place-items-center',
                    'border-2 border-black bg-white shadow-brutal-sm -rotate-6' => ! $normal,
                    'rounded-lg bg-slate-900 text-white' => $normal,
                ])><i data-lucide="{{ $normal ? 'feather' : 'door-open' }}" class="size-5"></i></span>
                {{ $settings->site_name }}
            </a>

            <div class="flex flex-wrap items-center gap-2 text-sm font-bold">
                <a href="{{ route('home') }}#artikel" class="px-2 py-1 hover:underline">{{ $normal ? 'Artikel' : 'Tulisan Seadanya' }}</a>
                <a href="{{ route('home') }}#harga" class="px-2 py-1 hover:underline">{{ $normal ? 'Harga' : 'Harga (Mahal)' }}</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm"><i data-lucide="layout-dashboard" class="size-4"></i> Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary btn-sm"><i data-lucide="log-in" class="size-4"></i> Masuk</a>
                @endauth
                @if ($settings->showsExitTrap())
                    <button type="button" x-data @click="$dispatch('mampir-exit')" class="btn btn-danger btn-sm">
                        <i data-lucide="log-out" class="size-4"></i> Keluar
                    </button>
                @endif
            </div>
        </nav>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer @class([
        'mt-16',
        'border-t-2 border-black bg-black text-stabilo' => ! $normal,
        'border-t border-slate-200 bg-white text-slate-500' => $normal,
    ])>
        <div class="mx-auto flex max-w-6xl flex-col items-center gap-2 px-4 py-6 text-center text-sm sm:flex-row sm:justify-between sm:text-left">
            <p>&copy; {{ now()->year }} {{ $settings->site_name }}.
                {{ $normal ? 'Hak cipta dilindungi.' : 'Hak cipta dilindungi, hak pengunjung belum tentu.' }}</p>
            <p>{{ $normal ? 'Dibuat dengan Laravel.' : 'Dibuat sambil rebahan. Server numpang.' }}</p>
        </div>
    </footer>

    @if ($settings->showsExitTrap())
        @include('partials.exit-trap')
    @endif

    @stack('overlays')
</body>
</html>
