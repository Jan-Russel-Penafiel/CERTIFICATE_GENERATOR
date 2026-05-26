<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Certificate extends Model
{
    /** @use HasFactory<\Database\Factories\CertificateFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'certificate_template_id',
        'recipient_name',
        'event_title',
        'issued_on',
        'description',
        'layout',
        'font_family',
        'background_color',
        'border_color',
        'accent_color',
        'text_color',
        'logo_path',
        'signature_path',
        'background_path',
    ];

    protected function casts(): array
    {
        return [
            'issued_on' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Certificate $certificate): void {
            if ($certificate->certificate_number) {
                return;
            }

            do {
                $number = 'CERT-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
            } while (self::query()->where('certificate_number', $number)->exists());

            $certificate->certificate_number = $number;
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(CertificateTemplate::class, 'certificate_template_id');
    }
}
