<template>
  <Head>
    <title>{{ pageTitle }}</title>
    <meta name="description" content="View your purchase summary and order details. Thank you for your purchase!" />
  </Head>
  
  <div class="min-h-screen bg-gray-50">
    <Header />
    
    <Container>
      <div class="py-12">
        <Heading :level="1" size="2xl" weight="bold" color="dark" class="mb-8">
          Purchase Summary
        </Heading>

        <!-- Loading State -->
        <div v-if="isLoading" class="text-center py-16">
          <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div>
          <p class="mt-4 text-gray-600">Loading purchase details...</p>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="text-center py-16">
          <div class="bg-red-50 border border-red-200 rounded-lg p-6 max-w-md mx-auto">
            <p class="text-red-800 mb-4">{{ error }}</p>
            <Button variant="primary" size="md" @click="$router.back()">
              Go Back
            </Button>
          </div>
        </div>

        <!-- Purchase Summary Content -->
        <div v-else class="max-w-4xl mx-auto">
          <!-- Order Details Section -->
          <div class="bg-white rounded-lg shadow-md border border-gray-200 p-8 mb-6">
            <Heading :level="2" size="xl" weight="bold" class="mb-8 pb-4 border-b border-gray-300">
              Order Details
            </Heading>
            
            <!-- Enrolled Subjects Section -->
            <div v-if="purchaseData.enrolled_subjects && purchaseData.enrolled_subjects.length > 0" class="mb-8">
              <Heading :level="3" size="lg" weight="semibold" class="mb-4 text-gray-800">
                Enrolled Subjects
              </Heading>
              <div class="overflow-x-auto">
                <table class="w-full">
                  <thead>
                    <tr class="border-b border-gray-200">
                      <th class="text-left py-3 px-4 font-semibold text-gray-700">Subject Name</th>
                      <th class="text-right py-3 px-4 font-semibold text-gray-700">Price</th>
                      <th class="text-center py-3 px-4 font-semibold text-gray-700 w-20">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(subject, index) in purchaseData.enrolled_subjects"
                      :key="index"
                      class="border-b border-gray-100 hover:bg-gray-50"
                    >
                      <td class="py-3 px-4 text-gray-800">{{ subject.subject_name }}</td>
                      <td class="py-3 px-4 text-right font-medium text-gray-900">
                        ৳{{ formatNumber(subject.price || 0) }}
                      </td>
                      <td class="py-3 px-4 text-center">
                        <button
                          @click="removeSubject(subject.subject_id || index)"
                          class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded transition-colors"
                          title="Remove subject"
                        >
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                          </svg>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Ordered Books Section -->
            <div v-if="purchaseData.ordered_books && purchaseData.ordered_books.length > 0" class="mb-8">
              <Heading :level="3" size="lg" weight="semibold" class="mb-4 text-gray-800">
                Ordered Books
              </Heading>
              <div class="overflow-x-auto">
                <table class="w-full">
                  <thead>
                    <tr class="border-b border-gray-200">
                      <th class="text-left py-3 px-4 font-semibold text-gray-700">Subject Name</th>
                      <th class="text-left py-3 px-4 font-semibold text-gray-700">Book Version</th>
                      <th class="text-right py-3 px-4 font-semibold text-gray-700">Price</th>
                      <th class="text-center py-3 px-4 font-semibold text-gray-700 w-20">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(book, index) in purchaseData.ordered_books"
                      :key="index"
                      class="border-b border-gray-100 hover:bg-gray-50"
                    >
                      <td class="py-3 px-4 text-gray-800">{{ book.subject_name }}</td>
                      <td class="py-3 px-4 text-gray-600">{{ book.book_version }}</td>
                      <td class="py-3 px-4 text-right font-medium text-gray-900">
                        ৳{{ formatNumber(book.price || 0) }}
                      </td>
                      <td class="py-3 px-4 text-center">
                        <button
                          @click="removeBook(book.subject_id || index, book.book_version_code || book.book_version)"
                          class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded transition-colors"
                          title="Remove book"
                        >
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                          </svg>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Price Summary -->
            <div class="mt-8 pt-6 border-t-2 border-gray-300">
              <div class="max-w-md ml-auto space-y-3">
                <div class="flex items-center justify-between text-base text-gray-700">
                  <span>Subtotal:</span>
                  <span class="font-medium">৳{{ formatNumber(purchaseData.subtotal || 0) }}</span>
                </div>
                <div class="flex items-center justify-between text-base text-gray-700">
                  <span>Discount:</span>
                  <span class="font-medium">৳{{ formatNumber(purchaseData.discount || 0) }}</span>
                </div>
                <div class="flex items-center justify-between text-base text-gray-700">
                  <span>Tax:</span>
                  <span class="font-medium">৳{{ formatNumber(purchaseData.tax || 0) }}</span>
                </div>
                <div class="flex items-center justify-between pt-3 border-t border-gray-300">
                  <span class="text-xl font-bold text-gray-900">Total:</span>
                  <span class="text-2xl font-bold text-primary-600">
                    ৳{{ formatNumber(purchaseData.total || 0) }}
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Beneficiary Information Section -->
          <div v-if="purchaseData.user" class="bg-white rounded-lg shadow-md border border-gray-200 p-8 mb-6">
            <Heading :level="2" size="xl" weight="bold" class="mb-6 pb-4 border-b border-gray-300">
              Beneficiary Information
            </Heading>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Name</label>
                <p class="text-gray-900">{{ purchaseData.user.name || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Mobile Number</label>
                <p class="text-gray-900">{{ purchaseData.user.phone || 'N/A' }}</p>
              </div>
              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Address</label>
                <p class="text-gray-900">{{ purchaseData.user.address || 'N/A' }}</p>
              </div>
            </div>
          </div>

          <!-- Payment Action Section -->
          <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6 sticky bottom-0">
            <!-- Terms and Conditions Checkbox -->
            <div class="mb-6 pb-6 border-b border-gray-200">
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
                    :href="`/${termsSlug}`"
                    target="_blank"
                    class="text-primary-600 hover:text-primary-700 underline font-semibold"
                  >
                    Terms and Conditions
                  </a>
                  , 
                  <a
                    :href="`/${privacySlug}`"
                    target="_blank"
                    class="text-primary-600 hover:text-primary-700 underline font-semibold"
                  >
                    Privacy Policy
                  </a>
                  , and 
                  <a
                    :href="`/${returnSlug}`"
                    target="_blank"
                    class="text-primary-600 hover:text-primary-700 underline font-semibold"
                  >
                    Return Policy
                  </a>
                </label>
              </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
              <Button
                variant="primary"
                size="lg"
                class="flex-1"
                :disabled="!canProceedToPayment || isProcessing"
                @click="proceedToPayment"
              >
                {{ isProcessing ? 'Processing...' : 'Pay Now' }}
              </Button>

              <Button
                variant="outline"
                size="lg"
                class="flex-1"
                @click="goBack"
              >
                Go Back
              </Button>
            </div>

            <p v-if="!canProceedToPayment" class="text-xs text-red-600 text-center mt-4">
              Please agree to all terms and conditions to proceed
            </p>
          </div>
        </div>
      </div>
    </Container>

    <Footer />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { router, usePage, Head } from '@inertiajs/vue3'
import Header from '../Components/Header.vue'
import Container from '../Components/Container.vue'
import Heading from '../Components/Heading.vue'
import Button from '../Components/Button.vue'
import Footer from '../Components/Footer.vue'
import axios from '../axios'
import { followCheckoutRedirect } from '../analytics/checkoutRedirect'

const props = defineProps({
  purchase_id: {
    type: [Number, String],
    required: false
  },
  course_id: {
    type: [Number, String],
    required: false
  }
})

const page = usePage()
const seoSiteTitle = computed(() => page.props.seoSiteTitle || page.props.siteName || page.props.brandName || '')

// Page title for SEO
const pageTitle = computed(() => {
  return `Purchase Summary - ${seoSiteTitle.value}`
})

const isLoading = ref(false)
const isProcessing = ref(false)
const error = ref(null)

// Get IDs from props or URL query params
const urlParams = new URLSearchParams(window.location.search)
const purchaseId = ref(props.purchase_id || urlParams.get('purchase_id'))
const courseId = ref(props.course_id || urlParams.get('course_id'))

const purchaseData = ref({
  purchase_id: null,
  course_title: '',
  course_description: '',
  course_image: null,
  selected_subjects: [],
  enrolled_subjects: [],
  ordered_books: [],
  subtotal: 0,
  discount: 0,
  tax: 0,
  total: 0,
  user: {
    name: '',
    phone: '',
    address: ''
  }
})

const agreements = ref({
  allAgreed: false
})

const termsSlug = ref('terms-and-conditions')
const privacySlug = ref('privacy-policy')
const returnSlug = ref('refund-policy')

const canProceedToPayment = computed(() => {
  return agreements.value.allAgreed
})

const formatNumber = (num) => {
  if (!num && num !== 0) return '0'
  return parseFloat(num).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}

const fetchPurchaseData = async () => {
  isLoading.value = true
  error.value = null

  try {
    // If purchase_id is provided, fetch purchase details
    if (purchaseId.value) {
      const response = await axios.get(`/api/purchase/${purchaseId.value}/summary`)
      if (response.data.success) {
        purchaseData.value = response.data.purchase
        // Ensure purchase_id is set
        purchaseData.value.purchase_id = purchaseId.value
        // Ensure user data structure exists
        if (!purchaseData.value.user) {
          purchaseData.value.user = { name: '', phone: '', address: '' }
        }
        // Ensure arrays exist
        if (!purchaseData.value.enrolled_subjects) {
          purchaseData.value.enrolled_subjects = []
        }
        if (!purchaseData.value.ordered_books) {
          purchaseData.value.ordered_books = []
        }
      } else {
        error.value = response.data.message || 'Failed to load purchase details'
      }
    } 
    // If course_id is provided, create purchase and fetch details
    else if (courseId.value) {
      // Get selected subjects from URL params
      const selectedSubjectsParam = urlParams.get('selected_subjects')
      let selectedSubjects = []
      
      if (selectedSubjectsParam) {
        try {
          selectedSubjects = JSON.parse(decodeURIComponent(selectedSubjectsParam))
        } catch (e) {
          console.error('Error parsing selected subjects:', e)
        }
      }

      // Make request with selected subjects
      const response = await axios.get(`/api/course/${courseId.value}/purchase-summary`, {
        params: {
          selected_subjects: selectedSubjects
        }
      })
      
      if (response.data.success) {
        purchaseData.value = response.data.purchase
        // Store purchase_id from response
        if (response.data.purchase.purchase_id) {
          purchaseId.value = response.data.purchase.purchase_id
        }
        // Ensure user data structure exists
        if (!purchaseData.value.user) {
          purchaseData.value.user = { name: '', phone: '', address: '' }
        }
        // Ensure arrays exist
        if (!purchaseData.value.enrolled_subjects) {
          purchaseData.value.enrolled_subjects = []
        }
        if (!purchaseData.value.ordered_books) {
          purchaseData.value.ordered_books = []
        }
      } else {
        error.value = response.data.message || 'Failed to load course details'
      }
    } else {
      error.value = 'No purchase or course ID provided'
    }
  } catch (err) {
    console.error('Error fetching purchase data:', err)
    if (err.response?.status === 401) {
      error.value = 'Please log in to continue'
      setTimeout(() => {
        window.location.href = `/login?redirect=${encodeURIComponent(window.location.href)}`
      }, 2000)
    } else {
      error.value = err.response?.data?.message || 'Failed to load purchase details. Please try again.'
    }
  } finally {
    isLoading.value = false
  }
}

const proceedToPayment = async () => {
  if (!canProceedToPayment.value) {
    alert('Please agree to all terms and conditions to proceed with payment.')
    return
  }

  if (isProcessing.value) {
    return
  }

  isProcessing.value = true

  try {
    // Get purchase_id from ref or purchaseData
    const purchaseIdValue = purchaseId.value || purchaseData.value.purchase_id

    if (!purchaseIdValue) {
      alert('Purchase ID is missing. Please try again.')
      isProcessing.value = false
      return
    }

    // Initialize payment with SSLCommerz
    const paymentResponse = await axios.post('/api/payment/initialize', {
      purchase_id: purchaseIdValue
    })

    if (paymentResponse.data.success) {
      // Check if it's a free purchase
      if (paymentResponse.data.is_free && paymentResponse.data.redirect_url) {
        // Free items - redirect to success page
        followCheckoutRedirect(paymentResponse.data.redirect_url)
      } else if (paymentResponse.data.payment_url) {
        // Paid items - redirect to SSLCommerz payment page
        window.location.href = paymentResponse.data.payment_url
      } else {
        alert(paymentResponse.data.message || 'Failed to initialize payment')
        isProcessing.value = false
      }
    } else {
      alert(paymentResponse.data.message || 'Failed to initialize payment')
      isProcessing.value = false
    }
  } catch (err) {
    console.error('Payment initialization error:', err)
    isProcessing.value = false
    if (err.response?.status === 401) {
      window.location.href = `/login?redirect=${encodeURIComponent(window.location.href)}`
    } else if (err.response?.status === 419) {
      alert('Session expired. Please refresh and try again.')
      window.location.reload()
    } else {
      alert(err.response?.data?.message || 'An error occurred during payment initialization')
    }
  }
}

const removeSubject = async (subjectId) => {
  if (!confirm('Are you sure you want to remove this subject from your purchase?')) {
    return
  }

  const purchaseIdValue = purchaseId.value || purchaseData.value.purchase_id
  if (!purchaseIdValue) {
    alert('Purchase ID is missing')
    return
  }

  try {
    const response = await axios.post(`/api/purchase/${purchaseIdValue}/remove-item`, {
      type: 'subject',
      subject_id: subjectId
    })

    if (response.data.success) {
      // Refresh purchase data
      await fetchPurchaseData()
    } else {
      alert(response.data.message || 'Failed to remove subject')
    }
  } catch (err) {
    console.error('Error removing subject:', err)
    alert(err.response?.data?.message || 'An error occurred while removing the subject')
  }
}

const removeBook = async (subjectId, bookVersionCode) => {
  if (!confirm('Are you sure you want to remove this book from your purchase?')) {
    return
  }

  const purchaseIdValue = purchaseId.value || purchaseData.value.purchase_id
  if (!purchaseIdValue) {
    alert('Purchase ID is missing')
    return
  }

  try {
    const response = await axios.post(`/api/purchase/${purchaseIdValue}/remove-item`, {
      type: 'book',
      subject_id: subjectId,
      book_version: bookVersionCode
    })

    if (response.data.success) {
      // Refresh purchase data
      await fetchPurchaseData()
    } else {
      alert(response.data.message || 'Failed to remove book')
    }
  } catch (err) {
    console.error('Error removing book:', err)
    alert(err.response?.data?.message || 'An error occurred while removing the book')
  }
}

const goBack = () => {
  router.visit('/courses')
}

onMounted(() => {
  fetchPurchaseData()
})
</script>

