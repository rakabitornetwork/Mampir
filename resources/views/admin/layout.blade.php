<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') — Panel Admin</title>
    @include('partials.head-assets')
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        document.addEventListener('alpine:initialized', () => window.lucide && window.lucide.createIcons());
    </script>
</head>
<body class="theme-chaos min-h-screen bg-tulang font-sans text-black antialiased" x-data="{ menuOpen: false }">
    @php
        $menu = [
            ['admin.dashboard', 'admin.dashboard', 'layout-dashboard', 'Dashboard', true],
            ['admin.posts.index', 'admin.posts.*', 'file-text', 'Artikel', true],
            ['admin.settings.edit', 'admin.settings.*', 'sliders-horizontal', 'Pengaturan Jebakan', auth()->user()->can('manage-site')],
            ['admin.pricing.index', 'admin.pricing.*', 'badge-dollar-sign', 'Paket Harga', auth()->user()->can('manage-site')],
        ];
    @endphp

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <div x-show="menuOpen" x-cloak @click="menuOpen = false" class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>
        <aside :class="menuOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r-2 border-black bg-stabilo transition-transform lg:static lg:translate-x-0">
            <a href="{{ route('home') }}" class="flex items-center gap-2 border-b-2 border-black px-5 py-4 text-lg font-black">
                <span class="grid size-8 -rotate-6 place-items-center border-2 border-black bg-white shadow-brutal-sm"><i data-lucide="door-open" class="size-4"></i></span>
                Panel Admin
            </a>
            <nav class="flex flex-1 flex-col gap-2 p-4">
                @foreach ($menu as [$route, $pattern, $icon, $label, $visible])
                    @if ($visible)
                        <a href="{{ route($route) }}" @class([
                            'flex items-center gap-3 border-2 px-3 py-2 font-bold',
                            'border-black bg-white shadow-brutal-sm' => request()->routeIs($pattern),
                            'border-transparent hover:border-black hover:bg-white/60' => ! request()->routeIs($pattern),
                        ])>
                            <i data-lucide="{{ $icon }}" class="size-5"></i> {{ $label }}
                        </a>
                    @endif
                @endforeach
            </nav>
            <div class="border-t-2 border-black p-4 text-sm">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2 font-bold hover:underline">
                    <i data-lucide="external-link" class="size-4"></i> Lihat Website
                </a>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between gap-4 border-b-2 border-black bg-white px-4 py-3 sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" @click="menuOpen = true" class="btn btn-secondary btn-sm lg:hidden" aria-label="Buka menu">
                        <i data-lucide="menu" class="size-4"></i>
                    </button>
                    <h1 class="text-lg font-black uppercase sm:text-xl">@yield('title', 'Admin')</h1>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="hidden font-bold sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm"><i data-lucide="log-out" class="size-4"></i> Keluar</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @if (session('status'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition
                         class="mb-6 flex items-start justify-between gap-4 border-2 border-black bg-spanduk p-4 font-bold text-white shadow-brutal" role="status">
                        <span class="flex items-center gap-2"><i data-lucide="megaphone" class="size-5 shrink-0"></i> {{ session('status') }}</span>
                        <button type="button" @click="show = false" aria-label="Tutup"><i data-lucide="x" class="size-5"></i></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 border-2 border-black bg-alarm p-4 text-white shadow-brutal" role="alert">
                        <p class="font-black">Ada yang salah isi. Teliti dong.</p>
                        <ul class="mt-2 list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
