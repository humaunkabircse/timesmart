<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <Header />

    <button
      type="button"
      class="fixed top-[60px] left-4 z-50 lg:hidden bg-white p-2 rounded-md shadow-lg text-gray-700 hover:text-primary-600 hover:bg-gray-100 transition-colors"
      aria-label="Toggle menu"
      @click="toggleSidebar"
    >
      <svg v-if="!sidebarOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
      <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>

    <div class="flex">
      <!-- Sidebar -->
      <StudentSidebar ref="sidebarRef" />

      <!-- Main Content -->
      <div class="flex-1 lg:ml-64 w-full min-w-0">
      <!-- Page Header -->
      <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-6 sm:py-8">
        <Container>
          <div class="pl-14 lg:pl-0">
            <Heading :level="1" size="xl" weight="bold" color="white" class="mb-2 sm:text-2xl">
              Billing & Invoices
            </Heading>
            <p class="text-sm sm:text-base text-gray-100">
              View your purchase history and download invoices
            </p>
          </div>
        </Container>
      </section>

      <!-- Bills Table -->
      <section class="py-6 sm:py-8">
        <Container>
          <div v-if="purchases.length === 0" class="bg-white rounded-lg shadow-md px-4 py-10 sm:p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="text-gray-600 text-lg">No purchase history available.</p>
          </div>
          
          <!-- Mobile: stacked cards -->
          <div v-else class="space-y-4 lg:hidden">
            <div
              v-for="purchase in purchases"
              :key="purchase.id"
              class="bg-white rounded-lg shadow-md border border-gray-100 p-4 space-y-3"
            >
              <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                  <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Invoice</p>
                  <p class="text-sm font-semibold text-gray-900">{{ purchase.invoice_number }}</p>
                </div>
                <span
                  :class="[
                    'px-3 py-1 rounded-full text-xs font-semibold shrink-0',
                    purchase.payment_status === 'completed' ? 'bg-green-100 text-green-800' :
                    purchase.payment_status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                    'bg-red-100 text-red-800'
                  ]"
                >
                  {{ purchase.payment_status === 'completed' ? 'Completed' : purchase.payment_status === 'pending' ? 'Pending' : 'Failed' }}
                </span>
              </div>
              <div>
                <p class="text-sm font-medium text-gray-900">{{ purchase.item_title }}</p>
                <p class="text-xs text-gray-500 mt-0.5">{{ purchase.item_type }}</p>
              </div>
              <div class="grid grid-cols-2 gap-3 text-sm">
                <div>
                  <p class="text-xs text-gray-500">Purchased</p>
                  <p class="text-gray-900">{{ formatDate(purchase.purchased_at) }}</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500">Total</p>
                  <p class="font-semibold text-gray-900">৳{{ formatPrice(purchase.total) }}</p>
                </div>
              </div>
              <div>
                <p class="text-xs text-gray-500 mb-1">Shipping</p>
                <span
                  v-if="(purchase.has_books || purchase.has_print_copy) && purchase.shipping_status"
                  :class="[
                    'inline-flex px-3 py-1 rounded-full text-xs font-semibold',
                    purchase.shipping_status === 'delivered' ? 'bg-green-100 text-green-800' :
                    purchase.shipping_status === 'shipped' ? 'bg-blue-100 text-blue-800' :
                    purchase.shipping_status === 'processing' ? 'bg-purple-100 text-purple-800' :
                    purchase.shipping_status === 'cancelled' ? 'bg-red-100 text-red-800' :
                    'bg-yellow-100 text-yellow-800'
                  ]"
                >
                  {{ formatShippingStatus(purchase.shipping_status) }}
                </span>
                <span v-else class="text-sm text-gray-400">N/A</span>
              </div>
              <Button
                variant="primary"
                size="sm"
                class="w-full justify-center"
                @click="viewInvoice(purchase.id, purchase.invoice_number)"
              >
                View Invoice
              </Button>
            </div>
          </div>

          <!-- Desktop: table -->
          <div v-if="purchases.length > 0" class="hidden lg:block bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Invoice Number
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Item
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Purchase Date
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Payment Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Shipping Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Total Amount
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Actions
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="purchase in purchases" :key="purchase.id" class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm font-medium text-gray-900">{{ purchase.invoice_number }}</div>
                    </td>
                    <td class="px-6 py-4">
                      <div class="text-sm font-medium text-gray-900">{{ purchase.item_title }}</div>
                      <div class="text-xs text-gray-500">{{ purchase.item_type }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-900">{{ formatDate(purchase.purchased_at) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span
                        :class="[
                          'px-3 py-1 rounded-full text-xs font-semibold',
                          purchase.payment_status === 'completed' ? 'bg-green-100 text-green-800' :
                          purchase.payment_status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                          'bg-red-100 text-red-800'
                        ]"
                      >
                        {{ purchase.payment_status === 'completed' ? 'Completed' : purchase.payment_status === 'pending' ? 'Pending' : 'Failed' }}
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span
                        v-if="(purchase.has_books || purchase.has_print_copy) && purchase.shipping_status"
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
                      <span v-else class="text-sm text-gray-400">N/A</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm font-semibold text-gray-900">৳{{ formatPrice(purchase.total) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                      <Button
                        variant="primary"
                        size="sm"
                        @click="viewInvoice(purchase.id, purchase.invoice_number)"
                      >
                        View Invoice
                      </Button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </Container>
      </section>
      </div>
    </div>

    <!-- Invoice Modal -->
    <div v-if="selectedInvoiceId" class="fixed inset-0 z-50 overflow-y-auto" @click.self="closeInvoice">
      <div class="flex min-h-full items-end justify-center p-0 sm:items-center sm:p-4 sm:pt-4 sm:pb-20 text-center">
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="closeInvoice"></div>

        <div
          class="relative z-10 w-full max-h-[100dvh] sm:max-h-none sm:max-w-6xl bg-white rounded-t-xl sm:rounded-lg text-left overflow-hidden shadow-xl sm:my-8 flex flex-col max-w-full"
        >
          <div
            class="bg-white px-4 py-3 sm:px-6 sm:py-4 border-b border-gray-200 flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center shrink-0"
          >
            <h3 class="text-base sm:text-lg font-semibold text-gray-900 truncate pr-2">
              Invoice #{{ selectedInvoiceNumber }}
            </h3>
            <div class="flex flex-col gap-2 w-full sm:w-auto sm:flex-row sm:justify-end sm:gap-3 sm:shrink-0">
              <button
                type="button"
                class="w-full sm:w-auto px-4 py-2.5 sm:py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors disabled:opacity-60"
                :disabled="isGeneratingPdf"
                @click="downloadInvoiceAsPdf"
              >
                {{ isGeneratingPdf ? 'Generating PDF...' : 'Download Invoice' }}
              </button>
              <button
                type="button"
                class="w-full sm:w-auto px-4 py-2.5 sm:py-2 text-sm bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors"
                @click="closeInvoice"
              >
                Close
              </button>
            </div>
          </div>
          <div class="bg-white p-2 sm:p-4 flex-1 min-h-0 overflow-hidden flex flex-col">
            <iframe
              :src="invoiceViewUrl"
              ref="invoiceIframe"
              class="w-full flex-1 min-h-[50vh] h-[calc(100dvh-12rem)] sm:h-[80vh] sm:min-h-[480px] border border-gray-300 rounded"
            ></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import Container from '../../Components/Container.vue'
import Heading from '../../Components/Heading.vue'
import Button from '../../Components/Button.vue'
import Header from '../../Components/Header.vue'
import StudentSidebar from '../../Components/StudentSidebar.vue'

const props = defineProps({
  purchases: Array,
})

const sidebarRef = ref(null)
const sidebarOpen = ref(false)

const toggleSidebar = () => {
  if (sidebarRef.value) {
    sidebarRef.value.toggleSidebar()
    sidebarOpen.value = !sidebarOpen.value
  }
}

const selectedInvoiceId = ref(null)
const selectedInvoiceNumber = ref(null)
const invoiceIframe = ref(null)
const isGeneratingPdf = ref(false)

// Load PDF libraries
onMounted(() => {
  // Load jsPDF
  if (!window.jspdf) {
    const jsPDFScript = document.createElement('script')
    jsPDFScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js'
    document.head.appendChild(jsPDFScript)
  }
  
  // Load html2canvas
  if (!window.html2canvas) {
    const html2canvasScript = document.createElement('script')
    html2canvasScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js'
    document.head.appendChild(html2canvasScript)
  }
})

const invoiceViewUrl = computed(() => {
  if (!selectedInvoiceId.value) return null
  return `/invoice/${selectedInvoiceId.value}/view`
})

const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const formatPrice = (price) => {
  return new Intl.NumberFormat('en-BD').format(price)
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

const viewInvoice = (purchaseId, invoiceNumber) => {
  selectedInvoiceId.value = purchaseId
  selectedInvoiceNumber.value = invoiceNumber
}

const closeInvoice = () => {
  selectedInvoiceId.value = null
  selectedInvoiceNumber.value = null
}

const downloadInvoiceAsPdf = async () => {
  if (!invoiceIframe.value) {
    alert('Invoice not found')
    return
  }
  
  // Check if libraries are loaded
  if (typeof window.jspdf === 'undefined' || typeof html2canvas === 'undefined') {
    alert('PDF libraries not loaded. Please wait a moment and try again.')
    return
  }
  
  isGeneratingPdf.value = true
  
  try {
    const iframe = invoiceIframe.value
    const invoiceUrl = iframe.src
    
    if (!invoiceUrl) {
      throw new Error('Invoice URL not found')
    }
    
    // Create a hidden desktop-sized iframe for PDF generation
    const pdfIframe = document.createElement('iframe')
    pdfIframe.style.position = 'absolute'
    pdfIframe.style.left = '-9999px'
    pdfIframe.style.top = '0'
    pdfIframe.style.width = '794px' // Desktop width (A4 at 96 DPI)
    pdfIframe.style.height = '1123px' // Desktop height (A4 at 96 DPI)
    pdfIframe.style.border = 'none'
    pdfIframe.style.background = 'white'
    document.body.appendChild(pdfIframe)
    
    // Load invoice in the desktop iframe
    pdfIframe.src = invoiceUrl
    
    // Wait for iframe to fully load
    await new Promise((resolve, reject) => {
      const timeout = setTimeout(() => {
        reject(new Error('Invoice loading timeout'))
      }, 10000)
      
      pdfIframe.onload = () => {
        clearTimeout(timeout)
        // Additional wait for fonts and images
        setTimeout(resolve, 2000)
      }
    })
    
    // Get the desktop iframe content
    const pdfIframeDoc = pdfIframe.contentDocument || pdfIframe.contentWindow.document
    const pdfIframeBody = pdfIframeDoc.body
    
    if (!pdfIframeBody) {
      throw new Error('Cannot access desktop iframe content')
    }
    
    // Convert desktop iframe body to canvas
    const canvas = await html2canvas(pdfIframeBody, {
      scale: 2,
      useCORS: true,
      letterRendering: true,
      backgroundColor: '#ffffff',
      logging: false,
      allowTaint: false,
      windowWidth: 794, // Fixed desktop width
      windowHeight: pdfIframeBody.scrollHeight,
      width: 794,
      height: pdfIframeBody.scrollHeight
    })
    
    // Check if canvas is valid
    if (!canvas || canvas.width === 0 || canvas.height === 0) {
      throw new Error('Canvas generation failed - got blank canvas')
    }
    
    // Create PDF
    const { jsPDF } = window.jspdf
    const pdf = new jsPDF({
      orientation: 'portrait',
      unit: 'mm',
      format: 'a4'
    })
    
    const imgData = canvas.toDataURL('image/jpeg', 0.95)
    
    if (!imgData || imgData.length < 100) {
      throw new Error('Failed to convert canvas to image')
    }
    
    const imgWidth = 210 // A4 width in mm
    const pageHeight = 297 // A4 height in mm
    const imgHeight = (canvas.height * imgWidth) / canvas.width
    let heightLeft = imgHeight
    let position = 0
    
    // Add first page
    pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight)
    heightLeft -= pageHeight
    
    // Add additional pages if needed
    while (heightLeft > 0) {
      position = heightLeft - imgHeight
      pdf.addPage()
      pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight)
      heightLeft -= pageHeight
    }
    
    // Download PDF
    pdf.save(`invoice-${selectedInvoiceNumber.value || selectedInvoiceId.value}.pdf`)
    
    // Clean up the desktop iframe
    setTimeout(() => {
      if (pdfIframe.parentNode) {
        document.body.removeChild(pdfIframe)
      }
    }, 1000)
    
  } catch (error) {
    console.error('PDF generation error:', error)
    alert('Failed to generate PDF: ' + error.message + '\n\nPlease try again or refresh the page.')
  } finally {
    isGeneratingPdf.value = false
  }
}
</script>
