<template>
  <Head>
    <title>Login</title>
  </Head>

  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-50 flex flex-col">
    <!-- Header -->
    <Header />
    
    <div class="flex-1 flex items-center justify-center px-4 sm:px-6">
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
            <!-- Info Alert -->
            <div v-if="hasReturn" class="mb-3 p-2 bg-blue-50 border-l-4 border-blue-500 rounded-lg">
              <div class="flex items-start">
                <i class="ri-information-line text-blue-600 mr-2 mt-0.5 flex-shrink-0"></i>
                <p class="text-xs text-blue-800">Please sign in to continue with your purchase.</p>
              </div>
            </div>

            <!-- Success Message -->
            <div v-if="$page.props.flash?.success" class="mb-3 p-2 bg-green-50 border-l-4 border-green-500 rounded-lg">
              <p class="text-xs text-green-800">{{ $page.props.flash.success }}</p>
            </div>

            <!-- Error Messages -->
            <div v-if="Object.keys($page.props.errors || {}).length > 0" class="mb-3 p-2 bg-red-50 border-l-4 border-red-500 rounded-lg">
              <ul class="list-disc list-inside text-xs text-red-800 space-y-1">
                <li v-for="(error, key) in $page.props.errors" :key="key">{{ error }}</li>
              </ul>
            </div>

            <form @submit.prevent="submit" class="space-y-3">
              <!-- Email/Phone Input -->
              <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">
                  <i class="ri-mail-line mr-2 text-primary-600"></i>
                  Email or Phone Number
                </label>
                <div class="relative">
                  <input
                    id="email"
                    v-model="form.email"
                    type="text"
                    required
                    class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                    placeholder="Enter your email or phone"
                  />
                </div>
                <p v-if="$page.props.errors?.email" class="mt-1 text-xs text-red-600 flex items-center">
                  <i class="ri-error-warning-line mr-1"></i>
                  {{ $page.props.errors.email }}
                </p>
              </div>

              <!-- Password Input -->
              <div>
                <div class="flex items-center justify-between mb-1">
                  <label for="password" class="block text-sm font-semibold text-gray-700">
                    <i class="ri-lock-line mr-2 text-primary-600"></i>
                    Password
                  </label>
                  <a href="/forgot-password" class="text-xs text-primary-600 hover:text-primary-700 font-medium">
                    Forgot?
                  </a>
                </div>
                <div class="relative">
                  <input
                    id="password"
                    v-model="form.password"
                    type="password"
                    required
                    class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                    placeholder="Enter your password"
                  />
                </div>
                <p v-if="$page.props.errors?.password" class="mt-1 text-xs text-red-600 flex items-center">
                  <i class="ri-error-warning-line mr-1"></i>
                  {{ $page.props.errors.password }}
                </p>
              </div>

              <!-- Remember Me -->
              <div class="flex items-center">
                <input
                  id="remember"
                  v-model="form.remember"
                  type="checkbox"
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
                  :disabled="form.processing"
                  class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-primary-500 hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
                >
                  <i class="ri-login-circle-fill mr-2"></i>
                  <span v-if="!form.processing">Sign In</span>
                  <span v-else class="flex items-center">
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
                  <span class="px-3 bg-white text-gray-500">New to {{ displaySiteName }}?</span>
                </div>
              </div>

              <!-- Sign Up Link -->
              <div>
                <button
                  type="button"
                  @click="navigateToRegister"
                  class="w-full flex justify-center items-center py-2.5 px-4 border-2 border-primary-600 rounded-lg text-sm font-semibold text-primary-600 hover:bg-primary-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200"
                >
                  <i class="ri-user-add-line mr-2"></i>
                  Create New Account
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
import { Head, router, useForm, usePage } from '@inertiajs/vue3'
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

const urlParams = new URLSearchParams(window.location.search)
const form = useForm({
  email: '',
  password: '',
  remember: false,
  redirect: urlParams.get('redirect') || urlParams.get('return') || null
})

const submit = () => {
  form.post('/login', {
    preserveScroll: true,
    preserveState: false,
    onSuccess: () => {
      // Inertia will handle the redirect automatically
    }
  })
}

const navigateToRegister = () => {
  const params = new URLSearchParams(window.location.search)
  let url = '/register'
  const queryParams = []
  if (params.has('return')) queryParams.push(`return=${encodeURIComponent(params.get('return'))}`)
  if (params.has('redirect')) queryParams.push(`redirect=${encodeURIComponent(params.get('redirect'))}`)
  if (params.has('enroll')) queryParams.push(`enroll=${encodeURIComponent(params.get('enroll'))}`)
  
  if (queryParams.length > 0) {
    url += '?' + queryParams.join('&')
  }
  
  router.visit(url, {
    preserveState: false,
    preserveScroll: false
  })
}
</script>

