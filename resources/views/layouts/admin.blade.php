<!DOCTYPE html>
<html lang="en" data-menu-color="dark">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') | Banking Coaching</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Banking Coaching Admin Panel" name="description" />

    <!-- App favicon -->
    @php
        $siteSettings = \App\Models\SiteSetting::getAll();
        $faviconMeta = \App\Models\SiteSetting::getFaviconMeta();
        $favicon = $faviconMeta['url'];
    @endphp
    <link rel="icon" href="{{ $favicon }}" type="{{ $faviconMeta['type'] }}" sizes="{{ $faviconMeta['sizes'] }}">
    <link rel="shortcut icon" href="{{ $favicon }}" type="{{ $faviconMeta['type'] }}" sizes="{{ $faviconMeta['sizes'] }}">

    <!-- Theme Config Js -->
    <script src="{{ asset('admin-assets/js/config.js') }}"></script>

    <!-- Icons css -->
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />

    <!-- CropperJS CSS -->
    <link href="{{ asset('admin-assets/css/vendor/cropper.min.css') }}" rel="stylesheet" type="text/css" />

    @stack('styles')
</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">

        <!-- ========== Topbar Start ========== -->
        <div class="navbar-custom">
            <div class="topbar container-fluid">
                <div class="d-flex align-items-center gap-1">
                    <!-- Topbar Brand Logo -->
                    @php
                        $logo = isset($siteSettings['logo']) && $siteSettings['logo'] ? asset('storage/' . $siteSettings['logo']) : asset('admin-assets/images/logo.png');
                        $logoDark = isset($siteSettings['logo_dark']) && $siteSettings['logo_dark'] ? asset('storage/' . $siteSettings['logo_dark']) : asset('admin-assets/images/logo-dark.png');
                        $logoSm = isset($siteSettings['logo_sm']) && $siteSettings['logo_sm'] ? asset('storage/' . $siteSettings['logo_sm']) : asset('admin-assets/images/logo-sm.png');
                    @endphp
                    <div class="logo-topbar">
                        <a href="{{ route('admin.dashboard') }}" class="logo-light">
                            <span class="logo-lg">
                                <img src="{{ $logo }}" alt="logo">
                            </span>
                            <span class="logo-sm">
                                <img src="{{ $logoSm }}" alt="small logo">
                            </span>
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="logo-dark">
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
                        <a class="nav-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button"
                            aria-haspopup="false" aria-expanded="false">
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

                    @can('view dashboard')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.dashboard') }}"
                                class="side-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="ri-dashboard-3-line"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                    @endcan

                    @can('view user')
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarUsers" aria-expanded="false"
                                aria-controls="sidebarUsers"
                                class="side-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                <i class="ri-user-line"></i>
                                <span>Users</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse {{ request()->routeIs('admin.users.*') ? 'show' : '' }}" id="sidebarUsers">
                                <ul class="side-nav-second-level">
                                    <li>
                                        <a href="{{ route('admin.users.admin') }}"
                                            class="{{ request()->routeIs('admin.users.admin') ? 'active' : '' }}">Admin
                                            Users</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.users.students') }}"
                                            class="{{ request()->routeIs('admin.users.students') ? 'active' : '' }}">Students</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.users.create') }}"
                                            class="{{ request()->routeIs('admin.users.create') ? 'active' : '' }}">Create
                                            Admin</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endcan

                    @can('view role')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.roles.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                                <i class="ri-shield-user-line"></i>
                                <span>Roles & Permissions</span>
                            </a>
                        </li>
                    @endcan

                    <li class="side-nav-title">Content</li>

                    @can('view slide')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.slides.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.slides.*') ? 'active' : '' }}">
                                <i class="ri-slideshow-line"></i>
                                <span>Homepage Slider</span>
                            </a>
                        </li>
                    @endcan

                    @can('view advertisement')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.advertisements.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.advertisements.*') ? 'active' : '' }}">
                                <i class="ri-advertisement-line"></i>
                                <span>Advertisements</span>
                            </a>
                        </li>
                    @endcan

                    @can('view page')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.pages.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                                <i class="ri-file-text-line"></i>
                                <span>Pages</span>
                            </a>
                        </li>
                    @endcan

                    @can('view free resource')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.free-resources.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.free-resources.*') ? 'active' : '' }}">
                                <i class="ri-video-line"></i>
                                <span>Free Resources</span>
                            </a>
                        </li>
                    @endcan

                    @can('view course')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.courses.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
                                <i class="ri-book-open-line"></i>
                                <span>Courses</span>
                            </a>
                        </li>
                    @endcan

                    @can('view subject')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.subjects.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                                <i class="ri-book-line"></i>
                                <span>Subjects</span>
                            </a>
                        </li>
                    @endcan


                    @can('view admission order')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.orders.admissions') }}"
                                class="side-nav-link {{ request()->routeIs('admin.orders.admissions*') && !request()->routeIs('admin.custom-admission.*') ? 'active' : '' }}">
                                <i class="ri-user-add-line"></i>
                                <span>Admission Orders</span>
                            </a>
                        </li>
                    @endcan

                    @if(auth()->user()->can('create admission order') || auth()->user()->can('create book order') || auth()->user()->can('create video lecture order'))
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarCustomOrder" aria-expanded="false"
                                aria-controls="sidebarCustomOrder"
                                class="side-nav-link {{ request()->routeIs('admin.custom-admission.*') || request()->routeIs('admin.custom-book-order.*') || request()->routeIs('admin.custom-video-lecture-order.*') ? 'active' : '' }}">
                                <i class="ri-shopping-cart-line"></i>
                                <span>Custom Order</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse {{ request()->routeIs('admin.custom-admission.*') || request()->routeIs('admin.custom-book-order.*') || request()->routeIs('admin.custom-video-lecture-order.*') ? 'show' : '' }}"
                                id="sidebarCustomOrder">
                                <ul class="side-nav-second-level">
                                    @can('create admission order')
                                        <li>
                                            <a href="{{ route('admin.custom-admission.create') }}"
                                                class="{{ request()->routeIs('admin.custom-admission.*') ? 'active' : '' }}">Admission</a>
                                        </li>
                                    @endcan
                                    @can('create book order')
                                        <li>
                                            <a href="{{ route('admin.custom-book-order.create') }}"
                                                class="{{ request()->routeIs('admin.custom-book-order.*') ? 'active' : '' }}">Book</a>
                                        </li>
                                    @endcan
                                    @can('create video lecture order')
                                        <li>
                                            <a href="{{ route('admin.custom-video-lecture-order.create') }}"
                                                class="{{ request()->routeIs('admin.custom-video-lecture-order.*') ? 'active' : '' }}">Video Lecture</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                    @endif

                    @can('view book order')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.orders.books') }}"
                                class="side-nav-link {{ request()->routeIs('admin.orders.books*') ? 'active' : '' }}">
                                <i class="ri-book-line"></i>
                                <span>Book Orders</span>
                            </a>
                        </li>
                    @endcan

                    @can('view video lecture order')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.orders.video-lectures') }}"
                                class="side-nav-link {{ request()->routeIs('admin.orders.video-lectures*') ? 'active' : '' }}">
                                <i class="ri-vidicon-line"></i>
                                <span>Video Orders</span>
                            </a>
                        </li>
                    @endcan

                    @can('view book order')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.orders.unsuccessful') }}"
                                class="side-nav-link {{ request()->routeIs('admin.orders.unsuccessful*') ? 'active' : '' }}">
                                <i class="ri-error-warning-line"></i>
                                <span>Unsuccessful Orders</span>
                            </a>
                        </li>
                    @endcan

                    {{-- <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarReports" aria-expanded="false"
                            aria-controls="sidebarReports"
                            class="side-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                            <i class="ri-bar-chart-box-line"></i>
                            <span>Reports</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.reports.*') ? 'show' : '' }}"
                            id="sidebarReports">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="{{ route('admin.reports.course-sales') }}"
                                        class="{{ request()->routeIs('admin.reports.course-sales') ? 'active' : '' }}">Course
                                        Sales</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.reports.book-sales') }}"
                                        class="{{ request()->routeIs('admin.reports.book-sales') ? 'active' : '' }}">Book
                                        Sales</a>
                                </li>
                            </ul>
                        </div>
                    </li> --}}

                    @can('view payment')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.sslcmz-payments.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.sslcmz-payments.*') ? 'active' : '' }}">
                                <i class="ri-bank-card-line"></i>
                                <span>SSLCommerz Payments</span>
                            </a>
                        </li>
                    @endcan

                    @can('view sms')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.purchase-sms.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.purchase-sms.*') ? 'active' : '' }}">
                                <i class="ri-message-2-line"></i>
                                <span>Purchase SMS</span>
                            </a>
                        </li>
                    @endcan

                    @can('view handnote')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.handnotes.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.handnotes.*') ? 'active' : '' }}">
                                <i class="ri-file-text-line"></i>
                                <span>Handnotes</span>
                            </a>
                        </li>
                    @endcan
                    @can('view video lecture')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.video-lectures.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.video-lectures.*') ? 'active' : '' }}">
                                <i class="ri-video-line"></i>
                                <span>Video Lectures</span>
                            </a>
                        </li>
                    @endcan
                    @can('view library')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.libraries.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.libraries.*') ? 'active' : '' }}">
                                <i class="ri-book-2-line"></i>
                                <span>Libraries</span>
                            </a>
                        </li>
                    @endcan

                    @can('view resource person')
                        <li class="side-nav-item">
                            <a href="{{ route('admin.resource-persons.index') }}"
                                class="side-nav-link {{ request()->routeIs('admin.resource-persons.*') ? 'active' : '' }}">
                                <i class="ri-team-line"></i>
                                <span>Resource Persons</span>
                            </a>
                        </li>
                    @endcan

                    @can('view question bank')
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarQuestionBank" aria-expanded="false"
                                aria-controls="sidebarQuestionBank"
                                class="side-nav-link {{ request()->routeIs('admin.question-bank-*') ? 'active' : '' }}">
                                <i class="ri-questionnaire-line"></i>
                                <span>Question Bank</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse {{ request()->routeIs('admin.question-bank-*') ? 'show' : '' }}"
                                id="sidebarQuestionBank">
                                <ul class="side-nav-second-level">
                                    <li>
                                        <a href="{{ route('admin.question-bank-categories.index') }}"
                                            class="{{ request()->routeIs('admin.question-bank-categories.*') ? 'active' : '' }}">Categories</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.question-bank-questions.index') }}"
                                            class="{{ request()->routeIs('admin.question-bank-questions.*') ? 'active' : '' }}">Questions</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endcan

                    @can('view service')
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarServices" aria-expanded="false"
                                aria-controls="sidebarServices"
                                class="side-nav-link {{ request()->routeIs('admin.services.*') || request()->routeIs('admin.service-requests.*') ? 'active' : '' }}">
                                <i class="ri-customer-service-2-line"></i>
                                <span>Services</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse {{ request()->routeIs('admin.services.*') || request()->routeIs('admin.service-requests.*') ? 'show' : '' }}"
                                id="sidebarServices">
                                <ul class="side-nav-second-level">
                                    <li>
                                        <a href="{{ route('admin.services.index') }}"
                                            class="{{ request()->routeIs('admin.services.*') && !request()->routeIs('admin.service-requests.*') ? 'active' : '' }}">All
                                            Services</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.service-requests.index') }}"
                                            class="{{ request()->routeIs('admin.service-requests.*') ? 'active' : '' }}">Service
                                            Requests</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endcan

                    <li class="side-nav-title">Settings</li>

                    @can('view setting')
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarSettings" aria-expanded="false"
                                aria-controls="sidebarSettings"
                                class="side-nav-link {{ request()->routeIs('admin.marquee-settings.*') || request()->routeIs('admin.site-settings.*') || request()->routeIs('admin.seo.*') || request()->routeIs('admin.payment-settings.*') || request()->routeIs('admin.sms-settings.*') || request()->routeIs('admin.charge-settings.*') || request()->routeIs('admin.navigation.*') ? 'active' : '' }}">
                                <i class="ri-settings-3-line"></i>
                                <span>Settings</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse {{ request()->routeIs('admin.marquee-settings.*') || request()->routeIs('admin.site-settings.*') || request()->routeIs('admin.seo.*') || request()->routeIs('admin.payment-settings.*') || request()->routeIs('admin.sms-settings.*') || request()->routeIs('admin.charge-settings.*') || request()->routeIs('admin.navigation.*') ? 'show' : '' }}"
                                id="sidebarSettings">
                                <ul class="side-nav-second-level">
                                    <li>
                                        <a href="{{ route('admin.marquee-settings.index') }}"
                                            class="{{ request()->routeIs('admin.marquee-settings.*') ? 'active' : '' }}">Marquee
                                            Settings</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.site-settings.index') }}"
                                            class="{{ request()->routeIs('admin.site-settings.*') ? 'active' : '' }}">Site
                                            Settings</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.navigation.index') }}"
                                            class="{{ request()->routeIs('admin.navigation.*') ? 'active' : '' }}">Navigation
                                            Menu</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.seo.index') }}"
                                            class="{{ request()->routeIs('admin.seo.index') ? 'active' : '' }}">Global SEO
                                            Settings</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.seo.pages') }}"
                                            class="{{ request()->routeIs('admin.seo.pages*') ? 'active' : '' }}">SEO
                                            Pages</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.payment-settings.index') }}"
                                            class="{{ request()->routeIs('admin.payment-settings.*') ? 'active' : '' }}">Payment
                                            Settings</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.charge-settings.index') }}"
                                            class="{{ request()->routeIs('admin.charge-settings.*') ? 'active' : '' }}">Charge
                                            Settings</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.sms-settings.index') }}"
                                            class="{{ request()->routeIs('admin.sms-settings.*') ? 'active' : '' }}">SMS
                                            Settings</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endcan

                    <li class="side-nav-item">
                        <a href="{{ route('admin.social-links.index') }}"
                            class="side-nav-link {{ request()->routeIs('admin.social-links.*') ? 'active' : '' }}">
                            <i class="ri-links-line"></i>
                            <span>Social Links</span>
                        </a>
                    </li>

                    <li class="side-nav-item">
                        <a href="{{ route('admin.contacts.index') }}"
                            class="side-nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                            <i class="ri-phone-line"></i>
                            <span>Contacts</span>
                        </a>
                    </li>

                    <li class="side-nav-item">
                        <a href="{{ route('admin.contact-messages.index') }}"
                            class="side-nav-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                            <i class="ri-mail-line"></i>
                            <span>Contact Messages</span>
                            @php
                                $unreadCount = \App\Models\ContactMessage::where('is_read', false)->count();
                            @endphp
                            @if($unreadCount > 0)
                                <span class="badge bg-danger rounded-pill ms-1">{{ $unreadCount }}</span>
                            @endif
                        </a>
                    </li>

                    <li class="side-nav-item">
                        <a href="{{ route('admin.newsletter-subscriptions.index') }}"
                            class="side-nav-link {{ request()->routeIs('admin.newsletter-subscriptions.*') ? 'active' : '' }}">
                            <i class="ri-mail-send-line"></i>
                            <span>Newsletter Subscriptions</span>
                        </a>
                    </li>

                    <li class="side-nav-item">
                        <a href="{{ route('admin.home-pages.index') }}"
                            class="side-nav-link {{ request()->routeIs('admin.home-pages.*') ? 'active' : '' }}">
                            <i class="ri-home-line"></i>
                            <span>Homepage Settings</span>
                        </a>
                    </li>

                    <li class="side-nav-item">
                        <a href="{{ route('admin.about-pages.index') }}"
                            class="side-nav-link {{ request()->routeIs('admin.about-pages.*') ? 'active' : '' }}">
                            <i class="ri-information-line"></i>
                            <span>About Page</span>
                        </a>
                    </li>

                    <li class="side-nav-item">
                        <a href="{{ route('admin.marquees.index') }}"
                            class="side-nav-link {{ request()->routeIs('admin.marquees.*') ? 'active' : '' }}">
                            <i class="ri-notification-line"></i>
                            <span>Marquee</span>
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

                @yield('content')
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