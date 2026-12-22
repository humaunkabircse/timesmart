<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <Header />

    <!-- Cart/Checkout Page -->
    <Container>
      <div class="py-12">
        <Heading :level="1" size="2xl" weight="bold" color="dark" class="mb-8">
          Shopping Cart
        </Heading>

        <!-- Loading State -->
        <div v-if="isLoading" class="text-center py-16">
          <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div>
          <p class="mt-4 text-gray-600">Loading cart...</p>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="text-center py-16">
          <div class="bg-red-50 border border-red-200 rounded-lg p-6 max-w-md mx-auto">
            <p class="text-red-800 mb-4">{{ error }}</p>
            <Button variant="primary" size="md" @click="fetchCart">
              Retry
            </Button>
          </div>
        </div>

        <!-- Empty Cart State -->
        <div v-else-if="!isLoading && cart.items.length === 0" class="text-center py-16">
          <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
          <Heading :level="2" size="xl" weight="bold" color="dark" class="mb-2">
            Your cart is empty
          </Heading>
          <p class="text-gray-600 mb-6">Add some courses or hand notes to get started!</p>
          <Button variant="primary" size="lg" @click="goToHome">
            Browse Courses
          </Button>
        </div>

        <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <!-- Cart Items -->
          <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg border border-gray-200 p-6">
              <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">
                  Cart Items ({{ cart.item_count }})
                </h2>
                <button
                  @click="clearCart"
                  class="text-sm text-red-600 hover:text-red-700 font-medium transition-colors"
                >
                  Clear Cart
                </button>
              </div>

              <div class="space-y-4">
                <div
                  v-for="(item, index) in cart.items"
                  :key="item.key || `item-${index}`"
                  class="flex items-start gap-4 p-4 border border-gray-200 rounded-lg hover:shadow-md transition-shadow"
                >
                  <!-- Item Image -->
                  <img
                    :src="item.item_image || '/placeholder-image.jpg'"
                    :alt="item.item_title"
                    class="w-24 h-24 object-cover rounded-lg"
                  />

                  <!-- Item Details -->
                  <div class="flex-1 min-w-0">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ item.item_title }}</h3>
                    <p class="text-sm text-gray-500 mb-2">
                      {{ item.item_type === 'course' ? 'Course' : 'Hand Note' }}
                    </p>

                    <!-- Course Metadata -->
                    <div v-if="item.metadata && item.metadata.selectedItems" class="mb-3">
                      <p class="text-xs text-gray-600 mb-1">Selected Items:</p>
                      <ul class="text-xs text-gray-500 space-y-1">
                        <li v-for="(selectedItem, index) in item.metadata.selectedItems" :key="index">
                          • {{ selectedItem.subjectName }} - {{ selectedItem.bookVersion }}
                        </li>
                      </ul>
                    </div>

                    <!-- Handnote Book Metadata -->
                    <div v-if="item.metadata && item.metadata.book_name" class="mb-3">
                      <p class="text-xs text-gray-600 mb-1">Book Details:</p>
                      <div class="text-xs text-gray-500 space-y-1">
                        <div><strong>Book:</strong> {{ item.metadata.book_name }}</div>
                        <div><strong>Type:</strong> {{ item.metadata.book_type === 'print_copy' ? 'Print Copy' : 'Soft Copy' }}</div>
                        <div><strong>Version:</strong> {{ item.metadata.book_version ? item.metadata.book_version.charAt(0).toUpperCase() + item.metadata.book_version.slice(1) : '' }}</div>
                        <div v-if="item.metadata.book_type === 'print_copy' && item.quantity > 1">
                          <strong>Copies:</strong> {{ item.quantity }}
                        </div>
                      </div>
                    </div>


                    <!-- Quantity and Price -->
                    <div class="flex items-center justify-between mt-4">
                      <div class="flex items-center gap-3">
                        <label class="text-sm text-gray-600">Quantity:</label>
                        <div class="flex items-center border border-gray-300 rounded">
                          <button
                            @click="updateQuantity(item.key || `item-${index}`, (item.quantity || 1) - 1)"
                            :disabled="!item.quantity || item.quantity <= 1"
                            class="px-3 py-1 text-gray-600 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
                          >
                            -
                          </button>
                          <span class="px-4 py-1 text-sm font-medium">{{ item.quantity || 1 }}</span>
                          <button
                            @click="updateQuantity(item.key || `item-${index}`, (item.quantity || 1) + 1)"
                            class="px-3 py-1 text-gray-600 hover:bg-gray-100"
                          >
                            +
                          </button>
                        </div>
                      </div>
                      <div class="text-right">
                        <div class="text-lg font-bold text-primary-600">
                          {{ formatPrice((item.price || 0) * (item.quantity || 1)) }}
                        </div>
                        <div v-if="(item.quantity || 1) > 1" class="text-xs text-gray-500">
                          {{ formatPrice(item.price || 0) }} each
                        </div>
                      </div>
                    </div>

                    <!-- Remove Button -->
                    <button
                      @click="removeItem(item.key || `item-${index}`)"
                      class="mt-3 text-sm text-red-600 hover:text-red-700 font-medium transition-colors"
                    >
                      Remove Item
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Order Summary -->
          <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-lg border border-gray-200 p-6 sticky top-24">
              <h2 class="text-xl font-semibold text-gray-900 mb-4">Order Summary</h2>

              <div class="space-y-3 mb-6">
                <div class="flex items-center justify-between text-sm text-gray-600">
                  <span>Subtotal:</span>
                  <span>{{ formatPrice(cart.total) }}</span>
                </div>
                <div class="flex items-center justify-between text-sm text-gray-600">
                  <span>Tax:</span>
                  <span>{{ formatPrice(0) }}</span>
                </div>
                <div class="border-t border-gray-200 pt-3 flex items-center justify-between">
                  <span class="text-lg font-semibold text-gray-900">Total:</span>
                  <span class="text-2xl font-bold text-primary-600">{{ formatPrice(cart.total) }}</span>
                </div>
              </div>

              <!-- Terms and Conditions Checkbox -->
              <div class="mb-4 pb-4 border-b border-gray-200">
                <div class="flex items-start">
                  <input
                    id="agreements"
                    v-model="agreements.allAgreed"
                    type="checkbox"
                    class="mt-1 w-5 h-5 text-primary-600 rounded focus:ring-primary-500 focus:ring-2 cursor-pointer"
                  />
                  <label for="agreements" class="ml-3 text-sm text-gray-700">
                    I agree to the 
                    <a
                      href="/terms-and-conditions"
                      target="_blank"
                      class="text-primary-600 hover:text-primary-700 underline font-semibold"
                    >
                      Terms and Conditions
                    </a>
                    , 
                    <a
                      href="/privacy-policy"
                      target="_blank"
                      class="text-primary-600 hover:text-primary-700 underline font-semibold"
                    >
                      Privacy Policy
                    </a>
                    , and 
                    <a
                      href="/refund-policy"
                      target="_blank"
                      class="text-primary-600 hover:text-primary-700 underline font-semibold"
                    >
                      Refund Policy
                    </a>
                  </label>
                </div>
              </div>

              <Button
                variant="primary"
                size="lg"
                class="w-full mb-3"
                :disabled="!canProceedToPayment || isProcessing || cart.items.length === 0"
                @click="proceedToCheckout"
              >
                {{ isProcessing ? 'Processing...' : 'Pay Now' }}
              </Button>
              
              <p v-if="cart.items.length === 0" class="text-xs text-gray-500 text-center mb-3">
                Add items to cart to checkout
              </p>
              <p v-else-if="!agreements.allAgreed" class="text-xs text-red-600 text-center mb-3">
                Please agree to the terms and conditions to proceed
              </p>

              <Button
                variant="outline"
                size="md"
                class="w-full"
                @click="continueShopping"
              >
                Continue Shopping
              </Button>
            </div>
          </div>
        </div>
      </div>
    </Container>

    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { router } from '@inertiajs/vue3'
import Header from '../../Components/Header.vue'
import Container from '../../Components/Container.vue'
import Heading from '../../Components/Heading.vue'
import Button from '../../Components/Button.vue'
import Footer from '../../Components/Footer.vue'
import axios from '../../axios'
import { followCheckoutRedirect } from '../../analytics/checkoutRedirect'
import {
  trackRemoveFromCart,
  trackViewCart,
  trackBeginCheckout,
  metaInitiateCheckout,
} from '../../analytics'

const props = defineProps({
  cart: {
    type: Object,
    required: true,
    default: () => ({
      items: [],
      total: 0,
      item_count: 0
    })
  }
})

const cart = ref(props.cart)
const isProcessing = ref(false)
const isLoading = ref(false)
const error = ref(null)
const hasTrackedViewCart = ref(false)

const agreements = ref({
  allAgreed: false
})

const canProceedToPayment = computed(() => {
  return agreements.value.allAgreed && cart.value.items.length > 0
})

const formatPrice = (price) => {
  if (!price || isNaN(price)) return '৳0.00'
  return '৳' + parseFloat(price).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}

const toAnalyticsItem = (item) => ({
  item_id: item.item_id,
  item_name: item.item_title,
  item_category: item.item_type,
  item_variant: item.metadata?.book_version || undefined,
  price: item.price,
  quantity: item.quantity || 1,
})

const cartAnalyticsItems = () => cart.value.items.map(toAnalyticsItem)

const fetchCart = async () => {
  isLoading.value = true
  error.value = null
  try {
    const response = await axios.get('/api/cart')
    if (response.data) {
      cart.value = {
        items: response.data.items || [],
        total: response.data.total || 0,
        item_count: response.data.item_count || 0
      }
      if (!hasTrackedViewCart.value && cart.value.items.length > 0) {
        trackViewCart({ items: cartAnalyticsItems(), value: cart.value.total })
        hasTrackedViewCart.value = true
      }
    }
  } catch (error) {
    console.error('Error fetching cart:', error)
    error.value = 'Failed to load cart. Please try again.'
    // Set empty cart on error
    cart.value = {
      items: [],
      total: 0,
      item_count: 0
    }
  } finally {
    isLoading.value = false
  }
}

const removeItem = async (key) => {
  try {
    const removedItem = cart.value.items.find((item, index) => (item.key || `item-${index}`) === key)
    await axios.post('/api/cart/remove', { key })
    if (removedItem) {
      const item = toAnalyticsItem(removedItem)
      trackRemoveFromCart({
        items: [item],
        value: Number(item.price || 0) * Number(item.quantity || 1),
      })
    }
    await fetchCart()
    // Emit event to update other cart components
    window.dispatchEvent(new Event('cart-updated'))
  } catch (error) {
    console.error('Error removing item:', error)
    alert(error.response?.data?.message || 'Failed to remove item. Please try again.')
  }
}

const updateQuantity = async (key, quantity) => {
  if (quantity < 1) return
  try {
    await axios.post('/api/cart/update', { key, quantity })
    await fetchCart()
    // Emit event to update other cart components
    window.dispatchEvent(new Event('cart-updated'))
  } catch (error) {
    console.error('Error updating quantity:', error)
    alert(error.response?.data?.message || 'Failed to update quantity. Please try again.')
  }
}

const clearCart = async () => {
  if (confirm('Are you sure you want to clear your cart?')) {
    try {
      await axios.post('/api/cart/clear')
      await fetchCart()
      // Emit event to update other cart components
      window.dispatchEvent(new Event('cart-updated'))
    } catch (error) {
      console.error('Error clearing cart:', error)
      alert(error.response?.data?.message || 'Failed to clear cart. Please try again.')
    }
  }
}

// Helper function to check authentication and redirect if needed
const requireAuth = async () => {
  try {
    // Try to access a protected endpoint to check auth status
    // We'll make a minimal request with empty cart to trigger validation error instead of auth error
    const response = await axios.post('/api/cart/checkout', {}, {
      validateStatus: (status) => {
        // Accept 400 (empty cart/validation error) - means user is authenticated
        // Reject 401 (unauthorized) - means user is not authenticated
        return status === 400 || status === 200
      }
    })
    // If we get here, user is authenticated (got validation error, not auth error)
    return true
  } catch (error) {
    if (error.response && error.response.status === 401) {
      // User not authenticated, redirect to register page with return URL (full page navigation)
      const currentUrl = window.location.pathname + window.location.search
      window.location.href = `/register?return=${encodeURIComponent(currentUrl)}`
      return false
    }
    // For other errors (network, etc.), assume authenticated to avoid blocking legitimate users
    return true
  }
}

const proceedToCheckout = async () => {
  // Prevent double-clicks
  if (isProcessing.value) {
    return
  }

  // Check if cart has items
  if (!cart.value.items || cart.value.items.length === 0) {
    alert('Your cart is empty. Please add items to your cart before checkout.')
    return
  }

  // Check authentication before proceeding
  const isAuthenticated = await requireAuth()
  if (!isAuthenticated) {
    return // User will be redirected to login
  }

  isProcessing.value = true

  try {
    // Step 1: Create purchase from cart items
    const items = cartAnalyticsItems()
    trackBeginCheckout({ items, value: cart.value.total })
    metaInitiateCheckout({ items, value: cart.value.total })
    const checkoutResponse = await axios.post('/api/cart/checkout')

    if (!checkoutResponse.data.success) {
      alert(checkoutResponse.data.message || 'Failed to create purchase')
      isProcessing.value = false
      return
    }

    const purchaseId = checkoutResponse.data.purchase_id

    // Step 2: Initialize payment with SSLCommerz
    const paymentResponse = await axios.post('/api/payment/initialize', {
      purchase_id: purchaseId
    })

    if (paymentResponse.data.success) {
      // Check if it's a free purchase
      if (paymentResponse.data.is_free && paymentResponse.data.redirect_url) {
        // Free items - redirect to success page
        followCheckoutRedirect(paymentResponse.data.redirect_url)
      } else if (paymentResponse.data.payment_url) {
        // Paid items - redirect to SSLCommerz payment page
        // Don't reset isProcessing since we're redirecting
        window.location.href = paymentResponse.data.payment_url
      } else {
        alert(paymentResponse.data.message || 'Failed to initialize payment')
        isProcessing.value = false
      }
    } else {
      alert(paymentResponse.data.message || 'Failed to initialize payment')
      isProcessing.value = false
    }
  } catch (error) {
    console.error('Checkout error:', error)
    isProcessing.value = false
    if (error.response?.status === 401) {
      // User not logged in - redirect to register page (full page navigation)
      const currentUrl = window.location.href
      window.location.href = `/register?return=${encodeURIComponent(currentUrl)}`
    } else if (error.response?.status === 419) {
      alert('Session expired. Please refresh and try again.')
      window.location.reload()
    } else {
      alert(error.response?.data?.message || 'An error occurred during checkout')
    }
  }
}

const continueShopping = () => {
  router.visit('/')
}

const goToHome = () => {
  router.visit('/')
}

onMounted(() => {
  fetchCart()
  // Listen for cart updates from other components (but don't dispatch on fetch)
  window.addEventListener('cart-updated', fetchCart)
})

onUnmounted(() => {
  window.removeEventListener('cart-updated', fetchCart)
})
</script>

