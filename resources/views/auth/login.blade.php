<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @php
        $siteSettings = \App\Models\SiteSetting::getAll();
        $brandName = \App\Models\SiteSetting::resolveBrandName($siteSettings);
        $siteName = \App\Models\SiteSetting::resolveSiteName($siteSettings);
        $siteTitle = filled(trim((string) ($siteSettings['seo_site_title'] ?? '')))
            ? trim((string) $siteSettings['seo_site_title'])
            : $brandName;
        $faviconMeta = \App\Models\SiteSetting::getFaviconMeta();
        $favicon = $faviconMeta['url'];
        $logo = \App\Models\SiteSetting::resolveAssetUrl($siteSettings['logo'] ?? null);
    @endphp

    <title>Login - {{ $siteTitle }}</title>
    <link rel="icon" href="{{ $favicon }}" type="{{ $faviconMeta['type'] }}" sizes="{{ $faviconMeta['sizes'] }}">
    <link rel="shortcut icon" href="{{ $favicon }}" type="{{ $faviconMeta['type'] }}" sizes="{{ $faviconMeta['sizes'] }}">

    <!-- RemixIcon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    @include('partials.tracking-scripts')

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    @include('partials.tracking-noscript')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-50 flex flex-col">
        <!-- Simple Header -->
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <a href="{{ route('home') }}" class="flex items-center">
                        @if($logo)
                            <img src="{{ $logo }}" alt="{{ $brandName }}" class="h-10 sm:h-12 w-auto object-contain">
                        @else
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-lg flex items-center justify-center mb-1">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                    </svg>
                                </div>
                                <h1 class="text-base sm:text-lg font-bold text-gray-900">{{ $brandName }}</h1>
                            </div>
                        @endif
                    </a>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary-500 font-medium text-sm">Home</a>
                        <a href="{{ route('register') }}" class="text-primary-600 hover:text-primary-700 font-medium text-sm">Sign Up</a>
                    </div>
                </div>
            </div>
        </header>
        
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6">
            <div class="w-full max-w-md">
                <!-- Card Container -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
                    <!-- Logo Section -->
                    <div class="px-4 pt-4 pb-3 text-center border-b border-gray-100">
                        <a href="{{ route('home') }}" class="inline-block">
                            @if($logo)
                                <div class="flex justify-center">
                                    <img src="{{ $logo }}" alt="{{ $brandName }}" class="h-10 sm:h-12 w-auto object-contain">
                                </div>
                            @else
                                <div class="flex flex-col items-center">
                                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-lg flex items-center justify-center mb-1">
                                        <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                        </svg>
                                    </div>
                                    <h1 class="text-base sm:text-lg font-bold text-gray-900">{{ $brandName }}</h1>
                                </div>
                            @endif
                        </a>
                    </div>
                    
                    <!-- Form Section -->
                    <div class="p-4 sm:p-5">
                        <!-- Info Alert -->
                        @if(request()->has('return') || request()->has('redirect'))
                            <div class="mb-3 p-2 bg-blue-50 border-l-4 border-blue-500 rounded-lg">
                                <div class="flex items-start">
                                    <i class="ri-information-line text-blue-600 mr-2 mt-0.5 flex-shrink-0"></i>
                                    <p class="text-xs text-blue-800">Please sign in to continue with your purchase.</p>
                                </div>
                            </div>
                        @endif

                        <!-- Success Message -->
                        @if(session('success'))
                            <div class="mb-3 p-2 bg-green-50 border-l-4 border-green-500 rounded-lg">
                                <p class="text-xs text-green-800">{{ session('success') }}</p>
                            </div>
                        @endif

                        <!-- Error Messages -->
                        @if($errors->any())
                            <div class="mb-3 p-2 bg-red-50 border-l-4 border-red-500 rounded-lg">
                                <ul class="list-disc list-inside text-xs text-red-800 space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="space-y-3" id="loginForm">
                            @csrf
                            
                            @if(request('redirect'))
                                <input type="hidden" name="redirect" value="{{ request('redirect') }}">
                            @endif
                            
                            @if(request('return'))
                                <input type="hidden" name="redirect" value="{{ request('return') }}">
                            @endif

                            <!-- Email/Phone Input -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">
                                    <i class="ri-mail-line mr-2 text-primary-600"></i>
                                    Email or Phone Number
                                </label>
                                <div class="relative">
                                    <input
                                        id="email"
                                        name="email"
                                        type="text"
                                        value="{{ old('email') }}"
                                        required
                                        class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('email') border-red-500 @enderror"
                                        placeholder="Enter your email or phone"
                                    />
                                </div>
                                @error('email')
                                    <p class="mt-1 text-xs text-red-600 flex items-center font-heading">
                                        <i class="ri-error-warning-line mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Password Input -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label for="password" class="block text-sm font-semibold text-gray-700">
                                        <i class="ri-lock-line mr-2 text-primary-600"></i>
                                        Password
                                    </label>
                                    <a href="{{ route('forgot-password') }}" class="text-xs text-primary-600 hover:text-primary-700 font-medium">
                                        Forgot Password?
                                    </a>
                                </div>
                                <div class="relative">
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        required
                                        class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('password') border-red-500 @enderror"
                                        placeholder="Enter your password"
                                    />
                                </div>
                                @error('password')
                                    <p class="mt-1 text-xs text-red-600 flex items-center font-heading">
                                        <i class="ri-error-warning-line mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Remember Me -->
                            <div class="flex items-center">
                                <input
                                    id="remember"
                                    name="remember"
                                    type="checkbox"
                                    {{ old('remember') ? 'checked' : '' }}
                                    class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded cursor-pointer"
                                />
                                <label for="remember" class="ml-2 block text-sm text-gray-700 cursor-pointer">
                                    Remember me for 30 days
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-1">
                                <button
                                    type="submit"
                                    id="submitBtn"
                                    class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-primary-500 hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
                                >
                                    <i class="ri-login-circle-fill mr-2"></i>
                                    <span id="submitText">Sign In</span>
                                    <span id="submitLoading" class="hidden flex items-center">
                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Signing in...
                                    </span>
                                </button>
                            </div>

                            <!-- Divider -->
                            <div class="relative my-4">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-300"></div>
                                </div>
                                <div class="relative flex justify-center text-sm">
                                    <span class="px-3 bg-white text-gray-500">New to {{ $siteName }}?</span>
                                </div>
                            </div>

                            <!-- Sign Up Link -->
                            <div>
                                @php
                                    $registerUrl = route('register');
                                    $params = [];
                                    if (request()->has('return')) {
                                        $params['return'] = request()->get('return');
                                    }
                                    if (request()->has('redirect')) {
                                        $params['redirect'] = request()->get('redirect');
                                    }
                                    if (request()->has('enroll')) {
                                        $params['enroll'] = request()->get('enroll');
                                    }
                                    if (!empty($params)) {
                                        $registerUrl .= '?' . http_build_query($params);
                                    }
                                @endphp
                                <a
                                    href="{{ $registerUrl }}"
                                    class="w-full flex justify-center items-center py-2.5 px-4 border-2 border-primary-600 rounded-lg text-sm font-semibold text-primary-600 hover:bg-primary-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200"
                                >
                                    <i class="ri-user-add-line mr-2"></i>
                                    Create New Account
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Handle form submission with loading state
        document.getElementById('loginForm').addEventListener('submit', function() {
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const submitLoading = document.getElementById('submitLoading');
            
            submitBtn.disabled = true;
            submitText.classList.add('hidden');
            submitLoading.classList.remove('hidden');
        });
    </script>
</body>
</html>
