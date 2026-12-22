<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $seoSettings = \App\Models\SiteSetting::getAll();
        $brandName = \App\Models\SiteSetting::resolveBrandName($seoSettings);
        $siteTitle = filled(trim((string) ($seoSettings['seo_site_title'] ?? '')))
            ? trim((string) $seoSettings['seo_site_title'])
            : $brandName;
        $faviconMeta = \App\Models\SiteSetting::getFaviconMeta();
        $favicon = $faviconMeta['url'];
        $faviconType = $faviconMeta['type'];
        $faviconSizes = $faviconMeta['sizes'];

        $pageData = isset($page) ? $page : [];
        $props = $pageData['props'] ?? [];
        $dynamicSeo = $props['seo'] ?? null;

        $metaTitle = ($dynamicSeo && $dynamicSeo['title']) ? $dynamicSeo['title'] : $siteTitle;
        $metaDescription = ($dynamicSeo && $dynamicSeo['description']) ? $dynamicSeo['description'] : ($seoSettings['seo_meta_description'] ?? '');
        $metaKeywords = ($dynamicSeo && $dynamicSeo['keywords']) ? $dynamicSeo['keywords'] : ($seoSettings['seo_meta_keywords'] ?? '');

        $ogTitle = ($dynamicSeo && $dynamicSeo['og_title']) ? $dynamicSeo['og_title'] : ($seoSettings['seo_og_title'] ?? $metaTitle);
        $ogDescription = ($dynamicSeo && $dynamicSeo['og_description']) ? $dynamicSeo['og_description'] : ($seoSettings['seo_og_description'] ?? $metaDescription);
        $ogImage = ($dynamicSeo && $dynamicSeo['og_image']) ? $dynamicSeo['og_image'] : (isset($seoSettings['seo_og_image']) ? asset('storage/' . $seoSettings['seo_og_image']) : '');
        $ogUrl = $seoSettings['seo_og_url'] ?? url()->current();
        $ogType = ($dynamicSeo && $dynamicSeo['og_type']) ? $dynamicSeo['og_type'] : ($seoSettings['seo_og_type'] ?? 'website');
        $ogSiteName = $brandName;

        $twitterCard = ($dynamicSeo && $dynamicSeo['twitter_card']) ? $dynamicSeo['twitter_card'] : ($seoSettings['seo_twitter_card'] ?? 'summary_large_image');
        $twitterTitle = ($dynamicSeo && $dynamicSeo['twitter_title']) ? $dynamicSeo['twitter_title'] : ($seoSettings['seo_twitter_title'] ?? $metaTitle);
        $twitterDescription = ($dynamicSeo && $dynamicSeo['twitter_description']) ? $dynamicSeo['twitter_description'] : ($seoSettings['seo_twitter_description'] ?? $metaDescription);
        $twitterImage = ($dynamicSeo && $dynamicSeo['twitter_image']) ? $dynamicSeo['twitter_image'] : (isset($seoSettings['seo_twitter_image']) ? asset('storage/' . $seoSettings['seo_twitter_image']) : ($ogImage ?: ''));

        $twitterSite = $seoSettings['seo_twitter_site'] ?? '';
        $twitterCreator = $seoSettings['seo_twitter_creator'] ?? '';
        $author = $seoSettings['seo_author'] ?? '';
        $robots = $seoSettings['seo_robots'] ?? 'index, follow';
        $canonicalUrl = url()->current();

        // Force HTTPS if not local
        if (config('app.env') !== 'local') {
            $canonicalUrl = str_replace('http://', 'https://', $canonicalUrl);
        }

        // Remove trailing slash for non-homepage URLs for SEO consistency
        if (strlen(parse_url($canonicalUrl, PHP_URL_PATH) ?? '') > 1) {
            $canonicalUrl = rtrim($canonicalUrl, '/');
        }

        if (request()->is('/') && isset($seoSettings['seo_canonical_url']) && $seoSettings['seo_canonical_url']) {
            $canonicalUrl = $seoSettings['seo_canonical_url'];
        }
        $googleVerification = $seoSettings['seo_google_site_verification'] ?? '';
        $bingVerification = $seoSettings['seo_bing_verification'] ?? '';

        // ── Per-page SEO (path-based, managed via Admin > Page SEO) ────────────
        $currentPath = '/' . ltrim(request()->path(), '/');
        $pageSeo = \App\Models\Seo::where('path', $currentPath)->first();

        if ($pageSeo) {
            if ($pageSeo->title)
                $metaTitle = $pageSeo->title;
            if ($pageSeo->description)
                $metaDescription = $pageSeo->description;
            if ($pageSeo->keywords)
                $metaKeywords = $pageSeo->keywords;
            if ($pageSeo->og_title)
                $ogTitle = $pageSeo->og_title;
            if ($pageSeo->og_description)
                $ogDescription = $pageSeo->og_description;
            if ($pageSeo->og_image)
                $ogImage = asset('storage/' . $pageSeo->og_image);
            if ($pageSeo->og_url)
                $ogUrl = $pageSeo->og_url;
            if ($pageSeo->og_type)
                $ogType = $pageSeo->og_type;
            if (filled(trim((string) $pageSeo->og_site_name)))
                $ogSiteName = trim((string) $pageSeo->og_site_name);
            if ($pageSeo->twitter_card)
                $twitterCard = $pageSeo->twitter_card;
            if ($pageSeo->twitter_title)
                $twitterTitle = $pageSeo->twitter_title;
            if ($pageSeo->twitter_description)
                $twitterDescription = $pageSeo->twitter_description;
            if ($pageSeo->twitter_image)
                $twitterImage = asset('storage/' . $pageSeo->twitter_image);
            if ($pageSeo->twitter_site)
                $twitterSite = $pageSeo->twitter_site;
            if ($pageSeo->twitter_creator)
                $twitterCreator = $pageSeo->twitter_creator;
        }

        // ── Schema.org Data Assembly (Rendered for Homepage) ───────────────────
        $isHomePage = request()->is('/') || request()->path() === '/';
        $schemaData = null;

        if ($isHomePage) {
            $schemaBaseUrl = rtrim(config('app.url') ?: url('/'), '/');
            if (config('app.env') !== 'local') {
                $schemaBaseUrl = preg_replace('#^http://#', 'https://', $schemaBaseUrl);
            }
            $schemaOrgName = $brandName;
            $schemaHost = strtolower((string) (parse_url($schemaBaseUrl, PHP_URL_HOST) ?: ''));
            $schemaHostIsPublic = $schemaHost !== ''
                && $schemaHost !== 'localhost'
                && !filter_var($schemaHost, FILTER_VALIDATE_IP);
            $schemaAlternateNames = array_values(array_unique(array_filter(
                ['TimeSmart', 'TimeSmart Publication', 'TimeSmart BD', $schemaHostIsPublic ? $schemaHost : null],
                static fn ($name) => is_string($name) && $name !== '' && $name !== $schemaOrgName
            )));
            $schemaDescription = $metaDescription ?: ($seoSettings['seo_meta_description'] ?? '');
            $schemaPhone = $seoSettings['footer_phone'] ?? $seoSettings['phone'] ?? null;
            $schemaEmail = $seoSettings['footer_email'] ?? $seoSettings['email'] ?? null;
            $schemaAddress = $seoSettings['footer_address'] ?? $seoSettings['address'] ?? null;

            // Prefer a square schema logo (≥112×112, Google requirement), then site logo, then favicon.
            $schemaLogoCandidates = array_values(array_filter([
                'site-assets/schema-logo.png',
                $seoSettings['logo'] ?? null,
                $seoSettings['favicon'] ?? null,
            ]));
            $schemaLogoUrl = null;
            $schemaLogoWidth = null;
            $schemaLogoHeight = null;

            foreach ($schemaLogoCandidates as $schemaLogoPath) {
                $schemaLogoAbsolute = storage_path('app/public/' . ltrim($schemaLogoPath, '/'));
                if (!is_file($schemaLogoAbsolute)) {
                    continue;
                }
                $schemaLogoSize = @getimagesize($schemaLogoAbsolute);
                $width = $schemaLogoSize[0] ?? 0;
                $height = $schemaLogoSize[1] ?? 0;
                
                if ($width < 112 || $height < 112) {
                    if (!$schemaLogoUrl) {
                        $schemaLogoUrl = asset('storage/' . ltrim($schemaLogoPath, '/'));
                        $schemaLogoWidth = $width ?: null;
                        $schemaLogoHeight = $height ?: null;
                    }
                    continue;
                }
                $schemaLogoUrl = asset('storage/' . ltrim($schemaLogoPath, '/'));
                $schemaLogoWidth = $width;
                $schemaLogoHeight = $height;
                break;
            }

            if ($schemaLogoUrl && config('app.env') !== 'local') {
                $schemaLogoUrl = preg_replace('#^http://#', 'https://', $schemaLogoUrl);
            }
            if (!$schemaLogoUrl && !empty($ogImage)) {
                $schemaLogoUrl = $ogImage;
            }

            if ($schemaPhone) {
                $digits = preg_replace('/\D+/', '', $schemaPhone);
                if ($digits && str_starts_with($digits, '0')) {
                    $schemaPhone = '+880' . substr($digits, 1);
                } elseif ($digits && !str_starts_with($digits, '880') && !str_starts_with((string) $schemaPhone, '+')) {
                    $schemaPhone = '+' . $digits;
                }
            }

            $schemaSameAs = \App\Models\SocialLink::getActive()
                ->pluck('url')
                ->filter(function ($url) {
                    if (!is_string($url) || !preg_match('#^https?://#i', $url)) {
                        return false;
                    }
                    return !preg_match('#(chat\.whatsapp\.com|wa\.me/)#i', $url);
                })
                ->unique()
                ->values()
                ->all();

            $organization = [
                '@type' => 'Organization',
                '@id' => $schemaBaseUrl . '/#organization',
                'name' => $schemaOrgName,
                'url' => $schemaBaseUrl . '/',
            ];

            if ($schemaDescription) {
                $organization['description'] = $schemaDescription;
            }

            if ($schemaLogoUrl) {
                $logoObject = [
                    '@type' => 'ImageObject',
                    'url' => $schemaLogoUrl,
                    'contentUrl' => $schemaLogoUrl,
                ];
                if ($schemaLogoWidth && $schemaLogoHeight) {
                    $logoObject['width'] = $schemaLogoWidth;
                    $logoObject['height'] = $schemaLogoHeight;
                }
                $organization['logo'] = $logoObject;
                $organization['image'] = $schemaLogoUrl;
            }

            if ($schemaEmail) {
                $organization['email'] = $schemaEmail;
            }
            if ($schemaPhone) {
                $organization['telephone'] = $schemaPhone;
            }
            if ($schemaAddress) {
                $organization['address'] = [
                    '@type' => 'PostalAddress',
                    'streetAddress' => trim(strip_tags($schemaAddress)),
                    'addressCountry' => 'BD',
                ];
            }
            if (!empty($schemaSameAs)) {
                $organization['sameAs'] = $schemaSameAs;
            }

            $schemaData = [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'WebSite',
                        '@id' => $schemaBaseUrl . '/#website',
                        'url' => $schemaBaseUrl . '/',
                        'name' => $schemaOrgName,
                        'alternateName' => $schemaAlternateNames,
                        'publisher' => [
                            '@id' => $schemaBaseUrl . '/#organization',
                        ],
                        'inLanguage' => 'en',
                    ],
                    $organization,
                ],
            ];
        }
    @endphp

    <title inertia>{{ $metaTitle }}</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ $favicon }}" type="{{ $faviconType }}" sizes="{{ $faviconSizes }}">
    <link rel="shortcut icon" href="{{ $favicon }}" type="{{ $faviconType }}" sizes="{{ $faviconSizes }}">

    @if(!empty($schemaData))
        <!-- Structured Data (JSON-LD) -->
        <script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
    @endif

    @if($metaDescription)
        <meta name="description" content="{{ $metaDescription }}" inertia>
    @endif

    @if($metaKeywords)
        <meta name="keywords" content="{{ $metaKeywords }}" inertia>
    @endif

    @if($author)
        <meta name="author" content="{{ $author }}" inertia>
    @endif

    @if($robots)
        <meta name="robots" content="{{ $robots }}" inertia>
    @endif

    @if($canonicalUrl)
        <link rel="canonical" href="{{ $canonicalUrl }}" inertia>
    @endif

    @if($googleVerification)
        <meta name="google-site-verification" content="{{ $googleVerification }}" inertia>
    @endif

    @if($bingVerification)
        <meta name="msvalidate.01" content="{{ $bingVerification }}" inertia>
    @endif

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="{{ $ogTitle }}" inertia>
    @if($ogDescription)
        <meta property="og:description" content="{{ $ogDescription }}" inertia>
    @endif
    @if($ogImage)
        <meta property="og:image" content="{{ $ogImage }}" inertia>
    @endif
    <meta property="og:url" content="{{ $ogUrl }}" inertia>
    <meta property="og:type" content="{{ $ogType }}" inertia>
    <meta property="og:site_name" content="{{ $ogSiteName }}" inertia>

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="{{ $twitterCard }}" inertia>
    <meta name="twitter:title" content="{{ $twitterTitle }}" inertia>
    @if($twitterDescription)
        <meta name="twitter:description" content="{{ $twitterDescription }}" inertia>
    @endif
    @if($twitterImage)
        <meta name="twitter:image" content="{{ $twitterImage }}" inertia>
    @endif
    @if($twitterSite)
        <meta name="twitter:site" content="{{ $twitterSite }}" inertia>
    @endif
    @if($twitterCreator)
        <meta name="twitter:creator" content="{{ $twitterCreator }}" inertia>
    @endif

    <!-- RemixIcon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <!-- PDF.js Library (Local) -->
    <script src="{{ asset('js/pdfjs/pdf.min.js') }}"></script>
    <script src="{{ asset('js/pdfjs/pdf.worker.min.js') }}"></script>

    @include('partials.tracking-scripts', ['skipInitialPageView' => true])

    <!-- Scripts -->
    @routes
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>

<body class="font-sans antialiased">
    @include('partials.tracking-noscript')
    @inertia
</body>

</html>