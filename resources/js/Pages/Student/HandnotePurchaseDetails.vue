<template>
  <div class="min-h-screen bg-gray-50">
    <Header />
    
    <!-- Page Header -->
    <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-12">
      <Container>
        <div class="flex items-center justify-between">
          <div>
            <Heading :level="1" size="3xl" weight="bold" color="white" class="mb-2">
              Handnote Purchase Details
            </Heading>
            <p class="text-gray-100">View your handnote purchase information and access your books</p>
          </div>
          <Button
            variant="secondary"
            @click="router.visit('/student/billing')"
          >
            ← Back to Billing
          </Button>
        </div>
      </Container>
    </section>

    <!-- Purchase Details -->
    <section class="py-12">
      <Container>
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
          <div class="flex items-start justify-between mb-4">
            <div class="flex-1">
              <div class="flex items-center gap-4 mb-2">
                <Heading :level="3" size="lg" weight="bold">
                  {{ purchase.item_title }}
                </Heading>
                <span
                  :class="[
                    'px-3 py-1 rounded-full text-xs font-semibold',
                    purchase.payment_status === 'completed' ? 'bg-green-100 text-green-800' :
                    purchase.payment_status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                    'bg-red-100 text-red-800'
                  ]"
                >
                  {{ purchase.payment_status }}
                </span>
                <span
                  v-if="purchase.has_print_copy && purchase.shipping_status"
                  :class="[
                    'px-3 py-1 rounded-full text-xs font-semibold',
                    purchase.shipping_status === 'delivered' ? 'bg-green-100 text-green-800' :
                    purchase.shipping_status === 'shipped' ? 'bg-blue-100 text-blue-800' :
                    purchase.shipping_status === 'processing' ? 'bg-purple-100 text-purple-800' :
                    purchase.shipping_status === 'cancelled' ? 'bg-red-100 text-red-800' :
                    'bg-yellow-100 text-yellow-800'
                  ]"
                >
                  Shipping: {{ formatShippingStatus(purchase.shipping_status) }}
                </span>
              </div>
              <div class="text-sm text-gray-600 mb-4">
                <p>Invoice Number: <strong>{{ purchase.invoice_number }}</strong></p>
                <p>Purchase Date: {{ formatDateTime(purchase.purchased_at) }}</p>
                <p>Payment Method: {{ formatPaymentMethod(purchase.payment_method) }}</p>
              </div>
            </div>
            <div class="text-right">
              <div class="text-2xl font-bold text-primary-600 mb-1">
                ৳{{ formatPrice(purchase.total) }}
              </div>
              <Button
                variant="outline"
                size="sm"
                @click="downloadInvoice(purchase.id)"
              >
                Download Invoice
              </Button>
            </div>
          </div>
        </div>

        <!-- Handnote Items -->
        <div class="bg-white rounded-lg shadow-md p-6">
          <Heading :level="3" size="lg" weight="bold" class="mb-6">
            Purchased Handnotes
          </Heading>

          <div class="space-y-6">
            <div
              v-for="(item, index) in purchase.handnote_items"
              :key="index"
              class="border border-gray-200 rounded-lg p-6"
            >
              <div class="flex items-start justify-between mb-4">
                <div class="flex-1">
                  <Heading :level="4" size="md" weight="bold" class="mb-2">
                    {{ item.handnote_title || 'Handnote' }}
                  </Heading>
                  <p class="text-sm font-semibold text-gray-700 mb-1">{{ item.book_name }}</p>
                  <p class="text-xs text-gray-600 mb-2">
                    {{ item.book_version ? item.book_version.charAt(0).toUpperCase() + item.book_version.slice(1) + ' Version' : '' }}
                  </p>
                  <div class="flex items-center gap-2">
                    <span
                      :class="[
                        'px-2 py-1 rounded text-xs font-semibold',
                        item.book_type === 'print_copy' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'
                      ]"
                    >
                      {{ item.book_type === 'print_copy' ? 'Print Copy' : 'Soft Copy' }}
                    </span>
                    <span v-if="item.quantity > 1" class="text-xs text-gray-600">
                      Quantity: {{ item.quantity }}
                    </span>
                  </div>
                </div>
                <div class="text-right">
                  <div class="text-lg font-bold text-primary-600">
                    ৳{{ formatPrice(item.total) }}
                  </div>
                  <div class="text-xs text-gray-500">
                    ৳{{ formatPrice(item.price) }} each
                  </div>
                </div>
              </div>

              <!-- Print Copy: Show Shipping Status -->
              <div v-if="item.book_type === 'print_copy'" class="border-t pt-4 mt-4">
                <div class="bg-gray-50 rounded-lg p-4">
                  <div class="flex items-center justify-between">
                    <div>
                      <p class="text-sm font-semibold text-gray-700 mb-1">Shipping Status</p>
                      <p class="text-xs text-gray-600">
                        Your print copy will be shipped via courier. Track your shipment status here.
                      </p>
                    </div>
                    <span
                      :class="[
                        'px-3 py-1 rounded-full text-xs font-semibold',
                        purchase.shipping_status === 'delivered' ? 'bg-green-100 text-green-800' :
                        purchase.shipping_status === 'shipped' ? 'bg-blue-100 text-blue-800' :
                        purchase.shipping_status === 'processing' ? 'bg-purple-100 text-purple-800' :
                        purchase.shipping_status === 'cancelled' ? 'bg-red-100 text-red-800' :
                        'bg-yellow-100 text-yellow-800'
                      ]"
                    >
                      {{ formatShippingStatus(purchase.shipping_status) }}
                    </span>
                  </div>
                </div>
              </div>

              <!-- Soft Copy: Show PDF View Button -->
              <div v-else class="border-t pt-4 mt-4">
                <div class="bg-gray-50 rounded-lg p-4">
                  <div class="flex items-center justify-between gap-3 flex-wrap">
                    <div>
                      <p class="text-sm font-semibold text-gray-700 mb-1">Digital Copy Available</p>
                      <p class="text-xs text-gray-600">
                        {{ item.is_downloadable
                          ? 'You can read this soft copy online or download the PDF.'
                          : 'Read your soft copy PDF online. Downloads are disabled for this version.' }}
                      </p>
                      <div
                        v-if="item.purchase_instruction"
                        class="mt-2 rounded-md border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900"
                      >
                        <span class="font-semibold">Instructions:</span>
                        {{ item.purchase_instruction }}
                      </div>
                    </div>
                    <div class="flex gap-2">
                      <Button
                        variant="primary"
                        size="sm"
                        @click="viewHandnotePdf(purchase.id, item.id)"
                      >
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Read PDF
                      </Button>
                      <Button
                        v-if="item.is_downloadable"
                        variant="outline"
                        size="sm"
                        @click="downloadHandnotePdf(purchase.id, item.id)"
                      >
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download
                      </Button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Price Summary -->
          <div class="border-t pt-6 mt-6">
            <div class="space-y-2 text-sm">
              <div class="flex items-center justify-between text-gray-600">
                <span>Subtotal:</span>
                <span>৳{{ formatPrice(purchase.subtotal) }}</span>
              </div>
              <div v-if="purchase.discount > 0" class="flex items-center justify-between text-gray-600">
                <span>Discount:</span>
                <span class="text-green-600">-৳{{ formatPrice(purchase.discount) }}</span>
              </div>
              <div v-if="purchase.tax > 0" class="flex items-center justify-between text-gray-600">
                <span>Tax:</span>
                <span>৳{{ formatPrice(purchase.tax) }}</span>
              </div>
              <div class="flex items-center justify-between text-lg font-bold text-primary-600 pt-2 border-t">
                <span>Total:</span>
                <span>৳{{ formatPrice(purchase.total) }}</span>
              </div>
            </div>
          </div>
        </div>
      </Container>
    </section>

    <Footer />
  </div>
</template>

<script setup>
import { defineProps } from 'vue'
import { router } from '@inertiajs/vue3'
import Header from '../../Components/Header.vue'
import Container from '../../Components/Container.vue'
import Heading from '../../Components/Heading.vue'
import Button from '../../Components/Button.vue'
import Footer from '../../Components/Footer.vue'

const props = defineProps({
  purchase: Object,
})

const formatPrice = (price) => {
  return parseFloat(price || 0).toFixed(2)
}

const formatDateTime = (dateString) => {
  if (!dateString) return 'N/A'
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', { 
    year: 'numeric', 
    month: 'long', 
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const formatPaymentMethod = (method) => {
  if (!method) return 'N/A'
  const methods = {
    'bkash': 'bKash',
    'nagad': 'Nagad',
    'rocket': 'Rocket',
    'bank_transfer': 'Bank Transfer',
    'cash': 'Cash',
  }
  return methods[method] || method.charAt(0).toUpperCase() + method.slice(1)
}

const formatShippingStatus = (status) => {
  if (!status) return 'Pending'
  const statusMap = {
    'pending': 'Pending',
    'processing': 'Processing',
    'shipped': 'Shipped',
    'delivered': 'Delivered',
    'cancelled': 'Cancelled'
  }
  return statusMap[status] || status.charAt(0).toUpperCase() + status.slice(1)
}

const downloadInvoice = (purchaseId) => {
  window.location.href = `/student/billing/invoice/${purchaseId}/download`
}

const viewHandnotePdf = (purchaseId, itemId) => {
  const url = `/student/billing/handnote/${purchaseId}/view?item_id=${itemId}`
  window.open(url, '_blank')
}

const downloadHandnotePdf = (purchaseId, itemId) => {
  window.location.href = `/student/billing/handnote/${purchaseId}/download-pdf?item_id=${itemId}`
}
</script>

