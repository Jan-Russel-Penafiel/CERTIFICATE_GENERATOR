<?php

namespace Database\Seeders;

use App\Models\CertificateTemplate;
use Illuminate\Database\Seeder;

class CertificateTemplateSeeder extends Seeder
{
    /**
     * Seed ready-made templates users can customize before export.
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Classic Gold',
                'slug' => 'classic-gold',
                'description' => 'Navy and gold angular certificate with a ribbon seal for appreciation awards.',
                'layout' => 'ribbon-honor',
                'font_family' => 'serif',
                'background_color' => '#FFFFFF',
                'border_color' => '#D4AF37',
                'accent_color' => '#D4AF37',
                'text_color' => '#0B1F3A',
            ],
            [
                'name' => 'Executive Navy',
                'slug' => 'executive-navy',
                'description' => 'High-contrast navy side band with precision lines for corporate recognition.',
                'layout' => 'executive-edge',
                'font_family' => 'sans',
                'background_color' => '#FFFFFF',
                'border_color' => '#0B1F3A',
                'accent_color' => '#D4AF37',
                'text_color' => '#0B1F3A',
            ],
            [
                'name' => 'Academic Laurel',
                'slug' => 'academic-laurel',
                'description' => 'Ivory parchment styling with a formal crest area for school and training events.',
                'layout' => 'academic-laurel',
                'font_family' => 'display',
                'background_color' => '#F8F5EF',
                'border_color' => '#E5E7EB',
                'accent_color' => '#D4AF37',
                'text_color' => '#1F2933',
            ],
            [
                'name' => 'Emerald Merit',
                'slug' => 'emerald-merit',
                'description' => 'Emerald ceremonial frame with gold accents for service and merit awards.',
                'layout' => 'emerald-merit',
                'font_family' => 'serif',
                'background_color' => '#FBFFFC',
                'border_color' => '#0F766E',
                'accent_color' => '#C8A951',
                'text_color' => '#12332F',
            ],
            [
                'name' => 'Crimson Distinction',
                'slug' => 'crimson-distinction',
                'description' => 'Bold crimson award treatment with balanced gold details for honors programs.',
                'layout' => 'crimson-distinction',
                'font_family' => 'display',
                'background_color' => '#FFF9F7',
                'border_color' => '#8A1538',
                'accent_color' => '#D6A74A',
                'text_color' => '#3A1421',
            ],
            [
                'name' => 'Slate Minimal',
                'slug' => 'slate-minimal',
                'description' => 'Clean minimal layout with quiet slate rules for modern completion certificates.',
                'layout' => 'slate-minimal',
                'font_family' => 'sans',
                'background_color' => '#F9FAFB',
                'border_color' => '#475569',
                'accent_color' => '#0EA5A4',
                'text_color' => '#111827',
            ],
            [
                'name' => 'Royal Meridian',
                'slug' => 'royal-meridian',
                'description' => 'Royal blue symmetrical certificate with a strong central meridian line.',
                'layout' => 'royal-meridian',
                'font_family' => 'serif',
                'background_color' => '#FFFFFF',
                'border_color' => '#1D4ED8',
                'accent_color' => '#F59E0B',
                'text_color' => '#172554',
            ],
            [
                'name' => 'Platinum Crest',
                'slug' => 'platinum-crest',
                'description' => 'Silver framed formal certificate with layered crest lines for executive awards.',
                'layout' => 'platinum-crest',
                'font_family' => 'serif',
                'background_color' => '#F7F8FA',
                'border_color' => '#7C8591',
                'accent_color' => '#C7A65A',
                'text_color' => '#1F2937',
            ],
            [
                'name' => 'Botanical Sage',
                'slug' => 'botanical-sage',
                'description' => 'Soft sage botanical corners for appreciation and community recognition.',
                'layout' => 'botanical-sage',
                'font_family' => 'display',
                'background_color' => '#FDFFF9',
                'border_color' => '#5F7A61',
                'accent_color' => '#C9B458',
                'text_color' => '#243428',
            ],
            [
                'name' => 'Copper Modern',
                'slug' => 'copper-modern',
                'description' => 'Warm copper geometric panel with clean spacing for modern achievement certificates.',
                'layout' => 'copper-modern',
                'font_family' => 'sans',
                'background_color' => '#FFFBF7',
                'border_color' => '#9A4F2B',
                'accent_color' => '#D97706',
                'text_color' => '#2F1D16',
            ],
            [
                'name' => 'Indigo Academic',
                'slug' => 'indigo-academic',
                'description' => 'Deep indigo scholarly frame with gold rule work for seminars and training.',
                'layout' => 'indigo-academic',
                'font_family' => 'serif',
                'background_color' => '#F8FAFC',
                'border_color' => '#312E81',
                'accent_color' => '#F2B84B',
                'text_color' => '#1E1B4B',
            ],
            [
                'name' => 'Sunrise Achievement',
                'slug' => 'sunrise-achievement',
                'description' => 'Bright sunrise bands with optimistic accents for completion and milestone awards.',
                'layout' => 'sunrise-achievement',
                'font_family' => 'sans',
                'background_color' => '#FFFDF5',
                'border_color' => '#E11D48',
                'accent_color' => '#F59E0B',
                'text_color' => '#3F1F1F',
            ],
        ];

        foreach ($templates as $template) {
            CertificateTemplate::query()->updateOrCreate(
                ['slug' => $template['slug']],
                $template + ['is_active' => true],
            );
        }
    }
}
