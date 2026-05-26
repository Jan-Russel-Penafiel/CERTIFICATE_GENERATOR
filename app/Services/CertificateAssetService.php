<?php

namespace App\Services;

use App\Http\Requests\CertificateRequest;
use App\Models\Certificate;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class CertificateAssetService
{
    /**
     * Stores uploaded design files and removes replaced files for the same owner.
     *
     * @return array<string, mixed>
     */
    public function validatedDataForStorage(CertificateRequest $request, ?Certificate $certificate = null): array
    {
        $data = Arr::except($request->validated(), ['logo', 'signature', 'background']);
        $userId = $request->user()->id;

        foreach ($this->uploadMap() as $input => $column) {
            if (! $request->hasFile($input)) {
                continue;
            }

            $this->deletePublicFile($certificate?->{$column});

            $data[$column] = $request->file($input)->store("certificates/{$userId}", 'public');
        }

        return $data;
    }

    public function deleteCertificateFiles(Certificate $certificate): void
    {
        foreach ($this->uploadMap() as $column) {
            $this->deletePublicFile($certificate->{$column});
        }
    }

    public function publicUrl(?string $path): ?string
    {
        return $path ? route('certificate-assets.show', ['path' => $path]) : null;
    }

    public function dataUri(?string $path): ?string
    {
        if (! $path || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        $mime = Storage::disk('public')->mimeType($path) ?: 'image/png';
        $content = Storage::disk('public')->get($path);

        return 'data:'.$mime.';base64,'.base64_encode($content);
    }

    /**
     * @return array<string, string>
     */
    private function uploadMap(): array
    {
        return [
            'logo' => 'logo_path',
            'signature' => 'signature_path',
            'background' => 'background_path',
        ];
    }

    private function deletePublicFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
