@props([
    'recipientName' => 'Recipient Name',
    'eventTitle' => 'Event Title',
    'issuedOn' => null,
    'description' => 'Presented in recognition of outstanding participation and achievement.',
    'layout' => 'ribbon-honor',
    'fontFamily' => 'serif',
    'backgroundColor' => '#F8F5EF',
    'borderColor' => '#D4AF37',
    'accentColor' => '#D4AF37',
    'textColor' => '#1F2933',
    'logoUrl' => null,
    'signatureUrl' => null,
    'backgroundUrl' => null,
    'certificateNumber' => 'CERT-PREVIEW',
])

@php
    $layoutAliases = config('certificates.layout_aliases', []);
    $availableLayouts = config('certificates.layouts');
    $normalizedLayout = $layoutAliases[$layout] ?? $layout;
    $normalizedLayout = array_key_exists($normalizedLayout, $availableLayouts)
        ? $normalizedLayout
        : config('certificates.default_design.layout');

    $fontCss = config('certificates.fonts')[$fontFamily] ?? config('certificates.fonts.serif');
    $dateText = $issuedOn ? \Illuminate\Support\Carbon::parse($issuedOn)->format('F j, Y') : now()->format('F j, Y');
    $subtitle = match ($normalizedLayout) {
        'executive-edge' => 'of Excellence',
        'academic-laurel' => 'of Completion',
        'emerald-merit' => 'of Merit',
        'crimson-distinction' => 'of Distinction',
        'slate-minimal' => 'of Recognition',
        'royal-meridian' => 'of Honor',
        'platinum-crest' => 'of Distinction',
        'botanical-sage' => 'of Appreciation',
        'copper-modern' => 'of Achievement',
        'indigo-academic' => 'of Scholarship',
        'sunrise-achievement' => 'of Achievement',
        default => 'of Appreciation',
    };
    $previewBackground = $backgroundUrl
        ? "background-image: linear-gradient(rgba(255,255,255,.86), rgba(255,255,255,.86)), url('".e($backgroundUrl)."');"
        : '';
@endphp

<div
    {{ $attributes->merge(['class' => 'certificate-canvas relative aspect-[1.414/1] w-full overflow-hidden rounded-md bg-white text-center shadow-sm']) }}
    data-certificate-preview
    data-layout="{{ $normalizedLayout }}"
    style="--cert-bg: {{ $backgroundColor }}; --cert-border: {{ $borderColor }}; --cert-accent: {{ $accentColor }}; --cert-text: {{ $textColor }}; --cert-font: {{ $fontCss }}; {{ $previewBackground }}"
>
    <div class="certificate-ornaments" aria-hidden="true">
        <span class="cert-corner-top"></span>
        <span class="cert-corner-bottom"></span>
        <span class="cert-accent-bar"></span>
        <span class="cert-fine-line cert-fine-line-top"></span>
        <span class="cert-fine-line cert-fine-line-bottom"></span>
        <span class="cert-side-rail"></span>
        <span class="cert-watermark"></span>
    </div>

    <div class="certificate-inner relative flex h-full flex-col items-center justify-between">
        <img
            data-preview-image="logo"
            src="{{ $logoUrl ?: '' }}"
            alt="Certificate logo"
            class="{{ $logoUrl ? '' : 'hidden' }} certificate-logo absolute object-contain"
        >

        <div class="certificate-seal" aria-hidden="true">
            <span class="certificate-seal-tail certificate-seal-tail-left"></span>
            <span class="certificate-seal-tail certificate-seal-tail-right"></span>
            <span class="certificate-seal-ring"></span>
            <span class="certificate-seal-core"></span>
        </div>

        <div class="certificate-title-block">
            <p class="certificate-title">Certificate</p>
            <span class="certificate-title-rule" aria-hidden="true"></span>
            <p class="certificate-subtitle">{{ $subtitle }}</p>
        </div>

        <div class="certificate-body">
            <p class="certificate-presented">This certificate is proudly presented to:</p>
            <h2 data-preview-text="recipient_name" class="certificate-recipient">
                {{ $recipientName ?: 'Recipient Name' }}
            </h2>
            <div class="certificate-recipient-rule"></div>
            <p class="certificate-for">for</p>
            <h3 data-preview-text="event_title" class="certificate-event">
                {{ $eventTitle ?: 'Event Title' }}
            </h3>
            <p data-preview-text="description" class="certificate-description">
                {{ $description ?: 'Presented in recognition of outstanding participation and achievement.' }}
            </p>
        </div>

        <div class="certificate-footer">
            <div class="certificate-footer-column">
                <p data-preview-text="issued_on" class="certificate-footer-value">{{ $dateText }}</p>
                <div class="certificate-footer-line"></div>
                <p class="certificate-footer-label">Date</p>
            </div>

            <div class="certificate-footer-column">
                <img
                    data-preview-image="signature"
                    src="{{ $signatureUrl ?: '' }}"
                    alt="Authorized signature"
                    class="{{ $signatureUrl ? '' : 'hidden' }} certificate-signature object-contain"
                >
                <div data-preview-signature-line class="{{ $signatureUrl ? 'hidden' : '' }} certificate-footer-line"></div>
                <p class="certificate-footer-label">Signature</p>
            </div>
        </div>

        <p data-preview-text="certificate_number" class="certificate-number">
            {{ $certificateNumber }}
        </p>
    </div>
</div>
