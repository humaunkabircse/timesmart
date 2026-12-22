<!DOCTYPE html>
<html lang="en" data-menu-color="dark">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Authentication') | Banking Coaching</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Banking Coaching Authentication" name="description" />
    
    <!-- App favicon -->
    @php
        $siteSettings = \App\Models\SiteSetting::getAll();
        $faviconMeta = \App\Models\SiteSetting::getFaviconMeta();
        $favicon = $faviconMeta['url'];
        $logo = isset($siteSettings['logo']) && $siteSettings['logo'] ? asset('storage/' . $siteSettings['logo']) : asset('admin-assets/images/logo.png');
        $logoDark = isset($siteSettings['logo_dark']) && $siteSettings['logo_dark'] ? asset('storage/' . $siteSettings['logo_dark']) : asset('admin-assets/images/logo-dark.png');
    @endphp
    <link rel="icon" href="{{ $favicon }}" type="{{ $faviconMeta['type'] }}" sizes="{{ $faviconMeta['sizes'] }}">
    <link rel="shortcut icon" href="{{ $favicon }}" type="{{ $faviconMeta['type'] }}" sizes="{{ $faviconMeta['sizes'] }}">
    
    <!-- Theme Config Js -->
    <script src="{{ asset('admin-assets/js/config.js') }}"></script>
    
    <!-- Icons css -->
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    
    <!-- App css -->
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    
    @stack('styles')
</head>

<body class="authentication-bg position-relative">
    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5 position-relative">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <footer class="footer footer-alt fw-medium">
        <span class="text-dark">
            <script>document.write(new Date().getFullYear())</script> © Banking Coaching
        </span>
    </footer>

    <!-- Vendor js -->
    <script src="{{ asset('admin-assets/js/vendor.min.js') }}"></script>
    
    <!-- App js -->
    <script src="{{ asset('admin-assets/js/app.min.js') }}"></script>
    
    @stack('scripts')
</body>
</html>

