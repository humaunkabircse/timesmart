<template>
  <SeoMeta default-title="Video Lectures" />

  <div class="min-h-screen bg-white">
    <Header />

    <section class="py-12 sm:py-20 bg-gray-50">
      <Container>
        <div class="text-center mb-10 sm:mb-12">
          <Heading :level="1" size="3xl" weight="bold" color="dark" class="mb-4">
            Video Lectures
          </Heading>
          <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Purchase recorded video lectures by subject. Choose ongoing or completed versions with Google Drive access after payment.
          </p>
        </div>

        <div v-if="videoLectures && videoLectures.length > 0" class="grid grid-cols-2 gap-4 md:gap-8">
          <div
            v-for="lecture in sortedLectures"
            :key="lecture.id"
            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer"
            @click="viewDetails(lecture.id)"
          >
            <div class="relative aspect-[4/3] overflow-hidden bg-gray-100 group">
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
              <div class="absolute top-1.5 right-1.5 sm:top-2 sm:right-2 bg-green-500 text-white px-2 py-0.5 sm:px-3 sm:py-1.5 rounded-full text-[10px] sm:text-xs font-bold shadow-xl z-20 flex items-center gap-1 border-2 border-white">
                Available
              </div>
              -->
            </div>

            <div class="p-3 sm:p-6">
              <Heading :level="3" size="xl" weight="bold" color="dark" class="mb-1 sm:mb-2 text-sm sm:text-xl line-clamp-2">
                {{ lecture.title }}
              </Heading>
              <p class="text-gray-600 text-xs sm:text-sm mb-2 sm:mb-4 line-clamp-2 hidden sm:block">
                {{ lecture.description }}
              </p>
              <div class="mb-3 sm:mb-6">
                <span class="text-lg sm:text-3xl font-bold text-primary-500">
                  <template v-if="lecture.minPrice === 0 && lecture.maxPrice === 0">Free</template>
                  <template v-else-if="lecture.minPrice === lecture.maxPrice">৳{{ formatPrice(lecture.minPrice) }}</template>
                  <template v-else>৳{{ formatPrice(lecture.minPrice) }} - ৳{{ formatPrice(lecture.maxPrice) }}</template>
                </span>
              </div>
              <Button variant="primary" size="md" class="w-full text-xs sm:text-base" @click.stop="viewDetails(lecture.id)">
                {{ lecture.button_text || 'View Details' }}
              </Button>
            </div>
          </div>
        </div>

        <div v-else class="text-center py-16">
          <p class="text-gray-500">No video lectures available yet.</p>
        </div>
      </Container>
    </section>

    <Footer />
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import Header from '../Components/Header.vue'
import Footer from '../Components/Footer.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Button from '../Components/Button.vue'
import { trackViewItemList, trackSelectItem } from '../analytics'

const props = defineProps({
  videoLectures: { type: Array, default: () => [] },
})

const sortedLectures = computed(() => {
  return [...(props.videoLectures || [])].sort((a, b) => (a.order || 0) - (b.order || 0))
})

const formatPrice = (price) => {
  return Number(price || 0).toLocaleString('en-BD', { minimumFractionDigits: 0, maximumFractionDigits: 2 })
}

const viewDetails = (id) => {
  const lecture = sortedLectures.value.find((item) => item.id === id)
  if (lecture) {
    trackSelectItem({
      itemListId: 'video_lectures',
      itemListName: 'Video Lectures',
      items: [{
        item_id: lecture.id,
        item_name: lecture.title,
        item_category: 'video-lecture',
        price: lecture.minPrice ?? lecture.price ?? 0,
        quantity: 1,
      }],
    })
  }
  router.visit(`/video-lectures/${id}`)
}

onMounted(() => {
  trackViewItemList({
    itemListId: 'video_lectures',
    itemListName: 'Video Lectures',
    items: sortedLectures.value.map((lecture) => ({
      item_id: lecture.id,
      item_name: lecture.title,
      item_category: 'video-lecture',
      price: lecture.minPrice ?? lecture.price ?? 0,
      quantity: 1,
    })),
  })
})
</script>
