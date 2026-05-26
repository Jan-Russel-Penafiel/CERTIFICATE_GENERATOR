<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateTemplate extends Model
{
    /** @use HasFactory<\Database\Factories\CertificateTemplateFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'layout',
        'font_family',
        'background_color',
        'border_color',
        'accent_color',
        'text_color',
        'design_defaults',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'design_defaults' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Normalized values used by create/edit forms and the live preview.
     */
    public function designDefaults(): array
    {
        $layout = config('certificates.layout_aliases')[$this->layout] ?? $this->layout;

        return array_merge(config('certificates.default_design'), [
            'layout' => $layout,
            'font_family' => $this->font_family,
            'background_color' => $this->background_color,
            'border_color' => $this->border_color,
            'accent_color' => $this->accent_color,
            'text_color' => $this->text_color,
        ], $this->design_defaults ?? []);
    }
}
