<template>
  <section class="py-6 sm:py-8 bg-gray-50">
    <Container>
      <div class="text-center mb-8">
        <Heading :level="2" size="3xl" weight="bold" color="dark" class="mb-4">
          {{ title || 'Our Courses' }}
        </Heading>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          {{ description || 'Choose from our comprehensive range of banking and finance courses designed to elevate your career' }}
        </p>
      </div>

      <div class="grid grid-cols-2 gap-4 md:gap-8 md:grid-cols-2">
        <div
          v-for="course in sortedCourses"
          :key="course.id"
          class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2"
        >
          <!-- Course Image (4:3 matches admin cropper — no extra cropping) -->
          <div
            class="relative aspect-[4/3] overflow-hidden bg-gray-100 cursor-pointer group"
            @click="$emit('viewDetails', course.id)"
          >
            <img
              :src="course.image"
              :alt="course.title"
              class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105"
            />
            <!-- Available Badge
            <div
              v-if="course.is_active !== false"
              class="absolute top-1.5 right-1.5 sm:top-2 sm:right-2 bg-green-500 text-white px-2 py-0.5 sm:px-3 sm:py-1.5 rounded-full text-[10px] sm:text-xs font-bold shadow-xl z-20 flex items-center gap-1 border-2 border-white"
            >
              <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <span>Available</span>
            </div>
            -->
          </div>

          <!-- Course Content -->
          <div class="p-3 sm:p-6">
            <Heading
              :level="3"
              size="xl"
              weight="bold"
              color="dark"
              class="mb-1 sm:mb-2 text-sm sm:text-xl line-clamp-2 cursor-pointer hover:text-primary-500 transition-colors duration-200"
              @click="$emit('viewDetails', course.id)"
            >
              {{ course.title }}
            </Heading>
            <p class="text-gray-600 text-xs sm:text-sm mb-2 sm:mb-4 line-clamp-2 hidden sm:block">
              {{ course.shortDescription }}
            </p>

            <!-- Course Meta -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-2 sm:mb-4">
              <div class="flex items-center text-gray-500 text-xs sm:text-sm">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="truncate">{{ course.duration }}</span>
              </div>
              <div class="hidden sm:flex items-center text-gray-500 text-sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                {{ course.students }} Students
              </div>
            </div>

            <!-- Price -->
            <div v-if="course.show_price !== false" class="mb-3 sm:mb-6">
              <span class="text-lg sm:text-3xl font-bold text-primary-500">
                <template v-if="course.minPrice === 0 && course.maxPrice === 0">
                  Free
                </template>
                <template v-else>
                  ৳{{ formatPrice(course.minPrice) }} - ৳{{ formatPrice(course.maxPrice) }}
                </template>
              </span>
              <span v-if="course.originalPrice" class="text-lg text-gray-400 line-through ml-2">
                {{ course.originalPrice }}
              </span>
            </div>

            <!-- Action Button -->
            <div>
              <Button
                variant="primary"
                size="md"
                class="w-full text-xs sm:text-base py-2 sm:py-2.5"
                @click="$emit('viewDetails', course.id)"
              >
                {{ course.button_text || 'Enroll Now' }}
              </Button>
            </div>
          </div>
        </div>
      </div>

      <!-- Load More Button (Optional) -->
      <div v-if="showLoadMore" class="text-center mt-8">
        <Button variant="outline" size="lg" @click="$emit('loadMore')">
          Load More Courses
        </Button>
      </div>
    </Container>
  </section>
</template>

<script setup>
import { defineProps, defineEmits, computed } from 'vue'
import Container from './Container.vue'
import Heading from './Heading.vue'
import Button from './Button.vue'

const props = defineProps({
  courses: {
    type: Array,
    required: true,
    default: () => []
  },
  showLoadMore: {
    type: Boolean,
    default: false
  },
  title: {
    type: String,
    default: 'Our Courses'
  },
  description: {
    type: String,
    default: 'Choose from our comprehensive range of banking and finance courses designed to elevate your career'
  }
})

const emit = defineEmits(['viewDetails', 'loadMore'])

// Sort courses by order field
const sortedCourses = computed(() => {
  return [...props.courses].sort((a, b) => {
    const orderA = a.order ?? 0
    const orderB = b.order ?? 0
    if (orderA === orderB) {
      return 0
    }
    return orderA < orderB ? -1 : 1
  })
})

// Format price with thousand separators
const formatPrice = (price) => {
  if (!price || price === 0) return '0'
  return price.toLocaleString('en-BD')
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>

