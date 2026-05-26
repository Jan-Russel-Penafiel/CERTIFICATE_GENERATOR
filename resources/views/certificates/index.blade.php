<x-app-layout>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">Archive</p>
            <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-[#0B1F3A]">Certificates</h1>
            <p class="mt-1 text-sm text-[#1F2933]/65">Search, edit, download, or reprint your saved certificates.</p>
        </div>
        <a href="{{ route('certificates.create') }}" class="btn-primary self-start sm:self-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            New Certificate
        </a>
    </div>

    <section class="mt-7 app-card overflow-hidden">
        <div class="border-b border-[#E8E2D2]/80 p-5">
            <form method="GET" action="{{ route('certificates.index') }}" class="flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-[#1F2933]/45">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10 17a7 7 0 100-14 7 7 0 000 14z"/></svg>
                    </span>
                    <input name="search" value="{{ $search }}" placeholder="Search by recipient, event, or certificate number" class="field-input !pl-9">
                </div>
                <button class="btn-dark">
                    Search
                </button>
            </form>
        </div>

        @if ($certificates->isEmpty())
            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FBF8F1] text-[#D4AF37]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10 17a7 7 0 100-14 7 7 0 000 14z"/></svg>
                </div>
                <p class="mt-4 font-display text-lg font-bold text-[#0B1F3A]">No certificates found</p>
                <p class="mt-1 text-sm text-[#1F2933]/65">Create a certificate or adjust your search.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full data-table">
                    <thead>
                        <tr>
                            <th>Certificate</th>
                            <th>Recipient</th>
                            <th>Event</th>
                            <th>Date</th>
                            <th class="!text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($certificates as $certificate)
                            <tr>
                                <td>
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-[#FBF8F1] px-2 py-1 font-mono text-[11px] font-semibold text-[#8A6A13]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a3 3 0 11-6 0 3 3 0 016 0zM6 21v-2a4 4 0 014-4h4a4 4 0 014 4v2"/></svg>
                                        {{ $certificate->certificate_number }}
                                    </span>
                                </td>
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
                                <td>
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('certificates.show', $certificate) }}" title="Open" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#E8E2D2] bg-white text-[#0B1F3A] transition hover:border-[#D4AF37]/60 hover:bg-[#FBF8F1]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/><circle cx="12" cy="12" r="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </a>
                                        <a href="{{ route('certificates.edit', $certificate) }}" title="Edit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#E8E2D2] bg-white text-[#0B1F3A] transition hover:border-[#D4AF37]/60 hover:bg-[#FBF8F1]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <a href="{{ route('certificates.download.pdf', $certificate) }}" title="Download PDF" class="inline-flex h-8 items-center gap-1 rounded-lg bg-gradient-to-br from-[#0B1F3A] to-[#1f3a64] px-2.5 text-xs font-bold text-[#f5d97a] transition hover:brightness-110">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                                            PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#E8E2D2]/80 px-5 py-4">
                {{ $certificates->links() }}
            </div>
        @endif
    </section>
</x-app-layout>
