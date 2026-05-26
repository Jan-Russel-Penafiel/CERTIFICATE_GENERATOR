<x-app-layout>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">Editing</p>
            <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-[#0B1F3A]">Edit certificate</h1>
            <p class="mt-1 inline-flex items-center gap-1.5 rounded-md bg-[#FBF8F1] px-2 py-1 font-mono text-xs font-semibold text-[#8A6A13]">
                {{ $certificate->certificate_number }}
            </p>
        </div>
        <a href="{{ route('certificates.show', $certificate) }}" class="btn-ghost self-start sm:self-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Back to certificate
        </a>
    </div>

    @include('certificates.partials.form', [
        'action' => route('certificates.update', $certificate),
        'method' => 'PUT',
        'certificate' => $certificate,
        'templates' => $templates,
        'assetUrls' => $assetUrls,
    ])
</x-app-layout>
