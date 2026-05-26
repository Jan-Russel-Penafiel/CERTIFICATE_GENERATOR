@php
    $certificate = $certificate ?? null;
    $selectedTemplate = $selectedTemplate ?? null;
    $isEdit = isset($certificate) && $certificate?->exists;
    $assetUrls = $assetUrls ?? ['logo' => null, 'signature' => null, 'background' => null];
    $selectedTemplateId = old('certificate_template_id', $isEdit ? $certificate->certificate_template_id : $selectedTemplate?->id);
    $baseDefaults = $defaults ?? config('certificates.default_design');
    $templateDefaults = $templates->mapWithKeys(fn ($template) => [$template->id => $template->designDefaults()])->all();
    $normalizeLayout = function (?string $layout): string {
        $layout = $layout ?: config('certificates.default_design.layout');

        return config('certificates.layout_aliases')[$layout] ?? $layout;
    };
    $value = function (string $field, mixed $fallback = null) use ($isEdit, $certificate, $baseDefaults) {
        $source = $isEdit ? $certificate->{$field} : ($baseDefaults[$field] ?? $fallback);

        return old($field, $source ?? $fallback);
    };
    $currentLayout = $normalizeLayout($value('layout'));

    $selectClasses = 'mt-2 field-input appearance-none bg-[url(\'data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 24 24%22 stroke=%22%231F2933%22 stroke-width=%221.6%22><path stroke-linecap=%22round%22 stroke-linejoin=%22round%22 d=%22M19 9l-7 7-7-7%22/></svg>\')] bg-[length:1rem_1rem] bg-[right_0.75rem_center] bg-no-repeat pr-9';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" data-certificate-form class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_minmax(420px,0.95fr)]">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <script type="application/json" data-template-defaults>@json($templateDefaults)</script>

    <div class="space-y-6">
        {{-- Details --}}
        <section class="app-card p-6">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-[#0B1F3A] to-[#1f3a64] text-[#f5d97a]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </span>
                <div>
                    <h2 class="font-display text-lg font-bold text-[#0B1F3A]">Certificate details</h2>
                    <p class="text-xs text-[#1F2933]/60">Who, what, and when.</p>
                </div>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <x-form-label for="certificate_template_id" value="Template" />
                    <select id="certificate_template_id" name="certificate_template_id" data-template-select class="{{ $selectClasses }}">
                        <option value="">Custom certificate</option>
                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}" @selected((string) $selectedTemplateId === (string) $template->id)>
                                {{ $template->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('certificate_template_id')" />
                </div>

                <div>
                    <x-form-label for="recipient_name" value="Recipient name" />
                    <x-text-input id="recipient_name" name="recipient_name" value="{{ $value('recipient_name', '') }}" required data-preview-input="recipient_name" />
                    <x-input-error :messages="$errors->get('recipient_name')" />
                </div>

                <div>
                    <x-form-label for="event_title" value="Event title" />
                    <x-text-input id="event_title" name="event_title" value="{{ $value('event_title', '') }}" required data-preview-input="event_title" />
                    <x-input-error :messages="$errors->get('event_title')" />
                </div>

                <div>
                    <x-form-label for="issued_on" value="Date" />
                    <x-text-input id="issued_on" name="issued_on" type="date" value="{{ $value('issued_on', now()->toDateString()) instanceof \Illuminate\Support\Carbon ? $value('issued_on')->toDateString() : $value('issued_on', now()->toDateString()) }}" required data-preview-input="issued_on" />
                    <x-input-error :messages="$errors->get('issued_on')" />
                </div>

                <div class="sm:col-span-2">
                    <x-form-label for="description" value="Certificate description" />
                    <textarea id="description" name="description" rows="4" maxlength="600" data-preview-input="description" placeholder="A sentence or two about the achievement…" class="mt-2 field-input">{{ $value('description', '') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" />
                </div>
            </div>
        </section>

        {{-- Design --}}
        <section class="app-card p-6">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-[#f5d97a] to-[#D4AF37] text-[#0B1F3A]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                </span>
                <div>
                    <h2 class="font-display text-lg font-bold text-[#0B1F3A]">Design</h2>
                    <p class="text-xs text-[#1F2933]/60">Tune the layout, typography, and palette.</p>
                </div>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <x-form-label for="layout" value="Layout" />
                    <select id="layout" name="layout" data-preview-input="layout" class="{{ $selectClasses }}">
                        @foreach (config('certificates.layouts') as $key => $label)
                            <option value="{{ $key }}" @selected($currentLayout === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('layout')" />
                </div>

                <div>
                    <x-form-label for="font_family" value="Font style" />
                    <select id="font_family" name="font_family" data-preview-input="font_family" class="{{ $selectClasses }}">
                        @foreach (config('certificates.fonts') as $key => $font)
                            <option value="{{ $key }}" data-font="{{ $font }}" @selected($value('font_family') === $key)>{{ ucfirst($key) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('font_family')" />
                </div>

                @foreach ([
                    'background_color' => 'Background',
                    'border_color' => 'Border',
                    'accent_color' => 'Accent',
                    'text_color' => 'Text',
                ] as $field => $label)
                    <div>
                        <x-form-label :for="$field" :value="$label.' color'" />
                        <div class="mt-2 flex items-stretch gap-2">
                            <label class="relative inline-flex h-11 w-14 cursor-pointer items-center justify-center overflow-hidden rounded-lg border border-[#E8E2D2] bg-white p-1 shadow-sm transition hover:border-[#D4AF37]/60">
                                <input id="{{ $field }}" name="{{ $field }}" type="color" value="{{ $value($field) }}" data-preview-input="{{ $field }}" class="h-full w-full cursor-pointer rounded-md border-0 bg-transparent p-0">
                            </label>
                            <input type="text" value="{{ $value($field) }}" data-color-display="{{ $field }}" disabled class="field-input !mt-0 font-mono text-xs uppercase tracking-wider disabled:bg-[#FBF8F1] disabled:text-[#0B1F3A]/80">
                        </div>
                        <x-input-error :messages="$errors->get($field)" />
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Images --}}
        <section class="app-card p-6">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-[#0B1F3A] to-[#1f3a64] text-[#f5d97a]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4-4a3 3 0 014 0l4 4M14 14l1-1a3 3 0 014 0l1 1M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2zM16 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </span>
                <div>
                    <h2 class="font-display text-lg font-bold text-[#0B1F3A]">Images</h2>
                    <p class="text-xs text-[#1F2933]/60">JPG, PNG, or WebP — logo, signature, and background.</p>
                </div>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                @php
                    $fields = [
                        'logo' => ['Logo', 'M4 4h16v16H4zM8 14l3-3 5 5'],
                        'signature' => ['Signature', 'M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z'],
                        'background' => ['Background', 'M3 3h18v18H3zM3 16l5-5 4 4 3-3 6 6'],
                    ];
                @endphp
                @foreach ($fields as $field => [$label, $iconPath])
                    <div>
                        <x-form-label :for="$field" :value="$label" />
                        <label for="{{ $field }}" class="mt-2 flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-[#E8E2D2] bg-[#FBF8F1]/50 px-4 py-5 text-center transition hover:border-[#D4AF37]/60 hover:bg-[#FBF8F1]">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white text-[#8A6A13] shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/></svg>
                            </span>
                            <span class="text-xs font-semibold text-[#0B1F3A]">Click to upload</span>
                            <span class="text-[10px] uppercase tracking-wider text-[#1F2933]/55">{{ $label }}</span>
                        </label>
                        <input id="{{ $field }}" name="{{ $field }}" type="file" accept="image/jpeg,image/png,image/webp" data-preview-file="{{ $field }}" class="sr-only">
                        <x-input-error :messages="$errors->get($field)" />
                    </div>
                @endforeach
            </div>
        </section>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
            <a href="{{ $isEdit ? route('certificates.show', $certificate) : route('dashboard') }}" class="btn-ghost">Cancel</a>
            <button class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                {{ $isEdit ? 'Save changes' : 'Generate certificate' }}
            </button>
        </div>
    </div>

    {{-- Live preview --}}
    <aside class="xl:sticky xl:top-24 xl:self-start">
        <div class="app-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#E8E2D2]/80 px-5 py-3.5">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-[#f5d97a] to-[#D4AF37] text-[#0B1F3A]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/><circle cx="12" cy="12" r="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <h2 class="font-display text-base font-bold text-[#0B1F3A]">Live preview</h2>
                </div>
                <span class="chip chip-gold">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#8A6A13]"></span>
                    Printable
                </span>
            </div>

            <div class="bg-gradient-to-br from-[#FBF8F1] to-[#F4EFE2] p-4 sm:p-5">
                <x-certificate-preview
                    :recipient-name="$value('recipient_name', 'Recipient Name')"
                    :event-title="$value('event_title', 'Event Title')"
                    :issued-on="$value('issued_on', now()->toDateString())"
                    :description="$value('description', 'Presented in recognition of outstanding participation and achievement.')"
                    :layout="$currentLayout"
                    :font-family="$value('font_family')"
                    :background-color="$value('background_color')"
                    :border-color="$value('border_color')"
                    :accent-color="$value('accent_color')"
                    :text-color="$value('text_color')"
                    :logo-url="$assetUrls['logo']"
                    :signature-url="$assetUrls['signature']"
                    :background-url="$assetUrls['background']"
                    :certificate-number="$isEdit ? $certificate->certificate_number : 'CERT-PREVIEW'"
                />
            </div>
        </div>
    </aside>
</form>
