<?php

use App\Http\Controllers\Admin\AnalysisResultExportController;
use App\Http\Controllers\Admin\SchoolScreeningExportController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::get('/', function () {
    $schools = \App\Models\School::orderBy('name')->get();
    return view('welcome', compact('schools'));
});

Route::get('/downloads/app-debug.apk', function () {
    $path = public_path('downloads/app-debug.apk');

    if (! file_exists($path)) {
        abort(404, 'File APK tidak ditemukan di server.');
    }

    return response()->download($path, 'Mentari-App-Debug.apk', [
        'Content-Type' => 'application/vnd.android.package-archive',
    ]);
})->name('download.apk');

Route::get('/privacy', function () {
    return view('privacy', [
        'appName' => config('app.name', 'MENTARI'),
        'contactEmail' => 'mentari@mentarimentalhealth.com',
        'contactPhone' => '082383006989',
        'lastUpdated' => '22 Mei 2024',
    ]);
})->withoutMiddleware([
    StartSession::class,
    ShareErrorsFromSession::class,
    ValidateCsrfToken::class,
])->name('privacy');

Route::middleware('auth')->prefix('admin/screening-results/school/{school}')->group(function (): void {
    Route::get('/export/pdf', [SchoolScreeningExportController::class, 'pdf'])
        ->name('admin.screening-results.school.export.pdf');
    Route::get('/export/excel', [SchoolScreeningExportController::class, 'excel'])
        ->name('admin.screening-results.school.export.excel');
});

Route::middleware('auth')->prefix('admin/analysis-results/school/{school}')->group(function (): void {
    Route::get('/export/pdf', [AnalysisResultExportController::class, 'pdf'])
        ->name('admin.analysis-results.school.export.pdf');
    Route::get('/export/excel', [AnalysisResultExportController::class, 'excel'])
        ->name('admin.analysis-results.school.export.excel');
});
