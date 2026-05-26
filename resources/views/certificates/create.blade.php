<x-app-layout>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">Studio</p>
            <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-[#0B1F3A]">New certificate</h1>
            <p class="mt-1 text-sm text-[#1F2933]/65">Enter recipient details, customize the design, then generate a saved certificate.</p>
        </div>
        <a href="{{ route('templates.index') }}" class="btn-ghost self-start sm:self-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h7v6H4zM13 5h7v10h-7zM4 13h7v6H4zM13 17h7v2h-7z"/></svg>
            Browse templates
        </a>
    </div>

    @include('certificates.partials.form', [
        'action' => route('certificates.store'),
        'method' => 'POST',
        'templates' => $templates,
        'selectedTemplate' => $selectedTemplate,
        'defaults' => $defaults,
    ])
</x-app-layout>
