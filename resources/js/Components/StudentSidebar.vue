<template>
  <!-- Mobile Overlay -->
  <div
    v-if="isOpen"
    class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
    @click="closeSidebar"
  ></div>
  
  <!-- Sidebar -->
  <div
    :class="[
      'fixed left-0 w-64 bg-white shadow-lg z-50 top-[60px] h-[calc(100vh-60px)] lg:top-[120px] lg:h-[calc(100vh-120px)] transition-transform duration-300 ease-in-out',
      isOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
    ]"
  >
    <div class="flex flex-col h-full">
      <!-- Logo/Brand -->
      <div class="p-6 border-b border-gray-200">
        <Link :href="route('student.dashboard')" class="flex items-center">
          <h2 class="text-xl font-bold text-primary-600">Student Portal</h2>
        </Link>
      </div>

      <!-- Navigation Menu -->
      <nav class="flex-1 overflow-y-auto p-4">
        <ul class="space-y-2">
          <li>
            <Link
              :href="route('student.dashboard')"
              @click="closeSidebar"
              :class="[
                'flex items-center px-4 py-3 rounded-lg transition-colors',
                isActive('student.dashboard') 
                  ? 'bg-primary-600 text-white' 
                  : 'text-gray-700 hover:bg-gray-100'
              ]"
            >
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
              </svg>
              Dashboard
            </Link>
          </li>
          <li v-if="studentNav.has_classes">
            <Link
              :href="route('student.courses.index')"
              @click="closeSidebar"
              :class="[
                'flex items-center px-4 py-3 rounded-lg transition-colors',
                isActive('student.courses') 
                  ? 'bg-primary-600 text-white' 
                  : 'text-gray-700 hover:bg-gray-100'
              ]"
            >
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
              </svg>
              Classes
            </Link>
          </li>
          <li v-if="studentNav.has_handnotes">
            <Link
              :href="route('student.handnotes.index')"
              @click="closeSidebar"
              :class="[
                'flex items-center px-4 py-3 rounded-lg transition-colors',
                isActive('student.handnotes') 
                  ? 'bg-primary-600 text-white' 
                  : 'text-gray-700 hover:bg-gray-100'
              ]"
            >
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Handnotes
            </Link>
          </li>
          <li v-if="studentNav.has_video_lectures">
            <Link
              :href="route('student.video-lectures.index')"
              @click="closeSidebar"
              :class="[
                'flex items-center px-4 py-3 rounded-lg transition-colors',
                isActive('student.video-lectures')
                  ? 'bg-primary-600 text-white'
                  : 'text-gray-700 hover:bg-gray-100'
              ]"
            >
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
              </svg>
              Video Lectures
            </Link>
          </li>
          <li>
            <Link
              :href="route('student.billing')"
              @click="closeSidebar"
              :class="[
                'flex items-center px-4 py-3 rounded-lg transition-colors',
                isActive('student.billing') 
                  ? 'bg-primary-600 text-white' 
                  : 'text-gray-700 hover:bg-gray-100'
              ]"
            >
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Billing
            </Link>
          </li>
          <li>
            <Link
              :href="route('student.password.index')"
              @click="closeSidebar"
              :class="[
                'flex items-center px-4 py-3 rounded-lg transition-colors',
                isActive('student.password') 
                  ? 'bg-primary-600 text-white' 
                  : 'text-gray-700 hover:bg-gray-100'
              ]"
            >
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
              </svg>
              Reset Password
            </Link>
          </li>
        </ul>
      </nav>
    </div>
  </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed, ref, onMounted, onUnmounted } from 'vue'

const page = usePage()
const isOpen = ref(false)

const studentNav = computed(() => ({
  has_classes: false,
  has_handnotes: false,
  has_video_lectures: false,
  ...(page.props.studentNav || {}),
}))

// Use global route function from Ziggy (@routes directive makes it available)
const route = (name, params = {}, query = {}) => {
  if (typeof window !== 'undefined' && window.route) {
    return window.route(name, params, query)
  }
  // Fallback: construct URL manually if Ziggy not available
  const routes = {
    'student.dashboard': '/student/dashboard',
    'student.courses.index': '/student/courses',
    'student.handnotes.index': '/student/handnotes',
    'student.video-lectures.index': '/student/video-lectures',
    'student.billing': '/student/billing',
    'student.password.index': '/student/password/reset',
  }
  return routes[name] || '#'
}

const openSidebar = () => {
  isOpen.value = true
  document.body.style.overflow = 'hidden'
}

const closeSidebar = () => {
  isOpen.value = false
  document.body.style.overflow = ''
}

// Expose methods to parent
defineExpose({
  openSidebar,
  closeSidebar,
  toggleSidebar: () => {
    if (isOpen.value) {
      closeSidebar()
    } else {
      openSidebar()
    }
  }
})

// Close sidebar when resizing to desktop
const handleResize = () => {
  if (window.innerWidth >= 1024) {
    isOpen.value = false
    document.body.style.overflow = ''
  }
}

onMounted(() => {
  window.addEventListener('resize', handleResize)
})

onUnmounted(() => {
  window.removeEventListener('resize', handleResize)
  document.body.style.overflow = ''
})

const isActive = (routeName) => {
  const currentRoute = page.url
  if (routeName === 'student.dashboard') {
    return currentRoute === '/student/dashboard'
  } else if (routeName === 'student.courses') {
    return currentRoute.startsWith('/student/courses')
  } else if (routeName === 'student.handnotes') {
    return currentRoute.startsWith('/student/handnotes')
  } else if (routeName === 'student.video-lectures') {
    return currentRoute.startsWith('/student/video-lectures')
  } else if (routeName === 'student.billing') {
    return currentRoute.startsWith('/student/billing')
  } else if (routeName === 'student.password') {
    return currentRoute.startsWith('/student/password')
  }
  return false
}
</script>

