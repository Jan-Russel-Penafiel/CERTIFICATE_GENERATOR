<?php

namespace App\Http\Controllers;

use App\Http\Requests\CertificateRequest;
use App\Models\Certificate;
use App\Models\CertificateTemplate;
use App\Services\CertificateAssetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $certificates = $request->user()
            ->certificates()
            ->with('template')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('recipient_name', 'like', "%{$search}%")
                        ->orWhere('event_title', 'like', "%{$search}%")
                        ->orWhere('certificate_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('certificates.index', [
            'certificates' => $certificates,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Certificate::class);

        $templates = CertificateTemplate::query()->active()->orderBy('id')->get();
        $selectedTemplate = $templates->firstWhere('id', (int) $request->query('template')) ?? $templates->first();
        $defaults = $selectedTemplate?->designDefaults() ?? config('certificates.default_design');

        return view('certificates.create', [
            'templates' => $templates,
            'selectedTemplate' => $selectedTemplate,
            'defaults' => $defaults,
        ]);
    }

    public function store(CertificateRequest $request, CertificateAssetService $assets): RedirectResponse
    {
        $certificate = $request->user()
            ->certificates()
            ->create($assets->validatedDataForStorage($request));

        return redirect()
            ->route('certificates.show', $certificate)
            ->with('status', 'Certificate created successfully.');
    }

    public function show(Certificate $certificate, CertificateAssetService $assets): View
    {
        Gate::authorize('view', $certificate);

        return view('certificates.show', [
            'certificate' => $certificate->load('template'),
            'assetUrls' => $this->assetUrls($certificate, $assets),
        ]);
    }

    public function edit(Certificate $certificate, CertificateAssetService $assets): View
    {
        Gate::authorize('update', $certificate);

        return view('certificates.edit', [
            'certificate' => $certificate,
            'templates' => CertificateTemplate::query()->active()->orderBy('id')->get(),
            'assetUrls' => $this->assetUrls($certificate, $assets),
        ]);
    }

    public function update(CertificateRequest $request, Certificate $certificate, CertificateAssetService $assets): RedirectResponse
    {
        $certificate->update($assets->validatedDataForStorage($request, $certificate));

        return redirect()
            ->route('certificates.show', $certificate)
            ->with('status', 'Certificate updated successfully.');
    }

    public function destroy(Certificate $certificate, CertificateAssetService $assets): RedirectResponse
    {
        Gate::authorize('delete', $certificate);

        $assets->deleteCertificateFiles($certificate);
        $certificate->delete();

        return redirect()
            ->route('certificates.index')
            ->with('status', 'Certificate deleted successfully.');
    }

    /**
     * @return array<string, string|null>
     */
    private function assetUrls(Certificate $certificate, CertificateAssetService $assets): array
    {
        return [
            'logo' => $assets->publicUrl($certificate->logo_path),
            'signature' => $assets->publicUrl($certificate->signature_path),
            'background' => $assets->publicUrl($certificate->background_path),
        ];
    }
}
