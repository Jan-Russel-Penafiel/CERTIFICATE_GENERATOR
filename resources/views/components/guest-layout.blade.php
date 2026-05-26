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
<body class="h-screen overflow-hidden text-[#1F2933] antialiased">
    <div class="grid h-screen lg:grid-cols-[1.05fr_1fr]">
        {{-- Brand aside --}}
        <div class="auth-aside relative hidden flex-col justify-between p-10 lg:flex xl:p-14">
            <div class="relative">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-3">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-[#f5d97a] via-[#D4AF37] to-[#b9962a] text-[#0B1F3A] shadow-xl shadow-[#D4AF37]/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.39 4.84 5.34.78-3.86 3.77.91 5.31L12 14.27 7.22 16.7l.91-5.31L4.27 7.62l5.34-.78z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="font-display text-2xl font-bold leading-tight tracking-tight text-white">Certify<span class="text-[#f5d97a]">.</span></p>
                        <p class="text-[11px] uppercase tracking-[0.22em] text-white/55">Premium Awards Studio</p>
                    </div>
                </a>
            </div>

            <div class="relative max-w-md">
                <p class="eyebrow !text-[#f5d97a]/80">Designed for excellence</p>
                <h2 class="mt-4 font-display text-4xl font-bold leading-tight text-white xl:text-5xl">
                    Issue certificates that look as remarkable as the achievements they honor.
                </h2>
                <p class="mt-5 text-white/70">
                    Twelve museum-grade layouts, full typography control, instant PDF + image exports — all in one calm, focused workspace.
                </p>
            </div>

            <div></div>
        </div>

        {{-- Form panel --}}
        <main class="flex h-full items-center justify-center overflow-y-auto px-4 py-6 sm:px-8 lg:px-12">
            <div class="w-full max-w-md">
                <div class="mb-6 text-center lg:hidden">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#f5d97a] to-[#b9962a] text-[#0B1F3A]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.39 4.84 5.34.78-3.86 3.77.91 5.31L12 14.27 7.22 16.7l.91-5.31L4.27 7.62l5.34-.78z"/></svg>
                        </span>
                        <span class="font-display text-2xl font-bold text-[#0B1F3A]">Certify<span class="text-[#D4AF37]">.</span></span>
                    </a>
                </div>

                <div class="app-card-elevated p-6 sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>
</body>
</html>
