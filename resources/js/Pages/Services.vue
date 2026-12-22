<template>
  <SeoMeta default-title="Our Services" />
  
  <div class="min-h-screen bg-white">
    <!-- Header -->
    <Header />

    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-r from-primary-600 to-primary-800">
      <Container>
        <div class="text-center text-white">
          <Heading :level="1" size="3xl" weight="bold" color="white" class="mb-4">
            Our Services
          </Heading>
          <p class="text-xl text-gray-100 max-w-3xl mx-auto">
            Explore our range of professional services designed to support your banking career journey
          </p>
        </div>
      </Container>
    </section>

    <!-- Services Grid -->
    <section class="py-16 bg-gray-50">
      <Container>
        <div v-if="sortedServices.length === 0" class="text-center py-16">
          <p class="text-gray-600 text-lg">No services available at the moment.</p>
        </div>
        <div v-else :class="gridClasses" class="gap-4 md:gap-8">
          <div
            v-for="service in sortedServices"
            :key="service.id"
            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2"
          >
            <!-- Service Image -->
            <div
              class="relative aspect-[4/3] overflow-hidden bg-gray-100 cursor-pointer group"
              @click="viewServiceDetails(service.id)"
            >
              <img
                v-if="service.image"
                :src="service.image"
                :alt="service.name"
                class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105"
              />
              <div v-else class="w-full h-full bg-gray-200 flex items-center justify-center">
                <svg class="w-10 h-10 sm:w-16 sm:h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>
              <!-- Available Badge
              <div
                v-if="service.is_active !== false"
                class="absolute top-1.5 right-1.5 sm:top-2 sm:right-2 bg-green-500 text-white px-2 py-0.5 sm:px-3 sm:py-1.5 rounded-full text-[10px] sm:text-xs font-bold shadow-xl z-20 flex items-center gap-1 border-2 border-white"
              >
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span>Available</span>
              </div>
              -->
            </div>

            <!-- Service Content -->
            <div class="p-3 sm:p-6">
              <Heading
                :level="3"
                size="xl"
                weight="bold"
                color="dark"
                class="mb-1 sm:mb-2 text-sm sm:text-xl line-clamp-2 cursor-pointer hover:text-primary-500 transition-colors duration-200"
                @click="viewServiceDetails(service.id)"
              >
                {{ service.name }}
              </Heading>

              <!-- Service Description -->
              <div v-if="service.short_description" class="mb-2 sm:mb-3 hidden sm:block">
                <p class="text-gray-600 text-sm line-clamp-2">
                  {{ service.short_description }}
                </p>
              </div>

              <!-- Price -->
              <div class="mb-3 sm:mb-6">
                <span v-if="service.requires_payment && service.price > 0" class="text-lg sm:text-3xl font-bold text-primary-500">
                  ৳{{ formatPrice(service.price) }}
                </span>
                <span v-else class="text-sm sm:text-lg font-semibold text-green-600">
                  Free Service
                </span>
              </div>

              <!-- Action Button -->
              <div>
                <Button
                  variant="primary"
                  size="md"
                  class="w-full text-xs sm:text-base py-2 sm:py-2.5"
                  @click="viewServiceDetails(service.id)"
                >
                  Request Service
                </Button>
              </div>
            </div>
          </div>
        </div>
      </Container>
    </section>

    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { router, usePage, Head } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import Header from '../Components/Header.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Button from '../Components/Button.vue'
import Footer from '../Components/Footer.vue'
import { trackViewItemList, trackSelectItem } from '../analytics'

// Get services from Inertia props
const page = usePage()
const services = computed(() => page.props.services || [])


// Sort services by order
const sortedServices = computed(() => {
  return [...services.value].sort((a, b) => (a.order ?? 0) - (b.order ?? 0))
})

const viewServiceDetails = (serviceId) => {
  const service = sortedServices.value.find((item) => item.id === serviceId)
  if (service) {
    trackSelectItem({
      itemListId: 'services',
      itemListName: 'Our Services',
      items: [{
        item_id: service.id,
        item_name: service.name,
        item_category: 'service',
        item_variant: service.requires_payment ? 'paid' : 'free',
        price: service.price ?? 0,
        quantity: 1,
      }],
    })
  }
  router.visit(`/services/${serviceId}`)
}

// Two columns on mobile; expand on larger screens
const gridClasses = computed(() => {
  const count = sortedServices.value.length
  if (count <= 1) return 'grid grid-cols-1 max-w-md mx-auto'
  if (count === 2) return 'grid grid-cols-2 md:grid-cols-2'
  if (count === 3) return 'grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3'
  return 'grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'
})

// Format price with thousand separators
const formatPrice = (price) => {
  if (!price || price === 0) return '0'
  return new Intl.NumberFormat('en-BD').format(price)
}

onMounted(() => {
  trackViewItemList({
    itemListId: 'services',
    itemListName: 'Our Services',
    items: sortedServices.value.map((service) => ({
      item_id: service.id,
      item_name: service.name,
      item_category: 'service',
      item_variant: service.requires_payment ? 'paid' : 'free',
      price: service.price ?? 0,
      quantity: 1,
    })),
  })
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>




