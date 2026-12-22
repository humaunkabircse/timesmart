<template>
  <section class="py-6 sm:py-8 bg-white">
    <Container>
      <div class="text-center mb-8">
        <Heading :level="2" size="3xl" weight="bold" color="dark" class="mb-4">
          {{ title || 'Handnotes' }}
        </Heading>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          {{ description || 'Access comprehensive handnotes in both soft copy and print copy formats. Choose your preferred version and category.' }}
        </p>
      </div>

      <div v-if="handnotes && handnotes.length > 0" :class="gridClasses" class="gap-4 md:gap-8">
        <div
          v-for="handnote in sortedHandnotes"
          :key="handnote.id"
          class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2"
        >
          <!-- Handnote Thumbnail (4:3 matches admin cropper — no extra cropping) -->
          <div
            class="relative aspect-[4/3] overflow-hidden bg-gray-100 cursor-pointer group"
            @click="$emit('viewDetails', handnote.id)"
          >
            <img
              v-if="handnote.thumbnail"
              :src="handnote.thumbnail"
              :alt="handnote.title"
              class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105"
            />
            <div v-else class="w-full h-full bg-gray-200 flex items-center justify-center">
              <svg class="w-10 h-10 sm:w-16 sm:h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <!-- Available Badge
            <div
              v-if="handnote.is_active !== false"
              class="absolute top-1.5 right-1.5 sm:top-2 sm:right-2 bg-green-500 text-white px-2 py-0.5 sm:px-3 sm:py-1.5 rounded-full text-[10px] sm:text-xs font-bold shadow-xl z-20 flex items-center gap-1 border-2 border-white"
            >
              <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <span>Available</span>
            </div>
            -->
          </div>

          <!-- Handnote Content -->
          <div class="p-3 sm:p-6">
            <Heading
              :level="3"
              size="xl"
              weight="bold"
              color="dark"
              class="mb-1 sm:mb-2 text-sm sm:text-xl line-clamp-2 cursor-pointer hover:text-primary-500 transition-colors duration-200"
              @click="$emit('viewDetails', handnote.id)"
            >
              {{ handnote.title }}
            </Heading>

            <!-- Handnote Description Excerpt -->
            <div v-if="handnote.description" class="mb-2 sm:mb-3 hidden sm:block">
              <p class="text-gray-600 text-sm">
                {{ truncateDescription(handnote.description) }}
              </p>
            </div>

            <!-- Handnote Meta -->
            <!-- <div class="flex items-center text-gray-500 text-sm mb-4">
              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
              </svg>
              {{ handnote.booksCount }} Book(s)
            </div> -->

            <!-- Price -->
            <div v-if="handnote.show_price_on_homepage !== false" class="mb-3 sm:mb-6">
              <span class="text-lg sm:text-3xl font-bold text-primary-500">
                <template v-if="handnote.minPrice === 0 && handnote.maxPrice === 0">
                  Free
                </template>
                <template v-else-if="handnote.minPrice === handnote.maxPrice">
                  ৳{{ formatPrice(handnote.minPrice) }}
                </template>
                <template v-else>
                  ৳{{ formatPrice(handnote.minPrice) }} - ৳{{ formatPrice(handnote.maxPrice) }}
                </template>
              </span>
            </div>

            <!-- Action Button -->
            <div>
              <Button
                variant="primary"
                size="md"
                class="w-full text-xs sm:text-base py-2 sm:py-2.5"
                @click="$emit('viewDetails', handnote.id)"
              >
                View Details
              </Button>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <p class="text-gray-500">No handnotes available at the moment.</p>
      </div>

      <!-- View All Button -->
      <div v-if="handnotes && handnotes.length > 0" class="text-center mt-8">
        <Button variant="outline" size="lg" @click="viewAllHandnotes">
          View All Handnotes
        </Button>
      </div>
    </Container>
  </section>
</template>

<script setup>
import { defineProps, defineEmits, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import Container from './Container.vue'
import Heading from './Heading.vue'
import Button from './Button.vue'

const props = defineProps({
  handnotes: {
    type: Array,
    default: () => []
  },
  title: {
    type: String,
    default: 'Handnotes'
  },
  description: {
    type: String,
    default: 'Access comprehensive handnotes in both soft copy and print copy formats. Choose your preferred version and category.'
  }
})

const emit = defineEmits(['viewDetails'])

// Sort handnotes by order
const sortedHandnotes = computed(() => {
  return [...props.handnotes].sort((a, b) => {
    const orderA = a.order || 0
    const orderB = b.order || 0
    return orderA - orderB
  })
})

// Two columns on mobile; expand on larger screens
const gridClasses = computed(() => {
  const count = sortedHandnotes.value.length
  if (count <= 1) return 'grid grid-cols-1 max-w-md mx-auto'
  if (count === 2) return 'grid grid-cols-2 md:grid-cols-2'
  if (count === 3) return 'grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3'
  return 'grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'
})

const formatPrice = (price) => {
  return new Intl.NumberFormat('en-BD').format(price)
}

const truncateDescription = (description) => {
  if (!description) return ''
  const maxLength = 150
  if (description.length <= maxLength) return description
  return description.substring(0, maxLength).trim() + '...'
}

const viewAllHandnotes = () => {
  router.visit('/handnotes')
}
</script>
