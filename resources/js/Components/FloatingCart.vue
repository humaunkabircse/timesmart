<template>
  <div class="fixed bottom-6 right-6 z-50">
    <!-- Cart Summary Button -->
    <button
      @click="toggleCart"
      class="bg-primary-500 text-white rounded-full p-4 shadow-2xl hover:bg-primary-600 transition-all duration-300 flex items-center gap-2"
    >
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
      </svg>
      <span class="font-semibold">{{ formatPrice(total) }}</span>
      <span v-if="itemCount > 0" class="bg-white text-primary-500 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold">
        {{ itemCount }}
      </span>
    </button>

    <!-- Cart Panel -->
    <div
      v-if="isOpen"
      class="absolute bottom-20 right-0 w-96 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden"
    >
      <!-- Header -->
      <div class="bg-primary-500 text-white p-4 flex items-center justify-between">
        <h3 class="font-bold text-lg">Cart Summary</h3>
        <button @click="toggleCart" class="text-white hover:text-gray-200">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Cart Items - Scrollable -->
      <div class="max-h-96 overflow-y-auto">
        <div v-if="items.length > 0" class="divide-y divide-gray-200">
          <div
            v-for="(item, index) in items"
            :key="index"
            class="p-4 hover:bg-gray-50 transition-colors"
          >
            <div class="flex items-start justify-between">
              <div class="flex-1">
                <div class="text-sm font-semibold text-gray-900">{{ item.version_name }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ item.subject_name }}</div>
                <div class="text-xs text-gray-600 mt-1">Qty: {{ item.quantity }}</div>
              </div>
              <div class="text-right ml-4">
                <div class="text-sm font-bold text-primary-600">{{ formatPrice(item.subtotal) }}</div>
                <div class="text-xs text-gray-500">{{ formatPrice(item.price) }} each</div>
              </div>
            </div>
          </div>
        </div>
        <div v-else class="p-8 text-center text-gray-500">
          <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
          <p class="text-sm">Your cart is empty</p>
        </div>
      </div>

      <!-- Footer -->
      <div v-if="items.length > 0" class="border-t border-gray-200 bg-gray-50 p-4">
        <div class="flex items-center justify-between mb-4">
          <span class="text-lg font-semibold text-gray-900">Total:</span>
          <span class="text-2xl font-bold text-primary-600">{{ formatPrice(total) }}</span>
        </div>
        <button
          @click="handleCheckout"
          class="w-full bg-primary-500 text-white py-2 px-4 rounded-lg font-semibold hover:bg-primary-600 transition-colors"
        >
          Checkout
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  items: {
    type: Array,
    default: () => []
  },
  total: {
    type: Number,
    default: 0
  }
})

const emit = defineEmits(['checkout'])

const isOpen = ref(false)

const itemCount = computed(() => {
  return props.items.reduce((sum, item) => sum + item.quantity, 0)
})

const toggleCart = () => {
  isOpen.value = !isOpen.value
}

const formatPrice = (price) => {
  return '৳' + parseFloat(price).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}

const handleCheckout = () => {
  emit('checkout')
  isOpen.value = false
}
</script>

<style scoped>
/* Custom scrollbar */
.max-h-96::-webkit-scrollbar {
  width: 6px;
}

.max-h-96::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.max-h-96::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 3px;
}

.max-h-96::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>



