<template>
  <div
    class="relative"
    @mouseenter="hasNestedLinks && $emit('open')"
    @mouseleave="hasNestedLinks && $emit('close')"
    @click.stop
  >
    <a
      v-if="!hasNestedLinks && button.link"
      :href="button.link"
      :class="mainButtonClasses"
      :style="mainButtonStyle"
    >
      <span v-for="(word, wordIndex) in textWords" :key="wordIndex" class="block">{{ word }}</span>
    </a>

    <button
      v-else-if="hasNestedLinks"
      type="button"
      @click="$emit('toggle')"
      :class="[
        mainButtonClasses,
        'cursor-pointer transform',
        isOpen ? 'ring-2 ring-white/40 shadow-xl scale-105' : 'hover:shadow-xl hover:scale-105 active:scale-100',
        !hasCustomColors && (isOpen
          ? 'bg-primary-600 border-primary-200'
          : 'bg-primary-500/90 border-primary-300 hover:bg-primary-600 hover:border-primary-200'),
      ]"
      :style="mainButtonStyle"
    >
      <span v-for="(word, wordIndex) in textWords" :key="wordIndex" class="block">{{ word }}</span>
    </button>

    <span
      v-else
      :class="[mainButtonClasses, 'cursor-default']"
      :style="mainButtonStyle"
    >
      <span v-for="(word, wordIndex) in textWords" :key="wordIndex" class="block">{{ word }}</span>
    </span>

    <Transition
      enter-active-class="transition-all duration-200 ease-out"
      enter-from-class="opacity-0 scale-95 translate-y-1"
      enter-to-class="opacity-100 scale-100 translate-y-0"
      leave-active-class="transition-all duration-150 ease-in"
      leave-from-class="opacity-100 scale-100 translate-y-0"
      leave-to-class="opacity-0 scale-95 translate-y-1"
    >
      <div
        v-if="hasNestedLinks && isOpen"
        :class="[
          'absolute top-1/2 -translate-y-1/2 z-40 flex items-stretch',
          side === 'left' ? 'left-full flex-row' : 'right-full flex-row-reverse',
        ]"
        @click.stop
      >
        <div class="w-3 shrink-0" aria-hidden="true"></div>
        <div class="min-w-[180px] max-w-[240px] bg-white rounded-xl shadow-2xl border border-gray-200 py-2">
          <a
            v-for="(child, childIndex) in button.children"
            :key="childIndex"
            :href="child.link"
            class="block px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors duration-150"
          >
            {{ child.text }}
          </a>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  button: {
    type: Object,
    required: true,
  },
  isOpen: {
    type: Boolean,
    default: false,
  },
  side: {
    type: String,
    default: 'left',
    validator: (value) => ['left', 'right'].includes(value),
  },
})

defineEmits(['open', 'close', 'toggle'])

const textWords = computed(() =>
  String(props.button?.text ?? '')
    .trim()
    .split(/\s+/)
    .filter(Boolean)
)

const hasNestedLinks = computed(
  () => Array.isArray(props.button?.children) && props.button.children.length > 0
)

const hasCustomColors = computed(
  () => Boolean(props.button?.bg_color || props.button?.text_color)
)

const sideRadiusClass = computed(() =>
  props.side === 'left' ? 'rounded-r-xl' : 'rounded-l-xl'
)

const mainButtonClasses = computed(() => [
  'block px-3 py-2 lg:px-4 lg:py-2.5 text-xs lg:text-sm font-semibold leading-tight text-center backdrop-blur-sm border-2 transition-all duration-200 shadow-lg focus:outline-none focus:ring-2 focus:ring-primary-300 focus:ring-offset-2 focus:ring-offset-transparent',
  sideRadiusClass.value,
  hasCustomColors.value
    ? 'hover:brightness-110'
    : 'text-white bg-primary-500/90 border-primary-300 hover:bg-primary-600',
])

const mainButtonStyle = computed(() => {
  const style = {}

  if (props.button?.bg_color) {
    style.backgroundColor = props.button.bg_color
    style.borderColor = props.button.bg_color
  }

  if (props.button?.text_color) {
    style.color = props.button.text_color
  }

  return style
})
</script>
