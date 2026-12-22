<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <Header />
    
    <!-- Mobile Menu Toggle Button -->
    <button
      @click="toggleSidebar"
      class="fixed top-[60px] left-4 z-50 lg:hidden bg-white p-2 rounded-md shadow-lg text-gray-700 hover:text-primary-600 hover:bg-gray-100 transition-colors"
      aria-label="Toggle menu"
    >
      <svg v-if="!sidebarOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
      <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
      </svg>
    </button>
    
    <div class="flex">
      <!-- Sidebar -->
      <StudentSidebar ref="sidebarRef" />
      
      <!-- Main Content -->
      <div class="flex-1 lg:ml-64 w-full">
        <!-- Student Portal Header -->
        <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-6 sm:py-8">
          <Container>
            <div>
              <Heading :level="1" size="xl" weight="bold" color="white" class="mb-2 sm:text-2xl">
                Reset Password
              </Heading>
              <p class="text-sm sm:text-base text-gray-100">Change your account password</p>
            </div>
          </Container>
        </section>

        <!-- Password Reset Form -->
        <section class="py-4 sm:py-8">
          <Container>
            <div class="max-w-2xl mx-auto">
              <div class="bg-white rounded-lg shadow-md p-6 sm:p-8">
                <form @submit.prevent="submitForm">
                  <!-- Current Password -->
                  <div class="mb-6">
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                      Current Password
                    </label>
                    <div class="relative">
                      <input
                        id="current_password"
                        v-model="form.current_password"
                        :type="showCurrentPassword ? 'text' : 'password'"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        :class="{ 'border-red-500': form.errors?.current_password }"
                        placeholder="Enter your current password"
                        required
                      />
                      <button
                        type="button"
                        @click="showCurrentPassword = !showCurrentPassword"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                      >
                        <svg v-if="showCurrentPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.736m0 0L21 21"/>
                        </svg>
                        <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                      </button>
                    </div>
                    <p v-if="form.errors?.current_password" class="mt-1 text-sm text-red-600">
                      {{ Array.isArray(form.errors.current_password) ? form.errors.current_password[0] : form.errors.current_password }}
                    </p>
                  </div>

                  <!-- New Password -->
                  <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                      New Password
                    </label>
                    <div class="relative">
                      <input
                        id="password"
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        :class="{ 'border-red-500': form.errors?.password }"
                        placeholder="Enter your new password"
                        required
                      />
                      <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                      >
                        <svg v-if="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.736m0 0L21 21"/>
                        </svg>
                        <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                      </button>
                    </div>
                    <p v-if="form.errors?.password" class="mt-1 text-sm text-red-600">
                      {{ Array.isArray(form.errors.password) ? form.errors.password[0] : form.errors.password }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                      Password must be at least 8 characters long.
                    </p>
                  </div>

                  <!-- Confirm Password -->
                  <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                      Confirm New Password
                    </label>
                    <div class="relative">
                      <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        :type="showPasswordConfirmation ? 'text' : 'password'"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        :class="{ 'border-red-500': form.errors?.password_confirmation }"
                        placeholder="Confirm your new password"
                        required
                      />
                      <button
                        type="button"
                        @click="showPasswordConfirmation = !showPasswordConfirmation"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                      >
                        <svg v-if="showPasswordConfirmation" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.736m0 0L21 21"/>
                        </svg>
                        <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                      </button>
                    </div>
                    <p v-if="form.errors?.password_confirmation" class="mt-1 text-sm text-red-600">
                      {{ Array.isArray(form.errors.password_confirmation) ? form.errors.password_confirmation[0] : form.errors.password_confirmation }}
                    </p>
                  </div>

                  <!-- Submit Button -->
                  <div class="flex items-center justify-between">
                    <Button
                      type="submit"
                      variant="primary"
                      :disabled="processing"
                      class="px-6 py-2"
                    >
                      <span v-if="processing">Updating...</span>
                      <span v-else>Update Password</span>
                    </Button>
                    <Link
                      href="/student/dashboard"
                      class="text-sm text-gray-600 hover:text-gray-800"
                    >
                      Cancel
                    </Link>
                  </div>
                </form>
              </div>
            </div>
          </Container>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import Container from '../../Components/Container.vue'
import Heading from '../../Components/Heading.vue'
import Button from '../../Components/Button.vue'
import Header from '../../Components/Header.vue'
import StudentSidebar from '../../Components/StudentSidebar.vue'

const sidebarRef = ref(null)
const sidebarOpen = ref(false)
const showCurrentPassword = ref(false)
const showPassword = ref(false)
const showPasswordConfirmation = ref(false)
const processing = ref(false)

const page = usePage()

const form = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
})

const toggleSidebar = () => {
  if (sidebarRef.value) {
    sidebarRef.value.toggleSidebar()
    sidebarOpen.value = !sidebarOpen.value
  }
}

const submitForm = () => {
  processing.value = true
  
  form.put('/student/password/update', {
    preserveScroll: true,
    onSuccess: () => {
      // Clear form fields on success
      form.reset()
      
      // Show toast notification
      if (typeof window !== 'undefined' && window.toast) {
        window.toast.success('Password updated successfully.', 5000)
      }
    },
    onError: () => {
      // Errors are automatically handled by form.errors
    },
    onFinish: () => {
      processing.value = false
    },
  })
}

// Watch for flash success message from server
watch(() => page.props.flash?.success, (newValue) => {
  if (newValue) {
    form.reset()
    
    // Show toast notification
    if (typeof window !== 'undefined' && window.toast) {
      window.toast.success(newValue, 5000)
    }
  }
})
</script>

