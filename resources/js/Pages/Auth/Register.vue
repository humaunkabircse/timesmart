<template>
  <Head>
    <title>Register</title>
  </Head>

  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-50">
    <!-- Header -->
    <Header />
    
    <div class="flex items-center justify-center py-6 sm:py-8 lg:py-12 px-4 sm:px-6 lg:px-8">
      <div class="w-full max-w-2xl">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100">
          <!-- Logo Section -->
          <div class="px-6 sm:px-8 pt-8 sm:pt-10 pb-6 sm:pb-8 text-center border-b border-gray-100">
            <a href="/" class="inline-block">
              <div v-if="siteSettings.logo" class="flex justify-center">
                <img :src="siteSettings.logo" :alt="displaySiteName || 'Logo'" class="h-12 sm:h-16 w-auto object-contain">
              </div>
              <div v-else class="flex flex-col items-center">
                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-lg flex items-center justify-center mb-2">
                  <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                  </svg>
                </div>
                <h1 v-if="displaySiteName" class="text-lg sm:text-xl font-bold text-gray-900">{{ displaySiteName }}</h1>
              </div>
            </a>
          </div>
          
          <div class="p-6 sm:p-8 lg:p-10">
            <!-- Header -->
            <div class="text-center mb-6 sm:mb-8">
              <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Create Your Account</h2>
              <p class="text-sm sm:text-base text-gray-600">Provide your details to get started!</p>
            </div>

            <!-- Info Alert -->
            <div v-if="hasReturn" class="mb-4 sm:mb-6 p-3 sm:p-4 bg-blue-50 border-l-4 border-blue-500 rounded-lg">
              <div class="flex items-start">
                <i class="ri-information-line text-blue-600 mr-2 mt-0.5 flex-shrink-0"></i>
                <p class="text-xs sm:text-sm text-blue-800">
                  <strong>Continue Your Purchase:</strong> Create an account to proceed with checkout.
                </p>
              </div>
            </div>

            <!-- Error Messages -->
            <div v-if="Object.keys($page.props.errors || {}).length > 0" class="mb-4 sm:mb-6 p-3 sm:p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
              <p class="font-semibold text-red-800 mb-2 flex items-center text-sm sm:text-base">
                <i class="ri-error-warning-line mr-2"></i>
                Please fix the following errors:
              </p>
              <ul class="list-disc list-inside text-xs sm:text-sm text-red-800 space-y-1">
                <li v-for="(error, key) in $page.props.errors" :key="key">{{ error }}</li>
              </ul>
            </div>

            <form @submit.prevent="submit" class="space-y-4 sm:space-y-5">
              <!-- Full Name -->
              <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                  <i class="ri-user-line mr-2 text-primary-600"></i>
                  Full Name <span class="text-red-600">*</span>
                </label>
                <input
                  id="name"
                  v-model="form.name"
                  type="text"
                  required
                  class="w-full px-4 py-3 sm:py-3.5 text-base border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                  placeholder="Enter your full name"
                />
                <p v-if="$page.props.errors?.name" class="mt-1.5 text-xs sm:text-sm text-red-600 flex items-center">
                  <i class="ri-error-warning-line mr-1"></i>
                  {{ $page.props.errors.name }}
                </p>
              </div>

              <!-- Phone and Email Row -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                <!-- Phone Number -->
                <div>
                  <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="ri-phone-line mr-2 text-primary-600"></i>
                    Phone Number <span class="text-red-600">*</span>
                  </label>
                  <input
                    id="phone"
                    v-model="form.phone"
                    type="tel"
                    required
                    class="w-full px-4 py-3 sm:py-3.5 text-base border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                    placeholder="01XXXXXXXXX"
                  />
                  <p v-if="$page.props.errors?.phone" class="mt-1.5 text-xs sm:text-sm text-red-600 flex items-center">
                    <i class="ri-error-warning-line mr-1"></i>
                    {{ $page.props.errors.phone }}
                  </p>
                </div>

                <!-- Email Address -->
                <div>
                  <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="ri-mail-line mr-2 text-primary-600"></i>
                    Email Address <span class="text-gray-500 text-xs font-normal">(Optional)</span>
                  </label>
                  <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    class="w-full px-4 py-3 sm:py-3.5 text-base border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                    placeholder="your.email@example.com"
                  />
                  <p v-if="$page.props.errors?.email" class="mt-1.5 text-xs sm:text-sm text-red-600 flex items-center">
                    <i class="ri-error-warning-line mr-1"></i>
                    {{ $page.props.errors.email }}
                  </p>
                </div>
              </div>

              <!-- Address Field -->
              <div>
                <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                  <i class="ri-map-pin-line mr-2 text-primary-600"></i>
                  Address <span class="text-red-600">*</span>
                </label>
                <textarea
                  id="address"
                  v-model="form.address"
                  rows="3"
                  required
                  class="w-full px-4 py-3 sm:py-3.5 text-base border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 resize-none"
                  placeholder="Enter your full address"
                ></textarea>
                <p v-if="$page.props.errors?.address" class="mt-1.5 text-xs sm:text-sm text-red-600 flex items-center">
                  <i class="ri-error-warning-line mr-1"></i>
                  {{ $page.props.errors.address }}
                </p>
              </div>

              <!-- Submit Button -->
              <div class="pt-2">
                <button
                  type="submit"
                  :disabled="form.processing"
                  class="w-full flex justify-center items-center py-3.5 sm:py-4 px-4 border border-transparent rounded-xl shadow-lg text-base sm:text-lg font-semibold text-white bg-primary-500 hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98]"
                >
                  <i class="ri-user-add-line mr-2 text-lg sm:text-xl"></i>
                  <span v-if="!form.processing" class="font-bold">Submit Information</span>
                  <span v-else class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Submitting...
                  </span>
                </button>
              </div>

              <!-- Divider -->
              <div class="relative my-6 sm:my-8">
                <div class="absolute inset-0 flex items-center">
                  <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                  <span class="px-4 bg-white text-gray-500">Already have an account?</span>
                </div>
              </div>

              <!-- Sign In Link -->
              <div>
                <button
                  type="button"
                  @click="navigateToLogin"
                  class="w-full flex justify-center items-center py-3.5 sm:py-4 px-4 border-2 border-primary-600 rounded-xl text-base sm:text-lg font-semibold text-primary-600 hover:bg-primary-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98]"
                >
                  <i class="ri-login-circle-line mr-2 text-lg sm:text-xl"></i>
                  <span class="font-bold">Sign In to Your Account</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Head, Link, useForm, router, usePage } from '@inertiajs/vue3'
import Header from '../../Components/Header.vue'
import axios from 'axios'

const props = defineProps({
  hasReturn: {
    type: Boolean,
    default: false
  }
})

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

const form = useForm({
  name: '',
  phone: '',
  email: '',
  address: '',
  redirect: new URLSearchParams(window.location.search).get('redirect') || null,
  return: new URLSearchParams(window.location.search).get('return') || null,
  enroll: new URLSearchParams(window.location.search).get('enroll') || null
})


const submit = () => {
  form.post('/register', {
    preserveScroll: true,
    preserveState: false,
    onSuccess: () => {
      // Inertia will handle the redirect automatically
    }
  })
}

const navigateToLogin = () => {
  const params = new URLSearchParams(window.location.search)
  let url = '/login'
  const queryParams = []
  if (params.has('return')) queryParams.push(`return=${encodeURIComponent(params.get('return'))}`)
  if (params.has('redirect')) queryParams.push(`redirect=${encodeURIComponent(params.get('redirect'))}`)
  
  if (queryParams.length > 0) {
    url += '?' + queryParams.join('&')
  }
  
  router.visit(url, {
    preserveState: false,
    preserveScroll: false
  })
}
</script>

