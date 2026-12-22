<template>
  <component
    :is="tag"
    :class="[headingClasses, $attrs.class]"
  >
    <slot />
  </component>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  level: {
    type: Number,
    default: 1,
    validator: (value) => [1, 2, 3, 4, 5, 6].includes(value)
  },
  size: {
    type: String,
    default: 'default',
    validator: (value) => ['xs', 'sm', 'default', 'lg', 'xl', '2xl', '3xl'].includes(value)
  },
  color: {
    type: String,
    default: 'default',
    validator: (value) => ['default', 'primary', 'secondary', 'tertiary', 'dark', 'white'].includes(value)
  },
  weight: {
    type: String,
    default: 'bold',
    validator: (value) => ['light', 'normal', 'medium', 'semibold', 'bold', 'extrabold', 'black'].includes(value)
  }
})

const tag = computed(() => `h${props.level}`)

const headingClasses = computed(() => {
  const sizeClasses = {
    xs: 'text-xs',
    sm: 'text-sm',
    default: 'text-base',
    lg: 'text-lg',
    xl: 'text-xl',
    '2xl': 'text-2xl',
    '3xl': 'text-3xl'
  }
  
  const colorClasses = {
    default: 'text-gray-900',
    primary: 'text-primary-500',
    secondary: 'text-secondary-500',
    tertiary: 'text-tertiary-500',
    dark: 'text-dark-950',
    white: 'text-white'
  }
  
  const weightClasses = {
    light: 'font-light',
    normal: 'font-normal',
    medium: 'font-medium',
    semibold: 'font-semibold',
    bold: 'font-bold',
    extrabold: 'font-extrabold',
    black: 'font-black'
  }
  
  return [
    'leading-tight',
    sizeClasses[props.size],
    colorClasses[props.color],
    weightClasses[props.weight]
  ].join(' ')
})
</script>
