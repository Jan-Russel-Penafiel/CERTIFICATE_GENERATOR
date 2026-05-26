<x-app-layout>
    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl border border-[#E8E2D2] bg-gradient-to-br from-[#0B1F3A] via-[#102d54] to-[#0B1F3A] px-7 py-9 text-white shadow-xl shadow-[#0B1F3A]/20 sm:px-10 sm:py-12">
        <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full bg-[#D4AF37]/25 blur-3xl"></div>
        <div class="absolute -bottom-24 left-10 h-64 w-64 rounded-full bg-[#1f3a64]/60 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-0 opacity-30" style="background-image: linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px); background-size: 32px 32px;"></div>

        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.22em] text-[#f5d97a]">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-[#f5d97a]"></span>
                    Welcome back, {{ explode(' ', auth()->user()->name)[0] }}
                </p>
                <h1 class="mt-3 font-display text-3xl font-bold leading-tight sm:text-4xl">
                    Craft a certificate worthy<br class="hidden sm:block"> of the moment.
                </h1>
                <p class="mt-3 max-w-lg text-sm text-white/70">
                    Choose a layout, personalize colors and typography, then export print-ready PDF or image — all in seconds.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('certificates.create') }}" class="btn-primary !px-5 !py-3 text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    New Certificate
                </a>
                <a href="{{ route('templates.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h7v6H4zM13 5h7v10h-7zM4 13h7v6H4zM13 17h7v2h-7z"/></svg>
                    Browse Templates
                </a>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="stat-card">
            <div class="flex items-start justify-between">
                <span class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h11l3 3v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1z"/><path stroke-linecap="round" stroke-linejoin="round" d="M14 4v4h4M8 13h7M8 17h5"/></svg>
                </span>
                <span class="chip chip-ink">All time</span>
            </div>
            <p class="mt-5 text-sm font-medium text-[#1F2933]/65">Total certificates</p>
            <p class="mt-1 font-display text-4xl font-bold text-[#0B1F3A]">{{ number_format($totalCertificates) }}</p>
        </div>

        <div class="stat-card">
            <div class="flex items-start justify-between">
                <span class="stat-icon stat-icon-gold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
                <span class="chip chip-gold">{{ now()->format('M Y') }}</span>
            </div>
            <p class="mt-5 text-sm font-medium text-[#1F2933]/65">Issued this month</p>
            <p class="mt-1 font-display text-4xl font-bold text-[#0B1F3A]">{{ number_format($thisMonthCertificates) }}</p>
        </div>

        <div class="stat-card">
            <div class="flex items-start justify-between">
                <span class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h7v6H4zM13 5h7v10h-7zM4 13h7v6H4zM13 17h7v2h-7z"/></svg>
                </span>
                <span class="chip chip-ink">Curated</span>
            </div>
            <p class="mt-5 text-sm font-medium text-[#1F2933]/65">Ready-made templates</p>
            <p class="mt-1 font-display text-4xl font-bold text-[#0B1F3A]">{{ number_format($templateCount) }}</p>
        </div>
    </section>

    {{-- Recent + quick actions --}}
    <section class="mt-8 grid gap-6 xl:grid-cols-[2fr_1fr]">
        <div class="app-card overflow-hidden">
            <div class="flex flex-col gap-3 border-b border-[#E8E2D2]/80 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="eyebrow">Latest activity</p>
                    <h2 class="mt-1 font-display text-xl font-bold text-[#0B1F3A]">Recent certificates</h2>
                </div>
                <a href="{{ route('certificates.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0B1F3A] hover:text-[#8A6A13]">
                    View all
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            @if ($recentCertificates->isEmpty())
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FBF8F1] text-[#D4AF37]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h11l3 3v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1z"/><path stroke-linecap="round" stroke-linejoin="round" d="M14 4v4h4M8 13h7M8 17h5"/></svg>
                    </div>
                    <p class="mt-4 font-display text-lg font-bold text-[#0B1F3A]">No certificates yet</p>
                    <p class="mt-1 text-sm text-[#1F2933]/65">Start with a template — your first certificate is one click away.</p>
                    <a href="{{ route('certificates.create') }}" class="btn-primary mt-5">Create your first</a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full data-table">
                        <thead>
                            <tr>
                                <th>Recipient</th>
                                <th>Event</th>
                                <th>Date</th>
                                <th>Template</th>
                                <th class="!text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentCertificates as $certificate)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <span class="inline-flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#FBF8F1] to-[#F4E7B6]/60 text-xs font-bold text-[#8A6A13]">
                                                {{ mb_strtoupper(mb_substr($certificate->recipient_name, 0, 2)) }}
                                            </span>
                                            <span class="font-semibold text-[#0B1F3A]">{{ $certificate->recipient_name }}</span>
                                        </div>
                                    </td>
                                    <td class="text-[#1F2933]/80">{{ $certificate->event_title }}</td>
                                    <td class="text-[#1F2933]/70">{{ $certificate->issued_on->format('M j, Y') }}</td>
                                    <td><span class="chip chip-ink">{{ $certificate->template?->name ?? 'Custom' }}</span></td>
                                    <td class="!text-right">
                                        <a href="{{ route('certificates.show', $certificate) }}" class="inline-flex items-center gap-1 font-semibold text-[#0B1F3A] hover:text-[#8A6A13]">
                                            Open
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Side panel --}}
        <div class="space-y-6">
            <div class="app-card p-6">
                <p class="eyebrow">Quick actions</p>
                <h2 class="mt-1 font-display text-xl font-bold text-[#0B1F3A]">Get started fast</h2>

                <div class="mt-5 space-y-3">
                    <a href="{{ route('certificates.create') }}" class="group flex items-center gap-3 rounded-xl border border-[#E8E2D2] bg-white px-4 py-3 transition hover:border-[#D4AF37]/60 hover:bg-[#FBF8F1]">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-[#f5d97a] to-[#D4AF37] text-[#0B1F3A]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </span>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-[#0B1F3A]">Create from scratch</p>
                            <p class="text-xs text-[#1F2933]/60">Custom colors & layout</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#1F2933]/40 transition group-hover:translate-x-1 group-hover:text-[#0B1F3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('templates.index') }}" class="group flex items-center gap-3 rounded-xl border border-[#E8E2D2] bg-white px-4 py-3 transition hover:border-[#D4AF37]/60 hover:bg-[#FBF8F1]">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-[#0B1F3A] to-[#1f3a64] text-[#f5d97a]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h7v6H4zM13 5h7v10h-7zM4 13h7v6H4zM13 17h7v2h-7z"/></svg>
                        </span>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-[#0B1F3A]">Pick a template</p>
                            <p class="text-xs text-[#1F2933]/60">12 elegant designs ready</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#1F2933]/40 transition group-hover:translate-x-1 group-hover:text-[#0B1F3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('certificates.index') }}" class="group flex items-center gap-3 rounded-xl border border-[#E8E2D2] bg-white px-4 py-3 transition hover:border-[#D4AF37]/60 hover:bg-[#FBF8F1]">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-[#0B1F3A] to-[#1f3a64] text-[#f5d97a]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10 17a7 7 0 100-14 7 7 0 000 14z"/></svg>
                        </span>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-[#0B1F3A]">Find a certificate</p>
                            <p class="text-xs text-[#1F2933]/60">Search by recipient or event</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#1F2933]/40 transition group-hover:translate-x-1 group-hover:text-[#0B1F3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-2xl border border-[#D4AF37]/30 bg-gradient-to-br from-[#FBF8F1] to-[#F4E7B6]/40 p-6">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-[#D4AF37]/20 blur-2xl"></div>
                <div class="relative">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-[#f5d97a] to-[#b9962a] text-[#0B1F3A]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </span>
                    <p class="mt-4 font-display text-base font-bold text-[#0B1F3A]">Designer tip</p>
                    <p class="mt-1 text-sm text-[#1F2933]/75">Pair a dark navy text with warm gold accents for the most "premium" feel on light backgrounds.</p>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
