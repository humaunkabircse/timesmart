<!DOCTYPE html>
<html lang="en" data-menu-color="dark">
<head>
    <meta charset="utf-8" />
    <title inertia>{{ config('app.name', 'Banking Coaching') }} | Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Banking Coaching Admin Panel" name="description" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- App favicon -->
    @php
        $siteSettings = \App\Models\SiteSetting::getAll();
        $faviconMeta = \App\Models\SiteSetting::getFaviconMeta();
        $favicon = $faviconMeta['url'];
        $logo = isset($siteSettings['logo']) && $siteSettings['logo'] ? asset('storage/' . $siteSettings['logo']) : asset('admin-assets/images/logo.png');
        $logoDark = isset($siteSettings['logo_dark']) && $siteSettings['logo_dark'] ? asset('storage/' . $siteSettings['logo_dark']) : asset('admin-assets/images/logo-dark.png');
        $logoSm = isset($siteSettings['logo_sm']) && $siteSettings['logo_sm'] ? asset('storage/' . $siteSettings['logo_sm']) : asset('admin-assets/images/logo-sm.png');
    @endphp
    <link rel="icon" href="{{ $favicon }}" type="{{ $faviconMeta['type'] }}" sizes="{{ $faviconMeta['sizes'] }}">
    <link rel="shortcut icon" href="{{ $favicon }}" type="{{ $faviconMeta['type'] }}" sizes="{{ $faviconMeta['sizes'] }}">
    
    <!-- Theme Config Js -->
    <script src="{{ asset('admin-assets/js/config.js') }}"></script>
    
    <!-- Icons css -->
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    
    <!-- App css -->
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    
    <!-- CropperJS CSS (using v1.5.13 CSS which is compatible with v2.1.0 API) -->
    <link href="https://cdn.jsdelivr.net/npm/cropperjs@1.5.13/dist/cropper.min.css" rel="stylesheet" type="text/css" />
    
    <!-- Scripts -->
    @routes
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
    @stack('styles')
    
    <!-- PDF.js Library (Local) -->
    <script src="{{ asset('js/pdfjs/pdf.min.js') }}"></script>
    <script src="{{ asset('js/pdfjs/pdf.worker.min.js') }}"></script>
</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">
        
        <!-- ========== Topbar Start ========== -->
        <div class="navbar-custom">
            <div class="topbar container-fluid">
                <div class="d-flex align-items-center gap-1">
                    <!-- Topbar Brand Logo -->
                    <div class="logo-topbar">
                        <a href="{{ route('admin.dashboard') }}" class="logo-light">
                            <span class="logo-lg">
                                <img src="{{ $logo }}" alt="logo">
                            </span>
                            <span class="logo-sm">
                                <img src="{{ $logoSm }}" alt="small logo">
                            </span>
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                            <span class="logo-lg">
                                <img src="{{ $logoDark }}" alt="dark logo">
                            </span>
                            <span class="logo-sm">
                                <img src="{{ $logoSm }}" alt="small logo">
                            </span>
                        </a>
                    </div>

                    <!-- Sidebar Menu Toggle Button -->
                    <button class="button-toggle-menu">
                        <i class="ri-menu-line"></i>
                    </button>
                </div>

                <ul class="topbar-menu d-flex align-items-center gap-3">
                    <li class="dropdown notification-list">
                        <a class="nav-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="ri-user-line fs-22"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated">
                            <div class="p-2 border-top-0 border-start-0 border-end-0 border-dashed border">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h6 class="m-0 fs-16 fw-semibold">{{ auth()->user()->name }}</h6>
                                        <p class="text-muted mb-0 fs-13">{{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item border-0 bg-transparent w-100 text-start">
                                    <i class="ri-logout-box-line me-1"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <!-- ========== Topbar End ========== -->

        <!-- ========== Left Sidebar Start ========== -->
        <div class="leftside-menu">
            <!-- Brand Logo -->
            <a href="{{ route('admin.dashboard') }}" class="logo logo-light">
                <span class="logo-lg">
                    <img src="{{ $logo }}" alt="logo">
                </span>
                <span class="logo-sm">
                    <img src="{{ $logoSm }}" alt="small logo">
                </span>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                <span class="logo-lg">
                    <img src="{{ $logoDark }}" alt="dark logo">
                </span>
                <span class="logo-sm">
                    <img src="{{ $logoSm }}" alt="small logo">
                </span>
            </a>

            <!-- Sidebar -->
            <div class="h-100" id="leftside-menu-container" data-simplebar>
                <ul class="side-nav">
                    <li class="side-nav-title">Main</li>
                    
                    <li class="side-nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="side-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="ri-dashboard-3-line"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarUsers" aria-expanded="false" aria-controls="sidebarUsers" class="side-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="ri-user-line"></i>
                            <span>Users</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.users.*') ? 'show' : '' }}" id="sidebarUsers">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="{{ route('admin.users.admin') }}" class="{{ request()->routeIs('admin.users.admin') ? 'active' : '' }}">Admin Users</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.users.students') }}" class="{{ request()->routeIs('admin.users.students') ? 'active' : '' }}">Students</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.users.create') }}" class="{{ request()->routeIs('admin.users.create') ? 'active' : '' }}">Create Admin</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-title">Content</li>

                    <li class="side-nav-item">
                        <a href="{{ route('admin.slides.index') }}" class="side-nav-link {{ request()->routeIs('admin.slides.*') ? 'active' : '' }}">
                            <i class="ri-slideshow-line"></i>
                            <span>Homepage Slider</span>
                        </a>
                    </li>

                    <li class="side-nav-item">
                        <a href="{{ route('admin.advertisements') }}" class="side-nav-link {{ request()->routeIs('admin.advertisements') ? 'active' : '' }}">
                            <i class="ri-advertisement-line"></i>
                            <span>Advertisements</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- ========== Left Sidebar End ========== -->

        <!-- ========== Main Content ========== -->
        <div class="content-page">
            <div class="content">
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

                @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @inertia
            </div>
            <!-- content -->
        </div>
        <!-- ========== Main Content End ========== -->

    </div>
    <!-- END wrapper -->

    <!-- Vendor js -->
    <script src="{{ asset('admin-assets/js/vendor.min.js') }}"></script>
    
    <!-- ApexCharts -->
    <script src="{{ asset('admin-assets/js/vendor/apexcharts.min.js') }}"></script>
    
    <!-- App js -->
    <script src="{{ asset('admin-assets/js/app.min.js') }}"></script>
    
    @stack('scripts')
</body>
</html>

