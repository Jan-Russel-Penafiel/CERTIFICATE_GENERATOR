<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CertificateAssetController extends Controller
{
    public function show(Request $request, string $path): Response
    {
        $path = str_replace('\\', '/', $path);
        $ownerPrefix = 'certificates/'.$request->user()->id.'/';

        abort_if(Str::contains($path, '..'), 404);
        abort_unless(Str::startsWith($path, $ownerPrefix), 403);
        abort_unless(Storage::disk('public')->exists($path), 404);

        return response(Storage::disk('public')->get($path), 200, [
            'Content-Type' => Storage::disk('public')->mimeType($path) ?: 'application/octet-stream',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }
}
