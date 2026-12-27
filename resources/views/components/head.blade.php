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
    $requestPath = '/' . ltrim(request()->getPathInfo(), '/');
    $requestPath = $requestPath === '/' ? '/' : rtrim($requestPath, '/');
    $canonicalUrl = $canonical ?: ($requestPath === '/' ? $siteUrl : $siteUrl . $requestPath);
    $socialImage = $ogImage ?: asset('assets/img/logo/clicks-primary.png');
    $organizationId = $siteUrl . '/#organization';
    $websiteId = $siteUrl . '/#website';
    $pageName = trim((string) preg_replace('/\s+\|.*$/', '', $title));
    $routeName = request()->route()?->getName();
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
        'sameAs' => [
            'https://www.facebook.com/clickstechnologylimited',
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'contactType' => 'business enquiries',
            'email' => 'hello@clickstechnology.com',
            'telephone' => '+2347035002025',
            'areaServed' => 'NG',
            'availableLanguage' => 'English',
        ],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '31, Duchess Lane, Crown Estate, Off Lekki-Epe Expressway, Ajah',
            'addressLocality' => 'Ajah',
            'addressRegion' => 'Lagos State',
            'addressCountry' => 'NG',
        ],
    ];
    $breadcrumbItems = [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => $siteUrl . '/',
        ],
    ];

    if ($routeName && str_starts_with($routeName, 'service.')) {
        $breadcrumbItems[] = [
            '@type' => 'ListItem',
            'position' => count($breadcrumbItems) + 1,
            'name' => 'Services',
            'item' => $siteUrl . '/services',
        ];
    }

    if (!$homepage) {
        $breadcrumbItems[] = [
            '@type' => 'ListItem',
            'position' => count($breadcrumbItems) + 1,
            'name' => $pageName,
            'item' => $canonicalUrl,
        ];
    }

    $structuredGraph = [
        [
            ...$organization,
        ],
        [
            '@type' => 'WebSite',
            '@id' => $websiteId,
            'name' => 'Clicks Technology Limited',
            'url' => $siteUrl,
            'publisher' => ['@id' => $organizationId],
        ],
        [
            '@type' => 'WebPage',
            '@id' => $canonicalUrl . '#webpage',
            'name' => $pageName,
            'description' => $description,
            'url' => $canonicalUrl,
            'isPartOf' => ['@id' => $websiteId],
            'about' => ['@id' => $organizationId],
            'breadcrumb' => ['@id' => $canonicalUrl . '#breadcrumb'],
        ],
        [
            '@type' => 'BreadcrumbList',
            '@id' => $canonicalUrl . '#breadcrumb',
            'itemListElement' => $breadcrumbItems,
        ],
    ];

    if ($routeName && str_starts_with($routeName, 'service.')) {
        $structuredGraph[] = [
            '@type' => 'Service',
            '@id' => $canonicalUrl . '#service',
            'name' => $pageName,
            'serviceType' => $pageName,
            'description' => $description,
            'url' => $canonicalUrl,
            'provider' => ['@id' => $organizationId],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Nigeria',
            ],
        ];
    }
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
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Clicks Technology Limited">
    <meta property="og:locale" content="en_NG">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta property="og:image:alt" content="Clicks Technology Limited logo">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1697">
    <meta property="og:image:height" content="621">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $socialImage }}">
    <meta name="twitter:image:alt" content="Clicks Technology Limited logo">
    <script type="application/ld+json">@json(['@context' => 'https://schema.org', '@graph' => $structuredGraph], JSON_UNESCAPED_SLASHES)</script>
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
