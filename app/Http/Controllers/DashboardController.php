<?php

namespace App\Http\Controllers;

use App\Models\CertificateTemplate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $baseQuery = $request->user()->certificates();

        return view('dashboard', [
            'totalCertificates' => (clone $baseQuery)->count(),
            'thisMonthCertificates' => (clone $baseQuery)
                ->whereBetween('issued_on', [now()->startOfMonth(), now()->endOfMonth()])
                ->count(),
            'templateCount' => CertificateTemplate::query()->active()->count(),
            'recentCertificates' => $request->user()
                ->certificates()
                ->with('template')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
