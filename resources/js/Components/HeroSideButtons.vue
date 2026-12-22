<template>
  <div
    ref="containerRef"
    :class="standalone
      ? 'fixed inset-x-0 top-24 sm:top-28 bottom-auto h-[min(50vh,420px)] z-40 pointer-events-none'
      : 'absolute inset-0 z-40 pointer-events-none'"
  >
    <!-- Left rail -->
    <div
      v-if="leftButtons.length"
      :class="[
        'absolute left-0 top-0 pointer-events-auto flex flex-col justify-center items-start',
        standalone ? 'bottom-0' : 'bottom-[calc(50%-1.5rem)]',
      ]"
    >
      <div class="flex items-center">
        <Transition
          enter-active-class="transition-all duration-200 ease-out"
          enter-from-class="opacity-0 -translate-x-2"
          enter-to-class="opacity-100 translate-x-0"
          leave-active-class="transition-all duration-150 ease-in"
          leave-from-class="opacity-100 translate-x-0"
          leave-to-class="opacity-0 -translate-x-2"
        >
          <div v-show="leftExpanded" class="flex flex-col gap-3 items-start">
            <div
              v-for="(button, index) in leftButtons"
              :key="`left-${index}`"
              :ref="(el) => setButtonRef(getButtonKey('left', index), el)"
              class="relative"
            >
              <HeroSideButtonItem
                :button="button"
                :is-open="openButtonKey === getButtonKey('left', index)"
                side="left"
                @open="openDropdown('left', index)"
                @close="scheduleCloseDropdown"
                @toggle="toggleDropdown('left', index)"
              />
            </div>
          </div>
        </Transition>

        <button
          type="button"
          class="flex items-center justify-center w-6 h-12 bg-white/90 hover:bg-white text-gray-700 shadow-md border border-gray-200 border-l-0 rounded-r-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-primary-300"
          :class="leftExpanded ? 'ml-0' : ''"
          :aria-expanded="leftExpanded"
          :aria-label="leftExpanded ? 'Hide left buttons' : 'Show left buttons'"
          @click="toggleSide('left')"
        >
          <svg
            class="w-4 h-4 transition-transform duration-200"
            :class="leftExpanded ? 'rotate-0' : 'rotate-180'"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Right rail -->
    <div
      v-if="rightButtons.length"
      :class="[
        'absolute right-0 top-0 pointer-events-auto flex flex-col justify-center items-end',
        standalone ? 'bottom-0' : 'bottom-[calc(50%-1.5rem)]',
      ]"
    >
      <div class="flex items-center flex-row-reverse">
        <Transition
          enter-active-class="transition-all duration-200 ease-out"
          enter-from-class="opacity-0 translate-x-2"
          enter-to-class="opacity-100 translate-x-0"
          leave-active-class="transition-all duration-150 ease-in"
          leave-from-class="opacity-100 translate-x-0"
          leave-to-class="opacity-0 translate-x-2"
        >
          <div v-show="rightExpanded" class="flex flex-col gap-3 items-end">
            <div
              v-for="(button, index) in rightButtons"
              :key="`right-${index}`"
              :ref="(el) => setButtonRef(getButtonKey('right', index), el)"
              class="relative"
            >
              <HeroSideButtonItem
                :button="button"
                :is-open="openButtonKey === getButtonKey('right', index)"
                side="right"
                @open="openDropdown('right', index)"
                @close="scheduleCloseDropdown"
                @toggle="toggleDropdown('right', index)"
              />
            </div>
          </div>
        </Transition>

        <button
          type="button"
          class="flex items-center justify-center w-6 h-12 bg-white/90 hover:bg-white text-gray-700 shadow-md border border-gray-200 border-r-0 rounded-l-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-primary-300"
          :aria-expanded="rightExpanded"
          :aria-label="rightExpanded ? 'Hide right buttons' : 'Show right buttons'"
          @click="toggleSide('right')"
        >
          <svg
            class="w-4 h-4 transition-transform duration-200"
            :class="rightExpanded ? 'rotate-0' : 'rotate-180'"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import HeroSideButtonItem from './HeroSideButtonItem.vue'

const props = defineProps({
  buttons: {
    type: Array,
    default: () => [],
  },
  standalone: {
    type: Boolean,
    default: false,
  },
})

const containerRef = ref(null)
const openButtonKey = ref(null)
const buttonRefs = ref({})
const leftExpanded = ref(true)
const rightExpanded = ref(true)
let closeTimeout = null

const setButtonRef = (key, el) => {
  if (el) {
    buttonRefs.value[key] = el
  } else {
    delete buttonRefs.value[key]
  }
}

const isButtonHovered = (key) => buttonRefs.value[key]?.matches(':hover') ?? false

const leftCount = computed(() => Math.ceil(props.buttons.length / 2))
const leftButtons = computed(() => props.buttons.slice(0, leftCount.value))
const rightButtons = computed(() => props.buttons.slice(leftCount.value))

const getButtonKey = (side, index) => `${side}-${index}`

const openDropdown = (side, index) => {
  if (closeTimeout) {
    clearTimeout(closeTimeout)
    closeTimeout = null
  }
  openButtonKey.value = getButtonKey(side, index)
}

const scheduleCloseDropdown = () => {
  if (closeTimeout) {
    clearTimeout(closeTimeout)
  }
  closeTimeout = setTimeout(() => {
    const key = openButtonKey.value
    if (key && isButtonHovered(key)) {
      closeTimeout = null
      return
    }
    openButtonKey.value = null
    closeTimeout = null
  }, 150)
}

const toggleDropdown = (side, index) => {
  const key = getButtonKey(side, index)
  openButtonKey.value = openButtonKey.value === key ? null : key
}

const toggleSide = (side) => {
  if (side === 'left') {
    leftExpanded.value = !leftExpanded.value
    if (!leftExpanded.value && openButtonKey.value?.startsWith('left-')) {
      closeDropdown()
    }
    return
  }

  rightExpanded.value = !rightExpanded.value
  if (!rightExpanded.value && openButtonKey.value?.startsWith('right-')) {
    closeDropdown()
  }
}

const closeDropdown = () => {
  if (closeTimeout) {
    clearTimeout(closeTimeout)
    closeTimeout = null
  }
  openButtonKey.value = null
}

const handleClickOutside = (event) => {
  if (!openButtonKey.value) return
  if (containerRef.value && !containerRef.value.contains(event.target)) {
    closeDropdown()
  }
}

defineExpose({ closeDropdown })

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  if (closeTimeout) {
    clearTimeout(closeTimeout)
  }
  document.removeEventListener('click', handleClickOutside)
})
</script>
