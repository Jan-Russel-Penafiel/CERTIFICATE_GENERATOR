<x-app-layout>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="eyebrow">Certificate</p>
            <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-[#0B1F3A]">{{ $certificate->recipient_name }}</h1>
            <p class="mt-2 inline-flex items-center gap-1.5 rounded-md bg-[#FBF8F1] px-2 py-1 font-mono text-xs font-semibold text-[#8A6A13]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a3 3 0 11-6 0 3 3 0 016 0zM6 21v-2a4 4 0 014-4h4a4 4 0 014 4v2"/></svg>
                {{ $certificate->certificate_number }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('certificates.download.pdf', $certificate) }}" class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                Download PDF
            </a>
            <a href="{{ route('certificates.download.image', $certificate) }}" class="btn-dark">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4-4a3 3 0 014 0l4 4M14 14l1-1a3 3 0 014 0l1 1M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2zM16 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Image
            </a>
            <a href="{{ route('certificates.edit', $certificate) }}" class="btn-ghost">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </a>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_380px]">
        <section class="app-card overflow-hidden">
            <div class="border-b border-[#E8E2D2]/80 px-5 py-3 text-xs font-semibold uppercase tracking-[0.18em] text-[#1F2933]/55">
                Preview
            </div>
            <div class="bg-gradient-to-br from-[#FBF8F1] to-[#F4EFE2] p-5 sm:p-7">
                <x-certificate-preview
                    :recipient-name="$certificate->recipient_name"
                    :event-title="$certificate->event_title"
                    :issued-on="$certificate->issued_on"
                    :description="$certificate->description"
                    :layout="$certificate->layout"
                    :font-family="$certificate->font_family"
                    :background-color="$certificate->background_color"
                    :border-color="$certificate->border_color"
                    :accent-color="$certificate->accent_color"
                    :text-color="$certificate->text_color"
                    :logo-url="$assetUrls['logo']"
                    :signature-url="$assetUrls['signature']"
                    :background-url="$assetUrls['background']"
                    :certificate-number="$certificate->certificate_number"
                />
            </div>
        </section>

        <aside class="space-y-5">
            <section class="app-card p-6">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-[#0B1F3A] to-[#1f3a64] text-[#f5d97a]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </span>
                    <h2 class="font-display text-lg font-bold text-[#0B1F3A]">Certificate record</h2>
                </div>

                <dl class="mt-5 divide-y divide-[#E8E2D2]/70 text-sm">
                    <div class="flex items-start justify-between gap-4 py-3">
                        <dt class="text-xs font-bold uppercase tracking-wider text-[#1F2933]/55">Template</dt>
                        <dd class="text-right font-semibold text-[#0B1F3A]">{{ $certificate->template?->name ?? 'Custom' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3">
                        <dt class="text-xs font-bold uppercase tracking-wider text-[#1F2933]/55">Event</dt>
                        <dd class="text-right text-[#1F2933]/85">{{ $certificate->event_title }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3">
                        <dt class="text-xs font-bold uppercase tracking-wider text-[#1F2933]/55">Issued on</dt>
                        <dd class="text-right text-[#1F2933]/85">{{ $certificate->issued_on->format('F j, Y') }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3">
                        <dt class="text-xs font-bold uppercase tracking-wider text-[#1F2933]/55">Last updated</dt>
                        <dd class="text-right text-[#1F2933]/85">{{ $certificate->updated_at->format('F j, Y g:i A') }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl border border-red-200 bg-red-50/40 p-6">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-red-100 text-red-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                    </span>
                    <h2 class="font-display text-lg font-bold text-red-800">Danger zone</h2>
                </div>
                <p class="mt-3 text-sm text-red-800/80">Deleting removes the saved record and uploaded design images. This cannot be undone.</p>
                <form method="POST" action="{{ route('certificates.destroy', $certificate) }}" class="mt-4" data-confirm-delete>
                    @csrf
                    @method('DELETE')
                    <button class="btn-danger-ghost w-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22"/></svg>
                        Delete certificate
                    </button>
                </form>
            </section>
        </aside>
    </div>
</x-app-layout>
