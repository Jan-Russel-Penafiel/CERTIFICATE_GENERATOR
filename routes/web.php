<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CertificateAssetController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CertificateExportController;
use App\Http\Controllers\CertificateTemplateController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/templates', [CertificateTemplateController::class, 'index'])->name('templates.index');
    Route::get('/certificate-assets/{path}', [CertificateAssetController::class, 'show'])->where('path', '.*')->name('certificate-assets.show');
    Route::resource('certificates', CertificateController::class);
    Route::get('/certificates/{certificate}/download/pdf', [CertificateExportController::class, 'pdf'])->name('certificates.download.pdf');
    Route::get('/certificates/{certificate}/download/image', [CertificateExportController::class, 'image'])->name('certificates.download.image');
});
