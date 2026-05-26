<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Certificate Generator') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|playfair-display:600,700,800|inter:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-[#1F2933] antialiased">
    @php
        $navItems = [
            [
                'route' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12 12 4l9 8" /><path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10" />',
            ],
            [
                'route' => 'certificates.create',
                'label' => 'New Certificate',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />',
            ],
            [
                'route' => 'certificates.index',
                'label' => 'Certificates',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 4h11l3 3v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1z" /><path stroke-linecap="round" stroke-linejoin="round" d="M14 4v4h4M8 13h7M8 17h5" />',
            ],
            [
                'route' => 'templates.index',
                'label' => 'Templates',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 5h7v6H4zM13 5h7v10h-7zM4 13h7v6H4zM13 17h7v2h-7z" />',
            ],
        ];

        $navLink = function (array $item, bool $mobile = false) {
            $active = request()->routeIs($item['route']);
            if ($mobile) {
                $classes = $active
                    ? 'bg-[#0B1F3A] text-white'
                    : 'text-[#0B1F3A] hover:bg-[#FBF8F1]';
                return '<a href="'.e(route($item['route'])).'" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition '.$classes.'">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">'.$item['icon'].'</svg>'
                    .e($item['label']).'</a>';
            }

            $classes = $active ? 'nav-link nav-link-active' : 'nav-link';
            return '<a href="'.e(route($item['route'])).'" class="'.$classes.'">
                <svg xmlns="http://www.w3.org/2000/svg" class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">'.$item['icon'].'</svg>
                <span>'.e($item['label']).'</span>
            </a>';
        };

        $user = auth()->user();
        $initials = collect(explode(' ', $user->name))->take(2)->map(fn($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    @endphp

    <div class="min-h-screen lg:flex">
        {{-- Desktop sidebar (fixed, non-scrollable) --}}
        <aside class="sidebar-shell hidden w-72 shrink-0 flex-col px-5 py-7 lg:fixed lg:inset-y-0 lg:left-0 lg:z-20 lg:flex lg:h-screen lg:overflow-hidden">
            <div class="relative">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-[#f5d97a] via-[#D4AF37] to-[#b9962a] text-[#0B1F3A] shadow-lg shadow-[#D4AF37]/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.39 4.84 5.34.78-3.86 3.77.91 5.31L12 14.27 7.22 16.7l.91-5.31L4.27 7.62l5.34-.78z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="font-display text-lg font-bold leading-tight tracking-tight text-white">Certify<span class="text-[#f5d97a]">.</span></p>
                        <p class="text-[11px] uppercase tracking-[0.18em] text-white/55">Premium Awards Studio</p>
                    </div>
                </a>
            </div>

            <div class="relative mt-8">
                <p class="px-2 text-[10px] font-bold uppercase tracking-[0.22em] text-white/40">Workspace</p>
                <nav class="mt-3 space-y-1.5">
                    @foreach ($navItems as $item)
                        {!! $navLink($item) !!}
                    @endforeach
                </nav>
            </div>

            <div class="relative mt-auto">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-[#f5d97a] to-[#D4AF37] text-sm font-bold text-[#0B1F3A]">
                            {{ $initials ?: 'U' }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                            <p class="truncate text-xs text-white/55">{{ $user->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button class="flex w-full items-center justify-center gap-2 rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold uppercase tracking-wider text-white/80 transition hover:border-[#D4AF37]/40 hover:bg-white/10 hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Sign out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col lg:ml-72">
            {{-- Mobile / topbar --}}
            <header class="sticky top-0 z-30 border-b border-[#E8E2D2] bg-white/85 px-4 py-3 backdrop-blur lg:hidden">
                <div class="flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-[#f5d97a] to-[#b9962a] text-[#0B1F3A]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.39 4.84 5.34.78-3.86 3.77.91 5.31L12 14.27 7.22 16.7l.91-5.31L4.27 7.62l5.34-.78z"/>
                            </svg>
                        </span>
                        <span class="font-display text-lg font-bold text-[#0B1F3A]">Certify<span class="text-[#D4AF37]">.</span></span>
                    </a>
                    <button type="button" data-mobile-menu-button class="inline-flex items-center gap-2 rounded-lg border border-[#E8E2D2] bg-white px-3 py-2 text-sm font-semibold text-[#0B1F3A] hover:bg-[#FBF8F1]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        Menu
                    </button>
                </div>

                <nav data-mobile-menu class="mt-4 hidden space-y-1.5">
                    @foreach ($navItems as $item)
                        {!! $navLink($item, true) !!}
                    @endforeach
                    <form method="POST" action="{{ route('logout') }}" class="pt-2">
                        @csrf
                        <button class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
                            Sign out
                        </button>
                    </form>
                </nav>
            </header>

            {{-- Desktop topbar --}}
            <header class="hidden border-b border-[#E8E2D2]/80 bg-white/60 px-8 py-4 backdrop-blur lg:block">
                <div class="flex items-center justify-between gap-6">
                    <div class="flex items-center gap-3 text-sm">
                        <a href="{{ route('dashboard') }}" class="text-[#1F2933]/55 hover:text-[#0B1F3A]">Home</a>
                        @if (! request()->routeIs('dashboard'))
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#1F2933]/35" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            <span class="font-semibold text-[#0B1F3A]">
                                @if (request()->routeIs('certificates.create')) New Certificate
                                @elseif (request()->routeIs('certificates.edit')) Edit Certificate
                                @elseif (request()->routeIs('certificates.show')) Certificate
                                @elseif (request()->routeIs('certificates.index')) Certificates
                                @elseif (request()->routeIs('templates.index')) Templates
                                @endif
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('certificates.create') }}" class="btn-primary text-xs">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            New
                        </a>
                        <div class="h-9 w-px bg-[#E8E2D2]"></div>
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-[#0B1F3A] to-[#1f3a64] text-xs font-bold text-[#f5d97a] ring-2 ring-white">{{ $initials ?: 'U' }}</span>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
                @if (session('status'))
                    <div class="mb-6 flex items-start gap-3 rounded-xl border border-[#D4AF37]/40 bg-gradient-to-r from-[#FBF8F1] to-[#F4E7B6]/40 px-4 py-3 text-sm font-medium text-[#0B1F3A] shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 flex-shrink-0 text-[#8A6A13]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>

            <footer class="border-t border-[#E8E2D2]/70 bg-white/40 px-8 py-5 text-xs text-[#1F2933]/55 backdrop-blur">
                <div class="flex flex-col items-center justify-between gap-2 sm:flex-row">
                    <p>&copy; {{ date('Y') }} Certify · Premium Certificate Studio</p>
                    <p class="font-medium">Crafted with care · v1.0</p>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
