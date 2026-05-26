<?php

namespace App\Http\Requests;

use App\Models\Certificate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! $this->user()) {
            return false;
        }

        $certificate = $this->route('certificate');

        if ($certificate instanceof Certificate) {
            return $this->user()->can('update', $certificate);
        }

        return $this->user()->can('create', Certificate::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $layouts = array_merge(
            array_keys(config('certificates.layouts')),
            array_keys(config('certificates.layout_aliases', [])),
        );

        return [
            'certificate_template_id' => ['nullable', 'integer', 'exists:certificate_templates,id'],
            'recipient_name' => ['required', 'string', 'max:160'],
            'event_title' => ['required', 'string', 'max:180'],
            'issued_on' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:600'],
            'layout' => ['required', 'string', Rule::in($layouts)],
            'font_family' => ['required', 'string', Rule::in(array_keys(config('certificates.fonts')))],
            'background_color' => ['required', 'regex:/^#[A-Fa-f0-9]{6}$/'],
            'border_color' => ['required', 'regex:/^#[A-Fa-f0-9]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[A-Fa-f0-9]{6}$/'],
            'text_color' => ['required', 'regex:/^#[A-Fa-f0-9]{6}$/'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'signature' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'background' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
