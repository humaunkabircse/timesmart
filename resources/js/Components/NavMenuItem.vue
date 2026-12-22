<template>
  <div 
    v-if="item.children && item.children.length > 0"
    :class="['relative group', mobile ? 'w-full' : '']"
    @mouseenter="!mobile && handleMouseEnter()"
    @mouseleave="!mobile && handleMouseLeave()"
  >
    <!-- Parent item with children -->
    <div v-if="mobile" class="w-full">
      <button 
        @click.stop="toggleSubmenu"
        type="button"
        :class="[
          topLevelButtonClasses,
          'w-full text-left justify-between',
          isActive ? activeButtonClasses : inactiveButtonClasses
        ]"
      >
        {{ item.title }}
        <svg 
          :class="['w-4 h-4 transition-transform', isOpen ? 'rotate-180' : '']"
          fill="none" 
          stroke="currentColor" 
          viewBox="0 0 24 24"
        >
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>
      <div 
        v-show="isOpen"
        :class="['ml-4 mt-2 space-y-2 border-l-2 border-gray-200 pl-4']"
      >
        <NavMenuItem 
          v-for="child in item.children" 
          :key="child.id" 
          :item="child" 
          :level="level + 1"
          :mobile="true"
          @click="$emit('click')"
        />
      </div>
    </div>
    <div v-else class="relative">
      <!-- Desktop: Top level menu item -->
      <Link 
        v-if="level === 0"
        :href="item.url || '#'" 
        :class="[
          topLevelButtonClasses,
          'text-xs lg:text-sm',
          isActive ? activeButtonClasses : inactiveButtonClasses
        ]"
      >
        {{ item.title }}
        <svg v-if="item.children && item.children.length > 0" class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
      </Link>
      <!-- Desktop: Dropdown item -->
      <Link 
        v-else
        :href="item.url || '#'" 
        :class="[
          'flex items-center justify-between px-4 py-2 text-sm transition-colors',
          isExactActive
            ? 'bg-primary-50 text-primary-500 font-medium'
            : 'text-gray-700 hover:bg-gray-100 hover:text-primary-500'
        ]"
      >
        <span>{{ item.title }}</span>
        <svg v-if="item.children && item.children.length > 0" class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </Link>
      <!-- Nested dropdown (for desktop) -->
      <div 
        v-show="hovered && item.children && item.children.length > 0"
        @mouseenter="handleMouseEnter()"
        @mouseleave="handleMouseLeave()"
        :class="[
          'absolute w-56 bg-white rounded-md shadow-lg py-2 z-50 border border-gray-200 dropdown-menu',
          level === 0 ? 'left-0 top-full' : 'left-full top-0 ml-1'
        ]"
        style="min-width: 14rem;"
      >
        <NavMenuItem 
          v-for="child in item.children" 
          :key="child.id" 
          :item="child" 
          :level="level + 1"
          :mobile="false"
        />
      </div>
    </div>
  </div>
  <!-- Simple link item -->
  <Link 
    v-else
    :href="item.url || '#'" 
    :class="[
      mobile || level === 0
        ? [
            topLevelButtonClasses,
            mobile ? 'w-full text-sm' : 'text-xs lg:text-sm',
            isActive ? activeButtonClasses : inactiveButtonClasses
          ]
        : [
            'block px-4 py-2 text-sm transition-colors',
            isExactActive
              ? 'bg-primary-50 text-primary-500 font-medium'
              : 'text-gray-700 hover:bg-gray-100 hover:text-primary-500',
            level > 1 ? 'pl-6' : ''
          ]
    ]"
    @click="$emit('click')"
  >
    {{ item.title }}
  </Link>
</template>

<script setup>
import { ref, computed, onUnmounted } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const props = defineProps({
  item: {
    type: Object,
    required: true
  },
  level: {
    type: Number,
    default: 1
  },
  mobile: {
    type: Boolean,
    default: false
  }
})

defineEmits(['click'])

const page = usePage()
const hovered = ref(false)
const isOpen = ref(false)
let hoverTimeout = null
let leaveTimeout = null

const topLevelButtonClasses = 'inline-flex items-center font-medium rounded-lg transition-all duration-200 px-3 py-1.5 border-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2'
const inactiveButtonClasses = 'border-primary-500 bg-primary-500 text-white hover:bg-primary-600 hover:border-primary-600'
const activeButtonClasses = 'border-primary-500 bg-white text-primary-500 shadow-sm'

const normalizePath = (url) => {
  if (!url || url === '#') return ''

  try {
    const parsed = new URL(url, typeof window !== 'undefined' ? window.location.origin : 'http://localhost')
    let path = parsed.pathname || '/'
    if (path.length > 1) {
      path = path.replace(/\/+$/, '')
    }
    return path.toLowerCase()
  } catch {
    let path = url.split('?')[0].split('#')[0]
    if (!path.startsWith('/')) path = `/${path}`
    if (path.length > 1) path = path.replace(/\/+$/, '')
    return path.toLowerCase()
  }
}

const currentPath = computed(() => normalizePath(page.url))

const matchesPath = (url) => {
  const itemPath = normalizePath(url)
  if (!itemPath) return false

  if (itemPath === '/') {
    return currentPath.value === '/'
  }

  return currentPath.value === itemPath || currentPath.value.startsWith(`${itemPath}/`)
}

const itemOrDescendantMatches = (menuItem) => {
  if (matchesPath(menuItem.url)) return true
  if (!menuItem.children?.length) return false
  return menuItem.children.some((child) => itemOrDescendantMatches(child))
}

const isExactActive = computed(() => matchesPath(props.item.url))
const isActive = computed(() => itemOrDescendantMatches(props.item))

const handleMouseEnter = () => {
  if (leaveTimeout) {
    clearTimeout(leaveTimeout)
    leaveTimeout = null
  }
  if (hoverTimeout) {
    clearTimeout(hoverTimeout)
  }
  hovered.value = true
}

const handleMouseLeave = () => {
  if (leaveTimeout) {
    clearTimeout(leaveTimeout)
  }
  leaveTimeout = setTimeout(() => {
    hovered.value = false
  }, 150)
}

const toggleSubmenu = () => {
  isOpen.value = !isOpen.value
}

onUnmounted(() => {
  if (hoverTimeout) clearTimeout(hoverTimeout)
  if (leaveTimeout) clearTimeout(leaveTimeout)
})
</script>

<style scoped>
/* Create an invisible hover bridge between menu item and dropdown for level 0 */
.relative.group:not(.w-full)::before {
  content: '';
  position: absolute;
  top: 100%;
  left: -10px;
  right: -10px;
  height: 10px;
  background: transparent;
  z-index: 49;
}

/* Adjust dropdown positioning to eliminate gap */
.relative.group:not(.w-full) .dropdown-menu {
  margin-top: -2px;
  padding-top: 8px;
}

/* Ensure smooth transition */
.relative.group:not(.w-full) .dropdown-menu {
  animation: fadeInDown 0.2s ease-out;
}

@keyframes fadeInDown {
  from {
    opacity: 0;
    transform: translateY(-5px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
