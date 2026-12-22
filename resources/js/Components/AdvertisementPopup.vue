<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition-opacity duration-300"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity duration-300"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="showPopup && advertisement"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
        @click.self="closePopup"
      >
        <Transition
          enter-active-class="transition-all duration-300"
          enter-from-class="opacity-0 scale-95"
          enter-to-class="opacity-100 scale-100"
          leave-active-class="transition-all duration-300"
          leave-from-class="opacity-100 scale-100"
          leave-to-class="opacity-0 scale-95"
        >
          <div
            v-if="showPopup && advertisement"
            class="relative rounded-lg shadow-2xl overflow-hidden"
            :style="{
              maxWidth: hasImage ? 'none' : '600px',
              width: hasImage ? 'auto' : '100%'
            }"
            @click.stop
          >
            <!-- Close Button -->
            <button
              @click="closePopup"
              class="absolute top-4 right-4 z-20 p-2 rounded-full bg-white/90 hover:bg-white shadow-lg transition-all hover:scale-110"
              aria-label="Close advertisement"
            >
              <svg
                class="w-5 h-5 text-gray-800"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M6 18L18 6M6 6l12 12"
                />
              </svg>
            </button>

            <!-- Image with optional text overlay -->
            <div
              v-if="hasImage"
              :class="[
                'relative',
                advertisement.link ? 'cursor-pointer' : ''
              ]"
            >
              <img
                :src="advertisement.image"
                :alt="advertisement.title || 'Advertisement'"
                :class="[
                  'block max-w-full h-auto max-h-[90vh] object-contain',
                  advertisement.link ? 'cursor-pointer' : ''
                ]"
                @click="handleImageClick"
              />
              
              <!-- Text Overlay (only if text is provided) -->
              <div
                v-if="advertisement.text || advertisement.title"
                class="absolute inset-0 flex flex-col justify-end p-8 pointer-events-none"
              >
                <!-- Gradient overlay for text readability -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent pointer-events-none"></div>
                
                <!-- Text Content -->
                <div class="relative z-10 text-white">
                  <h3
                    v-if="advertisement.title"
                    class="text-2xl md:text-3xl font-bold mb-3 drop-shadow-lg"
                  >
                    {{ advertisement.title }}
                  </h3>
                  <p
                    v-if="advertisement.text"
                    class="text-base md:text-lg leading-relaxed drop-shadow-md"
                  >
                    {{ advertisement.text }}
                  </p>
                </div>
              </div>
            </div>

            <!-- Text Only Content (no image) -->
            <div
              v-else
              :class="[
                'bg-white p-8 text-center',
                advertisement.link ? 'cursor-pointer' : ''
              ]"
              @click="handleImageClick"
            >
              <h3
                v-if="advertisement.title"
                class="text-2xl md:text-3xl font-bold mb-4 text-gray-800"
              >
                {{ advertisement.title }}
              </h3>
              <p
                v-if="advertisement.text"
                class="text-base md:text-lg text-gray-600 leading-relaxed"
              >
                {{ advertisement.text }}
              </p>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import axios from 'axios'

// Use configured axios instance if available
const apiClient = window.axios || axios

const showPopup = ref(false)
const advertisement = ref(null)

// Computed property to check if advertisement has an image
const hasImage = computed(() => {
  return advertisement.value && advertisement.value.image && advertisement.value.image !== null && advertisement.value.image !== ''
})

const fetchAdvertisement = async () => {
  try {
    const response = await apiClient.get('/api/advertisements/active')
    
    if (response.data && response.data.id) {
      // Check if this ad was already closed in this session
      const closedKey = `ad_${response.data.id}_closed`
      if (sessionStorage.getItem(closedKey)) {
        return
      }
      
      // Only show if there's content (image, title, or text)
      const hasContent = response.data.image || response.data.title || response.data.text
      
      if (hasContent) {
        advertisement.value = response.data
        showPopup.value = true
      }
    }
  } catch (error) {
    // Don't show anything on error
  }
}

const handleImageClick = () => {
  if (advertisement.value && advertisement.value.link) {
    // Open link in new tab when image is clicked
    window.open(advertisement.value.link, '_blank', 'noopener,noreferrer')
  }
}

const closePopup = () => {
  showPopup.value = false
  
  // Store in sessionStorage to prevent showing again in this session
  if (advertisement.value && advertisement.value.id) {
    sessionStorage.setItem(`ad_${advertisement.value.id}_closed`, 'true')
  }
}

onMounted(() => {
  // Small delay to ensure page is loaded, then fetch advertisement
  setTimeout(() => {
    fetchAdvertisement()
  }, 500)
})

onUnmounted(() => {
  // Cleanup if needed
})
</script>

<style scoped>
/* Ensure popup is always on top */
.fixed {
  z-index: 9999;
}
</style>

