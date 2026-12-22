<template>
  <section v-if="enabled !== false" class="py-6 sm:py-8 bg-white">
    <Container>
      <div class="text-center mb-8">
        <Heading :level="2" size="2xl" weight="bold" color="dark" class="mb-2">
          {{ title || 'Timesmart at a Glance' }}
        </Heading>
        <p v-if="subheading" class="text-base text-gray-600 max-w-2xl mx-auto">
          {{ subheading }}
        </p>
      </div>

      <div
        v-if="sortedItems.length > 0"
        class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl mx-auto"
      >
        <a
          v-for="(item, index) in sortedItems"
          :key="index"
          :href="item.link || '#'"
          class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all duration-300 border border-gray-100 block"
        >
          <div class="relative aspect-video overflow-hidden bg-gray-100">
            <img
              v-if="item.image"
              :src="item.image"
              :alt="item.heading"
              class="block w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
            />
            <div v-else class="w-full h-full flex items-center justify-center">
              <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
          </div>
          <div class="p-4">
            <Heading :level="3" size="lg" weight="bold" color="dark" class="mb-1 group-hover:text-primary-500 transition-colors">
              {{ item.heading }}
            </Heading>
            <p v-if="item.description" class="text-sm text-gray-600 leading-snug line-clamp-2">
              {{ item.description }}
            </p>
          </div>
        </a>
      </div>
    </Container>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import Container from './Container.vue'
import Heading from './Heading.vue'

const props = defineProps({
  enabled: {
    type: Boolean,
    default: true,
  },
  title: {
    type: String,
    default: 'Timesmart at a Glance',
  },
  subheading: {
    type: String,
    default: '',
  },
  items: {
    type: Array,
    default: () => [],
  },
})

const sortedItems = computed(() => {
  return [...props.items].sort((a, b) => (a.order ?? 0) - (b.order ?? 0))
})
</script>
