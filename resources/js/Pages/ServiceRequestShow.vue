<template>
  <Head>
    <title>{{ pageTitle }}</title>
    <meta name="description" :content="`View service request #${serviceRequest.request_number} details and status.`" />
  </Head>
  
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <Header />

    <!-- Service Request Details -->
    <Container>
      <div class="py-6 sm:py-8 lg:py-12">
        <div class="max-w-4xl mx-auto">
          <!-- Status Banner -->
          <div
            :class="[
              'rounded-lg p-4 mb-6',
              statusClasses[serviceRequest.status] || 'bg-gray-100 border border-gray-300'
            ]"
          >
            <div class="flex items-center justify-between">
              <div>
                <h2 class="font-semibold text-lg mb-1">Service Request #{{ serviceRequest.request_number }}</h2>
                <p class="text-sm">
                  Status: <span class="font-semibold">{{ statusLabels[serviceRequest.status] || serviceRequest.status }}</span>
                </p>
                <p v-if="serviceRequest.payment_status" class="text-sm mt-1">
                  Payment: <span class="font-semibold">{{ paymentStatusLabels[serviceRequest.payment_status] || serviceRequest.payment_status }}</span>
                </p>
              </div>
            </div>
          </div>

          <!-- Service Information -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Service Information</h3>
            <div class="space-y-2">
              <div>
                <span class="text-sm font-medium text-gray-700">Service:</span>
                <span class="ml-2 text-gray-900">{{ serviceRequest.service.name }}</span>
              </div>
              <div v-if="serviceRequest.purchase">
                <span class="text-sm font-medium text-gray-700">Invoice Number:</span>
                <span class="ml-2 text-gray-900">{{ serviceRequest.purchase.invoice_number }}</span>
              </div>
              <div v-if="serviceRequest.purchase">
                <span class="text-sm font-medium text-gray-700">Total Amount:</span>
                <span class="ml-2 text-gray-900 font-semibold">৳{{ formatPrice(serviceRequest.purchase.total) }}</span>
              </div>
            </div>
          </div>

          <!-- Invoice Section -->
          <div v-if="serviceRequest.purchase" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200">
              <h3 class="text-lg font-semibold text-gray-900">Invoice #{{ serviceRequest.purchase.invoice_number }}</h3>
              <button
                @click="downloadInvoiceAsPdf"
                :disabled="isGeneratingPdf"
                class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                {{ isGeneratingPdf ? 'Generating PDF...' : 'Download Invoice' }}
              </button>
            </div>
            <div class="border border-gray-300 rounded-lg overflow-hidden">
              <iframe
                :src="invoiceViewUrl"
                ref="invoiceIframe"
                class="w-full"
                style="height: 80vh; min-height: 600px; border: none;"
              ></iframe>
            </div>
          </div>

          <!-- Request Data -->
          <div v-if="serviceRequest.data && serviceRequest.data.length > 0" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Request Information</h3>
            <div class="space-y-4">
              <div
                v-for="(data, index) in serviceRequest.data"
                :key="index"
                class="border-b border-gray-100 pb-3 last:border-b-0 last:pb-0"
              >
                <div class="text-sm font-medium text-gray-700 mb-1">
                  {{ data.field_label }}
                </div>
                <div class="text-gray-900">
                  {{ formatFieldValue(data.value) }}
                </div>
              </div>
            </div>
          </div>

          <!-- Uploaded Files -->
          <div v-if="serviceRequest.files && serviceRequest.files.length > 0" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Uploaded Documents</h3>
            <div class="space-y-3">
              <div
                v-for="(file, index) in serviceRequest.files"
                :key="index"
                class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
              >
                <div class="flex-1">
                  <div class="text-sm font-medium text-gray-900">
                    {{ file.requirement_label }}
                  </div>
                  <div class="text-sm text-gray-600 mt-1">
                    {{ file.original_filename }}
                  </div>
                </div>
                <a
                  v-if="file.file_url"
                  :href="file.file_url"
                  target="_blank"
                  class="ml-4 px-4 py-2 bg-primary-600 text-white text-sm rounded-lg hover:bg-primary-700"
                >
                  Download
                </a>
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex flex-wrap gap-4">
            <button
              @click="goBack"
              class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50"
            >
              Back
            </button>
            <a
              href="/services"
              class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700"
            >
              View All Services
            </a>
          </div>
        </div>
      </div>
    </Container>

    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { router, Head, usePage } from '@inertiajs/vue3'
import Header from '../Components/Header.vue'
import Container from '../Components/Container.vue'
import Footer from '../Components/Footer.vue'
import { emitPurchaseBrowser } from '../analytics'

const page = usePage()
const seoSiteTitle = computed(() => page.props.seoSiteTitle || page.props.siteName || page.props.brandName || '')

const props = defineProps({
  serviceRequest: {
    type: Object,
    required: true
  },
  ecommercePayload: {
    type: Object,
    default: null
  }
})

// Page title for SEO
const pageTitle = computed(() => {
  const requestNumber = props.serviceRequest?.request_number || 'Service Request'
  return `Service Request #${requestNumber} - ${seoSiteTitle.value}`
})

const invoiceIframe = ref(null)
const isGeneratingPdf = ref(false)

// Invoice view URL
const invoiceViewUrl = computed(() => {
  if (props.serviceRequest.purchase) {
    return `/service-requests/${props.serviceRequest.id}/invoice/view`
  }
  return null
})

// Status classes
const statusClasses = {
  pending: 'bg-yellow-50 border border-yellow-200',
  processing: 'bg-blue-50 border border-blue-200',
  completed: 'bg-green-50 border border-green-200',
  cancelled: 'bg-red-50 border border-red-200',
  rejected: 'bg-red-50 border border-red-200'
}

// Status labels
const statusLabels = {
  pending: 'Pending',
  processing: 'Processing',
  completed: 'Completed',
  cancelled: 'Cancelled',
  rejected: 'Rejected'
}

// Payment status labels
const paymentStatusLabels = {
  pending: 'Pending',
  processing: 'Processing',
  completed: 'Completed',
  failed: 'Failed',
  cancelled: 'Cancelled'
}

// Format field value
const formatFieldValue = (value) => {
  if (value === null || value === undefined) return '-'
  if (typeof value === 'boolean') return value ? 'Yes' : 'No'
  try {
    const parsed = JSON.parse(value)
    if (Array.isArray(parsed)) {
      return parsed.join(', ')
    }
    return parsed
  } catch {
    return value
  }
}

// Format price
const formatPrice = (price) => {
  if (price === null || price === undefined) return '0'
  return new Intl.NumberFormat('en-BD').format(price)
}

// Go back
const goBack = () => {
  router.visit('/services')
}

// Load PDF libraries
const loadPdfLibraries = () => {
  return new Promise((resolve) => {
    // Check if libraries are already loaded
    if (typeof window.jspdf !== 'undefined' && typeof html2canvas !== 'undefined') {
      resolve()
      return
    }

    // Load jsPDF
    const jspdfScript = document.createElement('script')
    jspdfScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js'
    jspdfScript.onload = () => {
      // Load html2canvas
      const html2canvasScript = document.createElement('script')
      html2canvasScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js'
      html2canvasScript.onload = () => {
        resolve()
      }
      document.head.appendChild(html2canvasScript)
    }
    document.head.appendChild(jspdfScript)
  })
}

// Download invoice as PDF
const downloadInvoiceAsPdf = async () => {
  if (!invoiceIframe.value) {
    alert('Invoice not found')
    return
  }

  isGeneratingPdf.value = true

  try {
    // Load PDF libraries if not already loaded
    await loadPdfLibraries()

    // Check if libraries are loaded
    if (typeof window.jspdf === 'undefined' || typeof html2canvas === 'undefined') {
      // Fallback to direct download
      window.location.href = `/service-requests/${props.serviceRequest.id}/invoice/download`
      isGeneratingPdf.value = false
      return
    }

    const invoiceUrl = invoiceIframe.value.src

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
    const invoiceNumber = props.serviceRequest.purchase?.invoice_number || 'invoice'
    pdf.save(`invoice-${invoiceNumber}.pdf`)

    // Clean up the desktop iframe
    setTimeout(() => {
      if (pdfIframe.parentNode) {
        document.body.removeChild(pdfIframe)
      }
    }, 1000)
  } catch (error) {
    console.error('PDF generation error:', error)
    // Fallback to direct download
    window.location.href = `/service-requests/${props.serviceRequest.id}/invoice/download`
  } finally {
    isGeneratingPdf.value = false
  }
}

onMounted(() => {
  if (props.ecommercePayload) {
    emitPurchaseBrowser(props.ecommercePayload)
  }

  // Preload PDF libraries
  if (props.serviceRequest.purchase) {
    loadPdfLibraries()
  }
})
</script>


