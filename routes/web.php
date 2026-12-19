<?php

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

Route::get('/our-works', function () {
    return view('pages.our-works');
})->name('our-works');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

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

Route::get('/sitemap.xml', function () {
    $routeNames = [
        'home',
        'about',
        'services',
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
        "User-agent: *\nAllow: /\nSitemap: " . route('sitemap') . "\n",
        200,
        ['Content-Type' => 'text/plain'],
    );
})->name('robots');
