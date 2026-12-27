<?php

use App\Http\Controllers\ContactRequestController;
use App\Http\Controllers\DataDeletionRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about-us', function () {
    return view('pages.about-us');
})->name('about');

Route::get('/services', function () {
    return view('pages.services');
})->name('services');

Route::get('/services/custom-software-development', function () {
    return view('pages.custom-software-development');
})->name('service.software-development');

Route::get('/services/web-mobile-development', function () {
    return view('pages.web-mobile-development');
})->name('service.web-mobile-development');

Route::get('/services/api-system-integration', function () {
    return view('pages.api-system-integration');
})->name('service.api-system-integration');

Route::get('/services/ai-automation', function () {
    return view('pages.ai-automation');
})->name('service.ai-automation');

Route::get('/services/cloud-devops-infrastructure', function () {
    return view('pages.cloud-devops-infrastructure');
})->name('service.cloud-devops-infrastructure');

Route::get('/services/technology-consulting', function () {
    return view('pages.technology-consulting');
})->name('service.technology-consulting');

Route::get('/our-works', function () {
    return view('pages.our-works');
})->name('our-works');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::post('/contact/request', [ContactRequestController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('contact.submit');

Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy-policy');

Route::get('/terms-and-conditions', function () {
    return view('pages.terms-and-conditions');
})->name('terms-and-conditions');

Route::get('/cookie-policy', function () {
    return view('pages.cookie-policy');
})->name('cookie-policy');

Route::get('/data-deletion', function () {
    return view('pages.data-deletion');
})->name('data-deletion');

Route::post('/data-deletion/request', [DataDeletionRequestController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('data-deletion.submit');

Route::get('/sitemap.xml', function () {
    $routeNames = [
        'home',
        'about',
        'services',
        'service.software-development',
        'service.web-mobile-development',
        'service.api-system-integration',
        'service.ai-automation',
        'service.cloud-devops-infrastructure',
        'service.technology-consulting',
        'our-works',
        'contact',
        'privacy-policy',
        'terms-and-conditions',
        'cookie-policy',
        'data-deletion',
    ];

    $urls = array_map(
        fn (string $routeName): string => route($routeName),
        $routeNames,
    );

    return response()
        ->view('sitemap', compact('urls'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/robots.txt', function () {
    return response(
        "User-agent: *\nAllow: /\nSitemap: ".route('sitemap')."\n",
        200,
        ['Content-Type' => 'text/plain'],
    );
})->name('robots');
