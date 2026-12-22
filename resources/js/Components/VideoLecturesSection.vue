<template>
  <section class="py-6 sm:py-8 bg-gray-50">
    <Container>
      <div class="text-center mb-8">
        <Heading :level="2" size="3xl" weight="bold" color="dark" class="mb-4">
          {{ title || 'Video Lectures' }}
        </Heading>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          {{ description || 'Purchase recorded video lectures by subject with ongoing and completed versions.' }}
        </p>
      </div>

      <div v-if="videoLectures && videoLectures.length > 0" class="grid grid-cols-2 gap-4 md:gap-8">
        <div
          v-for="lecture in sortedLectures"
          :key="lecture.id"
          class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2"
        >
          <div
            class="relative aspect-[4/3] overflow-hidden bg-gray-100 cursor-pointer group"
            @click="$emit('viewDetails', lecture.id)"
          >
            <img
              v-if="lecture.thumbnail"
              :src="lecture.thumbnail"
              :alt="lecture.title"
              class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105"
            />
            <div v-else class="w-full h-full bg-gray-200 flex items-center justify-center">
              <svg class="w-10 h-10 sm:w-16 sm:h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
              </svg>
            </div>
            <!-- Available Badge
            <div class="absolute top-1.5 right-1.5 sm:top-2 sm:right-2 bg-green-500 text-white px-2 py-0.5 sm:px-3 sm:py-1.5 rounded-full text-[10px] sm:text-xs font-bold shadow-xl z-20 border-2 border-white">
              Available
            </div>
            -->
          </div>

          <div class="p-3 sm:p-6">
            <Heading
              :level="3"
              size="xl"
              weight="bold"
              color="dark"
              class="mb-1 sm:mb-2 text-sm sm:text-xl line-clamp-2 cursor-pointer hover:text-primary-500"
              @click="$emit('viewDetails', lecture.id)"
            >
              {{ lecture.title }}
            </Heading>
            <p class="text-gray-600 text-xs sm:text-sm mb-2 sm:mb-4 line-clamp-2 hidden sm:block">
              {{ lecture.description }}
            </p>
            <div v-if="lecture.show_price_on_homepage !== false" class="mb-3 sm:mb-6">
              <span class="text-lg sm:text-3xl font-bold text-primary-500">
                <template v-if="lecture.minPrice === 0 && lecture.maxPrice === 0">Free</template>
                <template v-else-if="lecture.minPrice === lecture.maxPrice">৳{{ formatPrice(lecture.minPrice) }}</template>
                <template v-else>৳{{ formatPrice(lecture.minPrice) }} - ৳{{ formatPrice(lecture.maxPrice) }}</template>
              </span>
            </div>
            <Button variant="primary" size="md" class="w-full text-xs sm:text-base" @click="$emit('viewDetails', lecture.id)">
              {{ lecture.button_text || 'Buy Now' }}
            </Button>
          </div>
        </div>
      </div>
    </Container>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import Container from './Container.vue'
import Heading from './Heading.vue'
import Button from './Button.vue'

const props = defineProps({
  videoLectures: { type: Array, default: () => [] },
  title: String,
  description: String,
})

defineEmits(['viewDetails'])

const sortedLectures = computed(() =>
  [...(props.videoLectures || [])].sort((a, b) => (a.order || 0) - (b.order || 0))
)

const formatPrice = (price) =>
  Number(price || 0).toLocaleString('en-BD', { minimumFractionDigits: 0, maximumFractionDigits: 2 })
</script>
