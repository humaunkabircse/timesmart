<template>
  <SeoMeta default-title="Free Resources" />
  
  <div class="min-h-screen bg-white">
    <!-- Header -->
    <Header />
    
    <!-- Sticky Category Filter -->
    <div 
      ref="filterBar"
      class="sticky bg-white shadow-md py-4 border-b border-gray-200"
      :style="{ top: headerHeight + 'px', zIndex: 40 }"
    >
      <Container>
        <div class="flex flex-wrap justify-center gap-3">
          <button
            v-for="category in categories"
            :key="category"
            @click="selectedCategory = category"
            :class="[
              'px-6 py-3 rounded-full font-semibold text-sm transition-all duration-300 transform hover:scale-105',
              selectedCategory === category
                ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/50'
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200 shadow-md hover:shadow-lg'
            ]"
          >
            {{ category }}
            <span class="ml-2 text-xs opacity-75">
              ({{ getCategoryCount(category) }})
            </span>
          </button>
        </div>
      </Container>
    </div>

    <!-- Videos Section -->
    <section class="py-12 bg-gradient-to-br from-gray-50 via-white to-primary-50">
      <Container>
        <!-- Section Header -->
        <div class="text-center mb-12">
          <Heading :level="1" size="3xl" weight="bold" color="dark" class="mb-4">
            Free Resources
          </Heading>
          <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Access our complete collection of free educational videos covering banking, finance, and career development topics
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
        <div v-if="displayedVideos.length === 0" class="text-center py-12">
          <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
          </svg>
          <p class="text-lg text-gray-500">No videos found in this category.</p>
        </div>

        <!-- Load More Button -->
        <div v-if="hasMoreVideos" class="text-center mt-12">
          <Button
            variant="primary"
            size="lg"
            @click="loadMoreVideos"
            :loading="loading"
          >
            Load More Videos
            <svg class="w-5 h-5 ml-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </Button>
        </div>
      </Container>
    </section>

    
    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { router, usePage, Head } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import Header from '../Components/Header.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Button from '../Components/Button.vue'
import Footer from '../Components/Footer.vue'

// Get videos from Inertia props
const page = usePage()
const videos = computed(() => page.props.videos || [])


const selectedCategory = ref('All')
const videosPerPage = ref(9)
const displayedCount = ref(9)
const loading = ref(false)
const headerHeight = ref(0)
const filterBar = ref(null)

const categories = computed(() => {
  const cats = ['All', ...new Set(videos.value.map(v => v.category))]
  return cats
})

const filteredVideos = computed(() => {
  if (selectedCategory.value === 'All') {
    return videos.value
  }
  return videos.value.filter(video => video.category === selectedCategory.value)
})

const displayedVideos = computed(() => {
  return filteredVideos.value.slice(0, displayedCount.value)
})

const hasMoreVideos = computed(() => {
  return displayedCount.value < filteredVideos.value.length
})

// Calculate dynamic grid columns based on number of items (max 4)
const gridClasses = computed(() => {
  const count = displayedVideos.value.length
  if (count === 0) return 'grid grid-cols-1'
  if (count === 1) return 'grid grid-cols-1'
  if (count === 2) return 'grid grid-cols-1 md:grid-cols-2'
  if (count === 3) return 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3'
  // 4 or more items
  return 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'
})

// Calculate header height
const calculateHeaderHeight = () => {
  const header = document.querySelector('header')
  if (header) {
    headerHeight.value = header.offsetHeight
  } else {
    // Fallback: approximate header height
    // Address bar (~40px) + Navigation bar (~64-80px) = ~104-120px
    headerHeight.value = window.innerWidth >= 1024 ? 120 : 104
  }
}

// Reset displayed count when category changes
watch(selectedCategory, () => {
  displayedCount.value = 9
  // Scroll to top when category changes
  window.scrollTo({ top: 0, behavior: 'smooth' })
})

const getCategoryCount = (category) => {
  if (category === 'All') {
    return videos.value.length
  }
  return videos.value.filter(v => v.category === category).length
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

const getVideoId = (embedId) => {
  if (!embedId) return null
  // Convert YouTube URL or ID to video ID format
  if (embedId.includes('embed')) {
    return embedId.split('/embed/')[1]?.split('?')[0]
  }
  let videoId = embedId
  if (embedId.includes('youtube.com/watch')) {
    videoId = embedId.split('v=')[1]?.split('&')[0]
  } else if (embedId.includes('youtu.be')) {
    videoId = embedId.split('/').pop()?.split('?')[0]
  }
  return videoId
}

const getEmbedUrl = (embedId) => {
  if (!embedId) return null
  const videoId = getVideoId(embedId)
  return videoId ? `https://www.youtube.com/embed/${videoId}?rel=0&modestbranding=1` : null
}

const getFullPagePdfUrl = (resourceId) => {
  if (!resourceId) return null
  return `/free-resources/${resourceId}/view-full-page`
}

const getPdfViewerUrl = (fileUrl) => {
  // Use PDF.js viewer from CDN to display PDF without download button
  // This prevents users from downloading the PDF easily
  if (!fileUrl) return null
  
  // Use Mozilla's PDF.js viewer which allows us to disable the download button
  const pdfjsViewerUrl = 'https://mozilla.github.io/pdf.js/web/viewer.html'
  return `${pdfjsViewerUrl}?file=${encodeURIComponent(fileUrl)}`
}

const preventPdfDownload = (event) => {
  // Prevent right-click context menu on PDF iframe
  const iframe = event.target
  try {
    iframe.contentDocument.addEventListener('contextmenu', (e) => e.preventDefault())
    iframe.contentDocument.addEventListener('selectstart', (e) => e.preventDefault())
    // Disable print
    iframe.contentDocument.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 'P' || e.keyCode === 80)) {
        e.preventDefault()
        return false
      }
    })
  } catch (e) {
    // Cross-origin restrictions may prevent access
    console.log('PDF protection applied')
  }
}

const getThumbnailUrl = (embedId) => {
  if (!embedId) return null
  const videoId = getVideoId(embedId)
  return videoId ? `https://img.youtube.com/vi/${videoId}/maxresdefault.jpg` : null
}

const handleThumbnailError = (event) => {
  // Hide broken image
  event.target.style.display = 'none'
}

const goToDetails = (resourceId) => {
  router.visit(`/free-resources/${resourceId}`)
}

const loadMoreVideos = () => {
  loading.value = true
  // Simulate API call delay
  setTimeout(() => {
    displayedCount.value += videosPerPage.value
    loading.value = false
    // Scroll to the newly loaded videos
    window.scrollTo({
      top: window.scrollY + 500,
      behavior: 'smooth'
    })
  }, 500)
}


onMounted(() => {
  if (typeof window !== 'undefined') {
    calculateHeaderHeight()
    
    // Recalculate header height on resize
    window.addEventListener('resize', calculateHeaderHeight)
    
    // Also recalculate after a short delay to ensure header is fully rendered
    setTimeout(calculateHeaderHeight, 100)
  }
})

onUnmounted(() => {
  if (typeof window !== 'undefined') {
    window.removeEventListener('resize', calculateHeaderHeight)
  }
})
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

/* Prevent text selection and copying for PDF viewer */
embed[type="application/pdf"] {
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
  -webkit-touch-callout: none;
  -webkit-tap-highlight-color: transparent;
}

/* Prevent drag and drop */
embed[type="application/pdf"],
embed[type="application/pdf"] * {
  -webkit-user-drag: none;
  -khtml-user-drag: none;
  -moz-user-drag: none;
  -o-user-drag: none;
  user-drag: none;
}
</style>

