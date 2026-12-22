<template>
  <SeoMeta default-title="Order Check" />
  
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <Header />
    
    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-r from-primary-600 to-primary-800">
      <Container>
        <div class="text-center text-white">
          <Heading :level="1" size="3xl" weight="bold" color="white" class="mb-4">
            Check Your Order Status
          </Heading>
          <p class="text-xl text-gray-100 max-w-3xl mx-auto">
            Enter your invoice number to check the status of your book or handnote order
          </p>
        </div>
      </Container>
    </section>

    <!-- Order Check Section -->
    <section class="py-16">
      <Container>
        <div class="max-w-2xl mx-auto">
          <!-- Order Check Form -->
          <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
            <Heading :level="2" size="2xl" weight="bold" class="mb-6">Enter Invoice Number</Heading>
            <form @submit.prevent="checkOrder" class="space-y-6">
              <div>
                <label for="invoice_number" class="block text-sm font-medium text-gray-700 mb-2">
                  Invoice Number *
                </label>
                <input
                  id="invoice_number"
                  v-model="invoiceNumber"
                  type="text"
                  required
                  :disabled="checking"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
                  placeholder="Enter your invoice number (e.g., INV000001)"
                />
                <p class="mt-2 text-sm text-gray-500">
                  You can find your invoice number in your order confirmation email or receipt.
                </p>
              </div>

              <Button
                type="submit"
                variant="primary"
                size="lg"
                :disabled="checking || !invoiceNumber.trim()"
                class="w-full"
              >
                <span v-if="checking">Checking...</span>
                <span v-else>Check Order Status</span>
              </Button>

              <div v-if="error" class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
                {{ error }}
              </div>
            </form>
          </div>

          <!-- Order Status Display -->
          <div v-if="orderData" class="bg-white rounded-lg shadow-lg p-8">
            <Heading :level="2" size="2xl" weight="bold" class="mb-6">Order Status</Heading>
            
            <div class="space-y-6">
              <!-- Invoice Number -->
              <div class="flex items-center justify-between py-3 border-b border-gray-200">
                <span class="text-gray-600 font-medium">Invoice Number:</span>
                <span class="text-gray-900 font-semibold">{{ orderData.invoice_number }}</span>
              </div>

              <!-- Order Status -->
              <div class="flex items-center justify-between py-3 border-b border-gray-200">
                <span class="text-gray-600 font-medium">Order Status:</span>
                <span :class="getStatusBadgeClass(orderData.status)" class="px-3 py-1 rounded-full text-sm font-semibold">
                  {{ orderData.status_label }}
                </span>
              </div>

              <!-- Shipping Status -->
              <!-- <div v-if="orderData.shipping_status" class="flex items-center justify-between py-3 border-b border-gray-200">
                <span class="text-gray-600 font-medium">Shipping Status:</span>
                <span :class="getShippingStatusBadgeClass(orderData.shipping_status)" class="px-3 py-1 rounded-full text-sm font-semibold">
                  {{ orderData.shipping_status_label }}
                </span>
              </div> -->

              <!-- Purchase Date -->
              <div v-if="orderData.purchased_at" class="flex items-center justify-between py-3 border-b border-gray-200">
                <span class="text-gray-600 font-medium">Order Date:</span>
                <span class="text-gray-900 font-semibold">{{ orderData.purchased_at }}</span>
              </div>

              <!-- Total Amount -->
              <div class="flex items-center justify-between py-3">
                <span class="text-gray-600 font-medium">Total Amount:</span>
                <span class="text-gray-900 font-semibold">৳{{ orderData.total }}</span>
              </div>
            </div>

            <!-- Status Information -->
            <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
              <h3 class="text-lg font-semibold text-blue-900 mb-2">Status Information</h3>
              <ul class="space-y-2 text-sm text-blue-800">
                <li><strong>Pending:</strong> Your order has been received and is being prepared.</li>
                <li><strong>Processing:</strong> Your order is being processed and prepared for shipment.</li>
                <li><strong>Shipped:</strong> Your order has been shipped and is on its way.</li>
                <li><strong>Completed:</strong> Your order has been successfully delivered.</li>
                <li><strong>Cancelled / Failed:</strong> The order or payment was cancelled or did not complete.</li>
              </ul>
            </div>

            <!-- Check Another Order Button -->
            <div class="mt-6">
              <Button
                variant="outline"
                size="lg"
                @click="resetForm"
                class="w-full"
              >
                Check Another Order
              </Button>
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
import { ref, computed } from 'vue'
import { usePage, Head } from '@inertiajs/vue3'
import SeoMeta from '../Components/SeoMeta.vue'
import axios from 'axios'
import Header from '../Components/Header.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Button from '../Components/Button.vue'
import Footer from '../Components/Footer.vue'

const page = usePage()


// Use configured axios instance if available
const apiClient = window.axios || axios

const invoiceNumber = ref('')
const checking = ref(false)
const error = ref('')
const orderData = ref(null)

const checkOrder = async () => {
  checking.value = true
  error.value = ''
  orderData.value = null

  try {
    const response = await apiClient.post('/order-check/check', {
      invoice_number: invoiceNumber.value.trim()
    })

    if (response.data.success) {
      orderData.value = response.data.order
    }
  } catch (err) {
    if (err.response && err.response.data && err.response.data.message) {
      error.value = err.response.data.message
    } else {
      error.value = 'An error occurred while checking your order. Please try again later.'
    }
  } finally {
    checking.value = false
  }
}

const resetForm = () => {
  invoiceNumber.value = ''
  error.value = ''
  orderData.value = null
}

const getStatusBadgeClass = (status) => {
  const classes = {
    'pending': 'bg-yellow-100 text-yellow-800',
    'processing': 'bg-blue-100 text-blue-800',
    'shipped': 'bg-purple-100 text-purple-800',
    'completed': 'bg-green-100 text-green-800',
    'cancelled': 'bg-red-100 text-red-800',
    'failed': 'bg-red-100 text-red-800',
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}

const getShippingStatusBadgeClass = (status) => {
  const classes = {
    'pending': 'bg-yellow-100 text-yellow-800',
    'processing': 'bg-blue-100 text-blue-800',
    'shipped': 'bg-purple-100 text-purple-800',
    'delivered': 'bg-green-100 text-green-800',
    'cancelled': 'bg-red-100 text-red-800',
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}
</script>
