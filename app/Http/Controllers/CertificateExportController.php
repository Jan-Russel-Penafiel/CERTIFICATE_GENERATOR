<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\CertificateExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CertificateExportController extends Controller
{
    public function pdf(Certificate $certificate, CertificateExportService $exports): Response
    {
        Gate::authorize('view', $certificate);

        $pdf = Pdf::loadView('certificates.exports.pdf', [
            'certificate' => $certificate,
            'svg' => $exports->svg($certificate),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($this->fileName($certificate, 'pdf'));
    }

    public function image(Certificate $certificate, CertificateExportService $exports): Response
    {
        Gate::authorize('view', $certificate);

        return response($exports->svg($certificate), 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="'.$this->fileName($certificate, 'svg').'"',
        ]);
    }

    private function fileName(Certificate $certificate, string $extension): string
    {
        return Str::slug($certificate->certificate_number.'-'.$certificate->recipient_name).'.'.$extension;
    }
}
