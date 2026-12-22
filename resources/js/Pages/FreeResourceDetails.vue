<template>
  <SeoMeta :default-title="pageTitle" />
  
  <div class="min-h-screen bg-white">
    <!-- Header -->
    <Header />
    
    <!-- Resource Details Section -->
    <section class="py-8 bg-white">
      <Container>
        <!-- Back Button -->
        <button
          @click="goBack"
          class="mb-4 flex items-center text-gray-600 hover:text-primary-500 transition-colors text-sm"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Back
        </button>

        <!-- Resource Header -->
        <div v-if="resource.show_description_on_details_page" class="mb-6">
          <div class="pb-4 border-b border-gray-200">
            <!-- Title -->
            <Heading :level="1" size="2xl" weight="bold" color="dark" class="mb-3">
              {{ resource.title }}
            </Heading>

            <!-- Description -->
            <p class="text-gray-700 leading-relaxed text-sm">
              {{ resource.description }}
            </p>
          </div>
        </div>

        <!-- Resource Items -->
        <div v-if="resource.items && resource.items.length > 0" class="bg-white rounded-lg shadow-sm overflow-hidden">
          <div class="p-4 md:p-6">
            <!-- Items List -->
            <div class="space-y-3">
              <div
                v-for="item in resource.items"
                :key="item.id"
                class="border border-gray-200 rounded-lg p-4 hover:border-gray-300 transition-colors flex flex-col md:flex-row md:items-center gap-3"
              >
                <!-- Item Info -->
                <div class="flex-1 min-w-0">
                  <h3 class="font-medium text-base text-gray-900 mb-1">
                    {{ item.title || `${item.item_type.toUpperCase()} Item` }}
                  </h3>
                  <p v-if="item.description" class="text-sm text-gray-600 line-clamp-2">
                    {{ item.description }}
                  </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-row gap-2 flex-shrink-0">
                  <!-- PDF Actions -->
                  <template v-if="item.item_type === 'pdf'">
                    <a
                      :href="item.pdf_viewer_url"
                      target="_blank"
                      class="inline-flex items-center justify-center px-3 py-1.5 bg-primary-500 hover:bg-primary-600 text-white rounded transition-colors text-sm font-medium whitespace-nowrap"
                    >
                      <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                      View
                    </a>
                    <a
                      v-if="item.is_downloadable"
                      :href="item.download_url"
                      class="inline-flex items-center justify-center px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded transition-colors text-sm font-medium whitespace-nowrap"
                    >
                      <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                      </svg>
                      Download
                    </a>
                  </template>

                  <!-- Image Actions -->
                  <template v-else-if="item.item_type === 'image'">
                    <button
                      @click="openImageViewer(item)"
                      class="inline-flex items-center justify-center px-3 py-1.5 bg-primary-500 hover:bg-primary-600 text-white rounded transition-colors text-sm font-medium whitespace-nowrap"
                    >
                      <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                      View
                    </button>
                    <a
                      v-if="item.is_downloadable"
                      :href="item.download_url"
                      class="inline-flex items-center justify-center px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded transition-colors text-sm font-medium whitespace-nowrap"
                    >
                      <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                      </svg>
                      Download
                    </a>
                  </template>

                  <!-- Audio Actions -->
                  <template v-else-if="item.item_type === 'audio'">
                    <button
                      @click="openAudioPlayer(item)"
                      class="inline-flex items-center justify-center px-3 py-1.5 bg-primary-500 hover:bg-primary-600 text-white rounded transition-colors text-sm font-medium whitespace-nowrap"
                    >
                      <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                      Play
                    </button>
                    <a
                      v-if="item.is_downloadable"
                      :href="item.download_url"
                      class="inline-flex items-center justify-center px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded transition-colors text-sm font-medium whitespace-nowrap"
                    >
                      <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                      </svg>
                      Download
                    </a>
                  </template>

                  <!-- Link Actions -->
                  <template v-else-if="item.item_type === 'link'">
                    <a
                      :href="item.resource_link"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="inline-flex items-center justify-center px-3 py-1.5 bg-primary-500 hover:bg-primary-600 text-white rounded transition-colors text-sm font-medium whitespace-nowrap"
                    >
                      <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                      </svg>
                      Open
                    </a>
                  </template>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- No Items Message -->
        <div v-else class="bg-white rounded-lg p-8 text-center">
          <p class="text-gray-600">No items available for this resource.</p>
        </div>
      </Container>
    </section>

    <!-- Image Viewer Modal -->
    <div
      v-if="imageViewerItem"
      class="fixed inset-0 z-50 bg-black bg-opacity-90 flex items-center justify-center p-4"
      @click.self="imageViewerItem = null"
    >
      <div class="relative max-w-7xl max-h-full">
        <button
          @click="imageViewerItem = null"
          class="absolute top-4 right-4 z-10 text-white hover:text-gray-300 transition-colors"
        >
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
        <img
          :src="imageViewerItem.view_url"
          :alt="imageViewerItem.title || 'Image'"
          class="max-w-full max-h-[90vh] object-contain"
          @contextmenu.prevent
          @dragstart.prevent
        />
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 text-white text-center">
          <p class="font-semibold">{{ imageViewerItem.title || 'Image' }}</p>
          <p v-if="imageViewerItem.description" class="text-sm text-gray-300">{{ imageViewerItem.description }}</p>
        </div>
      </div>
    </div>

    <!-- Audio Player Modal -->
    <div
      v-if="audioPlayerItem"
      class="fixed inset-0 z-50 bg-black bg-opacity-90 flex items-center justify-center p-4"
      @click.self="audioPlayerItem = null"
    >
      <div class="bg-white rounded-xl p-8 max-w-2xl w-full">
        <div class="flex justify-between items-center mb-6">
          <h3 class="text-2xl font-bold text-gray-900">
            {{ audioPlayerItem.title || 'Audio' }}
          </h3>
          <button
            @click="audioPlayerItem = null"
            class="text-gray-500 hover:text-gray-700 transition-colors"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <p v-if="audioPlayerItem.description" class="text-gray-600 mb-6">
          {{ audioPlayerItem.description }}
        </p>
        <audio controls class="w-full mb-4">
          <source :src="audioPlayerItem.view_url" type="audio/mpeg">
          Your browser does not support the audio element.
        </audio>
        <div v-if="audioPlayerItem.is_downloadable" class="text-center">
          <a
            :href="audioPlayerItem.download_url"
            class="inline-flex items-center px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-colors"
          >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Download Audio
          </a>
        </div>
        <div v-else class="text-center">
          <div class="inline-flex items-center px-6 py-3 bg-gray-50 text-gray-400 rounded-lg cursor-not-allowed">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            Download Disabled
          </div>
        </div>
      </div>
    </div>
    
    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { router, usePage, Head } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import Header from '../Components/Header.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Footer from '../Components/Footer.vue'

const page = usePage()
const resource = computed(() => page.props.resource || {})
const seoSiteTitle = computed(() => page.props.seoSiteTitle || page.props.siteName || page.props.brandName || '')
const imageViewerItem = ref(null)
const audioPlayerItem = ref(null)

// Page title for SEO
const pageTitle = computed(() => {
  const resourceTitle = resource.value?.title || 'Free Resource'
  return `${resourceTitle} - ${seoSiteTitle.value}`
})

const goBack = () => {
  // router.visit('/free-resources')
  router.visit('/')
}

const openImageViewer = (item) => {
  imageViewerItem.value = item
}

const openAudioPlayer = (item) => {
  audioPlayerItem.value = item
}
</script>

<style scoped>
.aspect-video {
  aspect-ratio: 16 / 9;
}
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
