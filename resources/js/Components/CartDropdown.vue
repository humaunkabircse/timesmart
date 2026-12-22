<template>
  <div ref="dropdownRef" class="relative">
    <!-- Cart Icon Button -->
    <button
      @click="showDropdown = !showDropdown"
      class="relative p-2 rounded-md text-gray-700 hover:text-primary-500 hover:bg-gray-100 transition-colors"
      aria-label="Shopping cart"
    >
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
      </svg>
      <!-- Badge -->
      <span
        v-if="itemCount > 0"
        class="absolute -top-1 -right-1 bg-primary-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center"
      >
        {{ itemCount > 99 ? '99+' : itemCount }}
      </span>
    </button>

    <!-- Dropdown -->
    <Transition
      enter-active-class="transition-all duration-200 ease-out"
      enter-from-class="opacity-0 scale-95 translate-y-2"
      enter-to-class="opacity-100 scale-100 translate-y-0"
      leave-active-class="transition-all duration-150 ease-in"
      leave-from-class="opacity-100 scale-100 translate-y-0"
      leave-to-class="opacity-0 scale-95 translate-y-2"
    >
      <div
        v-show="showDropdown"
        class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 z-50 max-h-[80vh] overflow-hidden flex flex-col"
      >
        <!-- Header -->
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
          <h3 class="text-lg font-semibold text-gray-900">Shopping Cart</h3>
          <button
            @click="closeDropdown"
            class="text-gray-400 hover:text-gray-600 transition-colors"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto p-4">
          <div v-if="items.length === 0" class="text-center py-8">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <p class="text-gray-500 text-sm">Your cart is empty</p>
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="item in items"
              :key="item.key"
              class="flex items-start gap-3 pb-3 border-b border-gray-100 last:border-0"
            >
              <!-- Item Image -->
              <img
                :src="item.item_image || '/placeholder-image.jpg'"
                :alt="item.item_title"
                class="w-16 h-16 object-cover rounded"
              />
              
              <!-- Item Details -->
              <div class="flex-1 min-w-0">
                <h4 class="text-sm font-medium text-gray-900 truncate">{{ item.item_title }}</h4>
                <p class="text-xs text-gray-500 mt-1">
                  {{ item.item_type === 'course' ? 'Course' : 'Hand Note' }}
                  <span v-if="item.metadata && Object.keys(item.metadata).length > 0" class="ml-1">
                    • {{ item.quantity }}x
                  </span>
                </p>
                <div class="flex items-center justify-between mt-2">
                  <span class="text-sm font-semibold text-primary-600">{{ formatPrice(item.price * item.quantity) }}</span>
                  <button
                    @click="removeItem(item.key)"
                    class="text-red-500 hover:text-red-700 text-xs transition-colors"
                  >
                    Remove
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div v-if="items.length > 0" class="p-4 border-t border-gray-200 bg-gray-50">
          <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-700">Total:</span>
            <span class="text-lg font-bold text-primary-600">{{ formatPrice(total) }}</span>
          </div>
          <Button
            variant="primary"
            size="sm"
            class="w-full"
            @click="goToCheckout"
          >
            Go to Checkout
          </Button>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { router } from '@inertiajs/vue3'
import Button from './Button.vue'
import axios from 'axios'
import { trackRemoveFromCart } from '../analytics'

const showDropdown = ref(false)
const items = ref([])
const total = ref(0)
const itemCount = ref(0)
const dropdownRef = ref(null)

const formatPrice = (price) => {
  return '৳' + parseFloat(price).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}

const fetchCart = async () => {
  try {
    const response = await axios.get('/api/cart')
    items.value = response.data.items || []
    total.value = response.data.total || 0
    itemCount.value = response.data.item_count || 0
  } catch (error) {
    // Handle error silently
  }
}

const removeItem = async (key) => {
  try {
    const removedItem = items.value.find((item) => item.key === key)
    await axios.post('/api/cart/remove', { key })
    if (removedItem) {
      const item = {
        item_id: removedItem.item_id,
        item_name: removedItem.item_title,
        item_category: removedItem.item_type,
        item_variant: removedItem.metadata?.book_version || undefined,
        price: removedItem.price,
        quantity: removedItem.quantity || 1,
      }
      trackRemoveFromCart({
        items: [item],
        value: Number(item.price || 0) * Number(item.quantity || 1),
      })
    }
    await fetchCart()
  } catch (error) {
    // Handle error silently
  }
}

const closeDropdown = () => {
  showDropdown.value = false
}

const goToCheckout = () => {
  closeDropdown()
  router.visit('/cart')
}

// Click outside handler
const handleClickOutside = (event) => {
  if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
    showDropdown.value = false
  }
}

// Expose refresh method for parent components
defineExpose({
  refreshCart: fetchCart
})

onMounted(() => {
  fetchCart()
  // Listen for cart updates from other components
  window.addEventListener('cart-updated', fetchCart)
  // Listen for clicks outside
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  window.removeEventListener('cart-updated', fetchCart)
  document.removeEventListener('click', handleClickOutside)
})
</script>

