<template>
  <SeoMeta :default-title="`${category.name} - ${type === 'soft-copy' ? 'Soft Copy' : 'Print Copy'} Handnotes`" />
  
  <div class="min-h-screen bg-white">
    <Header />
    
    <div class="py-12">
      <Container>
        <!-- Header -->
        <div class="mb-10">
          <button @click="goBack" class="text-sm text-gray-600 hover:text-gray-900 mb-6 flex items-center group">
            <svg class="w-4 h-4 mr-1 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back
          </button>
          
          <div class="mb-2">
            <Heading :level="1" size="3xl" weight="semibold" color="dark">
              {{ category.name }}
            </Heading>
          </div>
          <p v-if="category.description" class="text-gray-600">
            {{ category.description }}
          </p>
        </div>

        <div v-if="handnotes.length === 0" class="text-center py-20">
          <p class="text-gray-400">No handnotes available</p>
        </div>

        <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <!-- Handnotes List -->
          <div class="lg:col-span-2 space-y-4">
            <HandnoteCard
              v-for="handnote in handnotes"
              :key="handnote.id"
              :handnote="handnote"
              :type="type"
              :selected-versions="selectedVersions"
              @selection-changed="handleSelectionChanged"
            />
          </div>

          <!-- Cart Summary -->
          <div class="lg:col-span-1">
            <div class="lg:sticky lg:top-24">
              <HandnoteCartSummary />
            </div>
          </div>
        </div>
      </Container>
    </div>

    <Footer />
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { Head, router, usePage } from '@inertiajs/vue3'
import SeoMeta from '../../Components/SeoMeta.vue'
import axios from 'axios'
import Header from '../../Components/Header.vue'
import Footer from '../../Components/Footer.vue'
import Container from '../../Components/Container.vue'
import Heading from '../../Components/Heading.vue'
import HandnoteCard from '../../Components/HandnoteCard.vue'
import HandnoteCartSummary from '../../Components/HandnoteCartSummary.vue'

const props = defineProps({
  type: {
    type: String,
    required: true
  },
  category: {
    type: Object,
    required: true
  },
  handnotes: {
    type: Array,
    default: () => []
  }
})

const selectedVersions = ref({})

const fetchCart = async () => {
  try {
    const response = await axios.get('/api/cart')
    const cartItems = response.data.items || []
    
    const versions = {}
    cartItems.forEach(item => {
      if (item.metadata?.handnote_id && item.metadata?.version) {
        const key = `${item.metadata.handnote_id}_${item.metadata.version}`
        versions[key] = {
          quantity: item.quantity,
          price: item.price,
          item: item
        }
      }
    })
    
    selectedVersions.value = versions
  } catch (error) {
    console.error('Error fetching cart:', error)
  }
}

const handleSelectionChanged = () => {
  fetchCart()
}

const goBack = () => {
  router.visit(`/handnotes/${props.type}/categories`)
}

onMounted(() => {
  fetchCart()
  window.addEventListener('cart-updated', fetchCart)
})

onUnmounted(() => {
  window.removeEventListener('cart-updated', fetchCart)
})
</script>
