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

    <title>Register - {{ $siteTitle }}</title>
    <link rel="icon" href="{{ $favicon }}" type="{{ $faviconMeta['type'] }}" sizes="{{ $faviconMeta['sizes'] }}">
    <link rel="shortcut icon" href="{{ $favicon }}" type="{{ $faviconMeta['type'] }}" sizes="{{ $faviconMeta['sizes'] }}">

    <!-- RemixIcon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <!-- Scripts -->
    @include('partials.tracking-scripts')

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
                        <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-medium text-sm">Sign In</a>
                    </div>
                </div>
            </div>
        </header>
        
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 py-6">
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
                        @if(isset($hasReturn) && $hasReturn)
                            <div class="mb-3 p-2 bg-blue-50 border-l-4 border-blue-500 rounded-lg">
                                <div class="flex items-start">
                                    <i class="ri-information-line text-blue-600 mr-2 mt-0.5 flex-shrink-0"></i>
                                    <p class="text-xs text-blue-800">Create an account to proceed with checkout.</p>
                                </div>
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

                        <form method="POST" action="{{ route('register') }}" class="space-y-3" id="registerForm">
                            @csrf
                            
                            @if(request('redirect'))
                                <input type="hidden" name="redirect" value="{{ request('redirect') }}">
                            @endif
                            
                            @if(request('return'))
                                <input type="hidden" name="return" value="{{ request('return') }}">
                            @endif
                            
                            @if(request('enroll'))
                                <input type="hidden" name="enroll" value="true">
                            @endif

                            <!-- Full Name -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">
                                    <i class="ri-user-line mr-2 text-primary-600"></i>
                                    Full Name <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    required
                                    class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('name') border-red-500 @enderror"
                                    placeholder="Enter your full name"
                                />
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600 flex items-center">
                                        <i class="ri-error-warning-line mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Phone Number -->
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1">
                                    <i class="ri-phone-line mr-2 text-primary-600"></i>
                                    Phone Number <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input
                                        id="phone"
                                        name="phone"
                                        type="tel"
                                        value="{{ old('phone') }}"
                                        required
                                        maxlength="11"
                                        pattern="01[3-9][0-9]{8}"
                                        class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 pr-10 @error('phone') border-red-500 @enderror"
                                        placeholder="01XXXXXXXXX"
                                    />
                                    <!-- Validation icon -->
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <svg id="phoneValidIcon" class="hidden w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <svg id="phoneInvalidIcon" class="hidden w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </div>
                                </div>
                                <p id="phoneError" class="mt-1 text-xs text-red-600 hidden"></p>
                                <p id="phoneHelper" class="mt-1 text-xs text-gray-500">Enter 11-digit BD number (e.g., 01712345678)</p>
                                @error('phone')
                                    <p class="mt-1 text-xs text-red-600 flex items-center">
                                        <i class="ri-error-warning-line mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Email Address -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">
                                    <i class="ri-mail-line mr-2 text-primary-600"></i>
                                    Email Address <span class="text-gray-400 text-xs font-normal">(Optional)</span>
                                </label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('email') border-red-500 @enderror"
                                    placeholder="your.email@example.com"
                                />
                                @error('email')
                                    <p class="mt-1 text-xs text-red-600 flex items-center">
                                        <i class="ri-error-warning-line mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div>
                                <label for="address" class="block text-sm font-semibold text-gray-700 mb-1">
                                    <i class="ri-map-pin-line mr-2 text-primary-600"></i>
                                    Address <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    id="address"
                                    name="address"
                                    rows="3"
                                    required
                                    class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 resize-none @error('address') border-red-500 @enderror"
                                    placeholder="Enter your full address"
                                >{{ old('address') }}</textarea>
                                @error('address')
                                    <p class="mt-1 text-xs text-red-600 flex items-center">
                                        <i class="ri-error-warning-line mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-1">
                                <button
                                    type="submit"
                                    id="submitBtn"
                                    class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-primary-500 hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
                                >
                                    <i class="ri-user-add-line mr-2"></i>
                                    <span id="submitText">Create Account</span>
                                    <span id="submitLoading" class="hidden flex items-center">
                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Creating account...
                                    </span>
                                </button>
                            </div>

                            <!-- Divider -->
                            <div class="relative my-4">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-300"></div>
                                </div>
                                <div class="relative flex justify-center text-sm">
                                    <span class="px-3 bg-white text-gray-500">Already have an account?</span>
                                </div>
                            </div>

                            <!-- Sign In Link -->
                            <div>
                                @php
                                    $loginUrl = route('login');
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
                                        $loginUrl .= '?' . http_build_query($params);
                                    }
                                @endphp
                                <a
                                    href="{{ $loginUrl }}"
                                    class="w-full flex justify-center items-center py-2.5 px-4 border-2 border-primary-600 rounded-lg text-sm font-semibold text-primary-600 hover:bg-primary-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200"
                                >
                                    <i class="ri-login-circle-line mr-2"></i>
                                    Sign In to Your Account
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Bangladesh phone number regex pattern
        // Valid formats: 013, 014, 015, 016, 017, 018, 019 followed by 8 digits
        const bdPhoneRegex = /^01[3-9]\d{8}$/
        
        const phoneInput = document.getElementById('phone')
        const phoneError = document.getElementById('phoneError')
        const phoneHelper = document.getElementById('phoneHelper')
        const phoneValidIcon = document.getElementById('phoneValidIcon')
        const phoneInvalidIcon = document.getElementById('phoneInvalidIcon')
        
        // Check if phone number is valid
        function isPhoneValid(phone) {
            return bdPhoneRegex.test(phone.replace(/\s/g, ''))
        }
        
        // Update phone input styling based on validation
        function updatePhoneValidation() {
            const phone = phoneInput.value.replace(/\s/g, '') || ''
            const isValid = isPhoneValid(phone)
            
            // Remove all validation classes
            phoneInput.classList.remove('border-gray-200', 'border-green-500', 'bg-green-50', 'border-red-500', 'bg-red-50')
            
            // Hide all icons
            phoneValidIcon.classList.add('hidden')
            phoneInvalidIcon.classList.add('hidden')
            phoneError.classList.add('hidden')
            phoneHelper.classList.remove('hidden')
            
            if (phone.length === 0) {
                // Empty state
                phoneInput.classList.add('border-gray-200')
            } else if (isValid) {
                // Valid state
                phoneInput.classList.add('border-green-500', 'bg-green-50')
                phoneValidIcon.classList.remove('hidden')
                phoneHelper.classList.add('hidden')
            } else {
                // Invalid state
                phoneInput.classList.add('border-red-500', 'bg-red-50')
                phoneInvalidIcon.classList.remove('hidden')
                phoneHelper.classList.add('hidden')
            }
        }
        
        // Handle phone input - allow only digits and restrict to valid format
        function onPhoneInput(event) {
            // Remove any non-digit characters
            let value = event.target.value.replace(/\D/g, '')
            
            // Limit to 11 digits
            if (value.length > 11) {
                value = value.slice(0, 11)
            }
            
            phoneInput.value = value
            updatePhoneValidation()
        }
        
        // Validate phone number on blur
        function validatePhoneNumber() {
            const phone = phoneInput.value.replace(/\s/g, '') || ''
            
            phoneError.classList.add('hidden')
            phoneHelper.classList.remove('hidden')
            
            if (!phone) {
                phoneError.textContent = 'Mobile number is required'
                phoneError.classList.remove('hidden')
                phoneHelper.classList.add('hidden')
                phoneInput.classList.remove('border-gray-200', 'border-green-500', 'bg-green-50')
                phoneInput.classList.add('border-red-500', 'bg-red-50')
                phoneInvalidIcon.classList.remove('hidden')
                phoneValidIcon.classList.add('hidden')
            } else if (!phone.startsWith('01')) {
                phoneError.textContent = 'Number must start with 01'
                phoneError.classList.remove('hidden')
                phoneHelper.classList.add('hidden')
                phoneInput.classList.remove('border-gray-200', 'border-green-500', 'bg-green-50')
                phoneInput.classList.add('border-red-500', 'bg-red-50')
                phoneInvalidIcon.classList.remove('hidden')
                phoneValidIcon.classList.add('hidden')
            } else if (phone.length > 2 && !/^01[3-9]/.test(phone)) {
                phoneError.textContent = 'Invalid operator code. Valid: 013-019'
                phoneError.classList.remove('hidden')
                phoneHelper.classList.add('hidden')
                phoneInput.classList.remove('border-gray-200', 'border-green-500', 'bg-green-50')
                phoneInput.classList.add('border-red-500', 'bg-red-50')
                phoneInvalidIcon.classList.remove('hidden')
                phoneValidIcon.classList.add('hidden')
            } else if (phone.length < 11) {
                phoneError.textContent = `Enter ${11 - phone.length} more digit(s)`
                phoneError.classList.remove('hidden')
                phoneHelper.classList.add('hidden')
                phoneInput.classList.remove('border-gray-200', 'border-green-500', 'bg-green-50')
                phoneInput.classList.add('border-red-500', 'bg-red-50')
                phoneInvalidIcon.classList.remove('hidden')
                phoneValidIcon.classList.add('hidden')
            } else if (!bdPhoneRegex.test(phone)) {
                phoneError.textContent = 'Invalid Bangladesh mobile number'
                phoneError.classList.remove('hidden')
                phoneHelper.classList.add('hidden')
                phoneInput.classList.remove('border-gray-200', 'border-green-500', 'bg-green-50')
                phoneInput.classList.add('border-red-500', 'bg-red-50')
                phoneInvalidIcon.classList.remove('hidden')
                phoneValidIcon.classList.add('hidden')
            } else {
                phoneError.classList.add('hidden')
                phoneHelper.classList.add('hidden')
                phoneInput.classList.remove('border-gray-200', 'border-red-500', 'bg-red-50')
                phoneInput.classList.add('border-green-500', 'bg-green-50')
                phoneValidIcon.classList.remove('hidden')
                phoneInvalidIcon.classList.add('hidden')
            }
        }
        
        // Add event listeners
        if (phoneInput) {
            phoneInput.addEventListener('input', onPhoneInput)
            phoneInput.addEventListener('blur', validatePhoneNumber)
            
            // Validate on page load if there's an old value
            if (phoneInput.value) {
                updatePhoneValidation()
            }
        }
        
        // Handle form submission with loading state and validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn')
            const submitText = document.getElementById('submitText')
            const submitLoading = document.getElementById('submitLoading')
            
            // Validate phone before submission
            const phone = phoneInput.value.replace(/\s/g, '') || ''
            if (!bdPhoneRegex.test(phone)) {
                e.preventDefault()
                validatePhoneNumber()
                phoneInput.focus()
                return false
            }
            
            submitBtn.disabled = true
            submitText.classList.add('hidden')
            submitLoading.classList.remove('hidden')
        })
    </script>
</body>
</html>
