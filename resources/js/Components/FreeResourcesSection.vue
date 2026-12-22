<template>
  <section class="py-6 sm:py-8 bg-gradient-to-br from-gray-50 via-white to-primary-50">
    <Container>
      <!-- Section Header -->
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center mb-4">
          <div class="w-16 h-1 bg-primary-500 rounded-full"></div>
          <svg class="w-8 h-8 mx-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div class="w-16 h-1 bg-primary-500 rounded-full"></div>
        </div>
        <Heading :level="2" size="3xl" weight="bold" color="dark" class="mb-4">
          {{ title || 'Free Resources' }}
        </Heading>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          {{ description || 'Access our collection of free educational videos covering banking, finance, and career development topics' }}
        </p>
      </div>


      <!-- Videos Grid -->
      <div :class="gridClasses" class="gap-4 md:gap-6">
        <div
          v-for="video in displayedVideos"
          :key="video.id"
          class="group bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1"
        >
          <!-- Resource Thumbnail Container -->
          <a
            :href="`/free-resources/${video.id}`"
            class="block relative aspect-video bg-gray-900 overflow-hidden"
          >
            <!-- Thumbnail Image -->
            <img
              v-if="getThumbnailImage(video)"
              :src="getThumbnailImage(video)"
              :alt="video.title"
              class="w-full h-full object-cover"
              @error="handleThumbnailError($event)"
            />
            <div v-else class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-800 to-gray-900">
              <div class="text-center text-white">
                <svg class="w-16 h-16 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <p class="text-sm opacity-75">RESOURCE</p>
              </div>
            </div>
          </a>

          <!-- Video Content -->
          <div class="p-4">
            <a
              :href="`/free-resources/${video.id}`"
              class="block"
            >
              <Heading :level="3" size="lg" weight="bold" color="dark" class="mb-2 line-clamp-2 hover:text-primary-500 transition-colors">
                {{ video.title }}
              </Heading>
            </a>
            <p class="text-gray-600 text-xs mb-3 line-clamp-2">
              {{ video.short_description || video.description }}
            </p>

            <!-- Items Count -->
            <div class="flex items-center justify-between mb-3">
              <div class="flex items-center text-xs text-gray-500">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                {{ video.items?.length || 0 }} {{ (video.items?.length || 0) === 1 ? 'item' : 'items' }}
              </div>
            </div>

            <!-- Details Button -->
            <a
              :href="`/free-resources/${video.id}`"
              class="w-full inline-flex items-center justify-center px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-colors text-sm font-medium"
            >
              View Details
              <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </a>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="!displayedVideos || displayedVideos.length === 0" class="text-center py-12">
        <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
        </svg>
        <p class="text-lg text-gray-500">No resources found.</p>
      </div>

      <!-- Load More Button -->
      <div v-if="showLoadMore && displayedVideos && displayedVideos.length > 9" class="text-center mt-8">
        <Button
          variant="primary"
          size="md"
          @click="goToFreeResources"
        >
          Load More Videos
          <svg class="w-4 h-4 ml-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
          </svg>
        </Button>
      </div>
    </Container>
  </section>
</template>

<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import Container from './Container.vue'
import Heading from './Heading.vue'
import Button from './Button.vue'

const props = defineProps({
  videos: {
    type: Array,
    required: true,
    default: () => []
  },
  showLoadMore: {
    type: Boolean,
    default: false
  },
  limit: {
    type: Number,
    default: null
  },
  title: {
    type: String,
    default: 'Free Resources'
  },
  description: {
    type: String,
    default: 'Access our collection of free educational videos covering banking, finance, and career development topics'
  }
})

const goToDetails = (resourceId) => {
  router.visit(`/free-resources/${resourceId}`)
}

const displayedVideos = computed(() => {
  if (!props.videos || !Array.isArray(props.videos)) {
    return []
  }
  if (props.limit) {
    return props.videos.slice(0, props.limit)
  }
  return props.videos
})

// Calculate dynamic grid columns based on number of items (max 4 per row)
const gridClasses = computed(() => {
  const count = displayedVideos.value?.length || 0
  if (count === 0) return 'grid grid-cols-1'
  if (count === 1) return 'grid grid-cols-1'
  if (count === 2) return 'grid grid-cols-1 md:grid-cols-2'
  if (count === 3) return 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3'
  // 4 or more items
  return 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'
})

const goToFreeResources = () => {
  router.visit('/free-resources')
}



const getThumbnailImage = (video) => {
  // Use thumbnail_url if provided
  if (video.thumbnail_url) {
    return video.thumbnail_url
  }
  
  // If no thumbnail, try to get from first item
  if (video.items && video.items.length > 0) {
    const firstItem = video.items[0]
    if (firstItem.thumbnail_url) {
      return firstItem.thumbnail_url
    }
  }
  
  return null
}

const handleThumbnailError = (event) => {
  // Hide broken image
  event.target.style.display = 'none'
}

</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.aspect-video {
  aspect-ratio: 16 / 9;
}
</style>

