<template>
  <div class="bg-white border border-gray-200 rounded-lg">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-gray-200">
      <h3 class="text-sm font-medium text-gray-900">Cart</h3>
    </div>
    
    <!-- Cart Items -->
    <div class="p-6">
      <div v-if="handnoteItems.length > 0" class="space-y-4 mb-6 max-h-96 overflow-y-auto">
        <div
          v-for="item in handnoteItems"
          :key="item.key"
          class="pb-4 border-b border-gray-100 last:border-0 last:pb-0"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1 min-w-0 pr-4">
              <h4 class="text-sm text-gray-900 truncate">{{ item.item_title }}</h4>
              <p v-if="item.metadata?.copies" class="text-xs text-gray-500 mt-1">
                {{ item.metadata.copies }} {{ item.metadata.copies === 1 ? 'copy' : 'copies' }}
              </p>
              <p v-else class="text-xs text-gray-500 mt-1">PDF</p>
            </div>
            <div class="text-right flex-shrink-0">
              <div class="text-sm font-medium text-gray-900">
                ৳{{ formatPrice(item.price * item.quantity) }}
              </div>
              <button
                @click="removeItem(item.key)"
                class="text-xs text-gray-400 hover:text-gray-600 mt-1"
              >
                Remove
              </button>
            </div>
          </div>
        </div>
      </div>

      <div v-else class="text-center py-12">
        <p class="text-sm text-gray-400">Empty</p>
      </div>

      <!-- Total -->
      <div v-if="handnoteItems.length > 0" class="border-t border-gray-200 pt-4 space-y-3">
        <div class="flex items-center justify-between text-sm">
          <span class="text-gray-600">Total</span>
          <span class="font-semibold text-gray-900">৳{{ formatPrice(handnoteTotal) }}</span>
        </div>
        
        <button
          @click="goToCheckout"
          class="w-full mt-4 px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded hover:bg-gray-800 transition-colors"
        >
          Checkout
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { router } from '@inertiajs/vue3'
import axios from 'axios'

const cartItems = ref([])

const handnoteItems = computed(() => {
  return cartItems.value.filter(item => 
    item.item_type === 'soft-copy-handnote' || item.item_type === 'print-copy-handnote'
  )
})

const handnoteTotal = computed(() => {
  return handnoteItems.value.reduce((total, item) => {
    return total + (item.price * item.quantity)
  }, 0)
})

const formatPrice = (price) => {
  return parseFloat(price).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}

const fetchCart = async () => {
  try {
    const response = await axios.get('/api/cart')
    cartItems.value = response.data.items || []
  } catch (error) {
    console.error('Error fetching cart:', error)
  }
}

const removeItem = async (key) => {
  try {
    await axios.post('/api/cart/remove', { key })
    await fetchCart()
    window.dispatchEvent(new CustomEvent('cart-updated'))
  } catch (error) {
    console.error('Error removing item:', error)
  }
}

const goToCheckout = () => {
  router.visit('/cart')
}

onMounted(() => {
  fetchCart()
  window.addEventListener('cart-updated', fetchCart)
})

onUnmounted(() => {
  window.removeEventListener('cart-updated', fetchCart)
})
</script>
