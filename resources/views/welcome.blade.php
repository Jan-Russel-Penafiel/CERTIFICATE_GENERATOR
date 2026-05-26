<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Certify') }} — Premium Certificate Studio</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|playfair-display:600,700,800|inter:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-[#1F2933] antialiased">
    {{-- Nav --}}
    <header class="sticky top-0 z-30 border-b border-[#E8E2D2]/70 bg-white/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4 sm:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#f5d97a] via-[#D4AF37] to-[#b9962a] text-[#0B1F3A] shadow-md shadow-[#D4AF37]/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.39 4.84 5.34.78-3.86 3.77.91 5.31L12 14.27 7.22 16.7l.91-5.31L4.27 7.62l5.34-.78z"/></svg>
                </span>
                <div>
                    <p class="font-display text-xl font-bold leading-tight text-[#0B1F3A]">Certify<span class="text-[#D4AF37]">.</span></p>
                    <p class="text-[10px] uppercase tracking-[0.22em] text-[#1F2933]/55">Premium Awards Studio</p>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-primary text-xs">
                        Open dashboard
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-[#0B1F3A] hover:text-[#8A6A13]">Sign in</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary text-xs">
                            Get started
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="hero-orb -left-32 top-10 h-80 w-80 bg-[#D4AF37]/40"></div>
        <div class="hero-orb right-0 top-40 h-96 w-96 bg-[#0B1F3A]/15"></div>

        <div class="relative mx-auto max-w-6xl px-5 py-20 sm:px-8 sm:py-28">
            <div class="grid items-center gap-12 lg:grid-cols-2">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#D4AF37]/40 bg-white/70 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.18em] text-[#8A6A13] backdrop-blur">
                        <span class="inline-block h-1.5 w-1.5 rounded-full bg-[#D4AF37]"></span>
                        New · 12 premium layouts
                    </span>

                    <h1 class="mt-5 font-display text-5xl font-bold leading-[1.05] tracking-tight text-[#0B1F3A] sm:text-6xl">
                        Issue certificates<br>
                        <span class="gold-text">worthy of the moment.</span>
                    </h1>

                    <p class="mt-6 max-w-lg text-lg leading-relaxed text-[#1F2933]/75">
                        Design, personalize, and export beautiful certificates in seconds — with museum-grade typography and a live preview that mirrors every change.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-primary !px-6 !py-3 text-sm">
                                Open dashboard
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn-primary !px-6 !py-3 text-sm">
                                Create free account
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                            <a href="{{ route('login') }}" class="btn-ghost !px-6 !py-3">Sign in</a>
                        @endauth
                    </div>

                    <div class="mt-10 flex flex-wrap items-center gap-6 text-xs text-[#1F2933]/60">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#D4AF37]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            No credit card
                        </div>
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#D4AF37]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            PDF & image export
                        </div>
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#D4AF37]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Edit anytime
                        </div>
                    </div>
                </div>

                {{-- Stylized certificate mock --}}
                <div class="relative">
                    <div class="absolute -inset-6 rounded-3xl bg-gradient-to-br from-[#0B1F3A] via-[#D4AF37]/40 to-[#FBF8F1] opacity-30 blur-3xl"></div>
                    <div class="relative rotate-1 transform overflow-hidden rounded-2xl border border-[#E8E2D2] bg-white p-6 shadow-2xl shadow-[#0B1F3A]/20 transition hover:rotate-0">
                        <div class="aspect-[1.414/1] rounded-lg border-[3px] border-double border-[#D4AF37] bg-gradient-to-br from-[#FBF8F1] to-[#F4EFE2] p-6">
                            <div class="flex h-full flex-col items-center justify-center text-center">
                                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#8A6A13]">Certificate of Excellence</p>
                                <p class="mt-3 font-display text-2xl font-bold text-[#0B1F3A]">Awarded to</p>
                                <p class="mt-2 font-display text-4xl font-bold gold-text">Alex Morgan</p>
                                <div class="my-3 h-px w-32 bg-[#D4AF37]/60"></div>
                                <p class="text-[11px] italic text-[#1F2933]/70">In recognition of outstanding achievement<br>and dedication to the craft.</p>
                                <div class="mt-5 flex w-full justify-between text-[9px] font-bold uppercase tracking-widest text-[#1F2933]/55">
                                    <span>{{ now()->format('M j, Y') }}</span>
                                    <span>Authorized</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="border-y border-[#E8E2D2]/70 bg-white/50 py-20">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <div class="text-center">
                <p class="eyebrow justify-center inline-flex">Why Certify</p>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-[#0B1F3A] sm:text-4xl">Everything you need, nothing you don't.</h2>
                <p class="mx-auto mt-3 max-w-xl text-[#1F2933]/70">Powerful design controls wrapped in a calm, focused workspace.</p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $features = [
                        ['12 curated layouts', 'From Ribbon Honor to Royal Meridian — each layout is hand-tuned for print.', 'M4 5h7v6H4zM13 5h7v10h-7zM4 13h7v6H4zM13 17h7v2h-7z'],
                        ['Live design preview', 'Change a color, layout, or font — see it reflected instantly on a print-ready canvas.', 'M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7zM12 9a3 3 0 100 6 3 3 0 000-6z'],
                        ['Beautiful typography', 'Six tasteful font pairings ensure every recipient name looks unforgettable.', 'M9 4v16M5 8h8M15 14v6M13 20h4'],
                        ['One-click exports', 'High-resolution PDF and image downloads — ready to print, frame, or share.', 'M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3'],
                        ['Searchable archive', 'Every certificate stays organized by recipient, event, and date.', 'M21 21l-4.35-4.35M10 17a7 7 0 100-14 7 7 0 000 14z'],
                        ['Edit anytime', 'Recipient names, dates, designs — update them and re-export in seconds.', 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'],
                    ];
                @endphp

                @foreach ($features as [$title, $desc, $icon])
                    <div class="app-card app-card-hover p-6">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-[#0B1F3A] to-[#1f3a64] text-[#f5d97a]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                        </span>
                        <h3 class="mt-5 font-display text-lg font-bold text-[#0B1F3A]">{{ $title }}</h3>
                        <p class="mt-2 text-sm text-[#1F2933]/70">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="relative overflow-hidden py-20">
        <div class="hero-orb -left-20 top-10 h-72 w-72 bg-[#D4AF37]/30"></div>
        <div class="mx-auto max-w-4xl px-5 sm:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0B1F3A] via-[#102d54] to-[#0B1F3A] px-8 py-12 text-center text-white sm:px-12 sm:py-16">
                <div class="pointer-events-none absolute inset-0 opacity-30" style="background-image: linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px); background-size: 32px 32px;"></div>
                <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-[#D4AF37]/25 blur-3xl"></div>

                <div class="relative">
                    <p class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.22em] text-[#f5d97a]">
                        <span class="inline-block h-1.5 w-1.5 rounded-full bg-[#f5d97a]"></span>
                        Ready when you are
                    </p>
                    <h2 class="mt-4 font-display text-4xl font-bold leading-tight sm:text-5xl">
                        Your next certificate<br>
                        <span class="text-[#f5d97a]">starts right now.</span>
                    </h2>
                    <p class="mx-auto mt-4 max-w-md text-white/70">Sign up, pick a template, and generate your first beautiful certificate in under a minute.</p>

                    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-primary !px-6 !py-3 text-sm">Open dashboard</a>
                        @else
                            <a href="{{ route('register') }}" class="btn-primary !px-6 !py-3 text-sm">Get started — it's free</a>
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Sign in</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-[#E8E2D2]/70 bg-white/50 px-5 py-8 text-center text-xs text-[#1F2933]/55 backdrop-blur">
        <p>&copy; {{ date('Y') }} Certify · Premium Certificate Studio · Built on Laravel</p>
    </footer>
</body>
</html>
