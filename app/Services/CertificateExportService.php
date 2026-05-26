<?php

namespace App\Services;

use App\Models\Certificate;

class CertificateExportService
{
    public function __construct(private readonly CertificateAssetService $assets) {}

    /**
     * @return array<string, mixed>
     */
    public function payload(Certificate $certificate): array
    {
        $layout = $this->normalizedLayout($certificate->layout);

        return [
            'font' => config('certificates.fonts')[$certificate->font_family] ?? config('certificates.fonts.serif'),
            'layout' => $layout,
            'subtitle' => $this->subtitle($layout),
            'logo' => $this->assets->dataUri($certificate->logo_path),
            'signature' => $this->assets->dataUri($certificate->signature_path),
            'background' => $this->assets->dataUri($certificate->background_path),
            'description_lines' => $this->wrapText($certificate->description ?: 'Presented in recognition of outstanding participation and achievement.', 82),
        ];
    }

    public function svg(Certificate $certificate): string
    {
        $payload = $this->payload($certificate);
        $descriptionLines = $this->svgMultilineText($payload['description_lines'], 600, 584, 22, 27, 'middle', $certificate->text_color);
        $date = e($certificate->issued_on->format('F j, Y'));
        $recipient = e($certificate->recipient_name);
        $event = e($certificate->event_title);
        $number = e($certificate->certificate_number);
        $font = e($payload['font']);
        $scriptFont = e('"Brush Script MT", "Segoe Script", "Lucida Handwriting", cursive');
        $subtitle = e(mb_strtoupper($payload['subtitle']));
        $textColor = e($certificate->text_color);
        $accentColor = e($certificate->accent_color);
        $borderColor = e($certificate->border_color);
        $backgroundColor = e($certificate->background_color);
        $background = $payload['background']
            ? '<image href="'.e($payload['background']).'" xlink:href="'.e($payload['background']).'" x="0" y="0" width="1200" height="848" preserveAspectRatio="xMidYMid slice" opacity="0.14" />'
            : '';
        $logo = $payload['logo']
            ? '<image href="'.e($payload['logo']).'" xlink:href="'.e($payload['logo']).'" x="86" y="104" width="112" height="112" preserveAspectRatio="xMidYMid meet" />'
            : '';
        $signature = $payload['signature']
            ? '<image href="'.e($payload['signature']).'" xlink:href="'.e($payload['signature']).'" x="756" y="668" width="208" height="64" preserveAspectRatio="xMidYMid meet" />'
            : '';

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="1200" height="848" viewBox="0 0 1200 848" role="img" aria-label="Certificate for {$recipient}">
  <rect width="1200" height="848" fill="{$backgroundColor}" />
  {$background}
  <rect x="34" y="34" width="1132" height="780" fill="#ffffff" opacity="0.88" />
  <polygon points="34,34 410,34 346,146 34,146" fill="{$accentColor}" />
  <polygon points="78,34 590,34 544,114 126,114" fill="{$textColor}" />
  <polygon points="1166,814 862,814 904,760 1166,760" fill="{$accentColor}" />
  <polygon points="1122,814 716,814 750,780 1090,780" fill="{$textColor}" />
  <rect x="66" y="66" width="1068" height="716" fill="none" stroke="{$borderColor}" stroke-width="3" />
  <rect x="86" y="86" width="1028" height="676" fill="none" stroke="{$textColor}" stroke-width="1.6" opacity="0.32" />
  <line x1="104" y1="246" x2="104" y2="622" stroke="{$textColor}" stroke-width="2" opacity="0.42" />
  <line x1="930" y1="372" x2="1076" y2="118" stroke="{$textColor}" stroke-width="1.6" opacity="0.2" />
  <line x1="950" y1="384" x2="1096" y2="130" stroke="{$textColor}" stroke-width="1.6" opacity="0.34" />
  {$logo}
  <g transform="translate(920 202)">
    <path d="M-34 78 L-6 64 L18 132 L0 116 L-18 138 Z" fill="{$borderColor}" />
    <path d="M34 78 L6 64 L-18 132 L0 116 L18 138 Z" fill="{$borderColor}" />
    <circle cx="0" cy="0" r="74" fill="{$textColor}" />
    <circle cx="0" cy="0" r="54" fill="none" stroke="{$accentColor}" stroke-width="18" />
    <circle cx="0" cy="0" r="36" fill="{$backgroundColor}" />
    <circle cx="0" cy="0" r="26" fill="{$accentColor}" opacity="0.95" />
  </g>
  <text x="432" y="184" text-anchor="middle" font-family="{$scriptFont}" font-size="76" fill="{$textColor}" font-weight="700">Certificate</text>
  <line x1="286" y1="214" x2="578" y2="214" stroke="{$textColor}" stroke-width="2" opacity="0.42" />
  <text x="432" y="246" text-anchor="middle" font-family="{$font}" font-size="24" fill="{$textColor}" letter-spacing="3">{$subtitle}</text>
  <text x="600" y="348" text-anchor="middle" font-family="{$font}" font-size="24" fill="{$textColor}" font-style="italic" opacity="0.76">This certificate is proudly presented to:</text>
  <text x="600" y="432" text-anchor="middle" font-family="{$font}" font-size="66" fill="{$textColor}" font-weight="700">{$recipient}</text>
  <line x1="304" y1="464" x2="896" y2="464" stroke="{$accentColor}" stroke-width="3" opacity="0.78" />
  <text x="600" y="506" text-anchor="middle" font-family="{$font}" font-size="20" fill="{$textColor}" opacity="0.68">for</text>
  <text x="600" y="548" text-anchor="middle" font-family="{$font}" font-size="30" fill="{$textColor}" font-weight="700">{$event}</text>
  {$descriptionLines}
  <text x="338" y="704" text-anchor="middle" font-family="{$font}" font-size="22" fill="{$textColor}" font-weight="700">{$date}</text>
  <line x1="226" y1="722" x2="450" y2="722" stroke="{$textColor}" stroke-width="2" opacity="0.45" />
  <text x="338" y="750" text-anchor="middle" font-family="{$font}" font-size="15" fill="{$textColor}" letter-spacing="2" opacity="0.70">DATE</text>
  {$signature}
  <line x1="748" y1="722" x2="972" y2="722" stroke="{$textColor}" stroke-width="2" opacity="0.45" />
  <text x="860" y="750" text-anchor="middle" font-family="{$font}" font-size="15" fill="{$textColor}" letter-spacing="2" opacity="0.70">SIGNATURE</text>
  <text x="600" y="798" text-anchor="middle" font-family="{$font}" font-size="13" fill="{$textColor}" letter-spacing="2" opacity="0.56">{$number}</text>
</svg>
SVG;
    }

    /**
     * @return array<int, string>
     */
    private function wrapText(string $text, int $maxLength): array
    {
        $words = preg_split('/\s+/u', trim($text)) ?: [];
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            $candidate = trim($line.' '.$word);

            if (mb_strlen($candidate) > $maxLength && $line !== '') {
                $lines[] = $line;
                $line = $word;

                continue;
            }

            $line = $candidate;
        }

        if ($line !== '') {
            $lines[] = $line;
        }

        return array_slice($lines, 0, 3);
    }

    /**
     * @param  array<int, string>  $lines
     */
    private function svgMultilineText(array $lines, int $x, int $y, int $fontSize, int $lineHeight, string $anchor, string $color): string
    {
        return collect($lines)
            ->map(function (string $line, int $index) use ($x, $y, $fontSize, $lineHeight, $anchor, $color): string {
                $escaped = e($line);
                $lineY = $y + ($index * $lineHeight);

                return '<text x="'.$x.'" y="'.$lineY.'" text-anchor="'.$anchor.'" font-size="'.$fontSize.'" fill="'.e($color).'">'.$escaped.'</text>';
            })
            ->implode(PHP_EOL);
    }

    private function normalizedLayout(?string $layout): string
    {
        $layout = $layout ?: config('certificates.default_design.layout');
        $layout = config('certificates.layout_aliases')[$layout] ?? $layout;

        return array_key_exists($layout, config('certificates.layouts'))
            ? $layout
            : config('certificates.default_design.layout');
    }

    private function subtitle(string $layout): string
    {
        return match ($layout) {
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
    }

}
