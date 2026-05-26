<?php

namespace App\Http\Controllers;

use App\Models\CertificateTemplate;
use Illuminate\View\View;

class CertificateTemplateController extends Controller
{
    public function index(): View
    {
        return view('templates.index', [
            'templates' => CertificateTemplate::query()->active()->orderBy('id')->get(),
        ]);
    }
}
