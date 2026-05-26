<x-app-layout>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="max-w-2xl">
            <p class="eyebrow">Gallery</p>
            <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-[#0B1F3A]">Certificate templates</h1>
            <p class="mt-2 text-sm text-[#1F2933]/65">
                Choose from <span class="font-semibold text-[#0B1F3A]">{{ number_format($templates->count()) }}</span> curated layouts, then customize colors, fonts, logo, signature, and background to make it your own.
            </p>
        </div>
        <a href="{{ route('certificates.create') }}" class="btn-primary self-start sm:self-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Start blank
        </a>
    </div>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($templates as $template)
            @php($defaults = $template->designDefaults())
            <article class="template-card group">
                <div class="bg-gradient-to-br from-[#FBF8F1] to-[#F4EFE2] p-4">
                    <x-certificate-preview
                        recipient-name="Recipient Name"
                        event-title="Event Title"
                        description="{{ $template->description }}"
                        :layout="$defaults['layout']"
                        :font-family="$defaults['font_family']"
                        :background-color="$defaults['background_color']"
                        :border-color="$defaults['border_color']"
                        :accent-color="$defaults['accent_color']"
                        :text-color="$defaults['text_color']"
                        certificate-number="Template preview"
                    />
                </div>

                <div class="border-t border-[#E8E2D2]/80 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <h2 class="font-display text-lg font-bold leading-tight text-[#0B1F3A]">{{ $template->name }}</h2>
                            <p class="mt-1 text-sm leading-relaxed text-[#1F2933]/70">{{ $template->description }}</p>
                        </div>
                        <span class="inline-flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full border border-[#E8E2D2] bg-white">
                            <span class="h-3 w-3 rounded-full" style="background: {{ $defaults['accent_color'] }};"></span>
                        </span>
                    </div>

                    <div class="mt-5 flex items-center justify-between">
                        <div class="flex items-center gap-1.5">
                            @foreach (['background_color', 'border_color', 'accent_color', 'text_color'] as $colorKey)
                                <span class="h-4 w-4 rounded-full border border-white shadow-sm ring-1 ring-black/5" style="background: {{ $defaults[$colorKey] }};"></span>
                            @endforeach
                        </div>
                        <a href="{{ route('certificates.create', ['template' => $template]) }}" class="btn-primary !px-4 !py-2 text-xs">
                            Use template
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</x-app-layout>
