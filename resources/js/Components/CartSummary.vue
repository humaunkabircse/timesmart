<template>
  <div class="bg-white rounded-lg shadow-lg border border-gray-200 p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Cart Summary</h3>
    
    <!-- Cart Items -->
    <div v-if="cartItems.length > 0" class="space-y-3 mb-4 max-h-64 overflow-y-auto">
      <div
        v-for="item in cartItems"
        :key="item.key"
        class="flex items-start gap-3 pb-3 border-b border-gray-100 last:border-0"
      >
        <img
          :src="item.item_image || '/placeholder-image.jpg'"
          :alt="item.item_title"
          class="w-12 h-12 object-cover rounded"
        />
        <div class="flex-1 min-w-0">
          <h4 class="text-sm font-medium text-gray-900 truncate">{{ item.item_title }}</h4>
          <p class="text-xs text-gray-500 mt-1">{{ formatPrice(item.price * item.quantity) }}</p>
        </div>
      </div>
    </div>

    <div v-else class="text-center py-6 text-gray-500 text-sm">
      Your cart is empty
    </div>

    <!-- Total -->
    <div v-if="cartItems.length > 0" class="border-t border-gray-200 pt-4 space-y-3">
      <div class="flex items-center justify-between">
        <span class="text-sm text-gray-600">Subtotal:</span>
        <span class="text-sm font-semibold text-gray-900">{{ formatPrice(cartTotal) }}</span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-base font-semibold text-gray-900">Total:</span>
        <span class="text-lg font-bold text-primary-600">{{ formatPrice(cartTotal) }}</span>
      </div>
      
      <Button
        variant="primary"
        size="md"
        class="w-full mt-4"
        @click="goToCheckout"
      >
        Go to Checkout
      </Button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { router } from '@inertiajs/vue3'
import Button from './Button.vue'
import axios from 'axios'

const cartItems = ref([])
const cartTotal = ref(0)

const formatPrice = (price) => {
  return '৳' + parseFloat(price).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}

const fetchCart = async () => {
  try {
    const response = await axios.get('/api/cart')
    cartItems.value = response.data.items || []
    cartTotal.value = response.data.total || 0
  } catch (error) {
    // Handle error silently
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

