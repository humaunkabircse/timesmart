<template>
  <Head>
    <title>Forgot Password</title>
  </Head>

  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-50 flex flex-col">
    <!-- Header -->
    <Header />
    
    <div class="flex-1 flex items-center justify-center px-4 sm:px-6 py-8">
      <div class="w-full max-w-md">
        <!-- Card Container -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
          <!-- Logo Section -->
          <div class="px-4 pt-4 pb-3 text-center border-b border-gray-100">
            <a href="/" class="inline-block">
              <div v-if="siteSettings.logo" class="flex justify-center">
                <img :src="siteSettings.logo" :alt="displaySiteName || 'Logo'" class="h-10 sm:h-12 w-auto object-contain">
              </div>
              <div v-else class="flex flex-col items-center">
                <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-lg flex items-center justify-center mb-1">
                  <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                  </svg>
                </div>
                <h1 v-if="displaySiteName" class="text-base sm:text-lg font-bold text-gray-900">{{ displaySiteName }}</h1>
              </div>
            </a>
          </div>
          
          <!-- Form Section -->
          <div class="p-4 sm:p-5">
            <!-- Back to Login Link -->
            <div class="mb-4">
              <a href="/login" class="text-sm text-primary-600 hover:text-primary-700 font-medium flex items-center">
                <i class="ri-arrow-left-line mr-1"></i>
                Back to Login
              </a>
            </div>

            <!-- Title -->
            <h2 class="text-xl font-bold text-gray-900 mb-1">Forgot Password?</h2>
            <p class="text-sm text-gray-600 mb-4">We'll send you an OTP to reset your password.</p>

            <!-- Error Messages -->
            <div v-if="errorMessage" class="mb-3 p-2 bg-red-50 border-l-4 border-red-500 rounded-lg">
              <p class="text-xs text-red-800">{{ errorMessage }}</p>
            </div>

            <!-- Success Message -->
            <div v-if="successMessage" class="mb-3 p-2 bg-green-50 border-l-4 border-green-500 rounded-lg">
              <p class="text-xs text-green-800">{{ successMessage }}</p>
            </div>

            <!-- Step 1: Phone Number -->
            <div v-if="step === 1" class="space-y-3">
              <form @submit.prevent="sendOtp" class="space-y-3">
                <div>
                  <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="ri-phone-line mr-2 text-primary-600"></i>
                    Phone Number
                  </label>
                  <div class="relative">
                    <input
                      id="phone"
                      v-model="phoneForm.phone"
                      type="text"
                      required
                      maxlength="11"
                      pattern="[0-9]{11}"
                      class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                      placeholder="Enter your 11-digit phone number"
                    />
                  </div>
                  <p v-if="phoneForm.errors?.phone" class="mt-1 text-xs text-red-600 flex items-center">
                    <i class="ri-error-warning-line mr-1"></i>
                    {{ Array.isArray(phoneForm.errors.phone) ? phoneForm.errors.phone[0] : phoneForm.errors.phone }}
                  </p>
                </div>

                <div class="pt-1">
                  <button
                    type="submit"
                    :disabled="phoneForm.processing || sendingOtp"
                    class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-primary-500 hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
                  >
                    <span v-if="!sendingOtp">
                      <i class="ri-send-plane-fill mr-2"></i>
                      Send OTP
                    </span>
                    <span v-else class="flex items-center">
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
            <div v-if="step === 2" class="space-y-3">
              <div class="mb-3">
                <p class="text-sm text-gray-600">
                  We've sent an OTP to <strong>{{ phoneForm.phone }}</strong>
                </p>
                <!-- OTP Countdown Timer -->
                <div class="mt-2 p-2 bg-blue-50 border border-blue-200 rounded-lg">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center">
                      <i class="ri-time-line text-blue-600 mr-2"></i>
                      <span class="text-xs font-medium text-blue-800">OTP expires in:</span>
                    </div>
                    <div class="flex items-center">
                      <span class="text-sm font-bold text-blue-900" :class="{ 'text-red-600': otpCountdown <= 60 }">
                        {{ formatTime(otpCountdown) }}
                      </span>
                    </div>
                  </div>
                </div>
                <button
                  type="button"
                  @click="resendOtp"
                  :disabled="resendingOtp || resendCooldown > 0 || otpCountdown > 0"
                  class="mt-2 text-xs text-primary-600 hover:text-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <span v-if="resendCooldown > 0">Resend OTP in {{ resendCooldown }}s</span>
                  <span v-else-if="resendingOtp">Resending...</span>
                  <span v-else-if="otpCountdown > 0">OTP still valid</span>
                  <span v-else>Resend OTP</span>
                </button>
              </div>

              <form @submit.prevent="verifyOtp" class="space-y-3">
                <div>
                  <label for="otp" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="ri-shield-check-line mr-2 text-primary-600"></i>
                    Enter OTP
                  </label>
                  <div class="relative">
                    <input
                      id="otp"
                      v-model="otpForm.otp"
                      type="text"
                      required
                      maxlength="6"
                      pattern="[0-9]{6}"
                      class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 text-center text-lg tracking-widest"
                      placeholder="000000"
                    />
                  </div>
                  <p v-if="otpForm.errors?.otp" class="mt-1 text-xs text-red-600 flex items-center">
                    <i class="ri-error-warning-line mr-1"></i>
                    {{ Array.isArray(otpForm.errors.otp) ? otpForm.errors.otp[0] : otpForm.errors.otp }}
                  </p>
                </div>

                <div class="pt-1">
                  <button
                    type="submit"
                    :disabled="otpForm.processing || verifyingOtp || otpCountdown <= 0"
                    class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-primary-500 hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
                  >
                    <span v-if="!verifyingOtp">
                      <i class="ri-check-line mr-2"></i>
                      Verify OTP
                    </span>
                    <span v-else class="flex items-center">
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
                    @click="goBackToStep1"
                    class="text-xs text-gray-600 hover:text-gray-800"
                  >
                    Change phone number
                  </button>
                </div>
              </form>
            </div>

            <!-- Step 3: Reset Password -->
            <div v-if="step === 3" class="space-y-3">
              <form @submit.prevent="resetPassword" class="space-y-3">
                <div>
                  <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="ri-lock-line mr-2 text-primary-600"></i>
                    New Password
                  </label>
                  <div class="relative">
                    <input
                      id="password"
                      v-model="passwordForm.password"
                      :type="showPassword ? 'text' : 'password'"
                      required
                      class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                      placeholder="Enter your new password"
                    />
                    <button
                      type="button"
                      @click="showPassword = !showPassword"
                      class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                    >
                      <i :class="showPassword ? 'ri-eye-off-line' : 'ri-eye-line'"></i>
                    </button>
                  </div>
                  <p v-if="passwordForm.errors?.password" class="mt-1 text-xs text-red-600 flex items-center">
                    <i class="ri-error-warning-line mr-1"></i>
                    {{ Array.isArray(passwordForm.errors.password) ? passwordForm.errors.password[0] : passwordForm.errors.password }}
                  </p>
                </div>

                <div>
                  <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="ri-lock-password-line mr-2 text-primary-600"></i>
                    Confirm Password
                  </label>
                  <div class="relative">
                    <input
                      id="password_confirmation"
                      v-model="passwordForm.password_confirmation"
                      :type="showPasswordConfirmation ? 'text' : 'password'"
                      required
                      class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                      placeholder="Confirm your new password"
                    />
                    <button
                      type="button"
                      @click="showPasswordConfirmation = !showPasswordConfirmation"
                      class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                    >
                      <i :class="showPasswordConfirmation ? 'ri-eye-off-line' : 'ri-eye-line'"></i>
                    </button>
                  </div>
                  <p v-if="passwordForm.errors?.password_confirmation" class="mt-1 text-xs text-red-600 flex items-center">
                    <i class="ri-error-warning-line mr-1"></i>
                    {{ Array.isArray(passwordForm.errors.password_confirmation) ? passwordForm.errors.password_confirmation[0] : passwordForm.errors.password_confirmation }}
                  </p>
                </div>

                <div class="pt-1">
                  <button
                    type="submit"
                    :disabled="passwordForm.processing || resettingPassword"
                    class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-primary-500 hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
                  >
                    <span v-if="!resettingPassword">
                      <i class="ri-lock-unlock-line mr-2"></i>
                      Reset Password
                    </span>
                    <span v-else class="flex items-center">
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
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Head, router, useForm, usePage } from '@inertiajs/vue3'
import Header from '../../Components/Header.vue'
import axios from 'axios'

const page = usePage()
const siteSettings = ref({
  logo: page.props.logo || '',
  site_name: page.props.siteName || ''
})
const displaySiteName = computed(() =>
  page.props.brandName || siteSettings.value.site_name || page.props.siteName || ''
)

// Use configured axios instance if available
const apiClient = window.axios || axios

// Fetch site settings for logo
onMounted(async () => {
  try {
    const settingsResponse = await apiClient.get('/api/site-settings')
    const settings = settingsResponse.data || {}
    siteSettings.value = {
      logo: settings.logo || siteSettings.value.logo || page.props.logo || '',
      site_name: settings.site_name || siteSettings.value.site_name || page.props.siteName || ''
    }
  } catch (error) {
    console.error('Error fetching site settings:', error)
  }
})

const step = ref(1) // 1: Phone, 2: OTP, 3: Password
const errorMessage = ref('')
const successMessage = ref('')
const sendingOtp = ref(false)
const verifyingOtp = ref(false)
const resettingPassword = ref(false)
const resendingOtp = ref(false)
const showPassword = ref(false)
const showPasswordConfirmation = ref(false)
const verificationToken = ref('')
const resendCooldown = ref(0)
const otpCountdown = ref(0) // OTP expiration countdown in seconds (5 minutes = 300 seconds)
let resendTimer = null
let otpCountdownTimer = null

const phoneForm = useForm({
  phone: ''
})

const otpForm = useForm({
  phone: '',
  otp: ''
})

const passwordForm = useForm({
  verification_token: '',
  password: '',
  password_confirmation: ''
})

const sendOtp = async () => {
  errorMessage.value = ''
  successMessage.value = ''
  sendingOtp.value = true

  try {
    const response = await apiClient.post('/forgot-password/send-otp', {
      phone: phoneForm.phone
    })

    if (response.data.success) {
      successMessage.value = response.data.message
      otpForm.phone = phoneForm.phone
      step.value = 2
      startResendCooldown()
      startOtpCountdown()
    }
  } catch (error) {
    if (error.response?.data?.errors) {
      phoneForm.errors = error.response.data.errors
    } else if (error.response?.data?.message) {
      errorMessage.value = error.response.data.message
    } else {
      errorMessage.value = 'Failed to send OTP. Please try again.'
    }
  } finally {
    sendingOtp.value = false
  }
}

const verifyOtp = async () => {
  errorMessage.value = ''
  successMessage.value = ''
  verifyingOtp.value = true

  try {
    const response = await apiClient.post('/forgot-password/verify-otp', {
      phone: otpForm.phone,
      otp: otpForm.otp
    })

    if (response.data.success) {
      successMessage.value = response.data.message
      verificationToken.value = response.data.verification_token
      passwordForm.verification_token = verificationToken.value
      step.value = 3
      stopOtpCountdown()
    }
  } catch (error) {
    if (error.response?.data?.errors) {
      otpForm.errors = error.response.data.errors
    } else if (error.response?.data?.message) {
      errorMessage.value = error.response.data.message
    } else {
      errorMessage.value = 'Failed to verify OTP. Please try again.'
    }
  } finally {
    verifyingOtp.value = false
  }
}

const resetPassword = async () => {
  errorMessage.value = ''
  successMessage.value = ''
  resettingPassword.value = true

  try {
    const response = await apiClient.post('/forgot-password/reset', {
      verification_token: passwordForm.verification_token,
      password: passwordForm.password,
      password_confirmation: passwordForm.password_confirmation
    })

    if (response.data.success) {
      successMessage.value = response.data.message
      // Redirect to login after 2 seconds
      setTimeout(() => {
        router.visit('/login', {
          preserveState: false,
          preserveScroll: false
        })
      }, 2000)
    }
  } catch (error) {
    if (error.response?.data?.errors) {
      passwordForm.errors = error.response.data.errors
    } else if (error.response?.data?.message) {
      errorMessage.value = error.response.data.message
    } else {
      errorMessage.value = 'Failed to reset password. Please try again.'
    }
  } finally {
    resettingPassword.value = false
  }
}

const resendOtp = async () => {
  if (resendCooldown.value > 0) return
  
  errorMessage.value = ''
  successMessage.value = ''
  resendingOtp.value = true

  try {
    const response = await apiClient.post('/forgot-password/send-otp', {
      phone: otpForm.phone
    })

    if (response.data.success) {
      successMessage.value = 'OTP has been resent to your phone number.'
      startResendCooldown()
      startOtpCountdown()
    }
  } catch (error) {
    if (error.response?.data?.message) {
      errorMessage.value = error.response.data.message
    } else {
      errorMessage.value = 'Failed to resend OTP. Please try again.'
    }
  } finally {
    resendingOtp.value = false
  }
}

const goBackToStep1 = () => {
  step.value = 1
  otpForm.reset()
  errorMessage.value = ''
  successMessage.value = ''
  stopOtpCountdown()
}

const formatTime = (seconds) => {
  const mins = Math.floor(seconds / 60)
  const secs = seconds % 60
  return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`
}

const startOtpCountdown = () => {
  otpCountdown.value = 300 // 5 minutes = 300 seconds
  if (otpCountdownTimer) {
    clearInterval(otpCountdownTimer)
  }
  otpCountdownTimer = setInterval(() => {
    otpCountdown.value--
    if (otpCountdown.value <= 0) {
      clearInterval(otpCountdownTimer)
      otpCountdownTimer = null
      errorMessage.value = 'OTP has expired. Please request a new one.'
      // Optionally auto-redirect back to step 1 after showing error
      setTimeout(() => {
        if (step.value === 2) {
          goBackToStep1()
        }
      }, 3000)
    }
  }, 1000)
}

const stopOtpCountdown = () => {
  if (otpCountdownTimer) {
    clearInterval(otpCountdownTimer)
    otpCountdownTimer = null
  }
  otpCountdown.value = 0
}

const startResendCooldown = () => {
  resendCooldown.value = 60 // 60 seconds cooldown
  if (resendTimer) {
    clearInterval(resendTimer)
  }
  resendTimer = setInterval(() => {
    resendCooldown.value--
    if (resendCooldown.value <= 0) {
      clearInterval(resendTimer)
      resendTimer = null
    }
  }, 1000)
}

onUnmounted(() => {
  if (resendTimer) {
    clearInterval(resendTimer)
  }
  stopOtpCountdown()
})
</script>

