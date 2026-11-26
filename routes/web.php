<?php

use App\Http\Controllers\Front\AboutController;
use App\Http\Controllers\Front\CareerController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\JobApplicationController;
use App\Http\Controllers\Front\LeadController;
use App\Http\Controllers\Front\PostController;
use App\Http\Controllers\Front\ProjectController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/'.config('localization.default', 'en'));
});

Route::prefix('{locale}')
    ->whereIn('locale', config('localization.supported', ['en', 'ar']))
    ->middleware(SetLocale::class)
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/about', [AboutController::class, 'index'])->name('about');
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
        Route::get('/media', [PostController::class, 'index'])->name('media.index');
        Route::get('/media/{slug}', [PostController::class, 'show'])->name('media.show');
        Route::get('/career', [CareerController::class, 'index'])->name('career');
        Route::get('/contact', [ContactController::class, 'index'])->name('contact');

        Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
        Route::post('/job-applications', [JobApplicationController::class, 'store'])->name('job-applications.store');
    });

Route::get('/sitemap.xml', function () {
    $path = public_path('sitemap.xml');

    if (! file_exists($path)) {
        abort(404);
    }

    return response()->file($path, ['Content-Type' => 'application/xml']);
})->name('sitemap');
