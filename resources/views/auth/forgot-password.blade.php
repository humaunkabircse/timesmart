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
        $logo = $logo ?? \App\Models\SiteSetting::resolveAssetUrl($siteSettings['logo'] ?? null);
    @endphp

    <title>Forgot Password - {{ $siteTitle }}</title>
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
                        <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-medium text-sm">Login</a>
                    </div>
                </div>
            </div>
        </header>
        
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 py-8">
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
                        <!-- Back to Login Link -->
                        <div class="mb-4">
                            <a href="{{ route('login') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium flex items-center">
                                <i class="ri-arrow-left-line mr-1"></i>
                                Back to Login
                            </a>
                        </div>

                        <!-- Title -->
                        <h2 class="text-xl font-bold text-gray-900 mb-1">Forgot Password?</h2>
                        <p class="text-sm text-gray-600 mb-4">We'll send you an OTP to reset your password.</p>

                        <!-- Error Messages -->
                        <div id="errorMessage" class="mb-3 p-2 bg-red-50 border-l-4 border-red-500 rounded-lg hidden">
                            <p class="text-xs text-red-800"></p>
                        </div>

                        <!-- Success Message -->
                        <div id="successMessage" class="mb-3 p-2 bg-green-50 border-l-4 border-green-500 rounded-lg {{ session('success') ? '' : 'hidden' }}">
                            <p class="text-xs text-green-800">{{ session('success') }}</p>
                        </div>

                        @if($errors->any())
                            <div class="mb-3 p-2 bg-red-50 border-l-4 border-red-500 rounded-lg">
                                <ul class="list-disc list-inside text-xs text-red-800 space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Step 1: Phone Number -->
                        <div id="step1" class="space-y-3 {{ $step == 1 ? '' : 'hidden' }}">
                            <form id="phoneForm" class="space-y-3">
                                @csrf
                                <div>
                                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1">
                                        <i class="ri-phone-line mr-2 text-primary-600"></i>
                                        Phone Number
                                    </label>
                                    <div class="relative">
                                        <input
                                            id="phone"
                                            name="phone"
                                            type="text"
                                            value="{{ old('phone', $phone) }}"
                                            required
                                            maxlength="11"
                                            pattern="[0-9]{11}"
                                            class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('phone') border-red-500 @enderror"
                                            placeholder="Enter your 11-digit phone number"
                                        />
                                    </div>
                                    <p id="phoneError" class="mt-1 text-xs text-red-600 flex items-center hidden">
                                        <i class="ri-error-warning-line mr-1"></i>
                                        <span></span>
                                    </p>
                                    @error('phone')
                                        <p class="mt-1 text-xs text-red-600 flex items-center">
                                            <i class="ri-error-warning-line mr-1"></i>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="pt-1">
                                    <button
                                        type="submit"
                                        id="sendOtpBtn"
                                        class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-primary-500 hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
                                    >
                                        <span id="sendOtpText">
                                            <i class="ri-send-plane-fill mr-2"></i>
                                            Send OTP
                                        </span>
                                        <span id="sendOtpLoading" class="hidden flex items-center">
                                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Sending OTP...
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Step 2: OTP Verification -->
                        <div id="step2" class="space-y-3 {{ $step == 2 ? '' : 'hidden' }}">
                            <div class="mb-3">
                                <p class="text-sm text-gray-600">
                                    We've sent an OTP to <strong id="otpPhoneNumber">{{ $phone }}</strong>
                                </p>
                                <!-- OTP Countdown Timer -->
                                <div id="otpCountdownContainer" class="mt-2 p-2 bg-blue-50 border border-blue-200 rounded-lg">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <i class="ri-time-line text-blue-600 mr-2"></i>
                                            <span class="text-xs font-medium text-blue-800">OTP expires in:</span>
                                        </div>
                                        <div class="flex items-center">
                                            <span id="otpCountdown" class="text-sm font-bold text-blue-900">05:00</span>
                                        </div>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    id="resendOtpBtn"
                                    class="mt-2 text-xs text-primary-600 hover:text-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <span id="resendOtpText">Resend OTP</span>
                                    <span id="resendOtpLoading" class="hidden">Resending...</span>
                                    <span id="resendCooldown" class="hidden">Resend OTP in <span id="resendCooldownTime">60</span>s</span>
                                </button>
                            </div>

                            <form id="otpForm" class="space-y-3">
                                @csrf
                                <input type="hidden" name="phone" id="otpPhone" value="{{ $phone }}">
                                <div>
                                    <label for="otp" class="block text-sm font-semibold text-gray-700 mb-1">
                                        <i class="ri-shield-check-line mr-2 text-primary-600"></i>
                                        Enter OTP
                                    </label>
                                    <div class="relative">
                                        <input
                                            id="otp"
                                            name="otp"
                                            type="text"
                                            required
                                            maxlength="6"
                                            pattern="[0-9]{6}"
                                            class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 text-center text-lg tracking-widest @error('otp') border-red-500 @enderror"
                                            placeholder="000000"
                                        />
                                    </div>
                                    <p id="otpError" class="mt-1 text-xs text-red-600 flex items-center hidden">
                                        <i class="ri-error-warning-line mr-1"></i>
                                        <span></span>
                                    </p>
                                    @error('otp')
                                        <p class="mt-1 text-xs text-red-600 flex items-center">
                                            <i class="ri-error-warning-line mr-1"></i>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="pt-1">
                                    <button
                                        type="submit"
                                        id="verifyOtpBtn"
                                        class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-primary-500 hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
                                    >
                                        <span id="verifyOtpText">
                                            <i class="ri-check-line mr-2"></i>
                                            Verify OTP
                                        </span>
                                        <span id="verifyOtpLoading" class="hidden flex items-center">
                                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Verifying...
                                        </span>
                                    </button>
                                </div>

                                <div class="text-center">
                                    <button
                                        type="button"
                                        id="changePhoneBtn"
                                        class="text-xs text-gray-600 hover:text-gray-800"
                                    >
                                        Change phone number
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Step 3: Reset Password -->
                        <div id="step3" class="space-y-3 {{ $step == 3 ? '' : 'hidden' }}">
                            <form id="passwordForm" class="space-y-3">
                                @csrf
                                <input type="hidden" name="verification_token" id="verificationToken" value="{{ $verification_token }}">
                                <div>
                                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">
                                        <i class="ri-lock-line mr-2 text-primary-600"></i>
                                        New Password
                                    </label>
                                    <div class="relative">
                                        <input
                                            id="password"
                                            name="password"
                                            type="password"
                                            required
                                            class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('password') border-red-500 @enderror"
                                            placeholder="Enter your new password"
                                        />
                                        <button
                                            type="button"
                                            id="togglePassword"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                                        >
                                            <i class="ri-eye-line" id="passwordIcon"></i>
                                        </button>
                                    </div>
                                    <p id="passwordError" class="mt-1 text-xs text-red-600 flex items-center hidden">
                                        <i class="ri-error-warning-line mr-1"></i>
                                        <span></span>
                                    </p>
                                    @error('password')
                                        <p class="mt-1 text-xs text-red-600 flex items-center">
                                            <i class="ri-error-warning-line mr-1"></i>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">
                                        <i class="ri-lock-password-line mr-2 text-primary-600"></i>
                                        Confirm Password
                                    </label>
                                    <div class="relative">
                                        <input
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            type="password"
                                            required
                                            class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('password_confirmation') border-red-500 @enderror"
                                            placeholder="Confirm your new password"
                                        />
                                        <button
                                            type="button"
                                            id="togglePasswordConfirmation"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                                        >
                                            <i class="ri-eye-line" id="passwordConfirmationIcon"></i>
                                        </button>
                                    </div>
                                    <p id="passwordConfirmationError" class="mt-1 text-xs text-red-600 flex items-center hidden">
                                        <i class="ri-error-warning-line mr-1"></i>
                                        <span></span>
                                    </p>
                                    @error('password_confirmation')
                                        <p class="mt-1 text-xs text-red-600 flex items-center">
                                            <i class="ri-error-warning-line mr-1"></i>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="pt-1">
                                    <button
                                        type="submit"
                                        id="resetPasswordBtn"
                                        class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-primary-500 hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
                                    >
                                        <span id="resetPasswordText">
                                            <i class="ri-lock-unlock-line mr-2"></i>
                                            Reset Password
                                        </span>
                                        <span id="resetPasswordLoading" class="hidden flex items-center">
                                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Resetting...
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            let currentStep = {{ $step }};
            let otpCountdown = 0;
            let resendCooldown = 0;
            let otpCountdownTimer = null;
            let resendTimer = null;
            let currentPhone = '{{ $phone }}';

            // Format time helper
            function formatTime(seconds) {
                const mins = Math.floor(seconds / 60);
                const secs = seconds % 60;
                return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
            }

            // Show/hide messages
            function showError(message) {
                const errorDiv = document.getElementById('errorMessage');
                const errorText = errorDiv.querySelector('p');
                errorText.textContent = message;
                errorDiv.classList.remove('hidden');
                document.getElementById('successMessage').classList.add('hidden');
            }

            function showSuccess(message) {
                const successDiv = document.getElementById('successMessage');
                const successText = successDiv.querySelector('p');
                successText.textContent = message;
                successDiv.classList.remove('hidden');
                document.getElementById('errorMessage').classList.add('hidden');
            }

            function hideMessages() {
                document.getElementById('errorMessage').classList.add('hidden');
                document.getElementById('successMessage').classList.add('hidden');
            }

            // Start OTP countdown
            function startOtpCountdown() {
                otpCountdown = 300; // 5 minutes = 300 seconds
                const countdownEl = document.getElementById('otpCountdown');
                const containerEl = document.getElementById('otpCountdownContainer');
                
                if (otpCountdownTimer) {
                    clearInterval(otpCountdownTimer);
                }
                
                otpCountdownTimer = setInterval(() => {
                    otpCountdown--;
                    countdownEl.textContent = formatTime(otpCountdown);
                    
                    // Turn red when less than 60 seconds
                    if (otpCountdown <= 60) {
                        countdownEl.classList.remove('text-blue-900');
                        countdownEl.classList.add('text-red-600');
                    }
                    
                    // Disable verify button when expired
                    const verifyBtn = document.getElementById('verifyOtpBtn');
                    if (otpCountdown <= 0) {
                        clearInterval(otpCountdownTimer);
                        otpCountdownTimer = null;
                        verifyBtn.disabled = true;
                        showError('OTP has expired. Please request a new one.');
                        setTimeout(() => {
                            if (currentStep === 2) {
                                goToStep(1);
                            }
                        }, 3000);
                    } else {
                        verifyBtn.disabled = false;
                    }
                }, 1000);
            }

            function stopOtpCountdown() {
                if (otpCountdownTimer) {
                    clearInterval(otpCountdownTimer);
                    otpCountdownTimer = null;
                }
                otpCountdown = 0;
            }

            // Start resend cooldown
            function startResendCooldown() {
                resendCooldown = 60;
                const resendBtn = document.getElementById('resendOtpBtn');
                const resendText = document.getElementById('resendOtpText');
                const resendCooldownEl = document.getElementById('resendCooldown');
                const resendCooldownTime = document.getElementById('resendCooldownTime');
                
                if (resendTimer) {
                    clearInterval(resendTimer);
                }
                
                resendBtn.disabled = true;
                resendText.classList.add('hidden');
                resendCooldownEl.classList.remove('hidden');
                
                resendTimer = setInterval(() => {
                    resendCooldown--;
                    resendCooldownTime.textContent = resendCooldown;
                    
                    if (resendCooldown <= 0) {
                        clearInterval(resendTimer);
                        resendTimer = null;
                        resendBtn.disabled = false;
                        resendText.classList.remove('hidden');
                        resendCooldownEl.classList.add('hidden');
                    }
                }, 1000);
            }

            // Step navigation
            function goToStep(step) {
                document.getElementById('step1').classList.toggle('hidden', step !== 1);
                document.getElementById('step2').classList.toggle('hidden', step !== 2);
                document.getElementById('step3').classList.toggle('hidden', step !== 3);
                currentStep = step;
                
                if (step === 1) {
                    stopOtpCountdown();
                    hideMessages();
                }
            }

            // Phone form submission
            document.getElementById('phoneForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                hideMessages();
                
                const phone = document.getElementById('phone').value;
                const sendBtn = document.getElementById('sendOtpBtn');
                const sendText = document.getElementById('sendOtpText');
                const sendLoading = document.getElementById('sendOtpLoading');
                const phoneError = document.getElementById('phoneError');
                
                sendBtn.disabled = true;
                sendText.classList.add('hidden');
                sendLoading.classList.remove('hidden');
                phoneError.classList.add('hidden');
                
                try {
                    const response = await fetch('{{ route("forgot-password.send-otp") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ phone: phone })
                    });
                    
                    const data = await response.json();
                    
                    if (response.ok && data.success) {
                        currentPhone = phone;
                        document.getElementById('otpPhoneNumber').textContent = phone;
                        document.getElementById('otpPhone').value = phone;
                        showSuccess(data.message);
                        goToStep(2);
                        startOtpCountdown();
                        startResendCooldown();
                    } else {
                        if (data.errors && data.errors.phone) {
                            const errorSpan = phoneError.querySelector('span');
                            errorSpan.textContent = Array.isArray(data.errors.phone) ? data.errors.phone[0] : data.errors.phone;
                            phoneError.classList.remove('hidden');
                        } else {
                            showError(data.message || 'Failed to send OTP. Please try again.');
                        }
                    }
                } catch (error) {
                    showError('Failed to send OTP. Please try again.');
                } finally {
                    sendBtn.disabled = false;
                    sendText.classList.remove('hidden');
                    sendLoading.classList.add('hidden');
                }
            });

            // OTP form submission
            document.getElementById('otpForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                hideMessages();
                
                const otp = document.getElementById('otp').value;
                const phone = document.getElementById('otpPhone').value;
                const verifyBtn = document.getElementById('verifyOtpBtn');
                const verifyText = document.getElementById('verifyOtpText');
                const verifyLoading = document.getElementById('verifyOtpLoading');
                const otpError = document.getElementById('otpError');
                
                if (otpCountdown <= 0) {
                    showError('OTP has expired. Please request a new one.');
                    return;
                }
                
                verifyBtn.disabled = true;
                verifyText.classList.add('hidden');
                verifyLoading.classList.remove('hidden');
                otpError.classList.add('hidden');
                
                try {
                    const response = await fetch('{{ route("forgot-password.verify-otp") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ phone: phone, otp: otp })
                    });
                    
                    const data = await response.json();
                    
                    if (response.ok && data.success) {
                        document.getElementById('verificationToken').value = data.verification_token;
                        showSuccess(data.message);
                        stopOtpCountdown();
                        goToStep(3);
                    } else {
                        if (data.errors && data.errors.otp) {
                            const errorSpan = otpError.querySelector('span');
                            errorSpan.textContent = Array.isArray(data.errors.otp) ? data.errors.otp[0] : data.errors.otp;
                            otpError.classList.remove('hidden');
                        } else {
                            showError(data.message || 'Failed to verify OTP. Please try again.');
                        }
                    }
                } catch (error) {
                    showError('Failed to verify OTP. Please try again.');
                } finally {
                    verifyBtn.disabled = false;
                    verifyText.classList.remove('hidden');
                    verifyLoading.classList.add('hidden');
                }
            });

            // Password form submission
            document.getElementById('passwordForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                hideMessages();
                
                const password = document.getElementById('password').value;
                const passwordConfirmation = document.getElementById('password_confirmation').value;
                const verificationToken = document.getElementById('verificationToken').value;
                const resetBtn = document.getElementById('resetPasswordBtn');
                const resetText = document.getElementById('resetPasswordText');
                const resetLoading = document.getElementById('resetPasswordLoading');
                const passwordError = document.getElementById('passwordError');
                const passwordConfirmationError = document.getElementById('passwordConfirmationError');
                
                resetBtn.disabled = true;
                resetText.classList.add('hidden');
                resetLoading.classList.remove('hidden');
                passwordError.classList.add('hidden');
                passwordConfirmationError.classList.add('hidden');
                
                try {
                    const response = await fetch('{{ route("forgot-password.reset") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            verification_token: verificationToken,
                            password: password,
                            password_confirmation: passwordConfirmation
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (response.ok && data.success) {
                        showSuccess(data.message);
                        setTimeout(() => {
                            window.location.href = '{{ route("login") }}';
                        }, 2000);
                    } else {
                        if (data.errors) {
                            if (data.errors.password) {
                                const errorSpan = passwordError.querySelector('span');
                                errorSpan.textContent = Array.isArray(data.errors.password) ? data.errors.password[0] : data.errors.password;
                                passwordError.classList.remove('hidden');
                            }
                            if (data.errors.password_confirmation) {
                                const errorSpan = passwordConfirmationError.querySelector('span');
                                errorSpan.textContent = Array.isArray(data.errors.password_confirmation) ? data.errors.password_confirmation[0] : data.errors.password_confirmation;
                                passwordConfirmationError.classList.remove('hidden');
                            }
                            if (data.message) {
                                showError(data.message);
                            }
                        } else {
                            showError(data.message || 'Failed to reset password. Please try again.');
                        }
                    }
                } catch (error) {
                    showError('Failed to reset password. Please try again.');
                } finally {
                    resetBtn.disabled = false;
                    resetText.classList.remove('hidden');
                    resetLoading.classList.add('hidden');
                }
            });

            // Resend OTP
            document.getElementById('resendOtpBtn').addEventListener('click', async function() {
                if (resendCooldown > 0) return;
                
                hideMessages();
                const phone = document.getElementById('otpPhone').value;
                const resendBtn = document.getElementById('resendOtpBtn');
                const resendText = document.getElementById('resendOtpText');
                const resendLoading = document.getElementById('resendOtpLoading');
                
                resendBtn.disabled = true;
                resendText.classList.add('hidden');
                resendLoading.classList.remove('hidden');
                
                try {
                    const response = await fetch('{{ route("forgot-password.send-otp") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ phone: phone })
                    });
                    
                    const data = await response.json();
                    
                    if (response.ok && data.success) {
                        showSuccess('OTP has been resent to your phone number.');
                        startOtpCountdown();
                        startResendCooldown();
                    } else {
                        showError(data.message || 'Failed to resend OTP. Please try again.');
                    }
                } catch (error) {
                    showError('Failed to resend OTP. Please try again.');
                } finally {
                    resendBtn.disabled = false;
                    resendText.classList.remove('hidden');
                    resendLoading.classList.add('hidden');
                }
            });

            // Change phone number
            document.getElementById('changePhoneBtn').addEventListener('click', function() {
                goToStep(1);
                document.getElementById('phone').value = '';
            });

            // Toggle password visibility
            document.getElementById('togglePassword').addEventListener('click', function() {
                const passwordInput = document.getElementById('password');
                const passwordIcon = document.getElementById('passwordIcon');
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    passwordIcon.classList.remove('ri-eye-line');
                    passwordIcon.classList.add('ri-eye-off-line');
                } else {
                    passwordInput.type = 'password';
                    passwordIcon.classList.remove('ri-eye-off-line');
                    passwordIcon.classList.add('ri-eye-line');
                }
            });

            document.getElementById('togglePasswordConfirmation').addEventListener('click', function() {
                const passwordInput = document.getElementById('password_confirmation');
                const passwordIcon = document.getElementById('passwordConfirmationIcon');
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    passwordIcon.classList.remove('ri-eye-line');
                    passwordIcon.classList.add('ri-eye-off-line');
                } else {
                    passwordInput.type = 'password';
                    passwordIcon.classList.remove('ri-eye-off-line');
                    passwordIcon.classList.add('ri-eye-line');
                }
            });

            // Initialize countdown if on step 2
            if (currentStep === 2) {
                startOtpCountdown();
                startResendCooldown();
            }

            // Cleanup on page unload
            window.addEventListener('beforeunload', function() {
                if (otpCountdownTimer) clearInterval(otpCountdownTimer);
                if (resendTimer) clearInterval(resendTimer);
            });
        })();
    </script>
</body>
</html>

