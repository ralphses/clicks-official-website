@props([
    'title' => 'Clicks Technology Limited | Software Development & Digital Solutions',
    'description' => 'Clicks Technology Limited builds secure, scalable and intelligent digital solutions through software development, integration and technology consulting.',
    'keywords' => 'Clicks Technology Limited, software development, web and mobile development, API integration, AI automation, technology consulting',
    'canonical' => null,
    'ogImage' => null,
    'robots' => 'index, follow',
    'homepage' => false,
])

@php
    $siteUrl = rtrim(config('app.url'), '/');
    $canonicalUrl = $canonical ?: url()->current();
    $socialImage = $ogImage ?: asset('assets/img/logo/clicks-primary.png');
    $organizationId = $siteUrl . '/#organization';
    $organization = [
        '@type' => 'Organization',
        '@id' => $organizationId,
        'name' => 'Clicks Technology Limited',
        'legalName' => 'CLICKS TECHNOLOGY LIMITED',
        'url' => $siteUrl,
        'logo' => $socialImage,
        'identifier' => [
            '@type' => 'PropertyValue',
            'propertyID' => 'RC Number',
            'value' => '9362544',
        ],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '31, Duchess Lane, Crown Estate, Off Lekki-Epe Expressway, Ajah',
            'addressLocality' => 'Ajah',
            'addressRegion' => 'Lagos State',
            'addressCountry' => 'NG',
        ],
    ];
    $structuredData = [
        [
            '@context' => 'https://schema.org',
            ...$organization,
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $siteUrl . '/#website',
            'name' => 'Clicks Technology Limited',
            'url' => $siteUrl,
            'publisher' => ['@id' => $organizationId],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $canonicalUrl . '#webpage',
            'name' => $title,
            'description' => $description,
            'url' => $canonicalUrl,
            'isPartOf' => ['@id' => $siteUrl . '/#website'],
            'about' => ['@id' => $organizationId],
        ],
    ];
@endphp

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Clicks Technology Limited">
    <meta name="description" content="{{ $description }}">
    <meta name="keywords" content="{{ $keywords }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="theme-color" content="#0b2144">
    <!-- ======== Page title ============ -->
    <title>{{ $title }}</title>
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="{{ $homepage ? 'website' : 'article' }}">
    <meta property="og:site_name" content="Clicks Technology Limited">
    <meta property="og:locale" content="en_NG">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta property="og:image:alt" content="Clicks Technology Limited logo">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $socialImage }}">
    <meta name="twitter:image:alt" content="Clicks Technology Limited logo">
    <script type="application/ld+json">@json($structuredData, JSON_UNESCAPED_SLASHES)</script>
    <!--<< Clicks favicon and app icons >>-->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/img/favicon/icon-16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicon/icon-32.png') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('assets/img/favicon/icon-48.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('assets/img/favicon/icon-64.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/favicon/icon-180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/img/favicon/icon-192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/img/favicon/icon-512.png') }}">
    <!--<< Bootstrap min.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!--<< All Min Css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <!--<< Animate.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <!--<< Magnific Popup.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <!--<< Swiper Bundle.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
    <!--<< Nice Select.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}">
    <!--<< Main.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
</head>
